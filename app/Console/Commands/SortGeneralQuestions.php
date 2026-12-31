<?php

namespace App\Console\Commands;

use App\Models\Question;
use Illuminate\Console\Command;

/** One-time sort of the older General Knowledge questions into topic categories. */
class SortGeneralQuestions extends Command
{
    protected $signature = 'quiz:sort-general';
    protected $description = 'Move older General Knowledge questions into topic categories';

    /** category slug => question ids. Questions not listed stay in General Knowledge. */
    private const TOPICS = [
        'trivia-geography' => [1, 5, 6, 10, 13, 18, 39, 94, 101, 114],
        'trivia-science-nature' => [2, 4, 8, 11, 17, 23, 27, 86, 93, 104, 105, 108, 127],
        'trivia-science-mathematics' => [9],
        'trivia-science-computers' => [28, 111],
        'trivia-science-gadgets' => [112, 115],
        'trivia-art' => [3, 120],
        'trivia-entertainment-books' => [7, 76, 81, 123],
        'trivia-entertainment-film' => [66],
        'trivia-entertainment-television' => [24, 100],
        'trivia-entertainment-video-games' => [26, 62, 71, 83, 107, 126],
        'trivia-history' => [12, 33, 37, 43, 70, 77, 78, 98, 106, 116],
        'trivia-politics' => [19, 119],
        'trivia-animals' => [14, 15],
        'trivia-vehicles' => [21, 32, 72],
        'trivia-sports' => [80],
        'trivia-mythology' => [65],
        'trivia-celebrities' => [25, 87],
    ];

    public function handle(): int
    {
        $total = 0;

        foreach (self::TOPICS as $slug => $ids) {
            $moved = Question::where('category', 'general')->whereNull('question_km')
                ->whereKey($ids)->update(['category' => $slug]);
            $total += $moved;
            $this->line(config("quiz.categories.$slug.en").": $moved");
        }

        $this->info("Moved $total questions.");

        return self::SUCCESS;
    }
}
