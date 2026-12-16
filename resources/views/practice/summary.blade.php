<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs text-slate-400 mb-0.5">
                <span class="lang-en">Home → Topics → {{ $session->topic->name }} → Practice → Summary</span>
                <span class="lang-bm hidden">Utama → Topik → {{ $session->topic->name_bm }} → Latihan → Ringkasan</span>
            </p>
            <h2 class="font-bold text-lg text-slate-800">
                <span class="lang-en">Practice Summary</span>
                <span class="lang-bm hidden">Ringkasan Latihan</span>
            </h2>
        </div>
    </x-slot>

    <div class="p-6 max-w-3xl mx-auto">

        {{-- Score Card --}}
        <div class="bento-pop rounded-3xl p-6 sm:p-8 mb-5 text-center bg-gradient-to-b from-rose-50/45 via-white to-amber-50/25 border border-rose-200/80 shadow-sm transition hover:-translate-y-0.5">

            {{-- Score Circle --}}
            <div class="w-28 h-28 rounded-full mx-auto mb-4 flex items-center justify-center border-4
                @if($score >= 80) border-teal-400 bg-teal-50
                @elseif($score >= 60) border-amber-400 bg-amber-50
                @else border-rose-400 bg-rose-50
                @endif">
                <div>
                    <p class="text-3xl font-bold
                        @if($score >= 80) text-teal-600
                        @elseif($score >= 60) text-amber-600
                        @else text-rose-600
                        @endif">{{ $score }}%</p>
                </div>
            </div>

            <p class="text-sm text-slate-400 mb-3">
                <span class="lang-en">{{ $session->correct_answers }} correct out of {{ $session->total_questions }} questions</span>
                <span class="lang-bm hidden">{{ $session->correct_answers }} betul daripada {{ $session->total_questions }} soalan</span>
            </p>

            <p class="text-base font-bold
                @if($score >= 80) text-teal-600
                @elseif($score >= 60) text-amber-600
                @else text-rose-600
                @endif">
                @if($score >= 80)
                    <span class="lang-en">🏆 Excellent work! You have mastered this level.</span>
                    <span class="lang-bm hidden">🏆 Kerja yang cemerlang! Anda telah menguasai tahap ini.</span>
                @elseif($score >= 60)
                    <span class="lang-en">👍 Good job! Keep practising to improve further.</span>
                    <span class="lang-bm hidden">👍 Bagus! Teruskan berlatih untuk meningkatkan lagi.</span>
                @else
                    <span class="lang-en">💪 Keep going! Review the Notes and try again.</span>
                    <span class="lang-bm hidden">💪 Teruskan! Semak Ulang Nota dan cuba lagi.</span>
                @endif
            </p>
        </div>

        {{-- Level Unlock Notification --}}
        @if(isset($unlocked) && $unlocked)
        <div class="bg-amber-50 border border-amber-100 rounded-2xl p-5 mb-5 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center text-2xl flex-shrink-0">🎉</div>
                <div>
                    <p class="text-sm font-bold text-amber-700">
                        <span class="lang-en">You unlocked <span class="capitalize">{{ $unlocked }}</span> level for {{ $session->topic->name }}!</span>
                        <span class="lang-bm hidden">Anda membuka kunci tahap
                            @if($unlocked === 'medium') Sederhana
                            @else Sukar
                            @endif
                            untuk {{ $session->topic->name_bm }}!
                        </span>
                    </p>
                    <p class="text-xs text-amber-500 mt-0.5">
                        <span class="lang-en">Keep practising to unlock the next level.</span>
                        <span class="lang-bm hidden">Teruskan berlatih untuk membuka kunci tahap seterusnya.</span>
                    </p>
                </div>
            </div>
        </div>
        @endif

        {{-- Stats Row --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 mb-5">
            <div class="bento-pop rounded-2xl p-4 text-center bg-gradient-to-b from-sky-50/70 to-white border border-sky-200/90 shadow-sm transition hover:-translate-y-0.5">
                <p class="text-xs text-slate-400 mb-1">
                    <span class="lang-en">Topic</span>
                    <span class="lang-bm hidden">Topik</span>
                </p>
                <p class="text-xs font-bold text-slate-700 lang-en leading-tight">{{ $session->topic->name }}</p>
                <p class="text-xs font-bold text-slate-700 lang-bm hidden leading-tight">{{ $session->topic->name_bm }}</p>
            </div>
            <div class="bento-pop rounded-2xl p-4 text-center bg-gradient-to-b from-teal-50/70 to-white border border-teal-200/90 shadow-sm transition hover:-translate-y-0.5">
                <p class="text-xs text-slate-400 mb-1">
                    <span class="lang-en">Difficulty</span>
                    <span class="lang-bm hidden">Kesukaran</span>
                </p>
                <p class="text-xs font-bold
                    @if($session->difficulty === 'easy') text-teal-600
                    @elseif($session->difficulty === 'medium') text-amber-600
                    @else text-rose-600
                    @endif">
                    <span class="lang-en">{{ ucfirst($session->difficulty) }}</span>
                    <span class="lang-bm hidden">
                        @if($session->difficulty === 'easy') Mudah
                        @elseif($session->difficulty === 'medium') Sederhana
                        @else Sukar
                        @endif
                    </span>
                </p>
            </div>
            <div class="bento-pop rounded-2xl p-4 text-center bg-gradient-to-b from-violet-50/70 to-white border border-violet-200/90 shadow-sm transition hover:-translate-y-0.5">
                <p class="text-xs text-slate-400 mb-1">
                    <span class="lang-en">Points Earned</span>
                    <span class="lang-bm hidden">Mata Diperoleh</span>
                </p>
                <p class="text-sm font-bold text-teal-600">⭐ {{ $points }}</p>
            </div>
        </div>

        @if(!empty($newBadges))
        <div class="bento-pop rounded-2xl p-5 mb-5 bg-gradient-to-b from-violet-50/70 to-white border border-violet-200/90 shadow-sm transition hover:-translate-y-0.5">
            <p class="text-sm font-bold text-violet-700 mb-3">
                <span class="lang-en">🏅 New badge earned!</span>
                <span class="lang-bm hidden">🏅 Lencana baru diperoleh!</span>
            </p>
            <div class="flex flex-wrap gap-3">
                @foreach($newBadges as $key)
                <div class="flex items-center gap-2 bg-white rounded-xl border border-violet-100 px-3 py-2">
                    <span class="text-2xl">{{ $badgeList[$key][0] }}</span>
                    <span class="text-xs font-semibold text-slate-700">
                        <span class="lang-en">{{ $badgeList[$key][1] }}</span>
                        <span class="lang-bm hidden">{{ $badgeList[$key][2] }}</span>
                    </span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @php
            $resolvedTopic = $topic ?? ($session->topic ?? null);
            $topicId = data_get($resolvedTopic, 'id');
            $topicNameEn = data_get($resolvedTopic, 'name') ?? (data_get($resolvedTopic, 'title') ?? 'this topic');
            $topicNameBm = data_get($resolvedTopic, 'name_bm') ?? $topicNameEn;
            $currentScore = (float) ($score ?? (data_get($session ?? null, 'score') ?? 0));
        @endphp

        {{-- Recommendation --}}
        @if($currentScore < 60 && $resolvedTopic)
            <div class="rounded-3xl p-5 sm:p-6 mb-5 bg-white border border-sky-200/90 shadow-sm ring-1 ring-slate-900/[0.03] transition hover:-translate-y-0.5">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-sky-100/90 border border-sky-200 flex items-center justify-center text-lg shrink-0">
                        📖
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-extrabold text-slate-800 mb-1">
                            <span class="lang-en">Recommendation</span>
                            <span class="lang-bm hidden">Cadangan</span>
                        </p>
                        <p class="text-xs text-slate-600 leading-relaxed mb-2.5">
                            <span class="lang-en">Your score is below 60%. We recommend reviewing the Notes for <strong class="text-slate-800">{{ $topicNameEn }}</strong> before trying again.</span>
                            <span class="lang-bm hidden">Skor anda di bawah 60%. Kami mengesyorkan anda menyemak ulang Nota untuk <strong class="text-slate-800">{{ $topicNameBm }}</strong> sebelum cuba lagi.</span>
                        </p>
                        @if($topicId && \Illuminate\Support\Facades\Route::has('topics.notes'))
                            <a href="{{ route('topics.notes', $topicId) }}"
                                class="inline-flex items-center gap-1 text-xs font-bold text-teal-700 hover:text-teal-800 hover:underline transition">
                                <span class="lang-en">Go to Notes →</span>
                                <span class="lang-bm hidden">Pergi ke Nota →</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- Action Buttons --}}
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            @if($topicId && \Illuminate\Support\Facades\Route::has('practice.difficulty'))
                <a href="{{ route('practice.difficulty', $topicId) }}"
                    class="flex-1 text-center py-3 px-4 rounded-2xl text-xs sm:text-sm font-bold bg-teal-600 hover:bg-teal-700 text-white border border-teal-700/20 shadow-sm transition">
                    <span class="lang-en">Try Again</span>
                    <span class="lang-bm hidden">Cuba Lagi</span>
                </a>
            @endif

            @if(\Illuminate\Support\Facades\Route::has('mistakes.index'))
                <a href="{{ route('mistakes.index') }}"
                    class="flex-1 inline-flex items-center justify-center gap-1.5 py-3 px-4 rounded-2xl text-xs sm:text-sm font-bold bg-rose-100/80 hover:bg-rose-100 text-rose-700 border border-rose-300/80 shadow-sm transition">
                    <span>✕</span>
                    <span>
                        <span class="lang-en">Review Missed Questions</span>
                        <span class="lang-bm hidden">Semak Soalan Salah</span>
                    </span>
                </a>
            @endif
        </div>




    </div>
</x-app-layout>