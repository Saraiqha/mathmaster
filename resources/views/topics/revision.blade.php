<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs text-slate-400 mb-0.5">
                <span class="lang-en">Home → Topics → Quick Revision</span>
                <span class="lang-bm hidden">Utama → Topik → Ulang Kaji Pantas</span>
            </p>
            <h2 class="font-extrabold text-xl text-slate-800">
                <span class="lang-en">Quick Revision</span>
                <span class="lang-bm hidden">Ulang Kaji Pantas</span>
            </h2>
        </div>
    </x-slot>

    <div class="p-6 max-w-4xl mx-auto space-y-5">

        {{-- Topic Header Bento Card --}}
        <div class="rounded-3xl bg-white border border-slate-100 shadow-xs p-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-[#dcfce7]/80 border border-emerald-200/70 flex items-center justify-center text-3xl flex-shrink-0">
                    @if($topic->order === 1) 📐
                    @elseif($topic->order === 2) 🔢
                    @elseif($topic->order === 3) 🧠
                    @elseif($topic->order === 4) 🔵
                    @else 🕸️
                    @endif
                </div>
                <div>
                    <h3 class="text-lg font-extrabold text-slate-800 lang-en">{{ $topic->name }}</h3>
                    <h3 class="text-lg font-extrabold text-slate-800 lang-bm hidden">{{ $topic->name_bm }}</h3>
                    <p class="text-sm text-slate-400 mt-0.5 lang-en">{{ $topic->name_bm }}</p>
                    <p class="text-sm text-slate-400 mt-0.5 lang-bm hidden">{{ $topic->name }}</p>
                </div>
            </div>
        </div>

        {{-- Learning Objectives (Soft Lavender Bento) --}}
        <div class="rounded-3xl bg-[#ede9fe]/70 border border-violet-200/70 shadow-2xs p-6">
            <h4 class="text-sm font-extrabold text-violet-900 mb-3 flex items-center gap-2">
                <span class="w-7 h-7 rounded-xl bg-white/85 flex items-center justify-center text-xs">🎯</span>
                <span class="lang-en">Learning Objectives</span>
                <span class="lang-bm hidden">Objektif Pembelajaran</span>
            </h4>
            <p class="text-sm text-slate-700 leading-relaxed lang-en">{{ $revision->objectives ?? '' }}</p>
            <p class="text-sm text-slate-700 leading-relaxed lang-bm hidden">{{ $revision->objectives_bm ?? '' }}</p>
        </div>

        {{-- Key Formulas (Soft Mint Bento) --}}
        <div class="rounded-3xl bg-[#dcfce7]/70 border border-emerald-200/70 shadow-2xs p-6">
            <h4 class="text-sm font-extrabold text-emerald-950 mb-4 flex items-center gap-2">
                <span class="w-7 h-7 rounded-xl bg-white/85 flex items-center justify-center text-xs">📐</span>
                <span class="lang-en">Key Formulas</span>
                <span class="lang-bm hidden">Rumus Utama</span>
            </h4>

            <div class="space-y-2.5 lang-en">
                @foreach(explode('|', $revision->key_formulas ?? '') as $formula)
                    @if(trim($formula) !== '')
                        <div class="flex gap-2.5 items-start p-3.5 rounded-2xl bg-white/85 border border-emerald-200/50">
                            <span class="text-emerald-600 flex-shrink-0 mt-0.5 font-extrabold">▸</span>
                            <p class="text-sm text-slate-700 font-medium">{{ trim($formula) }}</p>
                        </div>
                    @endif
                @endforeach
            </div>

            <div class="space-y-2.5 lang-bm hidden">
                @foreach(explode('|', $revision->key_formulas_bm ?? '') as $formula)
                    @if(trim($formula) !== '')
                        <div class="flex gap-2.5 items-start p-3.5 rounded-2xl bg-white/85 border border-emerald-200/50">
                            <span class="text-emerald-600 flex-shrink-0 mt-0.5 font-extrabold">▸</span>
                            <p class="text-sm text-slate-700 font-medium">{{ trim($formula) }}</p>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- Solving Tips (Soft Sky Bento) --}}
        <div class="rounded-3xl bg-[#e0f2fe]/70 border border-sky-200/70 shadow-2xs p-6">
            <h4 class="text-sm font-extrabold text-sky-950 mb-4 flex items-center gap-2">
                <span class="w-7 h-7 rounded-xl bg-white/85 flex items-center justify-center text-xs">💡</span>
                <span class="lang-en">Solving Tips</span>
                <span class="lang-bm hidden">Tips Penyelesaian</span>
            </h4>

            <div class="space-y-2.5 lang-en">
                @foreach(preg_split('/(?=Step \d+:)/', $revision->solving_tips ?? '', -1, PREG_SPLIT_NO_EMPTY) as $step)
                    <div class="flex gap-3 p-3.5 rounded-2xl bg-white/85 border border-sky-200/50">
                        @if(preg_match('/^(Step \d+:)(.*)/', trim($step), $m))
                            <span class="text-sky-700 font-extrabold text-xs flex-shrink-0 w-16 pt-0.5">{{ trim($m[1]) }}</span>
                            <span class="text-sm text-slate-700">{{ trim($m[2]) }}</span>
                        @else
                            <span class="text-sky-600 flex-shrink-0 font-bold">▸</span>
                            <span class="text-sm text-slate-700">{{ trim($step) }}</span>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="space-y-2.5 lang-bm hidden">
                @foreach(preg_split('/(?=Langkah \d+:)/', $revision->solving_tips_bm ?? '', -1, PREG_SPLIT_NO_EMPTY) as $step)
                    <div class="flex gap-3 p-3.5 rounded-2xl bg-white/85 border border-sky-200/50">
                        @if(preg_match('/^(Langkah \d+:)(.*)/', trim($step), $m))
                            <span class="text-sky-700 font-extrabold text-xs flex-shrink-0 w-20 pt-0.5">{{ trim($m[1]) }}</span>
                            <span class="text-sm text-slate-700">{{ trim($m[2]) }}</span>
                        @else
                            <span class="text-sky-600 flex-shrink-0 font-bold">▸</span>
                            <span class="text-sm text-slate-700">{{ trim($step) }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Worked Example (Soft Amber Bento) --}}
        <div class="rounded-3xl bg-[#fef3c7]/75 border border-amber-200/75 shadow-2xs p-6">
            <h4 class="text-sm font-extrabold text-amber-950 mb-4 flex items-center gap-2">
                <span class="w-7 h-7 rounded-xl bg-white/85 flex items-center justify-center text-xs">✏️</span>
                <span class="lang-en">Worked Example</span>
                <span class="lang-bm hidden">Contoh Penyelesaian</span>
            </h4>

            <div class="rounded-2xl bg-white/85 border border-amber-200/60 p-5">
                <div class="space-y-3 lang-en">
                    @foreach(preg_split('/(?=Step \d+:)/i', $revision->worked_example ?? '', -1, PREG_SPLIT_NO_EMPTY) as $step)
                        @php preg_match('/^(Step \d+:)\s*(.*)/is', trim($step), $m); @endphp
                        @if(!empty($m))
                            <div class="pb-3 border-b border-amber-100 last:border-0 last:pb-0">
                                <span class="text-xs font-extrabold text-amber-700 mr-2">
                                    {{ trim($m[1]) }}
                                </span>
                                <span class="text-sm text-slate-700">
                                    {{ trim($m[2]) }}
                                </span>
                            </div>
                        @else
                            <div class="pb-3 border-b border-amber-100 last:border-0 last:pb-0">
                                <span class="text-sm text-slate-700 font-semibold">
                                    {{ trim($step) }}
                                </span>
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="space-y-3 lang-bm hidden">
                    @foreach(preg_split('/(?=Langkah \d+:)/i', $revision->worked_example_bm ?? '', -1, PREG_SPLIT_NO_EMPTY) as $step)
                        @php preg_match('/^(Langkah \d+:)\s*(.*)/is', trim($step), $m); @endphp
                        @if(!empty($m))
                            <div class="pb-3 border-b border-amber-100 last:border-0 last:pb-0">
                                <span class="text-xs font-extrabold text-amber-700 mr-2">
                                    {{ trim($m[1]) }}
                                </span>
                                <span class="text-sm text-slate-700">
                                    {{ trim($m[2]) }}
                                </span>
                            </div>
                        @else
                            <div class="pb-3 border-b border-amber-100 last:border-0 last:pb-0">
                                <span class="text-sm text-slate-700 font-semibold">
                                    {{ trim($step) }}
                                </span>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-wrap gap-3 pt-1">
            <a href="{{ route('topics.index') }}"
                class="px-5 py-2.5 text-sm font-bold bg-white text-slate-700 border border-slate-200/80 rounded-2xl hover:bg-slate-50 transition shadow-2xs">
                <span class="lang-en">← Back to Topics</span>
                <span class="lang-bm hidden">← Kembali ke Topik</span>
            </a>

            <a href="{{ route('topics.notes', $topic->id) }}"
                class="px-5 py-2.5 text-sm font-bold bg-[#e0f2fe] text-sky-900 border border-sky-200/70 rounded-2xl hover:bg-sky-200/70 transition">
                <span class="lang-en">📖 Learning Notes</span>
                <span class="lang-bm hidden">📖 Nota Pembelajaran</span>
            </a>

            <a href="{{ route('practice.difficulty', $topic->id) }}"
                class="px-5 py-2.5 text-sm font-extrabold bg-amber-300/90 text-slate-900 rounded-2xl hover:bg-amber-300 transition">
                <span class="lang-en">Start Practice →</span>
                <span class="lang-bm hidden">Mula Latihan →</span>
            </a>
        </div>

    </div>
</x-app-layout>
