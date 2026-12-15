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

    <div class="p-6 max-w-4xl mx-auto">

        <div class="mb-6">
            <h3 class="text-xl font-bold text-slate-800">
                <span class="lang-en">Build Your Own Practice Challenge</span>
                <span class="lang-bm hidden">Bina Gaya Latihan Cabaran Anda Sendiri</span>
            </h3>
            <p class="text-slate-400 text-sm mt-1">
                <span class="lang-en">Pick topics, unlocked levels you have passed or opened, question count, and format to test yourself.</span>
                <span class="lang-bm hidden">Pilih topik, tahap yang sudah lepas/terbuka, jumlah soalan, dan jenis soalan untuk menguji diri sendiri.</span>
            </p>
        </div>

        @if($errors->any())
            <div class="mb-5 p-4 bg-rose-50 border border-rose-200 rounded-2xl text-xs text-rose-700 space-y-1">
                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('challenge.start') }}" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-6">
            @csrf

            {{-- 1. Select Topics --}}
            <div>
                <label class="block text-sm font-bold text-slate-800 mb-2">
                    <span class="lang-en">1. Choose Topic(s)</span>
                    <span class="lang-bm hidden">1. Pilih Topik</span>
                </label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($topics as $topic)
                        @php
                            $levels = $unlockedByTopic[$topic->id] ?? ['easy'];
                            $checkedTopics = old('topic_ids', [$topics->first()->id]);
                        @endphp
                        <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-teal-300 bg-slate-50 cursor-pointer transition">
                            <input type="checkbox" name="topic_ids[]" value="{{ $topic->id }}"
                                @checked(in_array($topic->id, $checkedTopics))
                                class="mt-1 rounded border-slate-300 text-teal-600 focus:ring-teal-400">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-800 lang-en">{{ $topic->name }}</p>
                                <p class="text-xs font-bold text-slate-800 lang-bm hidden">{{ $topic->name_bm }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    Unlocked: <span class="font-semibold text-teal-700 uppercase">{{ implode(', ', $levels) }}</span>
                                </p>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- 2. Select Unlocked Levels --}}
            <div>
                <label class="block text-sm font-bold text-slate-800 mb-2">
                    <span class="lang-en">2. Choose Unlocked Difficulty Level(s)</span>
                    <span class="lang-bm hidden">2. Pilih Tahap Kesukaran Yang Sudah Terbuka/Lepas</span>
                </label>
                @php
                    $checkedDiffs = old('difficulties', ['easy']);
                @endphp
                <div class="grid grid-cols-3 gap-3">
                    @foreach(['easy' => ['Easy', 'Mudah', 'teal'], 'medium' => ['Medium', 'Sederhana', 'amber'], 'hard' => ['Hard', 'Sukar', 'rose']] as $lvl => $meta)
                        @php
                            $isAvailableAnywhere = in_array($lvl, $allUnlockedLevels, true);
                        @endphp
                        <label class="flex items-center justify-between p-3.5 rounded-xl border transition
                            {{ $isAvailableAnywhere ? 'border-slate-200 bg-slate-50 hover:border-teal-300 cursor-pointer' : 'border-slate-100 bg-slate-100 opacity-60 cursor-not-allowed' }}">
                            <div class="flex items-center gap-2.5">
                                <input type="checkbox" name="difficulties[]" value="{{ $lvl }}"
                                    @checked($isAvailableAnywhere && in_array($lvl, $checkedDiffs))
                                    @disabled(!$isAvailableAnywhere)
                                    class="rounded border-slate-300 text-teal-600 focus:ring-teal-400">
                                <span class="text-xs font-bold text-slate-700">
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
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="question_type" class="block text-sm font-bold text-slate-800 mb-2">
                        <span class="lang-en">3. Question Format</span>
                        <span class="lang-bm hidden">3. Jenis Soalan</span>
                    </label>
                    <select id="question_type" name="question_type"
                        class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-700 bg-slate-50">
                        <option value="all" @selected(old('question_type', 'all') === 'all')>All formats (Mixed)</option>
                        <option value="mcq" @selected(old('question_type') === 'mcq')>MCQ</option>
                        <option value="true_false" @selected(old('question_type') === 'true_false')>True / False</option>
                        <option value="numerical" @selected(old('question_type') === 'numerical')>Numerical</option>
                        <option value="multiple_response" @selected(old('question_type') === 'multiple_response')>Multiple Response</option>
                    </select>
                </div>

                <div>
                    <label for="count" class="block text-sm font-bold text-slate-800 mb-2">
                        <span class="lang-en">4. Number of Questions</span>
                        <span class="lang-bm hidden">4. Jumlah Soalan</span>
                    </label>
                    <select id="count" name="count"
                        class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-700 bg-slate-50">
                        @foreach([5, 10, 15, 20] as $num)
                            <option value="{{ $num }}" @selected((int) old('count', 10) === $num)>{{ $num }} questions</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="pt-2 flex items-center justify-end gap-3">
                <a href="{{ route('dashboard') }}"
                    class="px-5 py-2.5 text-sm font-medium text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 transition">
                    <span class="lang-en">Cancel</span>
                    <span class="lang-bm hidden">Batal</span>
                </a>
                <button type="submit"
                    class="px-6 py-2.5 text-sm font-semibold bg-teal-500 text-white rounded-xl hover:bg-teal-600 transition shadow-sm">
                    <span class="lang-en">Start Challenge →</span>
                    <span class="lang-bm hidden">Mula Cabaran →</span>
                </button>
            </div>
        </form>

    </div>
</x-app-layout>
