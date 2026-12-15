<?php

namespace App\Http\Controllers;

use App\Models\LevelUnlock;
use App\Models\PracticeAnswer;
use App\Models\PracticeSession;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class MistakeReviewController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        $topics = Topic::where('is_active', true)
            ->orderBy('order')
            ->get();

        $completedSessions = PracticeSession::where('user_id', $userId)
            ->where('is_completed', true)
            ->get();

        $unlocks = LevelUnlock::where('user_id', $userId)
            ->get()
            ->groupBy('topic_id');

        // Tentukan tahap yang sudah terbuka / lepas bagi setiap topik
        $passedOrUnlockedLevels = [];
        foreach ($topics as $topic) {
            $levels = ['easy'];

            $unlockedForTopic = ($unlocks->get($topic->id) ?? collect())
                ->pluck('difficulty')
                ->toArray();

            $triedForTopic = $completedSessions
                ->where('topic_id', $topic->id)
                ->pluck('difficulty')
                ->toArray();

            foreach (['medium', 'hard'] as $lvl) {
                if (in_array($lvl, $unlockedForTopic, true) || in_array($lvl, $triedForTopic, true)) {
                    $levels[] = $lvl;
                }
            }

            // Jika student sudah ada sesi selesai pada easy, easy memang sudah lepas/terbuka
            $passedOrUnlockedLevels[$topic->id] = array_values(array_unique($levels));
        }

        $selectedTopicId = $request->input('topic_id');
        $selectedDifficulty = $request->input('difficulty');

        // Ambil semua jawapan salah bagi sesi milik student ini
        $wrongAnswersQuery = PracticeAnswer::with(['question.topic', 'practiceSession'])
            ->where('is_correct', false)
            ->whereHas('practiceSession', function ($query) use ($userId, $selectedTopicId, $selectedDifficulty) {
                $query->where('user_id', $userId);

                if (!empty($selectedTopicId)) {
                    $query->where('topic_id', $selectedTopicId);
                }

                if (!empty($selectedDifficulty) && in_array($selectedDifficulty, ['easy', 'medium', 'hard'], true)) {
                    $query->where('difficulty', $selectedDifficulty);
                }
            })
            ->orderByDesc('created_at')
            ->get();

        // Tapis supaya hanya soalan daripada tahap yang sudah terbuka/lepas untuk topik tersebut dipaparkan
        $filteredByUnlockedLevel = $wrongAnswersQuery->filter(function ($answer) use ($passedOrUnlockedLevels) {
            $session = $answer->practiceSession;
            if (!$session) {
                return false;
            }
            $allowedLevels = $passedOrUnlockedLevels[$session->topic_id] ?? ['easy'];
            return in_array($session->difficulty, $allowedLevels, true);
        });

        // Kumpul ikut question_id supaya student nampak setiap soalan salah sekali (rekod salah terkini + kiraan kali salah)
            $groupedMistakes = $filteredByUnlockedLevel
            ->groupBy('question_id')
            ->map(function ($group) {
                $latest = $group->first();
                $latest->wrong_count = $group->count();
                return $latest;
            })
            ->values();

        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $groupedMistakes->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $mistakes = new LengthAwarePaginator(
            $currentItems,
            $groupedMistakes->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );


        return view('mistakes.index', compact(
            'topics',
            'mistakes',
            'passedOrUnlockedLevels',
            'selectedTopicId',
            'selectedDifficulty'
        ));
    }
}
