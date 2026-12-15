<?php

namespace App\Services;

use App\Models\LevelUnlock;
use App\Models\PracticeAnswer;
use App\Models\PracticeSession;
use App\Models\Topic;
use App\Models\UserAchievement;

class AchievementService
{
    public static function badges(): array
    {
        return [
            'first_session' => [
                '🚀',
                'Committed Start',
                'Permulaan Komited',
                'Complete at least 3 practice sessions.',
                'Selesaikan sekurang-kurangnya 3 sesi latihan.',
            ],
            'perfect_score' => [
                '💯',
                'Flawless Run',
                'Larian Tanpa Cacat',
                'Score 100% in a completed session with at least 8 questions.',
                'Dapatkan 100% dalam sesi selesai yang mempunyai sekurang-kurangnya 8 soalan.',
            ],
            'high_scorer' => [
                '🏆',
                'Consistent High Scorer',
                'Konsisten Skor Tinggi',
                'Score 85% or higher in at least 3 completed sessions.',
                'Dapatkan skor 85% atau lebih dalam sekurang-kurangnya 3 sesi selesai.',
            ],
            'streak_5' => [
                '🔥',
                'Sharp Streak',
                'Rentetan Tajam',
                'Answer 8 questions correctly in a row.',
                'Jawab 8 soalan dengan betul berturut-turut.',
            ],
            'streak_10' => [
                '⚡',
                'Unstoppable Streak',
                'Rentetan Hebat',
                'Answer 15 questions correctly in a row.',
                'Jawab 15 soalan dengan betul berturut-turut.',
            ],
            'unlock_medium' => [
                '🔓',
                'Medium Explorer',
                'Penjelajah Sederhana',
                'Unlock Medium level and complete at least 1 Medium session.',
                'Buka kunci tahap Sederhana dan selesaikan sekurang-kurangnya 1 sesi tahap tersebut.',
            ],
            'unlock_hard' => [
                '🗝️',
                'Hard Challenger',
                'Pencabar Tahap Sukar',
                'Unlock Hard level and complete at least 1 Hard session.',
                'Buka kunci tahap Sukar dan selesaikan sekurang-kurangnya 1 sesi tahap tersebut.',
            ],
            'all_topics' => [
                '🌟',
                'All-Topic Mastery',
                'Penguasa Semua Topik',
                'Score at least 75% in a completed session across every topic.',
                'Capai skor sekurang-kurangnya 75% dalam sesi selesai bagi setiap topik.',
            ],
            'questions_50' => [
                '📝',
                'Steady Grinder',
                'Latihan Tekun',
                'Answer at least 100 practice questions.',
                'Jawab sekurang-kurangnya 100 soalan latihan.',
            ],
            'questions_100' => [
                '🎓',
                'Marathon Scholar',
                'Pejuang Maraton',
                'Answer at least 250 practice questions.',
                'Jawab sekurang-kurangnya 250 soalan latihan.',
            ],
        ];
    }

    /** Check all badges for a user, save new ones, return the keys newly earned. */
    public static function check($user): array
    {
        $already = UserAchievement::where('user_id', $user->id)->pluck('badge_key')->all();

        $sessions = PracticeSession::where('user_id', $user->id)
            ->where('is_completed', 1)
            ->orderBy('id')
            ->get();

        $sessionIds = PracticeSession::where('user_id', $user->id)->pluck('id');
        $answers = PracticeAnswer::whereIn('practice_session_id', $sessionIds)->orderBy('id')->get();

        // Longest run of correct answers
        $best = 0;
        $run = 0;
        foreach ($answers as $a) {
            $run = $a->is_correct ? $run + 1 : 0;
            $best = max($best, $run);
        }

        $unlocks = LevelUnlock::where('user_id', $user->id)->pluck('difficulty');
        $totalTopics = Topic::count();
        $masteredTopicsCount = $sessions
            ->filter(fn ($s) => (float) $s->score >= 75)
            ->pluck('topic_id')
            ->unique()
            ->count();

        $earned = [
            'first_session' => $sessions->count() >= 3,
            'perfect_score' => $sessions->contains(function ($s) {
                return (float) $s->score >= 100 && (int) $s->total_questions >= 8;
            }),
            'high_scorer' => $sessions->where('score', '>=', 85)->count() >= 3,
            'streak_5' => $best >= 8,
            'streak_10' => $best >= 15,
            'unlock_medium' => $unlocks->contains('medium') && $sessions->where('difficulty', 'medium')->count() >= 1,
            'unlock_hard' => $unlocks->contains('hard') && $sessions->where('difficulty', 'hard')->count() >= 1,
            'all_topics' => $totalTopics > 0 && $masteredTopicsCount >= $totalTopics,
            'questions_50' => $answers->count() >= 100,
            'questions_100' => $answers->count() >= 250,
        ];

        $new = [];
        foreach ($earned as $key => $ok) {
            if ($ok && !in_array($key, $already)) {
                UserAchievement::create([
                    'user_id' => $user->id,
                    'badge_key' => $key,
                    'earned_at' => now(),
                ]);
                $new[] = $key;
            }
        }

        return $new;
    }
}
