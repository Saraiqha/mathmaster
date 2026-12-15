<?php

namespace App\Http\Controllers;

use App\Models\LevelUnlock;
use App\Models\PracticeSession;
use App\Models\Question;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomPracticeController extends Controller
{
    private function getUnlockedLevelsByTopic(int $userId, $topics): array
    {
        $completedSessions = PracticeSession::where('user_id', $userId)
            ->where('is_completed', true)
            ->get();

        $unlocks = LevelUnlock::where('user_id', $userId)
            ->get()
            ->groupBy('topic_id');

        $result = [];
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

            $result[$topic->id] = array_values(array_unique($levels));
        }

        return $result;
    }

    public function create()
    {
        $userId = Auth::id();
        $topics = Topic::where('is_active', true)->orderBy('order')->get();
        $unlockedByTopic = $this->getUnlockedLevelsByTopic($userId, $topics);

        $allUnlockedLevels = collect($unlockedByTopic)
            ->flatten()
            ->unique()
            ->values()
            ->all();

        return view('challenge.create', compact(
            'topics',
            'unlockedByTopic',
            'allUnlockedLevels'
        ));
    }

    public function start(Request $request)
    {
        $userId = Auth::id();
        $topics = Topic::where('is_active', true)->orderBy('order')->get();
        $unlockedByTopic = $this->getUnlockedLevelsByTopic($userId, $topics);

        $validated = $request->validate([
            'topic_ids' => ['required', 'array', 'min:1'],
            'topic_ids.*' => ['integer', 'exists:topics,id'],
            'difficulties' => ['required', 'array', 'min:1'],
            'difficulties.*' => ['in:easy,medium,hard'],
            'question_type' => ['nullable', 'in:all,mcq,true_false,numerical,multiple_response'],
            'count' => ['required', 'integer', 'min:5', 'max:25'],
        ]);

        $selectedTopicIds = array_values(array_unique(array_map('intval', $validated['topic_ids'])));
        $selectedDifficulties = array_values(array_unique($validated['difficulties']));
        $questionType = $validated['question_type'] ?? 'all';
        $targetCount = (int) $validated['count'];

        // Tapis supaya hanya tahap yang memang sudah terbuka/lepas bagi topik terpilih digunakan
        $validPairs = [];
        foreach ($selectedTopicIds as $tid) {
            $allowedForTopic = $unlockedByTopic[$tid] ?? ['easy'];
            foreach ($selectedDifficulties as $diff) {
                if (in_array($diff, $allowedForTopic, true)) {
                    $validPairs[] = ['topic_id' => $tid, 'difficulty' => $diff];
                }
            }
        }

        if (empty($validPairs)) {
            return back()
                ->withInput()
                ->withErrors(['difficulties' => 'None of the selected difficulty levels are unlocked yet for the chosen topic(s).']);
        }

        $query = Question::where('is_active', true)
            ->where(function ($q) use ($validPairs) {
                foreach ($validPairs as $idx => $pair) {
                    $method = $idx === 0 ? 'where' : 'orWhere';
                    $q->{$method}(function ($sub) use ($pair) {
                        $sub->where('topic_id', $pair['topic_id'])
                            ->where('difficulty', $pair['difficulty']);
                    });
                }
            });

        if ($questionType !== 'all') {
            $query->where('type', $questionType);
        }

        $questions = $query->inRandomOrder()->limit($targetCount)->get();

        if ($questions->isEmpty()) {
            return back()
                ->withInput()
                ->withErrors(['count' => 'No active questions match your selected topic, unlocked level, and question type.']);
        }

        // Gunakan topik pertama & tahap tertinggi/pertama yang dipilih sebagai metadata sesi
        $primaryTopicId = $validPairs[0]['topic_id'];
        $difficultyPriority = ['hard' => 3, 'medium' => 2, 'easy' => 1];
        usort($selectedDifficulties, fn ($a, $b) => ($difficultyPriority[$b] ?? 0) <=> ($difficultyPriority[$a] ?? 0));
        $primaryDifficulty = $selectedDifficulties[0];

        $session = PracticeSession::create([
            'user_id' => $userId,
            'topic_id' => $primaryTopicId,
            'difficulty' => $primaryDifficulty,
            'total_questions' => $questions->count(),
            'correct_answers' => 0,
            'score' => 0,
            'is_completed' => false,
        ]);

        session(['practice_questions' => $questions->pluck('id')->toArray()]);
        session(['practice_session_id' => $session->id]);
        session(['practice_current' => 0]);
        session(['practice_streak' => 0]);
        session(['practice_points' => 0]);

        return redirect()->route('practice.question', ['session' => $session->id]);
    }
}
