<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuestionTrashController extends Controller
{
    /** Move the ticked questions to Deleted questions. */
    public function destroyMany(Request $request)
    {
        $count = Question::whereKey($this->selected($request))->delete();

        return back()->with('status', "Deleted {$count} questions. You can restore them from Deleted questions.");
    }

    public function index()
    {
        return view('admin.questions.trash', [
            'questions' => Question::onlyTrashed()->latest('deleted_at')->paginate(50),
        ]);
    }

    /** Restore the ticked questions, or remove them for good. */
    public function update(Request $request)
    {
        $action = $request->validate(['action' => ['required', Rule::in(['restore', 'remove'])]])['action'];
        $query = Question::onlyTrashed()->whereKey($this->selected($request));
        $count = $action === 'restore' ? $query->restore() : $query->forceDelete();

        return back()->with('status', ($action === 'restore' ? 'Restored ' : 'Permanently deleted ').$count.' questions.');
    }

    private function selected(Request $request): array
    {
        return $request->validate(
            ['selected' => ['required', 'array'], 'selected.*' => ['integer']],
            ['selected.required' => 'Tick at least one question.']
        )['selected'];
    }
}
