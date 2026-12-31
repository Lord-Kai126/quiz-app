<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        // [question, option 1, option 2, option 3, option 4, correct option number]
        $rows = [
            ['What is the capital city of Australia?', 'Sydney', 'Canberra', 'Melbourne', 'Perth', 2],
            ['Which planet is the largest in our solar system?', 'Saturn', 'Neptune', 'Jupiter', 'Earth', 3],
            ['Who painted the Mona Lisa?', 'Leonardo da Vinci', 'Michelangelo', 'Raphael', 'Pablo Picasso', 1],
            ['What is the chemical symbol for gold?', 'Ag', 'Gd', 'Go', 'Au', 4],
            ['Which is the largest ocean on Earth?', 'Atlantic Ocean', 'Pacific Ocean', 'Indian Ocean', 'Arctic Ocean', 2],
            ['How many continents are there?', '5', '6', '7', '8', 3],
            ['Who wrote Romeo and Juliet?', 'Charles Dickens', 'William Shakespeare', 'Jane Austen', 'Leo Tolstoy', 2],
            ['What is the hardest natural substance?', 'Gold', 'Iron', 'Diamond', 'Quartz', 3],
            ['What is the smallest prime number?', '0', '1', '2', '3', 3],
            ['In which country is Angkor Wat located?', 'Thailand', 'Vietnam', 'Laos', 'Cambodia', 4],
            ['Which gas do plants absorb from the air for photosynthesis?', 'Oxygen', 'Carbon dioxide', 'Nitrogen', 'Hydrogen', 2],
            ['In which year did World War II end?', '1918', '1939', '1945', '1950', 3],
            ['What is the capital of Japan?', 'Osaka', 'Kyoto', 'Tokyo', 'Nagoya', 3],
            ['Which of these is a flying mammal?', 'Eagle', 'Bat', 'Flying fish', 'Butterfly', 2],
            ['Which is the fastest land animal?', 'Lion', 'Cheetah', 'Horse', 'Leopard', 2],
        ];

        foreach ($rows as [$q, $a, $b, $c, $d, $correct]) {
            Question::updateOrCreate(
                ['question' => $q],
                ['option_1' => $a, 'option_2' => $b, 'option_3' => $c, 'option_4' => $d, 'correct_option' => $correct]
            );
        }
    }
}
