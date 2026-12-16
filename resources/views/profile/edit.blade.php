<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs text-slate-400 mb-0.5">
                <span class="lang-en">Home → Profile</span>
                <span class="lang-bm hidden">Utama → Profil</span>
            </p>
            <h2 class="font-bold text-lg text-slate-800">
                <span class="lang-en">My Profile</span>
                <span class="lang-bm hidden">Profil Saya</span>
            </h2>
        </div>
    </x-slot>

    @php
        $badgeCount = (int) ($stats['badges'] ?? (isset($recentBadges) ? collect($recentBadges)->count() : 0));

        if ($badgeCount >= 6) {
            $statusEn = 'Badge Collector';
            $statusBm = 'Pengumpul Lencana';
            $statusClasses = 'bg-teal-100/90 text-teal-800 border-teal-200/80';
        } elseif ($badgeCount >= 3) {
            $statusEn = 'Rising Achiever';
            $statusBm = 'Pencapai Meningkat';
            $statusClasses = 'bg-amber-100/90 text-amber-800 border-amber-200/80';
        } elseif ($badgeCount >= 1) {
            $statusEn = 'Active Learner';
            $statusBm = 'Pelajar Aktif';
            $statusClasses = 'bg-emerald-100/90 text-emerald-700 border-emerald-200/70';
        } else {
            $statusEn = 'New Learner';
            $statusBm = 'Pelajar Baharu';
            $statusClasses = 'bg-slate-100 text-slate-600 border-slate-200/80';
        }

        $joinedEn = '-';
        $joinedBm = '-';
        if (!empty($user->created_at)) {
            $joinedCarbon = \Illuminate\Support\Carbon::parse($user->created_at)->timezone('Asia/Kuala_Lumpur');
            $joinedEn = $joinedCarbon->format('d F Y');
            $monthsBm = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Mac', 4 => 'April',
                5 => 'Mei', 6 => 'Jun', 7 => 'Julai', 8 => 'Ogos',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Disember',
            ];
            $joinedBm = $joinedCarbon->day . ' ' . ($monthsBm[$joinedCarbon->month] ?? '') . ' ' . $joinedCarbon->year;
        }

        $recentBadgeCollection = collect($recentBadges ?? []);
        $badgeMap = is_array($badgeList ?? null) ? $badgeList : [];
    @endphp

    <div class="p-6 max-w-4xl mx-auto space-y-5 min-w-0">

        {{-- 1. Top Profile Summary Card --}}
        <div class="bento-pop rounded-3xl p-6 transition hover:-translate-y-0.5 bg-gradient-to-b from-amber-50/45 via-white to-teal-50/25">
            <div class="flex flex-col items-center text-center">
                <x-user-avatar :user="$user" sizeClass="w-20 h-20 text-2xl shadow-sm" />

                <h3 class="text-lg font-extrabold text-slate-800 mt-3 truncate max-w-full">{{ $user->name }}</h3>
                <p class="text-xs font-medium text-slate-500 mt-0.5">
                    <span class="lang-en">Form 4 Student</span>
                    <span class="lang-bm hidden">Pelajar Tingkatan 4</span>
                </p>

                <div class="mt-2.5 flex flex-wrap items-center justify-center gap-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold border {{ $statusClasses }}">
                        <span class="lang-en">{{ $statusEn }}</span>
                        <span class="lang-bm hidden">{{ $statusBm }}</span>
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/90 text-slate-600 border border-slate-200/80">
                        🏅 {{ $badgeCount }}
                        <span class="ml-1 lang-en">{{ $badgeCount === 1 ? 'Badge' : 'Badges' }}</span>
                        <span class="ml-1 lang-bm hidden">Lencana</span>
                    </span>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-2.5 mt-4">
                    <button type="button" data-open-panel="profile-info-panel"
                        class="js-open-panel px-4 py-2 rounded-xl text-xs font-bold bg-amber-100/85 hover:bg-amber-200/75 text-slate-800 border border-amber-200/75 transition cursor-pointer">
                        <span class="lang-en">Edit Profile & Avatar</span>
                        <span class="lang-bm hidden">Sunting Profil & Avatar</span>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 mt-6">
                <div class="rounded-2xl bg-[#e0f2fe]/85 border border-sky-200/80 p-3.5 text-center shadow-2xs">
                    <p class="text-xl font-extrabold text-slate-800">{{ $stats['sessions'] ?? 0 }}</p>
                    <p class="text-[11px] font-bold text-sky-900/75 uppercase tracking-wide mt-0.5">
                        <span class="lang-en">Sessions</span>
                        <span class="lang-bm hidden">Sesi</span>
                    </p>
                </div>
                <div class="rounded-2xl bg-[#dcfce7]/85 border border-emerald-200/80 p-3.5 text-center shadow-2xs">
                    <p class="text-xl font-extrabold text-teal-700">{{ $stats['average'] ?? 0 }}%</p>
                    <p class="text-[11px] font-bold text-emerald-900/75 uppercase tracking-wide mt-0.5">
                        <span class="lang-en">Average</span>
                        <span class="lang-bm hidden">Purata</span>
                    </p>
                </div>
                <div class="rounded-2xl bg-[#fef3c7]/90 border border-amber-200/80 p-3.5 text-center shadow-2xs">
                    <p class="text-xl font-extrabold text-amber-700">{{ $stats['badges'] ?? 0 }}</p>
                    <p class="text-[11px] font-bold text-amber-900/75 uppercase tracking-wide mt-0.5">
                        <span class="lang-en">Badges</span>
                        <span class="lang-bm hidden">Lencana</span>
                    </p>
                </div>
            </div>
        </div>

        {{-- 2. Latest Badges (Sebelum Profile Information) --}}
        <div class="bento-pop rounded-3xl p-6 transition hover:-translate-y-0.5">
            <div class="flex items-center justify-between mb-3.5">
                <h4 class="text-sm font-extrabold text-slate-800">
                    <span class="lang-en">🏅 Latest Badges</span>
                    <span class="lang-bm hidden">🏅 Lencana Terkini</span>
                </h4>
                <a href="{{ route('achievements.index') }}" class="text-xs font-bold text-teal-600 hover:underline">
                    <span class="lang-en">View all →</span>
                    <span class="lang-bm hidden">Lihat semua →</span>
                </a>
            </div>
            @if($recentBadgeCollection->count())
                <div class="flex flex-wrap gap-3">
                    @foreach($recentBadgeCollection as $key)
                        @php
                            $meta = $badgeMap[$key] ?? ['🏅', (string) $key, (string) $key];
                        @endphp
                        <div class="flex items-center gap-2.5 bg-amber-50/90 border border-amber-200/80 rounded-2xl px-3.5 py-2 shadow-2xs">
                            <span class="text-2xl">{{ $meta[0] ?? '🏅' }}</span>
                            <span class="text-xs font-bold text-slate-700">
                                <span class="lang-en">{{ $meta[1] ?? $key }}</span>
                                <span class="lang-bm hidden">{{ $meta[2] ?? ($meta[1] ?? $key) }}</span>
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-slate-400">
                    <span class="lang-en">No badges yet. Finish a practice session to earn your first one!</span>
                    <span class="lang-bm hidden">Belum ada lencana. Selesaikan satu sesi latihan untuk dapatkan yang pertama!</span>
                </p>
            @endif
        </div>

        {{-- 3. Personal Information Card --}}
        <div id="personal-info-card" class="bento-pop rounded-3xl p-6 transition hover:-translate-y-0.5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-extrabold text-slate-800">
                    <span class="lang-en">Personal Information</span>
                    <span class="lang-bm hidden">Maklumat Peribadi</span>
                </h3>
                <button type="button" data-toggle-panel="profile-info-panel"
                    class="js-toggle-panel text-xs font-bold text-teal-600 hover:underline cursor-pointer">
                    <span class="lang-en">Edit Details</span>
                    <span class="lang-bm hidden">Sunting Butiran</span>
                </button>
            </div>

            <div class="divide-y divide-slate-100 text-xs">
                <div class="py-3.5 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-700 shrink-0">
                            👤
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] text-slate-400 font-medium">
                                <span class="lang-en">Full Name</span>
                                <span class="lang-bm hidden">Nama Penuh</span>
                            </p>
                            <p class="font-bold text-slate-800 truncate">{{ $user->name }}</p>
                        </div>
                    </div>
                    <button type="button" data-open-panel="profile-info-panel"
                        class="js-open-panel text-slate-400 hover:text-teal-600 p-1.5 rounded-lg hover:bg-slate-50 transition cursor-pointer"
                        aria-label="Edit name">
                        ✏️
                    </button>
                </div>

                <div class="py-3.5 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-sky-50 border border-sky-100 flex items-center justify-center text-sky-700 shrink-0">
                            ✉️
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] text-slate-400 font-medium">
                                <span class="lang-en">Email Address</span>
                                <span class="lang-bm hidden">Alamat E-mel</span>
                            </p>
                            <p class="font-bold text-slate-800 truncate">{{ $user->email }}</p>
                        </div>
                    </div>
                    <button type="button" data-open-panel="profile-info-panel"
                        class="js-open-panel text-slate-400 hover:text-teal-600 p-1.5 rounded-lg hover:bg-slate-50 transition cursor-pointer"
                        aria-label="Edit email">
                        ✏️
                    </button>
                </div>

                <div class="py-3.5 flex items-center gap-3.5">
                    <div class="w-9 h-9 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center text-teal-700 shrink-0">
                        🎓
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-400 font-medium">
                            <span class="lang-en">School Level</span>
                            <span class="lang-bm hidden">Tahap Pengajian</span>
                        </p>
                        <p class="font-bold text-slate-800">
                            <span class="lang-en">Form 4</span>
                            <span class="lang-bm hidden">Tingkatan 4</span>
                        </p>
                    </div>
                </div>

                <div class="py-3.5 flex items-center gap-3.5">
                    <div class="w-9 h-9 rounded-xl bg-pink-50 border border-pink-100 flex items-center justify-center text-pink-700 shrink-0">
                        📅
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-400 font-medium">
                            <span class="lang-en">Date Joined</span>
                            <span class="lang-bm hidden">Tarikh Menyertai</span>
                        </p>
                        <p class="font-bold text-slate-800">
                            <span class="lang-en">{{ $joinedEn }}</span>
                            <span class="lang-bm hidden">{{ $joinedBm }}</span>
                        </p>
                    </div>
                </div>
            </div>

            <div id="profile-info-panel" class="hidden mt-4 pt-4 border-t border-slate-100">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>
        </div>

        {{-- 4. Account Settings Card (Tanpa Log Out) --}}
        <div class="bento-pop rounded-3xl p-6 transition hover:-translate-y-0.5">
            <h3 class="text-sm font-extrabold text-slate-800 mb-3">
                <span class="lang-en">Account Settings</span>
                <span class="lang-bm hidden">Tetapan Akaun</span>
            </h3>

            <div class="divide-y divide-slate-100 text-xs font-semibold">
                <div class="py-1">
                    <button type="button" data-toggle-panel="password-settings-panel"
                        class="js-toggle-panel w-full py-3 px-2 rounded-xl flex items-center justify-between text-slate-700 hover:text-slate-900 hover:bg-slate-50/70 transition cursor-pointer">
                        <span class="flex items-center gap-3">
                            <span>🔒</span>
                            <span>
                                <span class="lang-en">Change Password</span>
                                <span class="lang-bm hidden">Tukar Kata Laluan</span>
                            </span>
                        </span>
                        <span class="text-slate-400">›</span>
                    </button>
                    <div id="password-settings-panel" class="hidden py-3 px-2 border-t border-slate-100">
                        <div class="max-w-xl">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>
                </div>

                <div class="py-1">
                    <button type="button" data-toggle-panel="delete-account-panel"
                        class="js-toggle-panel w-full py-3 px-2 rounded-xl flex items-center justify-between text-rose-600 hover:text-rose-700 hover:bg-rose-50/60 font-bold transition cursor-pointer">
                        <span class="flex items-center gap-3">
                            <span>🗑️</span>
                            <span>
                                <span class="lang-en">Delete Account</span>
                                <span class="lang-bm hidden">Padam Akaun</span>
                            </span>
                        </span>
                        <span class="text-rose-300">›</span>
                    </button>
                    <div id="delete-account-panel" class="hidden py-3 px-2 border-t border-slate-100">
                        <div class="max-w-xl">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        (function () {
            document.querySelectorAll('.js-toggle-panel').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var targetId = btn.getAttribute('data-toggle-panel');
                    var panel = targetId ? document.getElementById(targetId) : null;
                    if (panel) panel.classList.toggle('hidden');
                });
            });

            document.querySelectorAll('.js-open-panel').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var targetId = btn.getAttribute('data-open-panel');
                    var panel = targetId ? document.getElementById(targetId) : null;
                    if (panel) {
                        panel.classList.remove('hidden');
                        panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                });
            });
        })();
    </script>
</x-app-layout>
