<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs text-slate-400 mb-0.5">
                <span class="lang-en">Home → Mistake Review</span>
                <span class="lang-bm hidden">Utama → Semakan Soalan Salah</span>
            </p>
            <h2 class="font-bold text-lg text-slate-800">
                <span class="lang-en">Mistake Review</span>
                <span class="lang-bm hidden">Semakan Soalan Salah</span>
            </h2>
        </div>
    </x-slot>

    <div class="p-6 max-w-5xl mx-auto min-w-0">

        {{-- Header Card --}}
        <div class="rounded-3xl bg-gradient-to-r from-rose-50/95 via-[#fef3c7]/80 to-[#e0f2fe]/85 border border-rose-200/70 shadow-sm p-6 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 min-w-0 transition hover:-translate-y-0.5">
            <div class="min-w-0">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/90 border border-slate-200/80 text-[11px] font-bold text-slate-600 mb-2 shadow-2xs">
                    <span>🔍</span>
                    <span class="lang-en">Error Log & Review</span>
                    <span class="lang-bm hidden">Log & Semakan Kesilapan</span>
                </div>
                <h3 class="text-xl font-extrabold text-slate-800">
                    <span class="lang-en">Questions You Missed Earlier</span>
                    <span class="lang-bm hidden">Soalan Yang Pernah Salah Dijawab</span>
                </h3>
                <p class="text-slate-600 text-xs sm:text-sm mt-1">
                    <span class="lang-en">Review previously missed questions from levels you have unlocked or completed so you can spot them in future random sessions.</span>
                    <span class="lang-bm hidden">Semak semula soalan yang pernah salah daripada tahap yang telah terbuka atau dilalui supaya mudah dicam dalam sesi latihan rawak seterusnya.</span>
                </p>
            </div>

            <div class="px-4 py-3 rounded-2xl bg-white/95 border border-rose-200/80 text-center flex-shrink-0 shadow-2xs">
                <p class="text-[11px] font-bold text-slate-400 uppercase">
                    <span class="lang-en">Shown</span>
                    <span class="lang-bm hidden">Dipapar</span>
                </p>
                <p class="text-xl font-extrabold text-rose-600">{{ $mistakes->total() }}</p>
            </div>
        </div>

        {{-- Filter Form --}}
        <form method="GET" action="{{ route('mistakes.index') }}" class="bento-pop rounded-3xl p-4 mb-6 transition hover:-translate-y-0.5">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <select name="topic_id" class="border border-slate-200 rounded-2xl px-3.5 py-2.5 text-sm text-slate-700 bg-slate-50/80 focus:border-teal-300 focus:ring-teal-200">
                    <option value="">All Topics / Semua Topik</option>
                    @foreach($topics as $t)
                        @php
                            $topicLabel = $t->name_bm && $t->name_bm !== $t->name
                                ? "{$t->name} · {$t->name_bm}"
                                : $t->name;
                        @endphp
                        <option value="{{ $t->id }}" @selected((string) $selectedTopicId === (string) $t->id)>
                            {{ $topicLabel }}
                        </option>
                    @endforeach
                </select>

                <select name="difficulty" class="border border-slate-200 rounded-2xl px-3.5 py-2.5 text-sm text-slate-700 bg-slate-50/80 focus:border-teal-300 focus:ring-teal-200">
                    <option value="">All Levels / Semua Tahap</option>
                    <option value="easy" @selected($selectedDifficulty === 'easy')>Easy / Mudah</option>
                    <option value="medium" @selected($selectedDifficulty === 'medium')>Medium / Sederhana</option>
                    <option value="hard" @selected($selectedDifficulty === 'hard')>Hard / Sukar</option>
                </select>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-teal-500 text-white text-sm font-extrabold rounded-2xl hover:bg-teal-600 transition py-2.5 cursor-pointer shadow-2xs">
                        <span class="lang-en">Filter</span>
                        <span class="lang-bm hidden">Tapis</span>
                    </button>
                    <a href="{{ route('mistakes.index') }}" class="px-4 py-2.5 text-sm font-semibold text-slate-600 bg-slate-50 border border-slate-200 rounded-2xl hover:bg-slate-100 transition flex items-center">
                        <span class="lang-en">Reset</span>
                        <span class="lang-bm hidden">Set Semula</span>
                    </a>
                </div>
            </div>
        </form>

        @if($mistakes->isEmpty())
            <div class="bento-pop rounded-3xl p-10 text-center transition hover:-translate-y-0.5">
                <div class="w-14 h-14 rounded-2xl bg-[#dcfce7]/80 border border-emerald-200/70 flex items-center justify-center text-3xl mx-auto mb-3">🎉</div>
                <p class="text-sm font-extrabold text-slate-800 mb-1">
                    <span class="lang-en">No missed questions found for this filter.</span>
                    <span class="lang-bm hidden">Tiada rekod soalan salah ditemui untuk tapisan ini.</span>
                </p>
                <p class="text-xs text-slate-400">
                    <span class="lang-en">Keep practising topics and levels to build your review list.</span>
                    <span class="lang-bm hidden">Teruskan latihan mengikut topik dan tahap untuk melihat semakan di sini.</span>
                </p>
            </div>
        @else
            <div class="space-y-4 min-w-0 max-h-[42rem] overflow-y-auto pr-1">
                @foreach($mistakes as $item)
                    @php
                        $q = $item->question;
                        $session = $item->practiceSession;
                        $diff = $session->difficulty ?? ($q->difficulty ?? 'easy');
                        $optionMap = [
                            'A' => [$q->option_a, $q->option_a_bm],
                            'B' => [$q->option_b, $q->option_b_bm],
                            'C' => [$q->option_c, $q->option_c_bm],
                            'D' => [$q->option_d, $q->option_d_bm],
                        ];
                        $formatAns = function ($ans, $lang) use ($q, $optionMap) {
                            if ($ans === null || $ans === '') {
                                return $lang === 'bm' ? '(tiada jawapan)' : '(no answer)';
                            }
                            if ($q->type === 'numerical' || $q->type === 'true_false') {
                                return $ans;
                            }
                            $parts = [];
                            foreach (explode(',', (string) $ans) as $key) {
                                $k = trim($key);
                                if (isset($optionMap[$k])) {
                                    $txt = $lang === 'bm' ? $optionMap[$k][1] : $optionMap[$k][0];
                                    $parts[] = $k . '. ' . $txt;
                                } else {
                                    $parts[] = $k;
                                }
                            }
                            return implode(' | ', $parts);
                        };
                        $correctRaw = $q->type === 'multiple_response' ? $q->correct_answers : $q->correct_answer;
                    @endphp

                    <div class="bento-pop rounded-3xl p-6 min-w-0 transition hover:-translate-y-0.5">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-extrabold px-3 py-1 rounded-full bg-slate-100 text-slate-700">
                                    <span class="lang-en">{{ $session->topic->name ?? ($q->topic->name ?? '-') }}</span>
                                    <span class="lang-bm hidden">{{ $session->topic->name_bm ?? ($q->topic->name_bm ?? '-') }}</span>
                                </span>
                                <span class="text-xs font-extrabold px-3 py-1 rounded-full capitalize
                                    {{ $diff === 'easy' ? 'bg-[#dcfce7] text-emerald-800' : ($diff === 'medium' ? 'bg-[#fef3c7] text-amber-800' : 'bg-rose-100 text-rose-700') }}">
                                    {{ $diff }}
                                </span>
                            </div>
                            <span class="text-xs font-bold px-3 py-1 rounded-full bg-rose-50 text-rose-600 border border-rose-100">
                                <span class="lang-en">Missed {{ $item->wrong_count }}x · Last {{ $item->created_at->diffForHumans() }}</span>
                                <span class="lang-bm hidden">Salah {{ $item->wrong_count }}x · {{ $item->created_at->diffForHumans() }}</span>
                            </span>
                        </div>

                        <p class="text-sm font-bold text-slate-800 mb-4 lang-en leading-relaxed break-words">{{ $q->question_text }}</p>
                        <p class="text-sm font-bold text-slate-800 mb-4 lang-bm hidden leading-relaxed break-words">{{ $q->question_text_bm }}</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                            <div class="p-3.5 rounded-2xl bg-rose-50/90 border border-rose-100 min-w-0">
                                <p class="text-xs font-bold text-rose-500 mb-1">
                                    <span class="lang-en">Your previous answer</span>
                                    <span class="lang-bm hidden">Jawapan anda sebelum ini</span>
                                </p>
                                <p class="text-xs font-extrabold text-rose-700 lang-en break-words">{{ $formatAns($item->student_answer, 'en') }}</p>
                                <p class="text-xs font-extrabold text-rose-700 lang-bm hidden break-words">{{ $formatAns($item->student_answer, 'bm') }}</p>
                            </div>

                            <div class="p-3.5 rounded-2xl bg-[#dcfce7]/70 border border-emerald-200/70 min-w-0">
                                <p class="text-xs font-bold text-emerald-700 mb-1">
                                    <span class="lang-en">Correct answer</span>
                                    <span class="lang-bm hidden">Jawapan betul</span>
                                </p>
                                <p class="text-xs font-extrabold text-emerald-900 lang-en break-words">{{ $formatAns($correctRaw, 'en') }}</p>
                                <p class="text-xs font-extrabold text-emerald-900 lang-bm hidden break-words">{{ $formatAns($correctRaw, 'bm') }}</p>
                            </div>
                        </div>

                        @if(!empty($q->solution_steps) || !empty($q->solution_steps_bm))
                            <div class="p-4 rounded-2xl bg-[#e0f2fe]/55 border border-sky-100 min-w-0">
                                <p class="text-xs font-extrabold text-sky-950 mb-1">
                                    <span class="lang-en">📖 Solution Guide</span>
                                    <span class="lang-bm hidden">📖 Panduan Penyelesaian</span>
                                </p>
                                <p class="text-xs text-slate-700 lang-en leading-relaxed break-words">{{ $q->solution_steps }}</p>
                                <p class="text-xs text-slate-700 lang-bm hidden leading-relaxed break-words">{{ $q->solution_steps_bm }}</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            @if($mistakes->hasPages())
                <div class="mt-6">
                    {{ $mistakes->links() }}
                </div>
            @endif
        @endif

    </div>
</x-app-layout>
