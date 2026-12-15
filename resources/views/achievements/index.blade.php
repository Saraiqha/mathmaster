<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs text-slate-400 mb-0.5">
                <span class="lang-en">Home → Achievements</span>
                <span class="lang-bm hidden">Utama → Pencapaian</span>
            </p>
            <h2 class="font-bold text-lg text-slate-800">
                <span class="lang-en">Achievements</span>
                <span class="lang-bm hidden">Pencapaian</span>
            </h2>
        </div>
    </x-slot>

    <div class="p-6 max-w-5xl mx-auto min-w-0">

        <div class="bento-pop rounded-3xl p-6 mb-6 transition hover:-translate-y-0.5">
            <div class="flex items-center justify-between mb-3">
                <p class="text-sm font-extrabold text-slate-800">
                    <span class="lang-en">Badges earned</span>
                    <span class="lang-bm hidden">Lencana diperoleh</span>
                </p>
                <p class="text-sm font-extrabold text-teal-600">{{ $earned->count() }} / {{ count($badges) }}</p>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                <div class="bg-teal-500 h-2.5 rounded-full transition-all" style="width: {{ count($badges) ? ($earned->count() / count($badges)) * 100 : 0 }}%"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 min-w-0">
            @foreach($badges as $key => $b)
            @php $got = $earned->has($key); @endphp
            <div class="rounded-3xl border p-5 text-center flex flex-col justify-between min-w-0 transition hover:-translate-y-0.5
                {{ $got ? 'bg-gradient-to-b from-amber-50/90 to-white border-amber-200/90 shadow-[0_10px_26px_-12px_rgba(245,158,11,0.22)]' : 'bg-white/95 border-slate-200/80 shadow-[0_8px_22px_-12px_rgba(15,23,42,0.1)]' }}">
                <div>
                    <div class="text-4xl mb-2.5 {{ $got ? '' : 'grayscale opacity-40' }}">{{ $b[0] }}</div>
                    <p class="text-sm font-extrabold {{ $got ? 'text-slate-800' : 'text-slate-600' }}">
                        <span class="lang-en">{{ $b[1] }}</span>
                        <span class="lang-bm hidden">{{ $b[2] }}</span>
                    </p>
                    <p class="text-xs mt-1.5 leading-relaxed {{ $got ? 'text-slate-600' : 'text-slate-500' }}">
                        <span class="lang-en">{{ $b[3] }}</span>
                        <span class="lang-bm hidden">{{ $b[4] }}</span>
                    </p>

                    @if(!empty($b[5]) || !empty($b[6]))
                        <div class="mt-3 inline-block px-2.5 py-1 rounded-full text-[11px] font-bold {{ $got ? 'bg-amber-100/80 text-amber-800' : 'bg-slate-200/70 text-slate-500' }}">
                            <span class="lang-en">{{ $b[5] ?? '' }}</span>
                            <span class="lang-bm hidden">{{ $b[6] ?? ($b[5] ?? '') }}</span>
                        </div>
                    @endif
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100">
                    @if($got)
                        <p class="text-xs text-amber-600 font-bold">
                            <span class="lang-en">Earned {{ $earned[$key]->earned_at->format('d M Y') }}</span>
                            <span class="lang-bm hidden">Diperoleh {{ $earned[$key]->earned_at->format('d M Y') }}</span>
                        </p>
                    @else
                        <p class="text-xs text-slate-400 font-semibold">
                            <span>🔒</span>
                            <span class="lang-en ml-1">Locked</span>
                            <span class="lang-bm hidden ml-1">Terkunci</span>
                        </p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

    </div>
</x-app-layout>
