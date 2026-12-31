<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;
use Throwable;

class TriviaImportController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.questions.import', [
            'topics' => array_diff($this->topics(), ['General Knowledge']),
            'preview' => $request->session()->get('trivia_preview', []),
        ]);
    }

    /** Fetch questions and keep them in the session. Nothing is saved yet. */
    public function preview(Request $request)
    {
        $data = $request->validate([
            'amount' => ['required', 'integer', 'between:1,50'],
            'topic' => ['nullable', 'integer'],
            'difficulty' => ['nullable', Rule::in(['easy', 'medium', 'hard'])],
            'type' => ['nullable', Rule::in(['multiple', 'boolean'])],
        ]);

        $request->session()->forget('trivia_preview');

        try {
            $response = Http::timeout(15)->get('https://opentdb.com/api.php', array_filter([
                'amount' => $data['amount'],
                'category' => $data['topic'] ?? null,
                'difficulty' => $data['difficulty'] ?? null,
                'type' => $data['type'] ?? null,
                'encode' => 'url3986',
            ]));
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Could not reach Open Trivia DB. Check your internet connection.');
        }

        $code = $response->json('response_code');

        if ($response->status() === 429 || $code === 5) {
            return back()->withInput()->with('error', 'Too many requests. Wait 5 seconds and try again.');
        }
        if ($code === 1) {
            return back()->withInput()->with('error', 'Not enough questions for these choices. Try a smaller amount.');
        }
        if ($code !== 0) {
            return back()->withInput()->with('error', 'Open Trivia DB returned an error. Try again.');
        }

        $preview = [];

        foreach ($response->json('results') as $item) {
            if (rawurldecode($item['category']) === 'General Knowledge') {
                continue; // only specific topics are imported
            }

            $correct = rawurldecode($item['correct_answer']);
            $options = array_map('rawurldecode', $item['incorrect_answers']);
            $options[] = $correct;
            if ($item['type'] === 'boolean') { // the value is not URL text that needs changing
                $options = ['True', 'False'];
            } else {
                shuffle($options);
            }
            $question = rawurldecode($item['question']);

            $preview[] = [
                'question' => $question,
                'topic' => rawurldecode($item['category']),
                'options' => $options,
                'correct_option' => array_search($correct, $options, true) + 1,
                'exists' => Question::withTrashed()->where('question', $question)->exists(),
            ];
        }

        if (! $preview) {
            return back()->withInput()->with('error', 'No specific-topic questions came back. Press Preview again in 5 seconds.');
        }

        $request->session()->put('trivia_preview', $preview);

        return redirect()->route('admin.questions.import.form')->withInput();
    }

    /** Save only the ticked questions. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'category' => ['required', Rule::in(['auto', ...array_keys(array_diff_key(Category::groups()['general'], ['general' => true]))])],
            'selected' => ['required', 'array'],
            'selected.*' => ['integer'],
        ], ['selected.required' => 'Tick at least one question.']);

        $preview = $request->session()->get('trivia_preview', []);
        $saved = 0;

        foreach ($data['selected'] as $i) {
            $item = $preview[$i] ?? null;

            if (! $item || Question::withTrashed()->where('question', $item['question'])->exists()) {
                continue;
            }

            Question::create([
                'category' => $data['category'] === 'auto'
                    ? config('quiz.trivia')[$item['topic'] ?? ''] ?? 'general'
                    : $data['category'],
                'question' => $item['question'],
                'option_1' => $item['options'][0],
                'option_2' => $item['options'][1],
                'option_3' => $item['options'][2] ?? '',
                'option_4' => $item['options'][3] ?? '',
                'correct_option' => $item['correct_option'],
            ]);
            $saved++;
        }

        $request->session()->forget('trivia_preview');

        return redirect()->route('admin.questions.index')->with('status', "Imported {$saved} questions.");
    }

    /** Open Trivia DB's category list (id => name), cached for a day. */
    private function topics(): array
    {
        if ($topics = Cache::get('trivia_topics')) {
            return $topics;
        }

        try {
            $topics = collect(Http::timeout(10)->get('https://opentdb.com/api_category.php')->json('trivia_categories'))
                ->pluck('name', 'id')->all();
        } catch (Throwable $e) {
            return [];
        }

        if ($topics) {
            Cache::put('trivia_topics', $topics, now()->addDay());
        }

        return $topics;
    }
}
