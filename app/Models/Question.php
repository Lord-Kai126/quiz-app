<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category', 'question', 'option_1', 'option_2', 'option_3', 'option_4', 'correct_option',
        'question_km', 'option_1_km', 'option_2_km', 'option_3_km', 'option_4_km',
    ];

    protected $casts = ['correct_option' => 'integer'];

    /** Questions for a category ('all' for every category) that exist in the language. */
    public function scopeForQuiz($query, string $category, string $locale)
    {
        return $query
            ->when($category === 'general-all', fn ($q) => $q->whereIn('category', array_values(config('quiz.trivia'))))
            ->when(! in_array($category, ['all', 'general-all'], true), fn ($q) => $q->where('category', $category))
            ->when($locale === 'km', fn ($q) => $q->whereNotNull('question_km'));
    }

    /** $question->question returns the Khmer text when the site is in Khmer and a translation exists. */
    protected function question(): Attribute
    {
        return Attribute::get(fn ($value) => $this->useKhmer() ? $this->attributes['question_km'] : $value);
    }

    /** True/False questions leave options 3 and 4 empty. */
    protected function option3(): Attribute
    {
        return Attribute::set(fn ($value) => $value ?? '');
    }

    protected function option4(): Attribute
    {
        return Attribute::set(fn ($value) => $value ?? '');
    }

    /** The answers keyed 1 to 4 (1 to 2 for True/False), in the current language. */
    public function options(): array
    {
        $suffix = $this->useKhmer() ? '_km' : '';

        return array_filter([
            1 => $this->attributes["option_1{$suffix}"],
            2 => $this->attributes["option_2{$suffix}"],
            3 => $this->attributes["option_3{$suffix}"],
            4 => $this->attributes["option_4{$suffix}"],
        ], fn ($option) => filled($option));
    }

    private function useKhmer(): bool
    {
        return app()->getLocale() === 'km' && ! empty($this->attributes['question_km']);
    }
}
