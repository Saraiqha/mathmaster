<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-extrabold text-xl text-slate-800">
                <span class="lang-en">Dashboard</span>
                <span class="lang-bm hidden">Papan Pemuka</span>
            </h2>
            <p class="text-xs text-slate-400 mt-0.5">
                <span class="lang-en">Welcome back, {{ Auth::user()->name }}</span>
                <span class="lang-bm hidden">Selamat kembali, {{ Auth::user()->name }}</span>
            </p>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 p-6 pt-3">

        {{-- Center Main Column (8 cols on xl) --}}
        <div class="xl:col-span-8 space-y-6">

            {{-- Top Pastel Highlight Cards --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
                <div class="rounded-2xl bg-[#fef3c7]/90 border border-amber-200/80 p-4 shadow-sm">
                    <p class="text-[11px] font-bold text-amber-800/80 uppercase tracking-wide">
                        <span class="lang-en">Overall Score</span>
                        <span class="lang-bm hidden">Skor Keseluruhan</span>
                    </p>
                    <p class="text-2xl font-extrabold text-slate-800 mt-1.5">{{ $overallScore }}%</p>
                    <p class="text-[11px] text-slate-500 mt-1">
                        <span class="lang-en">{{ $totalSessions }} sessions</span>
                        <span class="lang-bm hidden">{{ $totalSessions }} sesi</span>
                    </p>
                </div>

                <div class="rounded-2xl bg-[#fce7f3]/90 border border-pink-200/80 p-4 shadow-sm">
                    <p class="text-[11px] font-bold text-pink-800/80 uppercase tracking-wide">
                        <span class="lang-en">Attempted</span>
                        <span class="lang-bm hidden">Dijawab</span>
                    </p>
                    <p class="text-2xl font-extrabold text-slate-800 mt-1.5">{{ $totalQuestions }}</p>
                    <p class="text-[11px] text-slate-500 mt-1">
                        <span class="lang-en">Total questions</span>
                        <span class="lang-bm hidden">Jumlah soalan</span>
                    </p>
                </div>

                <div class="rounded-2xl bg-[#e0f2fe]/90 border border-sky-200/80 p-4 shadow-sm">
                    <p class="text-[11px] font-bold text-sky-800/80 uppercase tracking-wide">
                        <span class="lang-en">Weekly Avg</span>
                        <span class="lang-bm hidden">Purata Minggu</span>
                    </p>
                    <p class="text-2xl font-extrabold text-slate-800 mt-1.5">{{ $weeklyAvg }}%</p>
                    <p class="text-[11px] text-slate-500 mt-1">
                        <span class="lang-en">Last 7 days</span>
                        <span class="lang-bm hidden">7 hari lepas</span>
                    </p>
                </div>

                <div class="rounded-2xl bg-[#dcfce7]/90 border border-emerald-200/80 p-4 shadow-sm">
                    <p class="text-[11px] font-bold text-emerald-800/80 uppercase tracking-wide">
                        <span class="lang-en">Total Points</span>
                        <span class="lang-bm hidden">Jumlah Mata</span>
                    </p>
                    <p class="text-2xl font-extrabold text-slate-800 mt-1.5">{{ $totalPoints }}</p>
                    <p class="text-[11px] text-slate-500 mt-1">
                        <span class="lang-en">Points earned</span>
                        <span class="lang-bm hidden">Mata diperoleh</span>
                    </p>
                </div>
            </div>

            {{-- Middle Charts Row (Statistic Bar + Mastery Donut) --}}
            <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
                <div class="md:col-span-7 bento-pop rounded-3xl p-5 transition hover:-translate-y-0.5">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-bold text-slate-800">
                            <span class="lang-en">Topic Statistic</span>
                            <span class="lang-bm hidden">Statistik Topik</span>
                        </h3>
                        <a href="{{ route('topics.index') }}" class="text-xs font-semibold text-teal-600 hover:underline">
                            <span class="lang-en">All Topics →</span>
                            <span class="lang-bm hidden">Semua Topik →</span>
                        </a>
                    </div>

                    @if($totalSessions > 0)
                        <canvas id="topicChart" height="195"></canvas>
                    @else
                        <div class="space-y-3 py-2">
                            @foreach($topicPerformance as $tp)
                                <div>
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="font-medium text-slate-600 truncate lang-en">{{ $tp['topic']->name }}</span>
                                        <span class="font-medium text-slate-600 truncate lang-bm hidden">{{ $tp['topic']->name_bm }}</span>
                                        <span class="font-bold text-slate-500">{{ $tp['avg_score'] }}%</span>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-2">
                                        <div class="bg-amber-300 h-2 rounded-full" style="width: {{ $tp['avg_score'] }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="md:col-span-5 bento-pop rounded-3xl p-5 flex flex-col justify-between transition hover:-translate-y-0.5">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm font-bold text-slate-800">
                            <span class="lang-en">Mastery Split</span>
                            <span class="lang-bm hidden">Pecahan Penguasaan</span>
                        </h3>
                        <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-teal-50 text-teal-700 border border-teal-100">
                            <span class="lang-en">{{ count($topicPerformance) }} Topics</span>
                            <span class="lang-bm hidden">{{ count($topicPerformance) }} Topik</span>
                        </span>
                    </div>

                    @php
                        $strongCount = collect($topicPerformance)->filter(fn($t) => $t['avg_score'] >= 80)->count();
                        $midCount = collect($topicPerformance)->filter(fn($t) => $t['avg_score'] >= 60 && $t['avg_score'] < 80)->count();
                        $weakCount = collect($topicPerformance)->filter(fn($t) => $t['avg_score'] > 0 && $t['avg_score'] < 60)->count();
                        $unstartedCount = collect($topicPerformance)->filter(fn($t) => $t['avg_score'] == 0)->count();
                    @endphp

                    <div class="my-auto py-2">
                        <canvas id="masteryDonut" height="150"></canvas>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-[11px] pt-2 border-t border-slate-100">
                        <div class="flex items-center gap-1.5 text-slate-600">
                            <span class="w-2.5 h-2.5 rounded-full bg-teal-400"></span>
                            <span>
                                <span class="lang-en">Strong (≥80%):</span>
                                <span class="lang-bm hidden">Kukuh (≥80%):</span>
                                <strong>{{ $strongCount }}</strong>
                            </span>
                        </div>
                        <div class="flex items-center gap-1.5 text-slate-600">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-300"></span>
                            <span>
                                <span class="lang-en">Fair (60–79%):</span>
                                <span class="lang-bm hidden">Sederhana (60–79%):</span>
                                <strong>{{ $midCount }}</strong>
                            </span>
                        </div>
                        <div class="flex items-center gap-1.5 text-slate-600">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
                            <span>
                                <span class="lang-en">Focus (&lt;60%):</span>
                                <span class="lang-bm hidden">Fokus (&lt;60%):</span>
                                <strong>{{ $weakCount }}</strong>
                            </span>
                        </div>
                        <div class="flex items-center gap-1.5 text-slate-600">
                            <span class="w-2.5 h-2.5 rounded-full bg-slate-200"></span>
                            <span>
                                <span class="lang-en">New:</span>
                                <span class="lang-bm hidden">Baharu:</span>
                                <strong>{{ $unstartedCount }}</strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bottom Overview / Recent Activity Table --}}
            <div class="bento-pop rounded-3xl p-5 transition hover:-translate-y-0.5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-slate-800">
                        <span class="lang-en">Recent Practice Overview</span>
                        <span class="lang-bm hidden">Ringkasan Latihan Terkini</span>
                    </h3>
                    <a href="{{ route('progress.index') }}" class="text-xs font-semibold text-teal-600 hover:underline">
                        <span class="lang-en">Full Report →</span>
                        <span class="lang-bm hidden">Laporan Penuh →</span>
                    </a>
                </div>

                @if($recentSessions->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-[11px] font-bold uppercase text-slate-400 border-b border-slate-100">
                                    <th class="pb-2.5">
                                        <span class="lang-en">Topic</span>
                                        <span class="lang-bm hidden">Topik</span>
                                    </th>
                                    <th class="pb-2.5">
                                        <span class="lang-en">Level</span>
                                        <span class="lang-bm hidden">Tahap</span>
                                    </th>
                                    <th class="pb-2.5">
                                        <span class="lang-en">Score</span>
                                        <span class="lang-bm hidden">Skor</span>
                                    </th>
                                    <th class="pb-2.5 text-right">
                                        <span class="lang-en">Status</span>
                                        <span class="lang-bm hidden">Status</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50 text-xs">
                                @foreach($recentSessions->take(5) as $session)
                                    <tr class="hover:bg-amber-50/40 transition">
                                        <td class="py-3 font-semibold text-slate-700">
                                            <span class="lang-en">{{ $session->topic->name }}</span>
                                            <span class="lang-bm hidden">{{ $session->topic->name_bm }}</span>
                                        </td>
                                        <td class="py-3 text-slate-500">
                                            @if($session->difficulty === 'easy')
                                                <span class="lang-en">Easy</span>
                                                <span class="lang-bm hidden">Mudah</span>
                                            @elseif($session->difficulty === 'medium')
                                                <span class="lang-en">Medium</span>
                                                <span class="lang-bm hidden">Sederhana</span>
                                            @else
                                                <span class="lang-en">Hard</span>
                                                <span class="lang-bm hidden">Sukar</span>
                                            @endif
                                        </td>
                                        <td class="py-3 font-bold text-slate-800">{{ $session->score }}%</td>
                                        <td class="py-3 text-right">
                                            @if($session->score >= 80)
                                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700">
                                                    <span class="lang-en">Mastered</span>
                                                    <span class="lang-bm hidden">Dikuasai</span>
                                                </span>
                                            @elseif($session->score >= 60)
                                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700">
                                                    <span class="lang-en">In Progress</span>
                                                    <span class="lang-bm hidden">Sedang Berjalan</span>
                                                </span>
                                            @else
                                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-600">
                                                    <span class="lang-en">Needs Review</span>
                                                    <span class="lang-bm hidden">Perlu Semakan</span>
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-8 text-xs text-slate-400">
                        <span class="lang-en">No practice sessions yet. Pick a topic or start a Custom Challenge!</span>
                        <span class="lang-bm hidden">Belum ada sesi latihan. Pilih topik atau mulakan Cabaran Tersuai!</span>
                    </div>
                @endif
            </div>

        </div>

        {{-- Right Panel Column (4 cols on xl) --}}
        <div class="xl:col-span-4 space-y-5">

            {{-- Student Profile Pill --}}
            @if(Route::has('profile.edit'))
                <a href="{{ route('profile.edit') }}"
                   class="bento-pop rounded-3xl p-4 hover:border-amber-300/80 hover:bg-amber-50/40 flex items-center gap-3 transition hover:-translate-y-0.5 group">
                    <x-user-avatar :user="Auth::user()" sizeClass="w-11 h-11 text-sm" />

                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-bold text-slate-800 group-hover:text-teal-700 truncate transition">{{ Auth::user()->name }}</p>
                        <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email }}</p>
                    </div>
                </a>
            @else
                <div class="bento-pop rounded-3xl p-4 flex items-center gap-3">
                    <x-user-avatar :user="Auth::user()" sizeClass="w-11 h-11 text-sm" />
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email }}</p>
                    </div>
                </div>
            @endif
            @php
            $tz = config('app.timezone', 'Asia/Kuala_Lumpur');
            $now = \Carbon\Carbon::now($tz);
            $startOfMonth = $now->copy()->startOfMonth();
            $daysInMonth = $now->daysInMonth;
            $startWeekday = $startOfMonth->dayOfWeekIso; // 1 = Mon .. 7 = Sun

            $sessionsByDateData = $recentSessions
                ->filter(fn($s) => !empty($s->created_at))
                ->groupBy(fn($s) => \Carbon\Carbon::parse($s->created_at)->timezone($tz)->format('Y-m-d'))
                ->map(function ($group) {
                    return [
                        'count' => $group->count(),
                        'avg_score' => round($group->avg('score')),
                        'activities' => $group->map(function ($s) {
                            return [
                                'topic_en' => optional($s->topic)->name ?? 'Practice Session',
                                'topic_bm' => optional($s->topic)->name_bm ?? 'Sesi Latihan',
                                'difficulty' => $s->difficulty ?? '-',
                                'score' => $s->score ?? 0,
                            ];
                        })->values(),
                    ];
                })
                ->toArray();

            $practicedDates = array_keys($sessionsByDateData);

            $monthsBm = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Mac', 4 => 'April',
                5 => 'Mei', 6 => 'Jun', 7 => 'Julai', 8 => 'Ogos',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Disember',
            ];
            $monthsShortBm = [
                1 => 'Jan', 2 => 'Feb', 3 => 'Mac', 4 => 'Apr',
                5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Ogos',
                9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Dis',
            ];
            $monthNameBm = $monthsBm[$now->month] . ' ' . $now->year;
            $dayMonthBm = $now->day . ' ' . $monthsShortBm[$now->month];
        @endphp


            <div class="bento-pop rounded-3xl p-5 transition hover:-translate-y-0.5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-slate-800">
                        <span class="lang-en">{{ $now->format('F Y') }}</span>
                        <span class="lang-bm hidden">{{ $monthNameBm }}</span>
                    </h3>
                    <span class="text-[11px] font-semibold text-teal-600 bg-teal-50 px-2.5 py-0.5 rounded-full border border-teal-100">
                        <span class="lang-en">{{ $now->format('d M') }}</span>
                        <span class="lang-bm hidden">{{ $dayMonthBm }}</span>
                    </span>
                </div>

                <div class="grid grid-cols-7 gap-1 text-center text-[11px] font-bold text-slate-400 mb-2">
                    <div>
                        <span class="lang-en">Mon</span>
                        <span class="lang-bm hidden">Isn</span>
                    </div>
                    <div>
                        <span class="lang-en">Tue</span>
                        <span class="lang-bm hidden">Sel</span>
                    </div>
                    <div>
                        <span class="lang-en">Wed</span>
                        <span class="lang-bm hidden">Rab</span>
                    </div>
                    <div>
                        <span class="lang-en">Thu</span>
                        <span class="lang-bm hidden">Kha</span>
                    </div>
                    <div>
                        <span class="lang-en">Fri</span>
                        <span class="lang-bm hidden">Jum</span>
                    </div>
                    <div>
                        <span class="lang-en">Sat</span>
                        <span class="lang-bm hidden">Sab</span>
                    </div>
                    <div>
                        <span class="lang-en">Sun</span>
                        <span class="lang-bm hidden">Ahd</span>
                    </div>
                </div>

                <div class="grid grid-cols-7 gap-1 text-center text-xs">
    @for($i = 1; $i < $startWeekday; $i++)
        <div class="py-1.5"></div>
    @endfor

    @for($day = 1; $day <= $daysInMonth; $day++)
        @php
            $dateStr = $now->copy()->day($day)->format('Y-m-d');
            $isToday = ($day === $now->day);
            $hasPractice = in_array($dateStr, $practicedDates);
        @endphp
        <button type="button"
                onclick="selectCalendarDate('{{ $dateStr }}')"
                data-cal-date="{{ $dateStr }}"
                class="cal-day relative flex flex-col items-center justify-center py-1.5 rounded-xl font-semibold transition cursor-pointer
                    {{ $isToday
                        ? 'bg-amber-300 text-slate-900 font-extrabold shadow-xs'
                        : ($hasPractice
                            ? 'bg-teal-50/90 text-teal-800 border border-teal-200/70 hover:bg-teal-100/70'
                            : 'text-slate-600 hover:bg-amber-100/60') }}">
            <span>{{ $day }}</span>

            {{-- Dot penanda hari ada latihan --}}
            @if($hasPractice)
                <span class="w-1.5 h-1.5 rounded-full mt-0.5 {{ $isToday ? 'bg-slate-900' : 'bg-teal-500' }}"></span>
            @else
                <span class="w-1.5 h-1.5 mt-0.5 opacity-0"></span>
            @endif
        </button>
        @endfor
    </div>

        {{-- Petunjuk kecil (Legend) bawah kalendar --}}
        <div class="flex items-center justify-end gap-3 mt-3 text-[10px] text-slate-400">
            <span class="flex items-center gap-1">
                <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                <span class="lang-en">Practiced</span>
                <span class="lang-bm hidden">Ada Latihan</span>
            </span>
            <span class="flex items-center gap-1">
                <span class="w-2 h-2 rounded-xs bg-amber-300 inline-block"></span>
                <span class="lang-en">Today</span>
                <span class="lang-bm hidden">Hari Ini</span>
            </span>
        </div>

        {{-- Kotak paparan aktiviti mengikut tarikh yang ditekan --}}
        <div id="calendar-day-detail" class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-600 hidden">
            <p class="font-bold text-slate-800" id="cal-detail-title"></p>
            <div class="text-[11px] text-slate-500 mt-1" id="cal-detail-summary"></div>
        </div>



            {{-- Focus Banner & Quick Actions --}}
            @if($weakTopic)
                <div class="rounded-3xl bg-gradient-to-r from-rose-100 via-amber-50 to-teal-50 border border-rose-200/80 p-5 shadow-sm transition hover:-translate-y-0.5">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-rose-600">
                        <span class="lang-en">Focus Topic</span>
                        <span class="lang-bm hidden">Topik Fokus</span>
                    </p>
                    <p class="text-sm font-bold text-slate-800 mt-1">
                        <span class="lang-en">{{ $weakTopic->name }}</span>
                        <span class="lang-bm hidden">{{ $weakTopic->name_bm }}</span>
                    </p>
                    <a href="{{ route('practice.difficulty', $weakTopic->id) }}"
                       class="inline-block mt-3 px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition">
                        <span class="lang-en">Practice Now →</span>
                        <span class="lang-bm hidden">Latih Sekarang →</span>
                    </a>
                </div>
            @endif

            <div class="bento-pop rounded-3xl p-5 space-y-2.5 transition hover:-translate-y-0.5">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-2">
                    <span class="lang-en">Quick Study Tools</span>
                    <span class="lang-bm hidden">Alat Ulang Kaji Pantas</span>
                </h3>

                <a href="{{ route('challenge.create') }}"
                   class="flex items-center justify-between p-3 rounded-2xl bg-amber-50/90 hover:bg-amber-100/90 border border-amber-100/80 transition">
                    <div class="flex items-center gap-2.5">
                        <span class="text-base">⚡</span>
                        <div>
                            <p class="text-xs font-bold text-slate-800">
                                <span class="lang-en">Custom Challenge</span>
                                <span class="lang-bm hidden">Cabaran Tersuai</span>
                            </p>
                            <p class="text-[11px] text-slate-500">
                                <span class="lang-en">Pick unlocked levels & topics</span>
                                <span class="lang-bm hidden">Pilih tahap terbuka & topik</span>
                            </p>
                        </div>
                    </div>
                    <span class="text-xs font-bold text-amber-800">→</span>
                </a>

                <a href="{{ route('mistakes.index') }}"
                   class="flex items-center justify-between p-3 rounded-2xl bg-teal-50/90 hover:bg-teal-100/90 border border-teal-100/80 transition">
                    <div class="flex items-center gap-2.5">
                        <span class="text-base">📝</span>
                        <div>
                            <p class="text-xs font-bold text-slate-800">
                                <span class="lang-en">Mistake Review</span>
                                <span class="lang-bm hidden">Semakan Salah</span>
                            </p>
                            <p class="text-[11px] text-slate-500">
                                <span class="lang-en">Revisit missed questions</span>
                                <span class="lang-bm hidden">Semak semula soalan tersilap</span>
                            </p>
                        </div>
                    </div>
                    <span class="text-xs font-bold text-teal-800">→</span>
                </a>
            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        @if($totalSessions > 0)
        const barCtx = document.getElementById('topicChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Average Score (%)',
                    data: @json($chartData),
                    backgroundColor: @json($chartData).map(v =>
                        v >= 80 ? 'rgba(45, 212, 191, 0.85)' :
                        v >= 60 ? 'rgba(251, 191, 36, 0.85)' :
                        v > 0   ? 'rgba(251, 113, 133, 0.85)' :
                                  'rgba(226, 232, 240, 0.9)'
                    ),
                    borderRadius: 10,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: { callback: v => v + '%', font: { size: 11 } },
                        grid: { color: 'rgba(148,163,184,0.12)' }
                    },
                    x: {
                        ticks: { font: { size: 10 } },
                        grid: { display: false }
                    }
                }
            }
        });
        @endif

        const donutCtx = document.getElementById('masteryDonut').getContext('2d');
        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Strong', 'Fair', 'Focus', 'New'],
                datasets: [{
                    data: [{{ $strongCount }}, {{ $midCount }}, {{ $weakCount }}, {{ $unstartedCount }}],
                    backgroundColor: ['#2dd4bf', '#fcd34d', '#fb7185', '#e2e8f0'],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '66%',
                responsive: true,
                plugins: { legend: { display: false } }
            }
        });

        const sessionsByDate = @json($sessionsByDateData);
        let selectedCalDate = null;

        function formatDifficultyLabel(diff, lang) {
            const key = String(diff || '').toLowerCase();
            const map = {
                easy: lang === 'bm' ? 'Mudah' : 'Easy',
                medium: lang === 'bm' ? 'Sederhana' : 'Medium',
                hard: lang === 'bm' ? 'Sukar' : 'Hard',
            };
            return map[key] || diff || '-';
        }

        function renderCalendarDetail(dateStr) {
            const lang = localStorage.getItem('mathmaster_lang') || 'en';
            const detailBox = document.getElementById('calendar-day-detail');
            const titleEl = document.getElementById('cal-detail-title');
            const summaryEl = document.getElementById('cal-detail-summary');

            if (!dateStr || !detailBox || !titleEl || !summaryEl) return;

            detailBox.classList.remove('hidden');
            titleEl.textContent = dateStr;

            const info = sessionsByDate[dateStr];
            if (info && Array.isArray(info.activities) && info.activities.length > 0) {
                const headerText = lang === 'bm'
                    ? `${info.count} aktiviti selesai • Purata skor: ${info.avg_score}%`
                    : `${info.count} activity/activities completed • Avg score: ${info.avg_score}%`;

                const itemsHtml = info.activities.map(act => {
                    const topicName = lang === 'bm' ? act.topic_bm : act.topic_en;
                    const diffLabel = formatDifficultyLabel(act.difficulty, lang);
                    return `
                        <li class="flex items-center justify-between gap-2 py-1 px-2 rounded-lg bg-slate-50 text-[11px]">
                            <span class="font-semibold text-slate-700 truncate">${topicName} <span class="text-slate-400 font-normal">(${diffLabel})</span></span>
                            <span class="font-bold text-teal-700 shrink-0">${act.score}%</span>
                        </li>
                    `;
                }).join('');

                summaryEl.innerHTML = `
                    <span class="block text-[11px] text-slate-500 mb-1.5">${headerText}</span>
                    <ul class="space-y-1">${itemsHtml}</ul>
                `;
            } else {
                summaryEl.innerHTML = `<span class="text-[11px] text-slate-500">${
                    lang === 'bm'
                        ? 'Tiada aktiviti latihan direkodkan pada tarikh ini.'
                        : 'No practice activities recorded on this date.'
                }</span>`;
            }
        }

        function selectCalendarDate(dateStr) {
            selectedCalDate = dateStr;

            document.querySelectorAll('.cal-day').forEach(btn => {
                btn.classList.remove('ring-2', 'ring-teal-500');
            });

            const activeBtn = document.querySelector(`[data-cal-date="${dateStr}"]`);
            if (activeBtn) {
                activeBtn.classList.add('ring-2', 'ring-teal-500');
            }

            renderCalendarDetail(dateStr);
        }
    </script>

</x-app-layout>

