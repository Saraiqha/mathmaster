<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Account — MathMaster</title>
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
<body class="relative min-h-screen bg-gradient-to-br from-amber-50/85 via-[#fffdf7] to-teal-50/65 text-slate-800 antialiased overflow-x-hidden flex items-center justify-center px-4 py-8">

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

    <div class="relative z-10 w-full max-w-md">
        <div class="bg-white/95 rounded-3xl p-6 sm:p-8 border border-amber-200/90 shadow-sm">
            {{-- Top Row Inside Card: EN / BM Toggle --}}
            <div class="flex justify-end mb-2">
                <div class="inline-flex items-center rounded-full bg-[#fffdf7] p-1 border border-amber-200/90 shadow-2xs shrink-0" role="group" aria-label="Language Toggle">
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

            <div class="flex flex-col items-center text-center mb-6">
                <a href="{{ url('/') }}" class="inline-flex items-center justify-center mb-4">
                    <img src="{{ asset('images/logo-Mathmaster.jpeg') }}" alt="MathMaster — Learn • Practice • Excel"
                        class="h-24 sm:h-28 w-auto max-w-[260px] rounded-2xl border border-amber-200/90 shadow-sm object-contain bg-[#faf4e6]">
                </a>
                <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900">
                    <span class="lang-en">Create Account</span>
                    <span class="lang-bm hidden">Daftar Akaun</span>
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    <span class="lang-en">Start your Form 4 Maths journey today</span>
                    <span class="lang-bm hidden">Mulakan perjalanan Matematik Tingkatan 4 anda hari ini</span>
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-700 mb-1.5">
                        <span class="lang-en">Full Name</span>
                        <span class="lang-bm hidden">Nama Penuh</span>
                    </label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                        class="w-full px-4 py-2.5 rounded-2xl text-sm bg-[#fffdf7] text-slate-800 border border-slate-200/90 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
                    @error('name')
                        <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">
                        <span class="lang-en">Email Address</span>
                        <span class="lang-bm hidden">Alamat E-mel</span>
                    </label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                        class="w-full px-4 py-2.5 rounded-2xl text-sm bg-[#fffdf7] text-slate-800 border border-slate-200/90 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
                    @error('email')
                        <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">
                        <span class="lang-en">Password</span>
                        <span class="lang-bm hidden">Kata Laluan</span>
                    </label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                        class="w-full px-4 py-2.5 rounded-2xl text-sm bg-[#fffdf7] text-slate-800 border border-slate-200/90 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
                    @error('password')
                        <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1.5">
                        <span class="lang-en">Confirm Password</span>
                        <span class="lang-bm hidden">Sahkan Kata Laluan</span>
                    </label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                        class="w-full px-4 py-2.5 rounded-2xl text-sm bg-[#fffdf7] text-slate-800 border border-slate-200/90 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
                    @error('password_confirmation')
                        <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full py-3 px-4 rounded-2xl text-sm font-bold bg-teal-600 hover:bg-teal-700 text-white shadow-sm transition cursor-pointer">
                    <span class="lang-en">Create Account</span>
                    <span class="lang-bm hidden">Daftar Akaun</span>
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-amber-100 flex items-center justify-between gap-2 text-xs">
                <a href="{{ url('/') }}" class="font-semibold text-slate-500 hover:text-slate-800 transition">
                    ← <span class="lang-en">Welcome Page</span><span class="lang-bm hidden">Halaman Utama</span>
                </a>
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="font-bold text-teal-700 hover:text-teal-800 hover:underline transition">
                        <span class="lang-en">Already registered?</span><span class="lang-bm hidden">Sudah berdaftar?</span> →
                    </a>
                @endif
            </div>
        </div>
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
        })();
    </script>
</body>
</html>
