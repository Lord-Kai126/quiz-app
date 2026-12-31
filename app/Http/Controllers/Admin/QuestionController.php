<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $term = '%'.$request->input('q').'%';

        $questions = Question::query()
            ->when($request->filled('q'), fn ($query) => $query->where(
                fn ($w) => $w->where('question', 'like', $term)->orWhere('question_km', 'like', $term)
            ))
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->category))
            ->when(
                ! $request->filled('category') && in_array($request->group, ['khmer', 'general'], true),
                fn ($query) => $query->whereIn('category', array_keys(Category::groups()[$request->group]))
            )
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.questions.index', ['questions' => $questions]);
    }

    public function create()
    {
        return view('admin.questions.form', ['question' => new Question(['correct_option' => 1])]);
    }

    public function store(Request $request)
    {
        Question::create($request->validate($this->rules($request)));

        return redirect()->route('admin.questions.index')->with('status', 'Question added.');
    }

    public function edit(Question $question)
    {
        return view('admin.questions.form', ['question' => $question]);
    }

    public function update(Request $request, Question $question)
    {
        $question->update($request->validate($this->rules($request)));

        return redirect()->route('admin.questions.index')->with('status', 'Question updated.');
    }

    public function destroy(Question $question)
    {
        $question->delete();

        return redirect()->route('admin.questions.index')->with('status', 'Question deleted.');
    }

    private function rules(Request $request): array
    {
        // Options 3 and 4 may both be empty (True/False). The correct answer must be a filled one.
        $four = $request->filled('option_3') || $request->filled('option_4');
        $khmer = $request->filled('question_km');

        return [
            'category' => ['required', Rule::in(array_keys(config('quiz.categories')))],
            'question' => ['required', 'string', 'max:500'],
            'option_1' => ['required', 'string', 'max:255'],
            'option_2' => ['required', 'string', 'max:255'],
            'option_3' => [Rule::requiredIf($four), 'nullable', 'string', 'max:255'],
            'option_4' => [Rule::requiredIf($four), 'nullable', 'string', 'max:255'],
            'correct_option' => ['required', 'integer', 'between:1,'.($four ? 4 : 2)],
            // Khmer is optional, but if one Khmer field is filled, all must be.
            'question_km' => ['nullable', 'string', 'max:500', 'required_with:option_1_km,option_2_km,option_3_km,option_4_km'],
            'option_1_km' => ['nullable', 'string', 'max:255', 'required_with:question_km'],
            'option_2_km' => ['nullable', 'string', 'max:255', 'required_with:question_km'],
            'option_3_km' => [Rule::requiredIf($khmer && $four), 'nullable', 'string', 'max:255'],
            'option_4_km' => [Rule::requiredIf($khmer && $four), 'nullable', 'string', 'max:255'],
        ];
    }
}
