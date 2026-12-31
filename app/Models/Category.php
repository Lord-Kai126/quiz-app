<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A category added by the admin. The built-in ones are in config/quiz.php. */
class Category extends Model
{
    protected $fillable = ['slug', 'name_en', 'name_km'];

    /** All categories split in two: group key => [slug => English name]. */
    public static function groups(): array
    {
        $groups = ['khmer' => [], 'general' => []];

        foreach (config('quiz.categories') as $slug => $names) {
            // Added categories count as Khmer when the admin gave them a Khmer name.
            $khmer = in_array($slug, ['history', 'angkor', 'geography', 'culture', 'food'], true)
                || (str_starts_with($slug, 'custom-') && $names['km'] !== $names['en']);

            $groups[$khmer ? 'khmer' : 'general'][$slug] = $names['en'];
        }

        return $groups;
    }
}
