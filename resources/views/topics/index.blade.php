<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-extrabold text-xl text-slate-800">
                <span class="lang-en">Topics</span>
                <span class="lang-bm hidden">Topik</span>
            </h2>
            <p class="text-xs text-slate-400 mt-0.5">
                <span class="lang-en">Select a Form 4 Mathematics topic to start practicing</span>
                <span class="lang-bm hidden">Pilih topik Matematik Tingkatan 4 untuk mula berlatih</span>
            </p>
        </div>
    </x-slot>

    @php
        $pastelCards = [
            'bg-[#fef3c7]/75 border-amber-200/70',   // 1: Soft Amber
            'bg-[#fce7f3]/75 border-pink-200/70',    // 2: Soft Pink
            'bg-[#e0f2fe]/75 border-sky-200/70',     // 3: Soft Sky
            'bg-[#dcfce7]/75 border-emerald-200/70', // 4: Soft Mint
            'bg-[#ede9fe]/75 border-violet-200/70',  // 5: Soft Lavender (berbeza dari Topik 1)
            'bg-[#ffedd5]/75 border-orange-200/70',  // 6: Soft Peach
            'bg-[#ccfbf1]/75 border-teal-200/70',    // 7: Soft Teal
            'bg-[#fae8ff]/75 border-fuchsia-200/70', // 8: Soft Lilac
        ];
    @endphp

    <div class="p-6 pt-3 space-y-6">

        {{-- Top Summary Banner --}}
        <div class="rounded-3xl bg-white p-5 border border-slate-100 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-wider text-teal-600">
                    <span class="lang-en">Practice Modules</span>
                    <span class="lang-bm hidden">Modul Latihan</span>
                </p>
                <p class="text-sm font-bold text-slate-800 mt-1">
                    <span class="lang-en">{{ $topics->count() }} topics available in your study portal</span>
                    <span class="lang-bm hidden">{{ $topics->count() }} topik tersedia dalam portal ulang kaji anda</span>
                </p>
            </div>

            <a href="{{ route('challenge.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-amber-300/90 hover:bg-amber-300 text-slate-900 text-xs font-extrabold transition shrink-0">
                <span>⚡</span>
                <span>
                    <span class="lang-en">Custom Challenge</span>
                    <span class="lang-bm hidden">Cabaran Tersuai</span>
                </span>
            </a>
        </div>

        {{-- Topics Bento Grid --}}
        @if($topics->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach($topics as $index => $topic)
                    @php
                        $cardStyle = $pastelCards[$index % count($pastelCards)];
                        $avgScore = $topic->avg_score ?? ($topic->average_score ?? null);
                    @endphp

                    <div class="rounded-3xl {{ $cardStyle }} border p-5 flex flex-col justify-between shadow-2xs transition hover:-translate-y-0.5">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="text-[11px] font-extrabold px-2.5 py-1 rounded-full bg-white/85 text-slate-600">
                                    <span class="lang-en">Topic {{ $index + 1 }}</span>
                                    <span class="lang-bm hidden">Topik {{ $index + 1 }}</span>
                                </span>

                                @if(!is_null($avgScore))
                                    <span class="text-xs font-extrabold px-2.5 py-1 rounded-full bg-white/90 text-slate-800">
                                        {{ round($avgScore) }}%
                                    </span>
                                @endif
                            </div>

                            <h3 class="text-base font-extrabold text-slate-800 leading-snug">
                                <span class="lang-en">{{ $topic->name }}</span>
                                <span class="lang-bm hidden">{{ $topic->name_bm ?? $topic->name }}</span>
                            </h3>

                            @if(!empty($topic->description) || !empty($topic->description_bm))
                                <p class="text-xs text-slate-600 mt-2 line-clamp-2">
                                    <span class="lang-en">{{ $topic->description ?? $topic->description_bm }}</span>
                                    <span class="lang-bm hidden">{{ $topic->description_bm ?? $topic->description }}</span>
                                </p>
                            @endif
                        </div>

                        <div class="pt-5 mt-4 border-t border-black/5 flex items-center gap-2.5">
                        @if(Route::has('topics.notes'))
                            <a href="{{ route('topics.notes', $topic->id) }}"
                            class="px-3.5 py-2.5 rounded-2xl bg-white hover:bg-white/90 text-slate-800 text-xs font-bold shadow-2xs transition shrink-0">
                                <span class="lang-en">Notes</span>
                                <span class="lang-bm hidden">Nota</span>
                            </a>
                        @elseif(Route::has('notes.show'))
                            <a href="{{ route('notes.show', $topic->id) }}"
                            class="px-3.5 py-2.5 rounded-2xl bg-white hover:bg-white/90 text-slate-800 text-xs font-bold shadow-2xs transition shrink-0">
                                <span class="lang-en">Notes</span>
                                <span class="lang-bm hidden">Nota</span>
                            </a>
                        @endif

                        <a href="{{ route('practice.difficulty', $topic->id) }}"
                        class="flex-1 text-center px-4 py-2.5 rounded-2xl bg-slate-800/80 hover:bg-slate-800 text-white text-xs font-bold transition">
                            <span class="lang-en">Start Practice →</span>
                            <span class="lang-bm hidden">Mula Latihan →</span>
                        </a>
                    </div>

                    </div>
                @endforeach
            </div>
        @else
            <div class="rounded-3xl bg-white p-10 border border-slate-100 text-center text-xs text-slate-400">
                <span class="lang-en">No topics found yet.</span>
                <span class="lang-bm hidden">Tiada topik ditemui buat masa ini.</span>
            </div>
        @endif

    </div>
</x-app-layout>
