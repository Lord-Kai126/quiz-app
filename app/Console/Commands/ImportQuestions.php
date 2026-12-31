<?php

namespace App\Console\Commands;

use App\Models\Question;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ImportQuestions extends Command
{
    protected $signature = 'quiz:import {amount=20}';
    protected $description = 'Import general knowledge questions from Open Trivia DB';

    public function handle(): int
    {
        $response = Http::get('https://opentdb.com/api.php', [
            'amount' => $this->argument('amount'),
            'category' => 9,          // General Knowledge
            'type' => 'multiple',     // 4 answers
            'encode' => 'url3986',
        ]);

        if (! $response->ok() || $response->json('response_code') !== 0) {
            $this->error('Could not fetch questions. Wait 5 seconds and try again.');
            return self::FAILURE;
        }

        foreach ($response->json('results') as $item) {
            $correct = rawurldecode($item['correct_answer']);
            $options = array_map('rawurldecode', $item['incorrect_answers']);
            $options[] = $correct;
            shuffle($options);

            Question::updateOrCreate(
                ['question' => rawurldecode($item['question'])],
                [
                    'option_1' => $options[0],
                    'option_2' => $options[1],
                    'option_3' => $options[2],
                    'option_4' => $options[3],
                    'correct_option' => array_search($correct, $options) + 1,
                ]
            );
        }

        $this->info('Questions imported.');
        return self::SUCCESS;
    }
}