<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories', [
            'custom' => Category::all()->keyBy('slug'),
            'counts' => Question::selectRaw('category, count(*) as total')->groupBy('category')->pluck('total', 'category'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name_en' => ['required', 'string', 'max:60', function ($attribute, $value, $fail) {
                $names = array_map(fn ($c) => Str::lower($c['en']), config('quiz.categories'));

                if (in_array(Str::lower($value), $names, true)) {
                    $fail('A category with this name already exists.');
                }
            }],
            'name_km' => ['nullable', 'string', 'max:60'],
        ]);

        Category::create($data + ['slug' => 'custom-'.Str::lower((string) Str::ulid())]);

        return back()->with('status', 'Category added.');
    }

    public function destroy(Category $category)
    {
        // Deleted questions count too, because they can still be restored.
        if (Question::withTrashed()->where('category', $category->slug)->exists()) {
            return back()->with('error', 'This category still has questions (check Deleted questions too). Move or remove them first.');
        }

        $category->delete();

        return back()->with('status', 'Category deleted.');
    }
}
