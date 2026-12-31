<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Setting;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    private const GRACE_SECONDS = 2; // allows for network delay

    /** Seconds per question. The admin sets these on the Settings page. */
    private function seconds(): int
    {
        return app()->getLocale() === 'km'
            ? Setting::seconds('timer_km', 25)
            : Setting::seconds('timer_en', 15);
    }

    public function home()
    {
        $locale = app()->getLocale();
        $categories = [];

        foreach (config('quiz.categories') as $slug => $names) {
            $count = Question::forQuiz($slug, $locale)->count();
            if ($count > 0) { // hide categories with no questions in this language
                $categories[$slug] = ['label' => $names[$locale], 'count' => $count];
            }
        }

        // Open Trivia topics are shown inside General Knowledge.
        $topics = array_intersect_key($categories, array_flip(config('quiz.trivia')));
        unset($topics['general']);
        $categories = array_diff_key($categories, $topics);

        $generalTotal = Question::forQuiz('general-all', $locale)->count();
        if ($topics && ! isset($categories['general'])) { // only topics have questions
            $categories['general'] = ['label' => config("quiz.categories.general.$locale"), 'count' => 0];
        }

        return view('quiz.start', [
            'categories' => $categories,
            'topics' => $topics,
            'generalTotal' => $generalTotal,
            'total' => Question::forQuiz('all', $locale)->count(),
            'seconds' => $this->seconds(),
        ]);
    }

    public function begin(Request $request)
    {
        $category = (string) $request->input('category', 'all');
        if (! in_array($category, ['all', 'general-all'], true) && ! isset(config('quiz.categories')[$category])) {
            $category = 'all';
        }

        if (! Question::forQuiz($category, app()->getLocale())->exists()) {
            return redirect()->route('quiz.home')->withErrors(__('No questions in this category yet.'));
        }

        $request->session()->put('quiz', [
            'category' => $category, 'answers' => [], 'current' => null, 'started_at' => null,
        ]);

        return redirect()->route('quiz.question');
    }

    public function question(Request $request)
    {
        $quiz = $request->session()->get('quiz');
        if (! $quiz) {
            return redirect()->route('quiz.home');
        }

        $question = $quiz['current'] ? Question::find($quiz['current']) : null;

        // Pick a random unanswered question from the chosen category.
        if (! $question) {
            $question = Question::forQuiz($quiz['category'], app()->getLocale())
                ->whereNotIn('id', array_column($quiz['answers'], 'id'))
                ->inRandomOrder()->first();

            if (! $question) {
                return redirect()->route('quiz.result'); // nothing left to ask
            }

            $quiz['current'] = $question->id;
            $quiz['started_at'] = time();
            $request->session()->put('quiz', $quiz);
        }

        $limit = $this->seconds();

        return view('quiz.question', [
            'question' => $question,
            'number' => count($quiz['answers']) + 1,
            'score' => $this->score($quiz),
            'answered' => count($quiz['answers']),
            'remaining' => max(0, $limit - (time() - $quiz['started_at'])),
            'limit' => $limit,
        ]);
    }

    public function answer(Request $request)
    {
        $quiz = $request->session()->get('quiz');
        if (! $quiz || ! $quiz['current']) {
            return redirect()->route('quiz.question');
        }

        $question = Question::findOrFail($quiz['current']);
        $choice = (int) $request->input('choice');
        $elapsed = time() - ($quiz['started_at'] ?? time());

        if ($choice < 1 || $choice > 4 || $elapsed > $this->seconds() + self::GRACE_SECONDS) {
            $choice = null; // no choice or too late counts as unanswered
        }

        $quiz['answers'][] = [
            'id' => $question->id,
            'choice' => $choice,
            'correct' => $choice === $question->correct_option,
        ];
        $quiz['current'] = null;
        $quiz['started_at'] = null;
        $request->session()->put('quiz', $quiz);

        return redirect()->route('quiz.feedback');
    }

    public function feedback(Request $request)
    {
        $quiz = $request->session()->get('quiz');
        if (! $quiz || empty($quiz['answers'])) {
            return redirect()->route('quiz.question');
        }

        $answer = end($quiz['answers']);

        return view('quiz.feedback', [
            'question' => Question::findOrFail($answer['id']),
            'answer' => $answer,
            'score' => $this->score($quiz),
            'answered' => count($quiz['answers']),
        ]);
    }

    public function finish(Request $request)
    {
        $quiz = $request->session()->get('quiz');
        if ($quiz) {
            $quiz['current'] = null; // an unanswered question is not counted
            $quiz['started_at'] = null;
            $request->session()->put('quiz', $quiz);
        }

        return redirect()->route('quiz.result');
    }

    public function result(Request $request)
    {
        $quiz = $request->session()->get('quiz');
        if (! $quiz) {
            return redirect()->route('quiz.home');
        }

        $questions = Question::whereIn('id', array_column($quiz['answers'], 'id'))->get()->keyBy('id');
        $review = [];

        foreach ($quiz['answers'] as $answer) {
            $question = $questions[$answer['id']] ?? null;
            if (! $question) {
                continue;
            }

            $options = $question->options();
            $review[] = [
                'question' => $question->question,
                'chosen' => $answer['choice'] ? $options[$answer['choice']] : null,
                'correct' => $options[$question->correct_option],
                'is_correct' => $answer['correct'],
            ];
        }

        return view('quiz.result', [
            'score' => $this->score($quiz),
            'total' => count($quiz['answers']),
            'review' => $review,
        ]);
    }

    private function score(array $quiz): int
    {
        return count(array_filter($quiz['answers'], fn ($a) => $a['correct']));
    }
}
