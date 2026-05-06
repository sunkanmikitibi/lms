<div class="h-screen w-full flex items-center justify-center bg-slate-100 p-8 no-print">
    <!-- Certificate Container -->
    <div id="certificate"
        class="relative w-[1100px] h-[750px] bg-white shadow-2xl rounded-sm border-[20px] border-double border-indigo-950 overflow-hidden flex flex-col items-center justify-center text-center p-20 select-none">

        <!-- Watermark/Background Decoration -->
        <div class="absolute inset-0 opacity-[0.03] flex items-center justify-center pointer-events-none">
            <flux:icon name="academic-cap" class="size-[400px] text-indigo-900" />
        </div>

        <!-- Decorative Corners -->
        <div class="absolute top-0 left-0 size-48 border-t-8 border-l-8 border-amber-400 rounded-tl-lg"></div>
        <div class="absolute top-0 right-0 size-48 border-t-8 border-r-8 border-amber-400 rounded-tr-lg"></div>
        <div class="absolute bottom-0 left-0 size-48 border-b-8 border-l-8 border-amber-400 rounded-bl-lg"></div>
        <div class="absolute bottom-0 right-0 size-48 border-b-8 border-r-8 border-amber-400 rounded-br-lg"></div>

        <!-- Content -->
        <div class="relative z-10 w-full">
            <div class="flex flex-col items-center mb-10">
                <flux:icon name="academic-cap" class="size-16 text-indigo-600 mb-4" />
                <h1 class="text-5xl font-serif text-indigo-950 tracking-tight uppercase">Certificate of Completion</h1>
                <div class="h-1 w-64 bg-amber-400 mt-4"></div>
            </div>

            <p class="text-2xl text-slate-600 italic mb-10 font-serif">This is to certify that</p>

            <h2
                class="text-7xl font-black text-slate-900 mb-6 font-serif underline decoration-amber-400 decoration-4 underline-offset-8">
                {{ $certificate->user->name }}</h2>

            <p class="text-2xl text-slate-600 italic mb-10 font-serif">has successfully completed the comprehensive
                professional course</p>

            <h3 class="text-4xl font-black text-indigo-800 mb-16 tracking-wide">{{ $certificate->course->title }}</h3>

            <div class="grid grid-cols-2 w-full gap-40 mt-12 px-20">
                <div class="text-center">
                    <div class="h-px bg-zinc-900 w-full mb-3"></div>
                    <p class="text-lg font-bold text-slate-900 uppercase tracking-widest">Program Director</p>
                    <p class="text-sm text-slate-500 font-bold">Antigravity Learning Academy</p>
                </div>
                <div class="text-center">
                    <div class="h-px bg-zinc-900 w-full mb-3"></div>
                    <p class="text-lg font-bold text-slate-900 uppercase tracking-widest">Instructor</p>
                    <p class="text-sm text-slate-500 font-bold">{{ $certificate->course->instructor->name }}</p>
                </div>
            </div>

            <div class="mt-20 flex flex-col items-center">
                <p class="text-[12px] text-zinc-400 font-mono tracking-tighter uppercase mb-1">Verification ID: <span
                        class="text-zinc-600 font-bold">{{ $certificate->certificate_number }}</span></p>
                <p class="text-[12px] text-zinc-400 font-mono tracking-tighter uppercase">Date of Issuance: <span
                        class="text-zinc-600 font-bold">{{ $certificate->issued_at->format('F d, Y') }}</span></p>
            </div>
        </div>
    </div>

    <!-- Controls -->
    <div class="fixed bottom-8 right-8 flex gap-4 no-print">
        <a href="{{ route('student.dashboard') }}"
            class="bg-white text-slate-900 border border-slate-200 px-8 py-3 rounded-full font-bold shadow-sm hover:bg-slate-50 transition-all flex items-center gap-2">
            Back to Dashboard
        </a>
        <button onclick="window.print()"
            class="bg-indigo-600 text-white px-10 py-4 rounded-full font-black shadow-xl hover:bg-indigo-700 active:scale-95 transition-all flex items-center gap-2">
            <flux:icon name="printer" class="size-5" />
            Download / Print Certificate
        </button>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,900;1,400&display=swap');

    #certificate {
        font-family: 'Playfair Display', serif;
    }

    @media print {
        @page {
            size: landscape;
            margin: 0;
        }

        .no-print {
            display: none !important;
        }

        body {
            margin: 0;
            padding: 0;
            background: white;
        }

        #certificate {
            box-shadow: none !important;
            border-width: 12pt !important;
            width: 100vw !important;
            height: 100vh !important;
            transform: none !important;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
        }
    }
</style>
