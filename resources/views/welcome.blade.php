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
<body class="relative min-h-screen lg:h-screen lg:overflow-hidden bg-gradient-to-br from-amber-50/85 via-[#fffdf7] to-teal-50/65 text-slate-800 antialiased overflow-x-hidden flex flex-col">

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

    <div class="relative z-10 w-full max-w-6xl mx-auto px-4 sm:px-6 py-3.5 sm:py-4 flex-1 flex flex-col justify-between gap-3.5">

        {{-- Top Bar --}}
        <header class="flex items-center justify-between gap-3 shrink-0">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 shrink-0 min-w-0 group">
                <img src="{{ asset('images/logo-Mathmaster.jpeg') }}" alt="MathMaster — Learn • Practice • Excel"
                    class="h-11 sm:h-12 w-auto rounded-2xl border border-amber-200/90 shadow-sm object-contain bg-[#faf4e6] transition group-hover:scale-[1.02]">

                <div class="flex flex-wrap items-center gap-2 leading-tight">
                {{-- Kotak 1: Maths Made Simple --}}
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gradient-to-r from-amber-100 to-orange-100/80 border border-amber-300/85 shadow-2xs">
                    <span class="h-2 w-2 rounded-full bg-teal-600"></span>
                    <span class="text-[11px] font-extrabold tracking-wide text-amber-950">
                        <span class="lang-en">Maths Made Simple</span>
                        <span class="lang-bm hidden">Matematik Lebih Mudah</span>
                    </span>
                </div>

                {{-- Kotak 2: Track Progress & Review Mistakes --}}
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gradient-to-r from-teal-50 to-sky-50/90 border border-teal-200/90 shadow-2xs">
                    <span class="text-[11px] font-bold text-teal-800">✦</span>
                    <span class="text-[11px] font-bold text-slate-700">
                        <span class="lang-en">Track progress &amp; review mistakes</span>
                        <span class="lang-bm hidden">Pantau progres &amp; semak kesilapan</span>
                    </span>
                </div>
            </div>

            </a>
            
            <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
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

        {{-- Main Bento Grid (Fits Single Screen on Desktop) --}}
        <main class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 items-stretch flex-1 min-h-0">

            {{-- Left Column: Hero + Quick Challenge --}}
            <div class="lg:col-span-7 flex flex-col justify-between gap-3.5">
                {{-- Hero Card --}}
                <div class="bg-gradient-to-br from-amber-50/90 via-white to-teal-50/50 rounded-3xl p-5 sm:p-6 border border-amber-200/90 shadow-sm">
                    <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100/90 text-amber-900 border border-amber-200/80 mb-2.5">
                        <span class="lang-en">Form 4 Mathematics</span>
                        <span class="lang-bm hidden">Matematik Tingkatan 4</span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 leading-snug mb-2">
                        <span class="lang-en">Make Maths Fun. Learn at Your Own Pace!</span>
                        <span class="lang-bm hidden">Jadikan Matematik Menyeronokkan. Belajar Ikut Rentak Anda!</span>
                    </h1>

                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                        <span class="lang-en">Practice, improve your skills and celebrate every achievement.</span>
                        <span class="lang-bm hidden">Berlatih, tingkatkan kemahiran dan raikan setiap pencapaian.</span>
                    </p>

                    @if (Route::has('login'))
                        <a href="{{ Auth::check() ? url('/dashboard') : route('login') }}"
                            class="inline-flex items-center justify-center gap-2 py-2.5 px-5 rounded-2xl text-xs sm:text-sm font-bold bg-teal-600 hover:bg-teal-700 text-white shadow-sm transition">
                            <span>
                                <span class="lang-en">{{ Auth::check() ? 'Go to Dashboard' : 'Start Learning' }}</span>
                                <span class="lang-bm hidden">{{ Auth::check() ? 'Ke Papan Pemuka' : 'Mula Belajar' }}</span>
                            </span>
                            <span>→</span>
                        </a>
                    @endif
                </div>

                {{-- Ready for a Maths Challenge? --}}
                <div class="bg-gradient-to-b from-purple-50/65 via-white to-white rounded-3xl p-4 sm:p-5 border border-purple-200/80 shadow-sm flex-1 flex flex-col justify-center">
                    <div class="flex items-baseline justify-between gap-2 mb-2">
                        <h2 class="text-sm sm:text-base font-extrabold text-indigo-950">
                            <span class="lang-en">Ready for a Maths Challenge?</span>
                            <span class="lang-bm hidden">Sedia untuk Cabaran Matematik?</span>
                        </h2>
                        <span class="text-[11px] text-slate-500 hidden sm:inline">
                            <span class="lang-en">Quick question</span>
                            <span class="lang-bm hidden">Soalan pantas</span>
                        </span>
                    </div>

                    <p class="text-xs sm:text-sm font-bold text-slate-800 mb-2.5">
                        <span class="lang-en">What is the value of x if 2x + 4 = 12?</span>
                        <span class="lang-bm hidden">Apakah nilai x jika 2x + 4 = 12?</span>
                    </p>

                    <div id="quick-challenge-options" class="grid grid-cols-2 gap-2">
                        <button type="button" data-correct="false"
                            class="challenge-opt text-left px-3.5 py-2 rounded-xl text-xs font-bold bg-[#fffdf7] hover:bg-amber-50 text-slate-700 border border-slate-200/90 transition cursor-pointer">
                            A. 2
                        </button>
                        <button type="button" data-correct="true"
                            class="challenge-opt text-left px-3.5 py-2 rounded-xl text-xs font-bold bg-[#fffdf7] hover:bg-amber-50 text-slate-700 border border-slate-200/90 transition cursor-pointer">
                            B. 4
                        </button>
                        <button type="button" data-correct="false"
                            class="challenge-opt text-left px-3.5 py-2 rounded-xl text-xs font-bold bg-[#fffdf7] hover:bg-amber-50 text-slate-700 border border-slate-200/90 transition cursor-pointer">
                            C. 6
                        </button>
                        <button type="button" data-correct="false"
                            class="challenge-opt text-left px-3.5 py-2 rounded-xl text-xs font-bold bg-[#fffdf7] hover:bg-amber-50 text-slate-700 border border-slate-200/90 transition cursor-pointer">
                            D. 8
                        </button>
                    </div>

                    <p id="challenge-feedback" class="hidden mt-2 text-xs font-bold"></p>
                </div>
            </div>

            {{-- Right Column: Mascot Card + What Can You Do + Topics --}}
            <div class="lg:col-span-5 flex flex-col justify-between gap-3.5">
                {{-- Mascot Showcase (Clean Image Only) --}}
                <div class="md:col-span-5 flex items-center justify-center">
                    <img src="{{ asset('images/mathy.png') }}" alt="MathMaster Mascot"
                        class="math-float-a w-52 sm:w-60 md:w-64 max-h-64 object-contain drop-shadow-sm select-none">
                </div>

                {{-- What Can You Do? --}}
                <div class="bg-white/95 rounded-2xl p-3.5 border border-amber-200/80 shadow-sm">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2">
                        <span class="lang-en">What Can You Do?</span>
                        <span class="lang-bm hidden">Apa Yang Boleh Anda Lakukan?</span>
                    </p>
                    <div class="grid grid-cols-3 gap-2 text-center">
                        <div class="rounded-xl py-2.5 px-2 bg-sky-50/80 border border-sky-200/80">
                            <span class="block text-base">📖</span>
                            <span class="block text-xs font-extrabold text-sky-900 mt-0.5">
                                <span class="lang-en">Learn</span>
                                <span class="lang-bm hidden">Belajar</span>
                            </span>
                        </div>
                        <div class="rounded-xl py-2.5 px-2 bg-teal-50/80 border border-teal-200/80">
                            <span class="block text-base">✏️</span>
                            <span class="block text-xs font-extrabold text-teal-800 mt-0.5">
                                <span class="lang-en">Practice</span>
                                <span class="lang-bm hidden">Latihan</span>
                            </span>
                        </div>
                        <div class="rounded-xl py-2.5 px-2 bg-amber-50/85 border border-amber-200/80">
                            <span class="block text-base">🏆</span>
                            <span class="block text-xs font-extrabold text-amber-900 mt-0.5">
                                <span class="lang-en">Achieve</span>
                                <span class="lang-bm hidden">Pencapaian</span>
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Explore Form 4 Mathematics --}}
                <div class="bg-white/95 rounded-2xl p-3.5 border border-amber-200/80 shadow-sm">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2">
                        <span class="lang-en">Explore Form 4 Mathematics</span>
                        <span class="lang-bm hidden">Terokai Matematik Tingkatan 4</span>
                    </p>
                    <div class="grid grid-cols-3 gap-2 text-center">
                        <div class="rounded-xl py-2.5 px-2 bg-rose-50/75 border border-rose-200/80">
                            <span class="block text-xs font-black text-rose-500">{f}</span>
                            <span class="block text-xs font-extrabold text-slate-800 mt-0.5">
                                <span class="lang-en">Functions</span>
                                <span class="lang-bm hidden">Fungsi</span>
                            </span>
                        </div>
                        <div class="rounded-xl py-2.5 px-2 bg-sky-50/80 border border-sky-200/80">
                            <span class="block text-sm">📈</span>
                            <span class="block text-xs font-extrabold text-slate-800 mt-0.5">
                                <span class="lang-en">Graphs</span>
                                <span class="lang-bm hidden">Graf</span>
                            </span>
                        </div>
                        <div class="rounded-xl py-2.5 px-2 bg-emerald-50/80 border border-emerald-200/80">
                            <span class="block text-sm">🔺</span>
                            <span class="block text-xs font-extrabold text-slate-800 mt-0.5">
                                <span class="lang-en">Sets</span>
                                <span class="lang-bm hidden">Set</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </main>

        {{-- Compact Bottom Bar --}}
        <footer class="rounded-2xl px-4 py-2.5 text-center bg-gradient-to-r from-amber-50/90 via-[#fff9eb] to-teal-50/75 border border-amber-200/90 shadow-sm shrink-0 flex flex-col sm:flex-row items-center justify-between gap-1">
            <span class="text-xs sm:text-sm font-extrabold text-amber-950">
                <span class="lang-en">Your Maths Journey Starts Here!</span>
                <span class="lang-bm hidden">Perjalanan Matematik Anda Bermula Di Sini!</span>
            </span>
            <span class="text-[11px] font-bold text-slate-600">
                <span class="lang-en">Learn • Practice • Excel</span>
                <span class="lang-bm hidden">Belajar • Latihan • Cemerlang</span>
            </span>
        </footer>

    </div>

    <script>
        document.querySelectorAll('.challenge-opt').forEach((btn) => {
            btn.addEventListener('click', () => {
                const isCorrect = btn.dataset.correct === 'true';
                const feedback = document.getElementById('challenge-feedback');

                document.querySelectorAll('.challenge-opt').forEach((item) => {
                    item.classList.remove('bg-teal-50', 'border-teal-400', 'text-teal-900', 'bg-rose-50', 'border-rose-300', 'text-rose-800');
                    item.classList.add('bg-[#fffdf7]', 'border-slate-200/90', 'text-slate-700');
                });

                btn.classList.remove('bg-[#fffdf7]', 'border-slate-200/90', 'text-slate-700');
                if (isCorrect) {
                    btn.classList.add('bg-teal-50', 'border-teal-400', 'text-teal-900');
                    feedback.textContent = '✅ Correct! 2(4) + 4 = 12, so x = 4.';
                    feedback.className = 'mt-2 text-xs font-bold text-teal-700';
                } else {
                    btn.classList.add('bg-rose-50', 'border-rose-300', 'text-rose-800');
                    feedback.textContent = '💡 Not quite! Subtract 4 first (2x = 8), then divide by 2.';
                    feedback.className = 'mt-2 text-xs font-bold text-rose-600';
                }
            });
        });
    </script>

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
    })();
</script>

</body>
</html>
