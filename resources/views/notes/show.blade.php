<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-slate-800">
                    <span class="lang-en">{{ $topic->name ?? 'Topic Notes' }}</span>
                    <span class="lang-bm hidden">{{ $topic->name_bm ?? ($topic->name ?? 'Nota Topik') }}</span>
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">
                    <span class="lang-en">Study notes & examples</span>
                    <span class="lang-bm hidden">Nota ulang kaji & contoh</span>
                </p>
            </div>

            <div class="flex items-center gap-2.5">
                @if(Route::has('topics.index'))
                    <a href="{{ route('topics.index') }}"
                       class="px-3.5 py-2 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold border border-slate-200/80 shadow-2xs transition">
                        <span class="lang-en">← Back to Topics</span>
                        <span class="lang-bm hidden">← Kembali ke Topik</span>
                    </a>
                @endif

                @if(isset($topic) && Route::has('practice.difficulty'))
                    <a href="{{ route('practice.difficulty', $topic->id) }}"
                       class="px-4 py-2 rounded-2xl bg-amber-300/90 hover:bg-amber-300 text-slate-900 text-xs font-extrabold transition">
                        <span class="lang-en">Start Practice →</span>
                        <span class="lang-bm hidden">Mula Latihan →</span>
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

        @php
        $topicSlug = \Illuminate\Support\Str::slug($topic->slug ?? ($topic->name ?? ''));

        $viewMap = [
            'logical-reasoning'      => 'notes.topics.logical-reasoning',
            'network-graph'          => 'notes.topics.network-graph',
            'network-in-graph-theory'=> 'notes.topics.network-graph',
            'number-bases'           => 'notes.topics.number-bases',
            'operation-sets'         => 'notes.topics.operation-sets',
            'operation-on-sets'      => 'notes.topics.operation-sets',
            'operations-on-sets'     => 'notes.topics.operation-sets',
            'quadratic'              => 'notes.topics.quadratic',
        ];

        $matchedView = $viewMap[$topicSlug] ?? null;

        if (!$matchedView && $topicSlug !== '') {
            if (\Illuminate\Support\Str::contains($topicSlug, 'logic')) {
                $matchedView = 'notes.topics.logical-reasoning';
            } elseif (\Illuminate\Support\Str::contains($topicSlug, ['graph', 'network'])) {
                $matchedView = 'notes.topics.network-graph';
            } elseif (\Illuminate\Support\Str::contains($topicSlug, ['base', 'number'])) {
                $matchedView = 'notes.topics.number-bases';
            } elseif (\Illuminate\Support\Str::contains($topicSlug, ['set', 'operation'])) {
                $matchedView = 'notes.topics.operation-sets';
            } elseif (\Illuminate\Support\Str::contains($topicSlug, 'quadratic')) {
                $matchedView = 'notes.topics.quadratic';
            }
        }
    @endphp


    <div class="p-6 pt-3 space-y-6">
        <div class="rounded-3xl bg-white p-6 border border-slate-100 shadow-xs">
            @if($matchedView && view()->exists($matchedView))
                @include($matchedView, ['topic' => $topic])
            @else
                <div class="text-center py-6 space-y-2">
                    <p class="text-sm font-bold text-slate-700">
                        <span class="lang-en">Notes view not matched for this topic yet.</span>
                        <span class="lang-bm hidden">Paparan nota belum dipadankan untuk topik ini.</span>
                    </p>
                    <p class="text-xs text-slate-400">
                        Slug: <code class="text-slate-600">{{ $topicSlug ?: 'none' }}</code>
                    </p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
