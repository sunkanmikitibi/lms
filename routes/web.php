<?php

use Illuminate\Support\Facades\Route;

Route::get('/', \App\Livewire\Pages\Home::class)->name('home');

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->isInstructor()) {
        return redirect()->route('instructor.dashboard');
    }

    return redirect()->route('student.dashboard');
})->middleware(['auth', 'verified']);

Route::get('/student/dashboard', \App\Livewire\Pages\Student\Dashboard::class)
    ->middleware(['auth', 'verified', 'role:student'])
    ->name('student.dashboard');

require __DIR__.'/settings.php';

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', \App\Livewire\Pages\Admin\Dashboard::class)->name('admin.dashboard');
    Route::get('/admin/users', \App\Livewire\Pages\Admin\Users::class)->name('admin.users');
    Route::get('/admin/approvals', \App\Livewire\Pages\Admin\Approvals::class)->name('admin.approvals');
    Route::get('/admin/settings', \App\Livewire\Pages\Admin\Settings::class)->name('admin.settings');
    Route::get('/admin/analytics', \App\Livewire\Pages\Admin\Analytics::class)->name('admin.analytics');
    Route::get('/admin/roles', \App\Livewire\Pages\Admin\Roles::class)->name('admin.roles');
    Route::get('/admin/permissions', \App\Livewire\Pages\Admin\Permissions::class)->name('admin.permissions');
    Route::get('/admin/transactions', \App\Livewire\Pages\Admin\Transactions::class)->name('admin.transactions');
    Route::get('/admin/withdrawals', \App\Livewire\Pages\Admin\WithdrawalManagement::class)->name('admin.withdrawals');
});

Route::middleware(['auth', 'role:instructor'])->group(function () {
    Route::get('/instructor/dashboard', \App\Livewire\Pages\Instructor\Dashboard::class)->name('instructor.dashboard');

    Route::get('/instructor/courses', \App\Livewire\Pages\Instructor\Courses::class)->name('instructor.courses');
    Route::get('/instructor/courses/create', \App\Livewire\Pages\Instructor\Courses\Create::class)->name('instructor.courses.create');
    Route::get('/instructor/courses/{course}/edit', \App\Livewire\Pages\Instructor\Courses\Edit::class)->name('instructor.courses.edit');
    Route::get('/instructor/assignments/{assignment}/grading', \App\Livewire\Pages\Instructor\AssignmentGrading::class)->name('instructor.assignments.grading');
    Route::get('/instructor/courses/{course}/curriculum', \App\Livewire\Pages\Instructor\Courses\Curriculum::class)->name('instructor.courses.curriculum');
    Route::get('/instructor/lessons/{lesson}/quiz', \App\Livewire\Pages\Instructor\QuizManagement::class)->name('instructor.lessons.quiz');
    Route::get('/instructor/courses/{course}/announcements', \App\Livewire\Pages\Instructor\Announcements::class)->name('instructor.courses.announcements');
    Route::get('/instructor/analytics', \App\Livewire\Pages\Instructor\Analytics::class)->name('instructor.analytics');
    Route::get('/instructor/withdrawals', \App\Livewire\Pages\Instructor\Withdrawals::class)->name('instructor.withdrawals');
});

// Marketing Routes
Route::get('/features', \App\Livewire\Pages\Features::class)->name('features');
Route::get('/about', \App\Livewire\Pages\About::class)->name('about');
Route::get('/pricing', \App\Livewire\Pages\Pricing::class)->name('pricing');

// Course Browsing Routes
Route::get('/courses', \App\Livewire\Pages\Courses\Index::class)->name('courses.index');
Route::get('/courses/{course:slug}', \App\Livewire\Pages\Courses\Show::class)->name('courses.show');

// Learning Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/my-courses', \App\Livewire\Pages\Student\MyCourses::class)->name('student.my-courses');
    Route::get('/my-certificates', \App\Livewire\Pages\Student\MyCertificates::class)->name('student.certificates');
    Route::get('/catalog', \App\Livewire\Pages\Student\CourseCatalog::class)->name('student.courses');
    Route::get('/learn/{course}/{lesson?}', \App\Livewire\Pages\Learn\CoursePlayer::class)->name('learn.course');
    Route::get('/quiz/results/{attempt}', \App\Livewire\Components\Student\QuizResults::class)->name('quiz.results');
    Route::get('/messages', \App\Livewire\Pages\Messages::class)->name('messages');

    // Subscription Routes
    Route::get('/checkout/{plan_slug}', \App\Livewire\Pages\Subscription\Checkout::class)->name('subscription.checkout');
    Route::get('/payment/callback/{gateway}', [\App\Http\Controllers\PaymentCallbackController::class, 'handle'])->name('payment.callback');
    Route::get('/certificates/{certificate}/download', [\App\Http\Controllers\CertificateController::class, 'download'])->name('certificates.download');
    Route::get('/certificates/{certificate_number}', [\App\Http\Controllers\CertificateController::class, 'show'])->name('certificates.show');
    Route::get('/subscription/bank-details/{reference}', \App\Livewire\Pages\Subscription\BankDetails::class)->name('subscription.bank-details');
});

// Social Authentication Routes
Route::get('auth/{provider}/redirect', [\App\Http\Controllers\SocialAuthController::class, 'redirectToProvider'])->name('social.redirect');
Route::get('auth/{provider}/callback', [\App\Http\Controllers\SocialAuthController::class, 'handleProviderCallback'])->name('social.callback');
