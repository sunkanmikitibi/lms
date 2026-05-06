<?php

use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    use ProfileValidationRules;

    public string $name = '';
    public string $email = '';
    public string $role = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
        $this->role = ucfirst(Auth::user()->role);
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate($this->profileRules($user->id));

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('student.dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    #[Computed]
    public function hasUnverifiedEmail(): bool
    {
        return Auth::user() instanceof MustVerifyEmail && !Auth::user()->hasVerifiedEmail();
    }

    #[Computed]
    public function showDeleteUser(): bool
    {
        return !Auth::user() instanceof MustVerifyEmail || (Auth::user() instanceof MustVerifyEmail && Auth::user()->hasVerifiedEmail());
    }
}; ?>

<section class="w-full">
    <x-pages::settings.layout :heading="__('Profile Information')" :subheading="__('Update your account\'s profile information and email address.')">
        <div class="mb-8 flex items-center gap-6">
            <div class="relative group">
                <div
                    class="w-24 h-24 rounded-2xl overflow-hidden ring-4 ring-slate-100 dark:ring-zinc-800 shadow-xl transition-all group-hover:scale-105">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($name) }}&background=E0E7FF&color=4338CA&size=128"
                        alt="{{ $name }}" class="w-full h-full object-cover">
                </div>
                <button
                    class="absolute -bottom-2 -right-2 bg-indigo-600 text-white p-2 rounded-xl shadow-lg hover:bg-indigo-700 transition-all opacity-0 group-hover:opacity-100 scale-90 group-hover:scale-100">
                    <span class="material-icons text-sm">photo_camera</span>
                </button>
            </div>
            <div>
                <h4 class="font-bold text-slate-900 dark:text-white text-lg">{{ $name }}</h4>
                <p class="text-xs font-bold text-indigo-600 uppercase tracking-widest mt-1">{{ $role }}</p>
                <p class="text-xs text-slate-500 mt-2">{{ __('Member since') }}
                    {{ auth()->user()->created_at->format('M Y') }}</p>
            </div>
        </div>

        <form wire:submit="updateProfileInformation" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <flux:input wire:model="name" :label="__('Full Name')" type="text" required autofocus
                    autocomplete="name"
                    class="rounded-xl shadow-sm border-slate-200 focus:border-indigo-600 focus:ring-indigo-600" />
                <flux:input wire:model="role" :label="__('Account Type')" type="text" disabled readonly
                    class="bg-slate-50 dark:bg-zinc-800/50 cursor-not-allowed rounded-xl opacity-75" />
            </div>

            <div class="space-y-4">
                <flux:input wire:model="email" :label="__('Email Address')" type="email" required autocomplete="email"
                    class="rounded-xl shadow-sm border-slate-200 focus:border-indigo-600 focus:ring-indigo-600" />

                @if ($this->hasUnverifiedEmail)
                    <div
                        class="bg-amber-50 dark:bg-amber-900/20 p-4 rounded-2xl border border-amber-100 dark:border-amber-800/30 flex items-start gap-3">
                        <span class="material-icons text-amber-500 text-lg">info</span>
                        <div>
                            <flux:text class="text-sm font-medium text-amber-800 dark:text-amber-400">
                                {{ __('Your email address is unverified.') }}
                            </flux:text>
                            <flux:link class="text-xs font-bold text-amber-600 hover:text-amber-700 cursor-pointer mt-1"
                                wire:click.prevent="resendVerificationNotification">
                                {{ __('Re-send verification email') }}
                            </flux:link>
                        </div>
                    </div>

                    @if (session('status') === 'verification-link-sent')
                        <div
                            class="bg-green-50 dark:bg-green-900/20 p-4 rounded-2xl border border-green-100 dark:border-green-800/30">
                            <flux:text class="text-sm font-bold text-green-600 dark:text-green-400">
                                {{ __('Success! A new link has been sent to your email.') }}
                            </flux:text>
                        </div>
                    @endif
                @endif
            </div>

            <div class="flex items-center justify-between pt-6 border-t border-slate-100 dark:border-zinc-800">
                <x-action-message
                    class="text-sm font-bold text-indigo-600 bg-indigo-50 dark:bg-indigo-900/30 px-4 py-2 rounded-xl"
                    on="profile-updated">
                    {{ __('Your profile has been updated.') }}
                </x-action-message>

                <flux:button variant="primary" type="submit"
                    class="!bg-indigo-600 hover:!bg-indigo-700 !text-white px-8 py-3 rounded-xl shadow-lg shadow-indigo-600/20 font-bold transition-all hover:scale-[1.02]"
                    data-test="update-profile-button">
                    {{ __('Save Changes') }}
                </flux:button>
            </div>
        </form>

        @if ($this->showDeleteUser)
            <div class="mt-16 pt-12 border-t border-slate-100 dark:border-zinc-800">
                <div
                    class="bg-rose-50 dark:bg-rose-900/10 p-8 rounded-3xl border border-rose-100 dark:border-rose-900/20">
                    <h3 class="text-lg font-bold text-rose-600 mb-2">{{ __('Danger Zone') }}</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">
                        {{ __('Permanently delete your account and all associated data. This action is irreversible.') }}
                    </p>
                    <livewire:pages::settings.delete-user-form />
                </div>
            </div>
        @endif
    </x-pages::settings.layout>
</section>
