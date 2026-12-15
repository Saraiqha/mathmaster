@props([
    'user',
    'sizeClass' => 'w-11 h-11 text-sm',
])

@php
    $avatar = $user->avatar ?? null;
    $presets = [
        'preset:math_sum' => ['∑', 'from-amber-200 via-teal-200 to-sky-200 text-slate-900'],
        'preset:math_pi'  => ['π', 'from-sky-200 via-indigo-100 to-teal-200 text-slate-900'],
        'preset:star'     => ['⭐', 'from-amber-100 via-yellow-200 to-rose-100 text-slate-800'],
        'preset:rocket'   => ['🚀', 'from-teal-100 via-sky-200 to-indigo-100 text-slate-800'],
        'preset:sprout'   => ['🌱', 'from-emerald-100 via-teal-100 to-amber-100 text-slate-800'],
        'preset:sparkles' => ['✨', 'from-rose-100 via-amber-100 to-sky-100 text-slate-800'],
    ];
@endphp

@if($avatar && \Illuminate\Support\Str::startsWith($avatar, 'preset:') && isset($presets[$avatar]))
    <div class="{{ $sizeClass }} rounded-full bg-gradient-to-tr {{ $presets[$avatar][1] }} flex items-center justify-center font-extrabold shrink-0 shadow-2xs border border-white">
        {{ $presets[$avatar][0] }}
    </div>
@elseif($avatar && !\Illuminate\Support\Str::startsWith($avatar, 'preset:'))
    <img src="{{ \Illuminate\Support\Facades\Storage::url($avatar) }}"
         alt="{{ $user->name }}"
         class="{{ $sizeClass }} rounded-full object-cover shrink-0 shadow-2xs border border-white">
@else
    <div class="{{ $sizeClass }} rounded-full bg-gradient-to-tr from-amber-200 via-teal-200 to-sky-200 flex items-center justify-center font-extrabold text-slate-800 shrink-0 shadow-2xs border border-white">
        {{ strtoupper(mb_substr($user->name ?? 'S', 0, 1)) }}
    </div>
@endif
