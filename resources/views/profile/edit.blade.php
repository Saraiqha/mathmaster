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

    <div class="p-6 max-w-4xl mx-auto space-y-5 min-w-0">

        {{-- Header card --}}
        <div class="bento-pop rounded-3xl p-6 transition hover:-translate-y-0.5">
            <div class="flex flex-col sm:flex-row sm:items-center gap-4 mb-5">
                <x-user-avatar :user="$user" sizeClass="w-16 h-16 text-2xl" />

                <div class="min-w-0">
                    <p class="text-lg font-extrabold text-slate-800 truncate">{{ $user->name }}</p>
                    <p class="text-sm text-slate-500 truncate">{{ $user->email }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">
                        <span class="lang-en">Member since {{ $user->created_at->format('d M Y') }}</span>
                        <span class="lang-bm hidden">Ahli sejak {{ $user->created_at->format('d M Y') }}</span>
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div class="rounded-2xl bg-[#e0f2fe]/85 border border-sky-200/80 p-3.5 text-center shadow-2xs">
                    <p class="text-xl font-extrabold text-slate-800">{{ $stats['sessions'] }}</p>
                    <p class="text-[11px] font-bold text-sky-900/75 uppercase tracking-wide mt-0.5">
                        <span class="lang-en">Sessions</span>
                        <span class="lang-bm hidden">Sesi</span>
                    </p>
                </div>
                <div class="rounded-2xl bg-[#dcfce7]/85 border border-emerald-200/80 p-3.5 text-center shadow-2xs">
                    <p class="text-xl font-extrabold text-teal-700">{{ $stats['average'] }}%</p>
                    <p class="text-[11px] font-bold text-emerald-900/75 uppercase tracking-wide mt-0.5">
                        <span class="lang-en">Average</span>
                        <span class="lang-bm hidden">Purata</span>
                    </p>
                </div>
                <div class="rounded-2xl bg-[#fef3c7]/90 border border-amber-200/80 p-3.5 text-center shadow-2xs">
                    <p class="text-xl font-extrabold text-amber-700">{{ $stats['badges'] }}</p>
                    <p class="text-[11px] font-bold text-amber-900/75 uppercase tracking-wide mt-0.5">
                        <span class="lang-en">Badges</span>
                        <span class="lang-bm hidden">Lencana</span>
                    </p>
                </div>
            </div>
        </div>

        {{-- Latest badges --}}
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
            @if($recentBadges->count())
            <div class="flex flex-wrap gap-3">
                @foreach($recentBadges as $key)
                <div class="flex items-center gap-2.5 bg-amber-50/90 border border-amber-200/80 rounded-2xl px-3.5 py-2 shadow-2xs">
                    <span class="text-2xl">{{ $badgeList[$key][0] }}</span>
                    <span class="text-xs font-bold text-slate-700">
                        <span class="lang-en">{{ $badgeList[$key][1] }}</span>
                        <span class="lang-bm hidden">{{ $badgeList[$key][2] }}</span>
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

        {{-- Existing forms --}}
        <div class="bento-pop rounded-3xl p-6 transition hover:-translate-y-0.5">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="bento-pop rounded-3xl p-6 transition hover:-translate-y-0.5">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="bento-pop rounded-3xl p-6 transition hover:-translate-y-0.5">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>

    </div>
</x-app-layout>
