<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs text-slate-400 mb-0.5">
                <span class="lang-en">Home → Custom Challenge</span>
                <span class="lang-bm hidden">Utama → Cabaran Tersuai</span>
            </p>
            <h2 class="font-bold text-lg text-slate-800">
                <span class="lang-en">Custom Challenge Mode</span>
                <span class="lang-bm hidden">Mod Cabaran Tersuai</span>
            </h2>
        </div>
    </x-slot>

    @php
        $checkedTopics = old('topic_ids', $topics->isNotEmpty() ? [$topics->first()->id] : []);
        $checkedDiffs = old('difficulties', ['easy']);
    @endphp

    <div class="p-6 max-w-4xl mx-auto">

        {{-- Header Card --}}
        <div class="rounded-3xl bg-gradient-to-r from-[#e0f2fe]/90 via-[#ede9fe]/80 to-[#dcfce7]/85 border border-sky-200/70 shadow-sm p-6 mb-6 transition hover:-translate-y-0.5">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/90 border border-slate-200/80 text-[11px] font-bold text-slate-600 mb-2 shadow-2xs">
                <span>⚡</span>
                <span class="lang-en">Custom Builder</span>
                <span class="lang-bm hidden">Pembina Cabaran</span>
            </div>
            <h3 class="text-xl font-extrabold text-slate-800">
                <span class="lang-en">Build Your Own Practice Challenge</span>
                <span class="lang-bm hidden">Bina Gaya Latihan Cabaran Anda Sendiri</span>
            </h3>
            <p class="text-slate-600 text-xs sm:text-sm mt-1">
                <span class="lang-en">Pick topics, unlocked levels you have passed or opened, question count, and format to test yourself.</span>
                <span class="lang-bm hidden">Pilih topik, tahap yang sudah lepas/terbuka, jumlah soalan, dan jenis soalan untuk menguji diri sendiri.</span>
            </p>
        </div>

        @if($errors->any())
            <div class="mb-5 p-4 bg-rose-50 border border-rose-200 rounded-2xl text-xs text-rose-700 space-y-1 shadow-2xs">
                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('challenge.start') }}" class="space-y-5">
            @csrf

            {{-- 1. Select Topics --}}
            <div class="bento-pop rounded-3xl p-6 transition hover:-translate-y-0.5">
                <div class="flex items-center justify-between gap-2 mb-3.5">
                    <label class="block text-sm font-extrabold text-slate-800">
                        <span class="lang-en">1. Choose Topic(s)</span>
                        <span class="lang-bm hidden">1. Pilih Topik</span>
                    </label>
                    <span class="text-[11px] font-semibold text-slate-400">
                        <span class="lang-en">Select one or more</span>
                        <span class="lang-bm hidden">Pilih satu atau lebih</span>
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($topics as $topic)
                        @php
                            $levels = $unlockedByTopic[$topic->id] ?? ['easy'];
                            $isSelected = in_array($topic->id, $checkedTopics);
                        @endphp
                        <label class="challenge-topic-card flex items-start gap-3.5 p-4 rounded-2xl border cursor-pointer transition
                            {{ $isSelected ? 'border-teal-300 bg-[#dcfce7]/55 shadow-sm' : 'border-slate-200/80 bg-white hover:border-teal-200 hover:bg-amber-50/30 shadow-2xs' }}">
                            <input type="checkbox" name="topic_ids[]" value="{{ $topic->id }}"
                                @checked($isSelected)
                                onchange="refreshChallengeCardStates()"
                                class="mt-1 rounded border-slate-300 text-teal-600 focus:ring-teal-400">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-200/70 flex items-center justify-center text-lg flex-shrink-0 shadow-2xs">
                                @if(($topic->order ?? 0) === 1) 📐
                                @elseif(($topic->order ?? 0) === 2) 🔢
                                @elseif(($topic->order ?? 0) === 3) 🧠
                                @elseif(($topic->order ?? 0) === 4) 🔵
                                @else 🕸️
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs sm:text-sm font-bold text-slate-800 lang-en">{{ $topic->name }}</p>
                                <p class="text-xs sm:text-sm font-bold text-slate-800 lang-bm hidden">{{ $topic->name_bm }}</p>
                                <p class="text-[11px] text-slate-500 mt-1">
                                    <span class="lang-en">Unlocked:</span>
                                    <span class="lang-bm hidden">Terbuka:</span>
                                    <span class="font-bold text-teal-700 uppercase">{{ implode(', ', $levels) }}</span>
                                </p>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- 2. Select Unlocked Levels --}}
            <div class="bento-pop rounded-3xl p-6 transition hover:-translate-y-0.5">
                <label class="block text-sm font-extrabold text-slate-800 mb-3.5">
                    <span class="lang-en">2. Choose Unlocked Difficulty Level(s)</span>
                    <span class="lang-bm hidden">2. Pilih Tahap Kesukaran Yang Sudah Terbuka/Lepas</span>
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @foreach([
                        'easy' => ['Easy', 'Mudah', '🟢', 'bg-[#dcfce7]/60', 'border-emerald-300'],
                        'medium' => ['Medium', 'Sederhana', '🟡', 'bg-[#fef3c7]/70', 'border-amber-300'],
                        'hard' => ['Hard', 'Sukar', '🔴', 'bg-rose-50/90', 'border-rose-300']
                    ] as $lvl => $meta)
                        @php
                            $isAvailableAnywhere = in_array($lvl, $allUnlockedLevels, true);
                            $isChecked = $isAvailableAnywhere && in_array($lvl, $checkedDiffs);
                        @endphp
                        <label class="challenge-diff-card flex items-center justify-between p-4 rounded-2xl border transition
                            {{ !$isAvailableAnywhere ? 'border-slate-200/70 bg-slate-100/90 opacity-60 cursor-not-allowed' : ($isChecked ? $meta[4] . ' ' . $meta[3] . ' shadow-sm cursor-pointer' : 'border-slate-200/80 bg-white hover:border-teal-200 hover:bg-amber-50/30 shadow-2xs cursor-pointer') }}">
                            <div class="flex items-center gap-2.5">
                                <input type="checkbox" name="difficulties[]" value="{{ $lvl }}"
                                    @checked($isChecked)
                                    @disabled(!$isAvailableAnywhere)
                                    onchange="refreshChallengeCardStates()"
                                    class="rounded border-slate-300 text-teal-600 focus:ring-teal-400">
                                <span class="text-base">{{ $meta[2] }}</span>
                                <span class="text-xs sm:text-sm font-bold text-slate-800">
                                    <span class="lang-en">{{ $meta[0] }}</span>
                                    <span class="lang-bm hidden">{{ $meta[1] }}</span>
                                </span>
                            </div>
                            @if(!$isAvailableAnywhere)
                                <span class="text-xs text-slate-400">🔒</span>
                            @endif
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- 3. Question Type & Number of Questions --}}
            <div class="bento-pop rounded-3xl p-6 transition hover:-translate-y-0.5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="question_type" class="block text-sm font-extrabold text-slate-800 mb-2">
                            <span class="lang-en">3. Question Format</span>
                            <span class="lang-bm hidden">3. Jenis Soalan</span>
                        </label>
                        <select id="question_type" name="question_type"
                            class="w-full border border-slate-200 rounded-2xl px-4 py-2.5 text-sm text-slate-700 bg-slate-50/80 focus:border-teal-300 focus:ring-teal-200">
                            <option value="all" @selected(old('question_type', 'all') === 'all')>All formats (Mixed)</option>
                            <option value="mcq" @selected(old('question_type') === 'mcq')>MCQ</option>
                            <option value="true_false" @selected(old('question_type') === 'true_false')>True / False</option>
                            <option value="numerical" @selected(old('question_type') === 'numerical')>Numerical</option>
                            <option value="multiple_response" @selected(old('question_type') === 'multiple_response')>Multiple Response</option>
                        </select>
                    </div>

                    <div>
                        <label for="count" class="block text-sm font-extrabold text-slate-800 mb-2">
                            <span class="lang-en">4. Number of Questions</span>
                            <span class="lang-bm hidden">4. Jumlah Soalan</span>
                        </label>
                        <select id="count" name="count"
                            class="w-full border border-slate-200 rounded-2xl px-4 py-2.5 text-sm text-slate-700 bg-slate-50/80 focus:border-teal-300 focus:ring-teal-200">
                            @foreach([5, 10, 15, 20] as $num)
                                <option value="{{ $num }}" @selected((int) old('count', 10) === $num)>{{ $num }} questions</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="pt-1 flex items-center justify-end gap-3">
                <a href="{{ route('dashboard') }}"
                    class="px-5 py-2.5 text-sm font-semibold text-slate-600 bg-white border border-slate-200 rounded-2xl hover:bg-slate-50 transition shadow-2xs">
                    <span class="lang-en">Cancel</span>
                    <span class="lang-bm hidden">Batal</span>
                </a>
                <button type="submit"
                    class="px-6 py-2.5 text-sm font-extrabold bg-teal-500 text-white rounded-2xl hover:bg-teal-600 transition shadow-sm cursor-pointer">
                    <span class="lang-en">Start Challenge →</span>
                    <span class="lang-bm hidden">Mula Cabaran →</span>
                </button>
            </div>
        </form>

    </div>

    <script>
        function refreshChallengeCardStates() {
            document.querySelectorAll('.challenge-topic-card').forEach((card) => {
                const input = card.querySelector('input[type="checkbox"]');
                if (!input) return;
                if (input.checked) {
                    card.classList.remove('border-slate-200/80', 'bg-white', 'hover:bg-amber-50/30', 'shadow-2xs');
                    card.classList.add('border-teal-300', 'bg-[#dcfce7]/55', 'shadow-sm');
                } else {
                    card.classList.remove('border-teal-300', 'bg-[#dcfce7]/55', 'shadow-sm');
                    card.classList.add('border-slate-200/80', 'bg-white', 'hover:bg-amber-50/30', 'shadow-2xs');
                }
            });

            document.querySelectorAll('.challenge-diff-card').forEach((card) => {
                const input = card.querySelector('input[type="checkbox"]');
                if (!input || input.disabled) return;
                const val = input.value;
                const activeClasses = {
                    easy: ['border-emerald-300', 'bg-[#dcfce7]/60'],
                    medium: ['border-amber-300', 'bg-[#fef3c7]/70'],
                    hard: ['border-rose-300', 'bg-rose-50/90'],
                }[val] || ['border-teal-300', 'bg-[#dcfce7]/55'];

                if (input.checked) {
                    card.classList.remove('border-slate-200/80', 'bg-white', 'hover:bg-amber-50/30', 'shadow-2xs');
                    card.classList.add(...activeClasses, 'shadow-sm');
                } else {
                    card.classList.remove(...activeClasses, 'shadow-sm');
                    card.classList.add('border-slate-200/80', 'bg-white', 'hover:bg-amber-50/30', 'shadow-2xs');
                }
            });
        }
    </script>
</x-app-layout>
