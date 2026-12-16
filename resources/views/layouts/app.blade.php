<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MathMaster') }}</title>

    @vite(['resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background:
                radial-gradient(circle at 12% 14%, rgba(253, 230, 138, 0.55) 0%, transparent 42%),
                radial-gradient(circle at 88% 18%, rgba(186, 230, 253, 0.55) 0%, transparent 45%),
                radial-gradient(circle at 22% 88%, rgba(251, 207, 232, 0.52) 0%, transparent 45%),
                radial-gradient(circle at 84% 85%, rgba(187, 247, 208, 0.48) 0%, transparent 44%),
                linear-gradient(135deg, #fffbeb 0%, #f0fdfa 52%, #fdf2f8 100%);
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.7rem 1rem;
            border-radius: 0.9rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: #64748b;
            transition: all 0.18s ease;
        }
        .sidebar-link:hover {
            background-color: rgba(255, 255, 255, 0.85);
            color: #0f172a;
        }
        .sidebar-link.active {
            background-color: #fef3c7;
            color: #0f172a;
            box-shadow: 0 2px 8px rgba(251, 191, 36, 0.22);
        }
        .bento-pop {
            background-color: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 10px 26px -12px rgba(15, 23, 42, 0.12), 0 2px 6px -1px rgba(15, 23, 42, 0.04);
        }
    </style>
</head>
<body class="min-h-screen text-slate-800 antialiased">
    <div class="min-h-screen p-3 md:p-6">
        <div class="max-w-[1440px] mx-auto bg-white/80 backdrop-blur-md rounded-[2rem] shadow-xl border border-white/90 flex flex-col lg:flex-row min-h-[86vh]">

            {{-- Left Sidebar (Sticky on large screens) --}}
            <aside class="w-full lg:w-64 bg-[#fffdf7]/95 border-b lg:border-b-0 lg:border-r border-amber-100/90 rounded-t-[1.5rem] sm:rounded-t-[2rem] lg:rounded-tr-none lg:rounded-l-[2rem] p-4 sm:p-5 flex flex-col justify-between shrink-0 lg:sticky lg:top-6 lg:self-start lg:max-h-[calc(100vh-3rem)] lg:overflow-y-auto min-w-0">
            <div class="min-w-0">
                {{-- Brand --}}
                <div class="flex items-center gap-3 px-1 sm:px-2 mb-4 lg:mb-8">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-2xl bg-gradient-to-br from-amber-300 via-teal-300 to-rose-300 flex items-center justify-center text-base sm:text-lg font-extrabold text-slate-900 shadow-sm shrink-0">
                        ∑
                    </div>
                    <div class="min-w-0">
                        <p class="font-extrabold text-sm sm:text-base tracking-tight text-slate-800 truncate">MathMaster</p>
                        <p class="text-[11px] text-slate-400 font-medium truncate">
                            <span class="lang-en">Form 4 Portal</span>
                            <span class="lang-bm hidden">Portal Tingkatan 4</span>
                        </p>
                    </div>
                </div>

                {{-- Navigation Links (Horizontal scroll on mobile, vertical list on desktop) --}}
                <nav class="flex lg:flex-col gap-1.5 lg:space-y-1.5 overflow-x-auto pb-1 lg:pb-0 -mx-1 px-1 lg:mx-0 lg:px-0">
                    <a href="{{ route('dashboard') }}"
                    class="sidebar-link shrink-0 lg:shrink whitespace-nowrap lg:whitespace-normal {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span>🏠</span>
                        <span>
                            <span class="lang-en">Dashboard</span>
                            <span class="lang-bm hidden">Papan Pemuka</span>
                        </span>
                    </a>

                    <a href="{{ route('topics.index') }}"
                    class="sidebar-link shrink-0 lg:shrink whitespace-nowrap lg:whitespace-normal {{ request()->routeIs('topics.*') || request()->routeIs('practice.*') ? 'active' : '' }}">
                        <span>📚</span>
                        <span>
                            <span class="lang-en">Topics</span>
                            <span class="lang-bm hidden">Topik</span>
                        </span>
                    </a>

                    <a href="{{ route('challenge.create') }}"
                    class="sidebar-link shrink-0 lg:shrink whitespace-nowrap lg:whitespace-normal {{ request()->routeIs('challenge.*') ? 'active' : '' }}">
                        <span>⚡</span>
                        <span>
                            <span class="lang-en">Custom Challenge</span>
                            <span class="lang-bm hidden">Cabaran Tersuai</span>
                        </span>
                    </a>

                    <a href="{{ route('progress.index') }}"
                    class="sidebar-link shrink-0 lg:shrink whitespace-nowrap lg:whitespace-normal {{ request()->routeIs('progress.*') ? 'active' : '' }}">
                        <span>📈</span>
                        <span>
                            <span class="lang-en">My Progress</span>
                            <span class="lang-bm hidden">Kemajuan Saya</span>
                        </span>
                    </a>

                    <a href="{{ route('mistakes.index') }}"
                    class="sidebar-link shrink-0 lg:shrink whitespace-nowrap lg:whitespace-normal {{ request()->routeIs('mistakes.*') ? 'active' : '' }}">
                        <span>📝</span>
                        <span>
                            <span class="lang-en">Mistake Review</span>
                            <span class="lang-bm hidden">Semakan Salah</span>
                        </span>
                    </a>

                    @if(Route::has('achievements.index'))
                    <a href="{{ route('achievements.index') }}"
                    class="sidebar-link shrink-0 lg:shrink whitespace-nowrap lg:whitespace-normal {{ request()->routeIs('achievements.*') ? 'active' : '' }}">
                        <span>🏆</span>
                        <span>
                            <span class="lang-en">Achievements</span>
                            <span class="lang-bm hidden">Pencapaian</span>
                        </span>
                    </a>
                    @endif
                </nav>
            </div>

            {{-- Bottom Profile + Sign Out --}}
            <div class="pt-3 lg:pt-4 mt-3 lg:mt-6 border-t border-amber-100 flex items-center justify-between gap-2 lg:block lg:space-y-1.5">
                @if(Route::has('profile.edit'))
                    <a href="{{ route('profile.edit') }}"
                    class="flex-1 lg:w-full flex items-center gap-2.5 sm:gap-3 px-2.5 sm:px-3 py-2 sm:py-2.5 rounded-2xl transition group min-w-0 {{ request()->routeIs('profile.*') ? 'bg-amber-100/80 text-slate-900' : 'hover:bg-white/85 text-slate-700' }}">
                        <x-user-avatar :user="Auth::user()" sizeClass="w-8 h-8 text-xs shrink-0" />
                        <div class="min-w-0 flex-1 leading-tight">
                            <p class="text-xs font-bold text-slate-800 group-hover:text-teal-700 truncate transition">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="text-[11px] text-slate-400 truncate">
                                {{ Auth::user()->email }}
                            </p>
                        </div>
                    </a>
                @endif

                <form id="logout-form" method="POST" action="{{ route('logout') }}" class="shrink-0 lg:w-full">
                    @csrf
                    <button type="button" id="btn-open-logout-modal"
                        class="flex items-center justify-center lg:justify-start gap-2 lg:gap-3 px-3 sm:px-4 py-2 sm:py-2.5 rounded-2xl text-xs font-bold text-slate-500 hover:text-rose-600 hover:bg-rose-50/70 transition cursor-pointer whitespace-nowrap">
                        <span>↪</span>
                        <span>
                            <span class="lang-en">Sign Out</span>
                            <span class="lang-bm hidden">Log Keluar</span>
                        </span>
                    </button>
                </form>
            </div>
        </aside>


            {{-- Main Content + Top Right Language Switcher --}}
            <div class="flex-1 flex flex-col min-w-0 overflow-x-hidden">
                <div class="px-6 pt-5 pb-2 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        @isset($header)
                            {{ $header }}
                        @endisset
                    </div>

                    <div class="inline-flex rounded-xl bg-slate-100/90 p-0.5 text-xs font-bold shrink-0 shadow-2xs">
                        <button type="button" onclick="setLang('en')" id="btn-lang-en"
                            class="px-3 py-1 rounded-lg bg-white text-slate-800 shadow-xs transition">EN</button>
                        <button type="button" onclick="setLang('bm')" id="btn-lang-bm"
                            class="px-3 py-1 rounded-lg text-slate-500 transition">BM</button>
                    </div>
                </div>

                <main class="flex-1 min-w-0">
                    {{ $slot }}
                </main>
            </div>

        </div>
    </div>

    <script>
        function setLang(lang) {
            localStorage.setItem('mathmaster_lang', lang);
            document.querySelectorAll('.lang-en').forEach(el => {
                el.classList.toggle('hidden', lang !== 'en');
            });
            document.querySelectorAll('.lang-bm').forEach(el => {
                el.classList.toggle('hidden', lang !== 'bm');
            });
            const enBtn = document.getElementById('btn-lang-en');
            const bmBtn = document.getElementById('btn-lang-bm');
            if (enBtn && bmBtn) {
                enBtn.className = lang === 'en'
                    ? 'px-3 py-1 rounded-lg bg-white text-slate-800 shadow-xs transition'
                    : 'px-3 py-1 rounded-lg text-slate-500 transition';
                bmBtn.className = lang === 'bm'
                    ? 'px-3 py-1 rounded-lg bg-white text-slate-800 shadow-xs transition'
                    : 'px-3 py-1 rounded-lg text-slate-500 transition';
            }

            if (typeof renderCalendarDetail === 'function' && typeof selectedCalDate !== 'undefined' && selectedCalDate) {
                renderCalendarDetail(selectedCalDate);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            setLang(localStorage.getItem('mathmaster_lang') || 'en');
        });
    </script>
{{-- Logout Confirmation Modal --}}
<div id="logout-confirm-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/35 backdrop-blur-xs">
    <div class="bento-pop w-full max-w-sm rounded-3xl p-6 text-center">
        <div class="w-12 h-12 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-600 flex items-center justify-center text-xl mx-auto mb-3">
            ↪
        </div>
        <h3 class="text-base font-extrabold text-slate-800">
            <span class="lang-en">Are you sure want to log out?</span>
            <span class="lang-bm hidden">Adakah anda pasti mahu log keluar?</span>
        </h3>
        <p class="text-xs text-slate-500 mt-1.5">
            <span class="lang-en">You will need to sign in again to access your learning progress.</span>
            <span class="lang-bm hidden">Anda perlu log masuk semula untuk mengakses kemajuan latihan anda.</span>
        </p>

        <div class="flex items-center justify-center gap-2.5 mt-5">
            <button type="button" id="btn-cancel-logout"
                class="flex-1 px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200/80 text-slate-700 transition cursor-pointer">
                <span class="lang-en">Cancel</span>
                <span class="lang-bm hidden">Batal</span>
            </button>
            <button type="button" id="btn-confirm-logout"
                class="flex-1 px-4 py-2.5 rounded-xl text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white shadow-xs transition cursor-pointer">
                <span class="lang-en">Log Out</span>
                <span class="lang-bm hidden">Log Keluar</span>
            </button>
        </div>
    </div>
</div>

<script>
    (function () {
        var modal = document.getElementById('logout-confirm-modal');
        var openBtn = document.getElementById('btn-open-logout-modal');
        var cancelBtn = document.getElementById('btn-cancel-logout');
        var confirmBtn = document.getElementById('btn-confirm-logout');
        var logoutForm = document.getElementById('logout-form');

        function openLogoutModal() {
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeLogoutModal() {
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        if (openBtn) {
            openBtn.addEventListener('click', openLogoutModal);
        }
        if (cancelBtn) {
            cancelBtn.addEventListener('click', closeLogoutModal);
        }
        if (confirmBtn && logoutForm) {
            confirmBtn.addEventListener('click', function () {
                logoutForm.submit();
            });
        }
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeLogoutModal();
            });
        }
    })();
</script>

</body>
</html>
