<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs text-slate-400 mb-0.5">
                <span class="lang-en">Home → Topics → {{ $topic->name }} → Select Difficulty</span>
                <span class="lang-bm hidden">Utama → Topik → {{ $topic->name_bm }} → Pilih Kesukaran</span>
            </p>
            <h2 class="font-bold text-lg text-slate-800">
                <span class="lang-en">Select Difficulty</span>
                <span class="lang-bm hidden">Pilih Tahap Kesukaran</span>
            </h2>
        </div>
    </x-slot>

    @php
        $rev = $revision ?? ($topic->quickRevision ?? null);
    @endphp

    <div class="p-6 max-w-3xl mx-auto">

        {{-- Topic Info + Butang 💡 Quick Revision Di Sebelah Tajuk --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 mb-6 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4 min-w-0">
                <div class="w-14 h-14 bg-teal-50 rounded-2xl flex items-center justify-center text-3xl flex-shrink-0">
                    @if($topic->order === 1) 📐
                    @elseif($topic->order === 2) 🔢
                    @elseif($topic->order === 3) 🧠
                    @elseif($topic->order === 4) 🔵
                    @else 🕸️
                    @endif
                </div>
                <div class="min-w-0">
                    <h3 class="text-base font-bold text-slate-800 truncate lang-en">{{ $topic->name }}</h3>
                    <h3 class="text-base font-bold text-slate-800 truncate lang-bm hidden">{{ $topic->name_bm }}</h3>
                    <p class="text-xs text-slate-400 mt-0.5 truncate lang-en">{{ $topic->name_bm }}</p>
                    <p class="text-xs text-slate-400 mt-0.5 truncate lang-bm hidden">{{ $topic->name }}</p>
                </div>
            </div>

            <button type="button"
                    onclick="openQuickRevisionDrawer()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-[#fef3c7] hover:bg-[#fde68a] text-amber-950 text-xs font-extrabold border border-amber-300/70 transition cursor-pointer flex-shrink-0">
                <span>💡</span>
                <span class="lang-en">Quick Revision</span>
                <span class="lang-bm hidden">Ulang Kaji Pantas</span>
            </button>
        </div>

        <h4 class="text-sm font-semibold text-slate-600 mb-4">
            <span class="lang-en">Choose a difficulty level to practise:</span>
            <span class="lang-bm hidden">Pilih tahap kesukaran untuk berlatih:</span>
        </h4>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

            {{-- Easy --}}
            <a href="{{ route('practice.count', [$topic->id, 'easy']) }}"
                class="bg-white border border-slate-100 rounded-2xl p-6 text-center hover:shadow-md hover:border-teal-200 transition shadow-sm">
                <div class="w-14 h-14 bg-teal-50 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-3">🟢</div>
                <div class="text-base font-bold text-slate-700 mb-1">
                    <span class="lang-en">Easy</span>
                    <span class="lang-bm hidden">Mudah</span>
                </div>
                <div class="text-xs text-slate-400 mb-3">
                    <span class="lang-en">Recall and recognition</span>
                    <span class="lang-bm hidden">Ingatan dan pengenalan</span>
                </div>
                <span class="text-xs bg-teal-50 text-teal-600 font-semibold px-3 py-1 rounded-full">
                    <span class="lang-en">✅ Unlocked</span>
                    <span class="lang-bm hidden">✅ Dibuka</span>
                </span>
            </a>

            {{-- Medium --}}
            @if(in_array('medium', $unlockedLevels))
            <a href="{{ route('practice.count', [$topic->id, 'medium']) }}"
                class="bg-white border border-slate-100 rounded-2xl p-6 text-center hover:shadow-md hover:border-amber-200 transition shadow-sm">
                <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-3">🟡</div>
                <div class="text-base font-bold text-slate-700 mb-1">
                    <span class="lang-en">Medium</span>
                    <span class="lang-bm hidden">Sederhana</span>
                </div>
                <div class="text-xs text-slate-400 mb-3">
                    <span class="lang-en">Application and analysis</span>
                    <span class="lang-bm hidden">Aplikasi dan analisis</span>
                </div>
                <span class="text-xs bg-teal-50 text-teal-600 font-semibold px-3 py-1 rounded-full">
                    <span class="lang-en">✅ Unlocked</span>
                    <span class="lang-bm hidden">✅ Dibuka</span>
                </span>
            </a>
            @else
            <div class="bg-slate-50 border border-slate-100 rounded-2xl p-6 text-center opacity-60 cursor-not-allowed shadow-sm">
                <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-3">🔒</div>
                <div class="text-base font-bold text-slate-400 mb-1">
                    <span class="lang-en">Medium</span>
                    <span class="lang-bm hidden">Sederhana</span>
                </div>
                <div class="text-xs text-slate-400 mb-3">
                    <span class="lang-en">Application and analysis</span>
                    <span class="lang-bm hidden">Aplikasi dan analisis</span>
                </div>
                <span class="text-xs bg-slate-100 text-slate-400 font-semibold px-3 py-1 rounded-full">
                    <span class="lang-en">Earn 50 pts in Easy</span>
                    <span class="lang-bm hidden">Kumpul 50 mata dalam Mudah</span>
                </span>
            </div>
            @endif

            {{-- Hard --}}
            @if(in_array('hard', $unlockedLevels))
            <a href="{{ route('practice.count', [$topic->id, 'hard']) }}"
                class="bg-white border border-slate-100 rounded-2xl p-6 text-center hover:shadow-md hover:border-rose-200 transition shadow-sm">
                <div class="w-14 h-14 bg-rose-50 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-3">🔴</div>
                <div class="text-base font-bold text-slate-700 mb-1">
                    <span class="lang-en">Hard</span>
                    <span class="lang-bm hidden">Sukar</span>
                </div>
                <div class="text-xs text-slate-400 mb-3">
                    <span class="lang-en">Evaluation and creation</span>
                    <span class="lang-bm hidden">Penilaian dan penciptaan</span>
                </div>
                <span class="text-xs bg-teal-50 text-teal-600 font-semibold px-3 py-1 rounded-full">
                    <span class="lang-en">✅ Unlocked</span>
                    <span class="lang-bm hidden">✅ Dibuka</span>
                </span>
            </a>
            @else
            <div class="bg-slate-50 border border-slate-100 rounded-2xl p-6 text-center opacity-60 cursor-not-allowed shadow-sm">
                <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-3">🔒</div>
                <div class="text-base font-bold text-slate-400 mb-1">
                    <span class="lang-en">Hard</span>
                    <span class="lang-bm hidden">Sukar</span>
                </div>
                <div class="text-xs text-slate-400 mb-3">
                    <span class="lang-en">Evaluation and creation</span>
                    <span class="lang-bm hidden">Penilaian dan penciptaan</span>
                </div>
                <span class="text-xs bg-slate-100 text-slate-400 font-semibold px-3 py-1 rounded-full">
                    <span class="lang-en">Earn 50 pts in Medium</span>
                    <span class="lang-bm hidden">Kumpul 50 mata dalam Sederhana</span>
                </span>
            </div>
            @endif

        </div>

    </div>

    {{-- POPUP DRAWER QUICK REVISION --}}
    <div id="quickRevisionDrawer" class="fixed inset-0 z-50 hidden">
        <div id="quickRevisionBackdrop"
             onclick="closeQuickRevisionDrawer()"
             class="fixed inset-0 bg-slate-900/30 opacity-0 transition-opacity duration-200"></div>

        <div class="fixed inset-y-0 right-0 max-w-full flex pl-6">
            <div id="quickRevisionPanel"
                 class="w-screen max-w-xl bg-[#fffdf9] border-l border-amber-200/70 shadow-2xl rounded-l-3xl flex flex-col justify-between translate-x-full transition-transform duration-300 ease-out">

                <div class="p-5 border-b border-amber-100 flex items-center justify-between">
                    <h3 class="text-sm font-extrabold text-slate-800">
                        <span class="lang-en">💡 Quick Revision — {{ $topic->name ?? '' }}</span>
                        <span class="lang-bm hidden">💡 Ulang Kaji Pantas — {{ $topic->name_bm ?? '' }}</span>
                    </h3>
                    <button type="button"
                            onclick="closeQuickRevisionDrawer()"
                            class="px-3 py-1 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-600 cursor-pointer">
                        ✕
                    </button>
                </div>

                <div class="p-5 overflow-y-auto flex-1 space-y-4">
                    <div class="rounded-2xl bg-[#ede9fe]/70 border border-violet-200/70 p-4">
                        <h4 class="text-xs font-extrabold text-violet-950 mb-2">
                            <span class="lang-en">🎯 Learning Objectives</span>
                            <span class="lang-bm hidden">🎯 Objektif Pembelajaran</span>
                        </h4>
                        <p class="text-xs text-slate-700 leading-relaxed lang-en">{{ $rev->objectives ?? '' }}</p>
                        <p class="text-xs text-slate-700 leading-relaxed lang-bm hidden">{{ $rev->objectives_bm ?? '' }}</p>
                    </div>

                    <div class="rounded-2xl bg-[#dcfce7]/70 border border-emerald-200/70 p-4">
                        <h4 class="text-xs font-extrabold text-emerald-950 mb-2">
                            <span class="lang-en">📐 Key Formulas</span>
                            <span class="lang-bm hidden">📐 Rumus Utama</span>
                        </h4>
                        <div class="space-y-2 lang-en">
                            @foreach(explode('|', $rev->key_formulas ?? '') as $formula)
                                @if(trim($formula) !== '')
                                    <div class="p-2.5 rounded-xl bg-white/85 text-xs text-slate-700">▸ {{ trim($formula) }}</div>
                                @endif
                            @endforeach
                        </div>
                        <div class="space-y-2 lang-bm hidden">
                            @foreach(explode('|', $rev->key_formulas_bm ?? '') as $formula)
                                @if(trim($formula) !== '')
                                    <div class="p-2.5 rounded-xl bg-white/85 text-xs text-slate-700">▸ {{ trim($formula) }}</div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-2xl bg-[#e0f2fe]/70 border border-sky-200/70 p-4">
                        <h4 class="text-xs font-extrabold text-sky-950 mb-2">
                            <span class="lang-en">💡 Solving Tips</span>
                            <span class="lang-bm hidden">💡 Tips Penyelesaian</span>
                        </h4>
                        <div class="space-y-2 text-xs text-slate-700 lang-en">
                            @foreach(preg_split('/(?=Step \d+:)/', $rev->solving_tips ?? '', -1, PREG_SPLIT_NO_EMPTY) as $step)
                                <div class="p-2.5 rounded-xl bg-white/85">{{ trim($step) }}</div>
                            @endforeach
                        </div>
                        <div class="space-y-2 text-xs text-slate-700 lang-bm hidden">
                            @foreach(preg_split('/(?=Langkah \d+:)/', $rev->solving_tips_bm ?? '', -1, PREG_SPLIT_NO_EMPTY) as $step)
                                <div class="p-2.5 rounded-xl bg-white/85">{{ trim($step) }}</div>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-2xl bg-[#fef3c7]/75 border border-amber-200/75 p-4">
                        <h4 class="text-xs font-extrabold text-amber-950 mb-2">
                            <span class="lang-en">✏️ Worked Example</span>
                            <span class="lang-bm hidden">✏️ Contoh Penyelesaian</span>
                        </h4>
                        <div class="space-y-2 text-xs text-slate-700 lang-en">
                            @foreach(preg_split('/(?=Step \d+:)/i', $rev->worked_example ?? '', -1, PREG_SPLIT_NO_EMPTY) as $step)
                                <div class="p-2.5 rounded-xl bg-white/85">{{ trim($step) }}</div>
                            @endforeach
                        </div>
                        <div class="space-y-2 text-xs text-slate-700 lang-bm hidden">
                            @foreach(preg_split('/(?=Langkah \d+:)/i', $rev->worked_example_bm ?? '', -1, PREG_SPLIT_NO_EMPTY) as $step)
                                <div class="p-2.5 rounded-xl bg-white/85">{{ trim($step) }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="p-4 border-t border-slate-100 bg-white rounded-bl-3xl flex justify-end">
                    <button type="button"
                            onclick="closeQuickRevisionDrawer()"
                            class="px-4 py-2 rounded-2xl bg-slate-900 text-white text-xs font-extrabold cursor-pointer">
                        <span class="lang-en">Close</span>
                        <span class="lang-bm hidden">Tutup</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openQuickRevisionDrawer() {
            const drawer = document.getElementById('quickRevisionDrawer');
            const backdrop = document.getElementById('quickRevisionBackdrop');
            const panel = document.getElementById('quickRevisionPanel');
            drawer.classList.remove('hidden');
            requestAnimationFrame(() => {
                backdrop.classList.remove('opacity-0');
                backdrop.classList.add('opacity-100');
                panel.classList.remove('translate-x-full');
                panel.classList.add('translate-x-0');
            });
        }

        function closeQuickRevisionDrawer() {
            const drawer = document.getElementById('quickRevisionDrawer');
            const backdrop = document.getElementById('quickRevisionBackdrop');
            const panel = document.getElementById('quickRevisionPanel');
            backdrop.classList.remove('opacity-100');
            backdrop.classList.add('opacity-0');
            panel.classList.remove('translate-x-0');
            panel.classList.add('translate-x-full');
            setTimeout(() => drawer.classList.add('hidden'), 280);
        }
    </script>
</x-app-layout>
