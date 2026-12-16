<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MathMaster — Learn • Practice • Excel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes mathFloatSlow {
            0%, 100% {
                transform: translateY(0px) rotate(var(--rot, 0deg));
            }
            50% {
                transform: translateY(-10px) rotate(calc(var(--rot, 0deg) + 5deg));
            }
        }

        @keyframes mathFloatDrift {
            0%, 100% {
                transform: translate(0px, 0px) rotate(var(--rot, 0deg));
            }
            50% {
                transform: translate(5px, -8px) rotate(calc(var(--rot, 0deg) - 6deg));
            }
        }

        .math-float-a {
            animation: mathFloatSlow 6.5s ease-in-out infinite;
        }

        .math-float-b {
            animation: mathFloatDrift 8s ease-in-out infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            .math-float-a,
            .math-float-b {
                animation: none;
            }
        }
    </style>
</head>
<body class="relative min-h-screen bg-gradient-to-br from-amber-50/85 via-[#fffdf7] to-teal-50/65 text-slate-800 antialiased overflow-x-hidden">

    {{-- Animated Math Symbols & Numbers Background Layer --}}
    <div class="pointer-events-none fixed inset-0 overflow-hidden select-none z-0" aria-hidden="true">
        <span style="--rot: -12deg; animation-delay: 0s;" class="math-float-a absolute top-6 left-[5%] text-5xl font-black text-amber-500/25">+</span>
        <span style="--rot: 10deg; animation-delay: -1.5s;" class="math-float-b absolute top-20 left-[18%] text-4xl font-black text-sky-500/25">1</span>
        <span style="--rot: 14deg; animation-delay: -2s;" class="math-float-b absolute top-10 right-[26%] text-5xl font-black text-teal-500/25">÷</span>
        <span style="--rot: -10deg; animation-delay: -4s;" class="math-float-a absolute top-24 right-[12%] text-4xl font-black text-rose-500/25">2</span>
        <span style="--rot: 8deg; animation-delay: -1s;" class="math-float-b absolute top-8 right-[4%] text-5xl font-black text-amber-500/25">×</span>

        <span style="--rot: 12deg; animation-delay: -2.5s;" class="math-float-b absolute top-[45%] left-[3%] text-5xl font-black text-purple-500/25">×</span>
        <span style="--rot: -14deg; animation-delay: -5s;" class="math-float-a absolute top-[62%] left-[9%] text-4xl font-black text-teal-600/25">=</span>
        <span style="--rot: 9deg; animation-delay: -3.5s;" class="math-float-a absolute top-[46%] right-[3%] text-5xl font-black text-sky-500/25">=</span>
        <span style="--rot: -12deg; animation-delay: -1.8s;" class="math-float-b absolute top-[64%] right-[8%] text-4xl font-black text-emerald-600/25">3</span>

        <span style="--rot: 8deg; animation-delay: -2.2s;" class="math-float-a absolute bottom-10 left-[5%] text-5xl font-black text-teal-600/25">π</span>
        <span style="--rot: -8deg; animation-delay: -3.8s;" class="math-float-b absolute bottom-10 right-[20%] text-5xl font-black text-purple-500/25">√</span>
        <span style="--rot: 14deg; animation-delay: -2.7s;" class="math-float-a absolute bottom-6 right-[6%] text-4xl font-black text-sky-500/25">÷</span>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 py-5 space-y-5">

        {{-- Top Navigation Bar --}}
        <header class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-purple-50/90 text-purple-800 border border-purple-200/80">
                <span class="lang-en">Drill &amp; Practice</span>
                <span class="lang-bm hidden">Latih Tubi &amp; Praktis</span>
            </span>
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-50/90 text-sky-800 border border-sky-200/80">
                <span class="lang-en">Topic-based</span>
                <span class="lang-bm hidden">Mengikut Topik</span>
            </span>
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-50/90 text-amber-800 border border-amber-200/80">
                <span class="lang-en">Instant Feedback</span>
                <span class="lang-bm hidden">Maklum Balas Segera</span>
            </span>
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-teal-50/90 text-teal-800 border border-teal-200/80">
                <span class="lang-en">Track Progress</span>
                <span class="lang-bm hidden">Jejak Kemajuan</span>
            </span>
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-50/90 text-rose-800 border border-rose-200/80">
                <span class="lang-en">Review Mistakes</span>
                <span class="lang-bm hidden">Semak Kesilapan</span>
            </span>
            </div>


            <div class="flex items-center gap-2 shrink-0">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="px-4 py-2 rounded-full text-xs font-bold bg-teal-600 hover:bg-teal-700 text-white shadow-sm transition">
                            <span class="lang-en">Dashboard</span>
                            <span class="lang-bm hidden">Papan Pemuka</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-4 py-2 rounded-full text-xs font-bold bg-white hover:bg-amber-50 text-slate-800 border border-amber-200/90 shadow-sm transition">
                            <span class="lang-en">Log In</span>
                            <span class="lang-bm hidden">Log Masuk</span>
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="px-4 py-2 rounded-full text-xs font-bold bg-teal-600 hover:bg-teal-700 text-white shadow-sm transition">
                                <span class="lang-en">Get Started</span>
                                <span class="lang-bm hidden">Mula Sekarang</span>
                            </a>
                        @endif
                    @endauth
                @endif

                <div class="inline-flex items-center rounded-full bg-white/95 p-1 border border-amber-200/90 shadow-2xs shrink-0" role="group" aria-label="Language Toggle">
                    <button type="button" data-lang-btn="en"
                        class="lang-toggle-btn px-2.5 py-1 rounded-full text-[11px] font-extrabold transition cursor-pointer bg-teal-600 text-white">
                        EN
                    </button>
                    <button type="button" data-lang-btn="bm"
                        class="lang-toggle-btn px-2.5 py-1 rounded-full text-[11px] font-extrabold transition cursor-pointer text-slate-600 hover:text-slate-900">
                        BM
                    </button>
                </div>
            </div>
        </header>

        {{-- Top Row: Hero Box (lg:col-span-7) + Clean Boxed Logo Without White Frame (lg:col-span-5) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
            {{-- Make Maths Fun Box (with Mascot Inside) --}}
            <section class="lg:col-span-7 bg-white/95 rounded-3xl p-6 sm:p-7 border border-amber-200/90 shadow-sm flex items-center">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 w-full">
                    <div class="space-y-3 text-center sm:text-left">
                        <span class="inline-block px-3 py-1 rounded-full text-[11px] font-extrabold bg-amber-100 text-amber-900">
                            <span class="lang-en">Form 4 Mathematics</span>
                            <span class="lang-bm hidden">Matematik Tingkatan 4</span>
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 leading-tight">
                            <span class="lang-en">Master Mathematics, One Question at a Time!</span>
                            <span class="lang-bm hidden">Kuasai Matematik, Satu Soalan pada Satu Masa!</span>
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-600">
                            <span class="lang-en">Learn concepts, practice questions and improve your mathematics skills at your own pace</span>
                            <span class="lang-bm hidden">Pelajari konsep, buat latihan soalan dan tingkatkan kemahiran matematik anda mengikut kemampuan anda sendiri</span>
                        </p>
                        <div class="pt-1">
                            <a href="{{ Route::has('register') ? route('register') : route('login') }}"
                                class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-2xl text-xs sm:text-sm font-bold bg-teal-600 hover:bg-teal-700 text-white shadow-sm transition">
                                <span class="lang-en">Start Learning</span>
                                <span class="lang-bm hidden">Mula Belajar</span>
                                <span>→</span>
                            </a>
                        </div>
                    </div>

                    <div class="shrink-0">
                        <img src="{{ asset('images/mathy.png') }}" alt="MathMaster Mascot"
                            class="h-32 sm:h-36 w-auto object-contain">
                    </div>
                </div>
            </section>

            {{-- Boxed Logo Without White Frame --}}
            <div class="lg:col-span-5">
                <div class="h-full min-h-[210px] rounded-3xl bg-[#faf4e6] border border-amber-200/90 shadow-sm overflow-hidden flex items-center justify-center">
                    <img src="{{ asset('images/logo-Mathmaster.jpeg') }}" alt="MathMaster — Learn • Practice • Excel"
                        class="w-full h-full object-contain">
                </div>
            </div>
        </div>

        {{-- Bottom Bento Grid (Aligned Heights) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
            {{-- Quick Challenge Card (lg:col-span-7) --}}
            <section class="lg:col-span-7 h-full bg-white/95 rounded-3xl p-6 border border-purple-200/80 shadow-sm flex flex-col justify-between gap-4">
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900">
                            <span class="lang-en">Ready for a Maths Challenge?</span>
                            <span class="lang-bm hidden">Sedia untuk Cabaran Matematik?</span>
                        </h2>
                        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-purple-50 text-purple-800 border border-purple-200/80 shrink-0">
                            <span class="lang-en">Quick question</span>
                            <span class="lang-bm hidden">Soalan pantas</span>
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100/80 text-amber-900 border border-amber-200/70">
                            <span class="lang-en">Linear Equations</span>
                            <span class="lang-bm hidden">Persamaan Linear</span>
                        </span>
                        <span class="text-[11px] font-semibold text-slate-400">
                            <span class="lang-en">Tap an option to check</span>
                            <span class="lang-bm hidden">Tekan pilihan untuk semak</span>
                        </span>
                    </div>

                    <p class="text-sm sm:text-base font-bold text-slate-800">
                        <span class="lang-en">What is the value of x if 2x + 4 = 12?</span>
                        <span class="lang-bm hidden">Apakah nilai x jika 2x + 4 = 12?</span>
                    </p>
                </div>

                <div id="quick-challenge-feedback" class="hidden rounded-2xl px-4 py-3 text-xs font-semibold border flex items-center justify-between gap-3">
                    <div>
                        <span class="lang-en feedback-en"></span>
                        <span class="lang-bm hidden feedback-bm"></span>
                    </div>
                    <button type="button" id="quick-challenge-reset"
                        class="px-2.5 py-1 rounded-xl text-[11px] font-extrabold bg-white/90 hover:bg-white border border-current/20 shrink-0 cursor-pointer transition">
                        <span class="lang-en">Try again</span>
                        <span class="lang-bm hidden">Cuba lagi</span>
                    </button>
                </div>

                <div id="quick-challenge-options" data-correct="B" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm font-bold text-slate-800">
                    <button type="button" data-option="A"
                        class="challenge-opt-btn text-left px-4 py-3 rounded-2xl bg-[#fffdf7] hover:bg-amber-50 border border-amber-200/80 transition cursor-pointer">
                        A. 2
                    </button>
                    <button type="button" data-option="B"
                        class="challenge-opt-btn text-left px-4 py-3 rounded-2xl bg-[#fffdf7] hover:bg-amber-50 border border-amber-200/80 transition cursor-pointer">
                        B. 4
                    </button>
                    <button type="button" data-option="C"
                        class="challenge-opt-btn text-left px-4 py-3 rounded-2xl bg-[#fffdf7] hover:bg-amber-50 border border-amber-200/80 transition cursor-pointer">
                        C. 6
                    </button>
                    <button type="button" data-option="D"
                        class="challenge-opt-btn text-left px-4 py-3 rounded-2xl bg-[#fffdf7] hover:bg-amber-50 border border-amber-200/80 transition cursor-pointer">
                        D. 8
                    </button>
                </div>

                <div id="quick-challenge-feedback" class="hidden rounded-2xl px-4 py-3 text-xs font-semibold border">
                    <span class="lang-en feedback-en"></span>
                    <span class="lang-bm hidden feedback-bm"></span>
                </div>
            </section>

            {{-- Right Column: What Can You Do & Explore Form 4 Mathematics --}}
            <div class="lg:col-span-5 flex flex-col justify-between gap-5">
                <section class="bg-white/95 rounded-3xl p-5 border border-amber-200/90 shadow-sm space-y-3">
                    <h2 class="text-[11px] font-extrabold tracking-wider uppercase text-slate-500">
                        <span class="lang-en">WHAT CAN YOU DO?</span>
                        <span class="lang-bm hidden">APA YANG BOLEH ANDA LAKUKAN?</span>
                    </h2>
                    <div class="grid grid-cols-3 gap-2.5 text-center">
                        <div class="rounded-2xl bg-sky-50/80 border border-sky-200/70 py-3 px-2">
                            <div class="text-base mb-1">📖</div>
                            <div class="text-xs font-extrabold text-sky-900">
                                <span class="lang-en">Learn</span>
                                <span class="lang-bm hidden">Belajar</span>
                            </div>
                        </div>
                        <div class="rounded-2xl bg-teal-50/80 border border-teal-200/70 py-3 px-2">
                            <div class="text-base mb-1">✏️</div>
                            <div class="text-xs font-extrabold text-teal-900">
                                <span class="lang-en">Practice</span>
                                <span class="lang-bm hidden">Latihan</span>
                            </div>
                        </div>
                        <div class="rounded-2xl bg-amber-50/80 border border-amber-200/70 py-3 px-2">
                            <div class="text-base mb-1">🏆</div>
                            <div class="text-xs font-extrabold text-amber-900">
                                <span class="lang-en">Achieve</span>
                                <span class="lang-bm hidden">Capai</span>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="bg-white/95 rounded-3xl p-5 border border-amber-200/90 shadow-sm space-y-3">
                    <h2 class="text-[11px] font-extrabold tracking-wider uppercase text-slate-500">
                        <span class="lang-en">EXPLORE FORM 4 MATHEMATICS</span>
                        <span class="lang-bm hidden">TEROKAI MATEMATIK TINGKATAN 4</span>
                    </h2>
                    <div class="grid grid-cols-3 gap-2.5 text-center">
                        <div class="rounded-2xl bg-rose-50/80 border border-rose-200/70 py-3 px-2">
                            <div class="text-[11px] font-extrabold text-rose-500 mb-1">(f)</div>
                            <div class="text-xs font-extrabold text-slate-800">
                                <span class="lang-en">Functions</span>
                                <span class="lang-bm hidden">Fungsi</span>
                            </div>
                        </div>
                        <div class="rounded-2xl bg-indigo-50/80 border border-indigo-200/70 py-3 px-2">
                            <div class="text-[11px] font-extrabold text-indigo-500 mb-1">📈</div>
                            <div class="text-xs font-extrabold text-slate-800">
                                <span class="lang-en">Graphs</span>
                                <span class="lang-bm hidden">Graf</span>
                            </div>
                        </div>
                        <div class="rounded-2xl bg-emerald-50/80 border border-emerald-200/70 py-3 px-2">
                            <div class="text-[11px] font-extrabold text-emerald-600 mb-1">▲</div>
                            <div class="text-xs font-extrabold text-slate-800">
                                <span class="lang-en">Sets</span>
                                <span class="lang-bm hidden">Set</span>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        {{-- Bottom Banner --}}
        <footer class="bg-[#fffdf4] rounded-2xl px-5 py-3.5 border border-amber-200/90 flex flex-wrap items-center justify-between gap-2 text-xs">
            <span class="font-extrabold text-amber-950">
                <span class="lang-en">Your Maths Journey Starts Here!</span>
                <span class="lang-bm hidden">Perjalanan Matematik Anda Bermula Di Sini!</span>
            </span>
            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-amber-100/80 text-amber-900 border border-amber-200/80">
                <span class="lang-en">Learn • Practice • Excel</span>
                <span class="lang-bm hidden">Belajar • Latihan • Cemerlang</span>
            </span>
        </footer>

    </div>

    <script>
        (function () {
            const STORAGE_KEY = 'mathmaster_lang';

            function applyMathMasterLang(lang) {
                const activeLang = lang === 'bm' ? 'bm' : 'en';

                document.querySelectorAll('.lang-en').forEach((el) => {
                    el.classList.toggle('hidden', activeLang !== 'en');
                });

                document.querySelectorAll('.lang-bm').forEach((el) => {
                    el.classList.toggle('hidden', activeLang !== 'bm');
                });

                document.querySelectorAll('.lang-toggle-btn').forEach((btn) => {
                    const isSelected = btn.dataset.langBtn === activeLang;
                    btn.classList.toggle('bg-teal-600', isSelected);
                    btn.classList.toggle('text-white', isSelected);
                    btn.classList.toggle('text-slate-600', !isSelected);
                    btn.classList.toggle('hover:text-slate-900', !isSelected);
                });

                try {
                    localStorage.setItem(STORAGE_KEY, activeLang);
                } catch (e) {}
            }

            document.querySelectorAll('.lang-toggle-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    applyMathMasterLang(btn.dataset.langBtn);
                });
            });

            let savedLang = 'en';
            try {
                savedLang = localStorage.getItem(STORAGE_KEY) || 'en';
            } catch (e) {}

            applyMathMasterLang(savedLang);

            const challengeGrid = document.getElementById('quick-challenge-options');
            const feedbackBox = document.getElementById('quick-challenge-feedback');
            const resetBtn = document.getElementById('quick-challenge-reset');

            if (challengeGrid && feedbackBox) {
                const correctAns = challengeGrid.dataset.correct;
                const optButtons = challengeGrid.querySelectorAll('.challenge-opt-btn');
                const feedbackEn = feedbackBox.querySelector('.feedback-en');
                const feedbackBm = feedbackBox.querySelector('.feedback-bm');

                function resetChallenge() {
                    optButtons.forEach((b) => {
                        b.classList.remove(
                            'bg-teal-50', 'border-teal-400', 'text-teal-900',
                            'bg-rose-50', 'border-rose-400', 'text-rose-900'
                        );
                        b.classList.add('bg-[#fffdf7]', 'border-amber-200/80', 'text-slate-800');
                    });
                    feedbackBox.classList.add('hidden');
                }

                optButtons.forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const chosen = btn.dataset.option;
                        const isCorrect = chosen === correctAns;

                        optButtons.forEach((b) => {
                            b.classList.remove(
                                'bg-teal-50', 'border-teal-400', 'text-teal-900',
                                'bg-rose-50', 'border-rose-400', 'text-rose-900',
                                'bg-[#fffdf7]', 'border-amber-200/80', 'text-slate-800'
                            );
                            if (b.dataset.option === correctAns) {
                                b.classList.add('bg-teal-50', 'border-teal-400', 'text-teal-900');
                            } else if (b.dataset.option === chosen) {
                                b.classList.add('bg-rose-50', 'border-rose-400', 'text-rose-900');
                            } else {
                                b.classList.add('bg-[#fffdf7]', 'border-amber-200/80', 'text-slate-800');
                            }
                        });

                        feedbackBox.classList.remove(
                            'hidden',
                            'bg-teal-50', 'border-teal-200', 'text-teal-800',
                            'bg-rose-50', 'border-rose-200', 'text-rose-800'
                        );

                        if (isCorrect) {
                            feedbackBox.classList.add('bg-teal-50', 'border-teal-200', 'text-teal-800');
                            feedbackEn.textContent = 'Correct! 2x = 12 − 4 = 8, so x = 4.';
                            feedbackBm.textContent = 'Betul! 2x = 12 − 4 = 8, maka x = 4.';
                        } else {
                            feedbackBox.classList.add('bg-rose-50', 'border-rose-200', 'text-rose-800');
                            feedbackEn.textContent = 'Not quite — 2x + 4 = 12 gives 2x = 8, so the answer is B (4).';
                            feedbackBm.textContent = 'Kurang tepat — 2x + 4 = 12 memberi 2x = 8, jadi jawapannya B (4).';
                        }
                    });
                });

                if (resetBtn) {
                    resetBtn.addEventListener('click', resetChallenge);
                }
            }

        })();
    </script>
</body>
</html>
