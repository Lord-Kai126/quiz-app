<?php

// Open Trivia DB topics. These questions are English only and get their own categories.
$topics = [
    'Entertainment: Books', 'Entertainment: Film', 'Entertainment: Music',
    'Entertainment: Musicals & Theatres', 'Entertainment: Television',
    'Entertainment: Video Games', 'Entertainment: Board Games', 'Science & Nature',
    'Science: Computers', 'Science: Mathematics', 'Mythology', 'Sports', 'Geography',
    'History', 'Politics', 'Art', 'Celebrities', 'Animals', 'Vehicles',
    'Entertainment: Comics', 'Science: Gadgets',
    'Entertainment: Japanese Anime & Manga', 'Entertainment: Cartoon & Animations',
];

// Quiz categories: slug => name in each language.
$categories = [
    'history'   => ['en' => 'History', 'km' => 'ប្រវត្តិសាស្ត្រ'],
    'angkor'    => ['en' => 'Angkor & Temples', 'km' => 'អង្គរ និងប្រាសាទ'],
    'geography' => ['en' => 'Geography', 'km' => 'ភូមិសាស្ត្រ'],
    'culture'   => ['en' => 'Culture & Traditions', 'km' => 'វប្បធម៌ និងប្រពៃណី'],
    'food'      => ['en' => 'Khmer Food', 'km' => 'អាហារខ្មែរ'],
    'general'   => ['en' => 'Other General Knowledge', 'km' => 'ចំណេះដឹងទូទៅ'],
];

$trivia = ['General Knowledge' => 'general']; // topic name => category slug

foreach ($topics as $topic) {
    $slug = 'trivia-'.trim(preg_replace('/[^a-z]+/', '-', strtolower($topic)), '-');
    $label = in_array($topic, ['History', 'Geography'], true) ? "$topic (Trivia)" : $topic;

    $categories[$slug] = ['en' => $label, 'km' => $label];
    $trivia[$topic] = $slug;
}

return [
    'categories' => $categories,
    'trivia' => $trivia,
];
