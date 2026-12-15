<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        $sessions = \App\Models\PracticeSession::where('user_id', $user->id)
            ->where('is_completed', 1);

        $stats = [
            'sessions' => (clone $sessions)->count(),
            'average'  => (clone $sessions)->count() ? round((clone $sessions)->avg('score')) : 0,
            'badges'   => \App\Models\UserAchievement::where('user_id', $user->id)->count(),
        ];

        $recentBadges = \App\Models\UserAchievement::where('user_id', $user->id)
            ->orderByDesc('earned_at')
            ->take(4)
            ->pluck('badge_key');

        $badgeList = \App\Services\AchievementService::badges();

        return view('profile.edit', [
            'user' => $user,
            'stats' => $stats,
            'recentBadges' => $recentBadges,
            'badgeList' => $badgeList,
        ]);
    }

    /**
     * Update the user's profile information and avatar.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        if ($request->hasFile('avatar_file')) {
            $request->validate([
                'avatar_file' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ]);

            if ($user->avatar && !Str::startsWith($user->avatar, 'preset:') && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->avatar = $request->file('avatar_file')->store('avatars', 'public');
        } elseif ($request->filled('avatar_preset')) {
            $allowedPresets = [
                'preset:math_sum',
                'preset:math_pi',
                'preset:star',
                'preset:rocket',
                'preset:sprout',
                'preset:sparkles',
            ];

            if (in_array($request->input('avatar_preset'), $allowedPresets, true)) {
                if ($user->avatar && !Str::startsWith($user->avatar, 'preset:') && Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }

                $user->avatar = $request->input('avatar_preset');
            }
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
