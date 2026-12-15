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

    <div class="p-6 max-w-5xl mx-auto">

        <div class="mb-6">
            <h3 class="text-xl font-bold text-slate-800">
                <span class="lang-en">Questions You Missed Earlier</span>
                <span class="lang-bm hidden">Soalan Yang Pernah Salah Dijawab</span>
            </h3>
            <p class="text-slate-400 text-sm mt-1">
                <span class="lang-en">Review previously missed questions from levels you have unlocked or completed so you can spot them in future random sessions.</span>
                <span class="lang-bm hidden">Semak semula soalan yang pernah salah daripada tahap yang telah terbuka atau dilalui supaya mudah dicam dalam sesi latihan rawak seterusnya.</span>
            </p>
        </div>

        {{-- Filter Form --}}
        <form method="GET" action="{{ route('mistakes.index') }}" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <select name="topic_id" class="border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-700 bg-slate-50">
                    <option value="">
                        <span class="lang-en">All topics</span>
                    </option>
                    @foreach($topics as $t)
                        <option value="{{ $t->id }}" @selected((string) $selectedTopicId === (string) $t->id)>
                            {{ $t->name }}
                        </option>
                    @endforeach
                </select>

                <select name="difficulty" class="border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-700 bg-slate-50">
                    <option value="">All levels</option>
                    <option value="easy" @selected($selectedDifficulty === 'easy')>Easy / Mudah</option>
                    <option value="medium" @selected($selectedDifficulty === 'medium')>Medium / Sederhana</option>
                    <option value="hard" @selected($selectedDifficulty === 'hard')>Hard / Sukar</option>
                </select>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-teal-500 text-white text-sm font-semibold rounded-xl hover:bg-teal-600 transition py-2">
                        <span class="lang-en">Filter</span>
                        <span class="lang-bm hidden">Tapis</span>
                    </button>
                    <a href="{{ route('mistakes.index') }}" class="px-4 py-2 text-sm text-slate-500 border border-slate-200 rounded-xl hover:bg-slate-50 transition flex items-center">
                        <span class="lang-en">Reset</span>
                        <span class="lang-bm hidden">Set Semula</span>
                    </a>
                </div>
            </div>
        </form>

        @if($mistakes->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8 text-center">
                <div class="text-4xl mb-2">🎉</div>
                <p class="text-sm font-bold text-slate-700 mb-1">
                    <span class="lang-en">No missed questions found for this filter.</span>
                    <span class="lang-bm hidden">Tiada rekod soalan salah ditemui untuk tapisan ini.</span>
                </p>
                <p class="text-xs text-slate-400">
                    <span class="lang-en">Keep practising topics and levels to build your review list.</span>
                    <span class="lang-bm hidden">Teruskan latihan mengikut topik dan tahap untuk melihat semakan di sini.</span>
                </p>
            </div>
        @else
            <div class="space-y-4">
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

                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-700">
                                    <span class="lang-en">{{ $session->topic->name ?? ($q->topic->name ?? '-') }}</span>
                                    <span class="lang-bm hidden">{{ $session->topic->name_bm ?? ($q->topic->name_bm ?? '-') }}</span>
                                </span>
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full capitalize
                                    {{ $diff === 'easy' ? 'bg-teal-50 text-teal-600' : ($diff === 'medium' ? 'bg-amber-50 text-amber-600' : 'bg-rose-50 text-rose-600') }}">
                                    {{ $diff }}
                                </span>
                            </div>
                            <span class="text-xs font-semibold text-rose-600">
                                <span class="lang-en">Missed {{ $item->wrong_count }}x · Last {{ $item->created_at->diffForHumans() }}</span>
                                <span class="lang-bm hidden">Salah {{ $item->wrong_count }}x · {{ $item->created_at->diffForHumans() }}</span>
                            </span>
                        </div>

                        <p class="text-sm font-semibold text-slate-800 mb-4 lang-en leading-relaxed">{{ $q->question_text }}</p>
                        <p class="text-sm font-semibold text-slate-800 mb-4 lang-bm hidden leading-relaxed">{{ $q->question_text_bm }}</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                            <div class="p-3 rounded-xl bg-rose-50 border border-rose-100">
                                <p class="text-xs font-semibold text-rose-500 mb-1">
                                    <span class="lang-en">Your previous answer</span>
                                    <span class="lang-bm hidden">Jawapan anda sebelum ini</span>
                                </p>
                                <p class="text-xs font-bold text-rose-700 lang-en">{{ $formatAns($item->student_answer, 'en') }}</p>
                                <p class="text-xs font-bold text-rose-700 lang-bm hidden">{{ $formatAns($item->student_answer, 'bm') }}</p>
                            </div>

                            <div class="p-3 rounded-xl bg-teal-50 border border-teal-100">
                                <p class="text-xs font-semibold text-teal-600 mb-1">
                                    <span class="lang-en">Correct answer</span>
                                    <span class="lang-bm hidden">Jawapan betul</span>
                                </p>
                                <p class="text-xs font-bold text-teal-700 lang-en">{{ $formatAns($correctRaw, 'en') }}</p>
                                <p class="text-xs font-bold text-teal-700 lang-bm hidden">{{ $formatAns($correctRaw, 'bm') }}</p>
                            </div>
                        </div>

                        @if(!empty($q->solution_steps) || !empty($q->solution_steps_bm))
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                                <p class="text-xs font-bold text-slate-700 mb-1">
                                    <span class="lang-en">📖 Solution Guide</span>
                                    <span class="lang-bm hidden">📖 Panduan Penyelesaian</span>
                                </p>
                                <p class="text-xs text-slate-600 lang-en leading-relaxed">{{ $q->solution_steps }}</p>
                                <p class="text-xs text-slate-600 lang-bm hidden leading-relaxed">{{ $q->solution_steps_bm }}</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</x-app-layout>
