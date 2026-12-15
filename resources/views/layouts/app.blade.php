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
            <aside class="w-full lg:w-64 bg-[#fffdf7]/95 border-b lg:border-b-0 lg:border-r border-amber-100/90 rounded-t-[2rem] lg:rounded-tr-none lg:rounded-l-[2rem] p-5 flex flex-col justify-between shrink-0 lg:sticky lg:top-6 lg:self-start lg:max-h-[calc(100vh-3rem)] lg:overflow-y-auto">
                <div>
                    {{-- Brand --}}
                    <div class="flex items-center gap-3 px-2 mb-8">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-amber-300 via-teal-300 to-rose-300 flex items-center justify-center text-lg font-extrabold text-slate-900 shadow-sm">
                            ∑
                        </div>
                        <div>
                            <p class="font-extrabold text-base tracking-tight text-slate-800">MathMaster</p>
                            <p class="text-[11px] text-slate-400 font-medium">
                                <span class="lang-en">Form 4 Portal</span>
                                <span class="lang-bm hidden">Portal Tingkatan 4</span>
                            </p>
                        </div>
                    </div>

                    {{-- Navigation Links --}}
                    <nav class="space-y-1.5">
                        <a href="{{ route('dashboard') }}"
                           class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <span>🏠</span>
                            <span>
                                <span class="lang-en">Dashboard</span>
                                <span class="lang-bm hidden">Papan Pemuka</span>
                            </span>
                        </a>

                        <a href="{{ route('topics.index') }}"
                           class="sidebar-link {{ request()->routeIs('topics.*') || request()->routeIs('practice.*') ? 'active' : '' }}">
                            <span>📚</span>
                            <span>
                                <span class="lang-en">Topics</span>
                                <span class="lang-bm hidden">Topik</span>
                            </span>
                        </a>

                        <a href="{{ route('challenge.create') }}"
                           class="sidebar-link {{ request()->routeIs('challenge.*') ? 'active' : '' }}">
                            <span>⚡</span>
                            <span>
                                <span class="lang-en">Custom Challenge</span>
                                <span class="lang-bm hidden">Cabaran Tersuai</span>
                            </span>
                        </a>

                        <a href="{{ route('progress.index') }}"
                           class="sidebar-link {{ request()->routeIs('progress.*') ? 'active' : '' }}">
                            <span>📈</span>
                            <span>
                                <span class="lang-en">My Progress</span>
                                <span class="lang-bm hidden">Kemajuan Saya</span>
                            </span>
                        </a>

                        <a href="{{ route('mistakes.index') }}"
                           class="sidebar-link {{ request()->routeIs('mistakes.*') ? 'active' : '' }}">
                            <span>📝</span>
                            <span>
                                <span class="lang-en">Mistake Review</span>
                                <span class="lang-bm hidden">Semakan Salah</span>
                            </span>
                        </a>

                        @if(Route::has('achievements.index'))
                        <a href="{{ route('achievements.index') }}"
                           class="sidebar-link {{ request()->routeIs('achievements.*') ? 'active' : '' }}">
                            <span>🏆</span>
                            <span>
                                <span class="lang-en">Achievements</span>
                                <span class="lang-bm hidden">Pencapaian</span>
                            </span>
                        </a>
                        @endif
                    </nav>
                </div>

                {{-- Bottom Logout --}}
                <div class="pt-5 mt-6 border-t border-amber-100">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-2.5 rounded-2xl text-xs font-bold text-slate-500 hover:text-rose-600 hover:bg-rose-50/70 transition cursor-pointer">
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
</body>
</html>
