<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class KhmerQuestionSeeder extends Seeder
{
    public function run(): void
    {
        // [category, English question, [4 English options], correct option (1-4), Khmer question, [4 Khmer options]]
        $rows = [
            ['history', 'In which year did Cambodia gain independence from France?', ['1863', '1953', '1970', '1979'], 2,
                'កម្ពុជាទទួលបានឯករាជ្យពីបារាំងនៅឆ្នាំណា?', ['១៨៦៣', '១៩៥៣', '១៩៧០', '១៩៧៩']],
            ['history', 'Which king led Cambodia\'s campaign for independence from France?', ['Lon Nol', 'Sisowath', 'Norodom Sihanouk', 'Ang Duong'], 3,
                'តើព្រះមហាក្សត្រអង្គណាដឹកនាំការទាមទារឯករាជ្យពីបារាំង?', ['លន់ នល់', 'ព្រះបាទស៊ីសុវត្ថិ', 'ព្រះបាទនរោត្តម សីហនុ', 'ព្រះអង្គឌួង']],
            ['history', 'What was the name of the empire that built Angkor?', ['Champa Empire', 'Khmer Empire', 'Ayutthaya Kingdom', 'Srivijaya Empire'], 2,
                'តើចក្រភពអ្វីដែលបានកសាងអង្គរ?', ['ចក្រភពចំប៉ា', 'ចក្រភពខ្មែរ', 'ព្រះរាជាណាចក្រអយុធ្យា', 'ចក្រភពស្រីវិជ័យ']],

            ['angkor', 'Which king built Angkor Wat?', ['Suryavarman II', 'Jayavarman VII', 'Yasovarman I', 'Jayavarman II'], 1,
                'តើព្រះមហាក្សត្រអង្គណាបានកសាងប្រាសាទអង្គរវត្ត?', ['ព្រះបាទសូរ្យវរ្ម័នទី២', 'ព្រះបាទជ័យវរ្ម័នទី៧', 'ព្រះបាទយសោវរ្ម័នទី១', 'ព្រះបាទជ័យវរ្ម័នទី២']],
            ['angkor', 'Angkor Wat was originally built as a temple for which god?', ['Shiva', 'Brahma', 'Vishnu', 'Buddha'], 3,
                'ប្រាសាទអង្គរវត្តត្រូវបានកសាងឡើងដំបូងដើម្បីឧទ្ទិសដល់ព្រះអង្គណា?', ['ព្រះឥសូរ', 'ព្រះព្រហ្ម', 'ព្រះវិស្ណុ', 'ព្រះពុទ្ធ']],
            ['angkor', 'Which temple is famous for its many giant stone faces?', ['Ta Prohm', 'Banteay Srei', 'Preah Vihear', 'Bayon'], 4,
                'តើប្រាសាទមួយណាល្បីដោយមានមុខថ្មយក្សជាច្រើន?', ['តាព្រហ្ម', 'បន្ទាយស្រី', 'ព្រះវិហារ', 'បាយ័ន']],

            ['geography', 'What is the capital city of Cambodia?', ['Siem Reap', 'Phnom Penh', 'Battambang', 'Sihanoukville'], 2,
                'តើរាជធានីនៃប្រទេសកម្ពុជាមានឈ្មោះអ្វី?', ['សៀមរាប', 'ភ្នំពេញ', 'បាត់ដំបង', 'ព្រះសីហនុ']],
            ['geography', 'Which lake is the largest freshwater lake in Southeast Asia?', ['Boeung Kak', 'Yeak Laom', 'Tonle Sap', 'Baray'], 3,
                'តើបឹងមួយណាជាបឹងទឹកសាបធំជាងគេនៅអាស៊ីអាគ្នេយ៍?', ['បឹងកក់', 'បឹងយក្សឡោម', 'បឹងទន្លេសាប', 'បារាយណ៍']],
            ['geography', 'Which major river flows through Cambodia from north to south?', ['Irrawaddy', 'Chao Phraya', 'Red River', 'Mekong'], 4,
                'តើទន្លេធំមួយណាហូរកាត់ប្រទេសកម្ពុជាពីខាងជើងទៅខាងត្បូង?', ['ទន្លេអៀរ៉ាវ៉ាឌី', 'ទន្លេចៅផ្រាយ៉ា', 'ទន្លេក្រហម', 'ទន្លេមេគង្គ']],

            ['culture', 'In which month is Khmer New Year usually celebrated?', ['January', 'April', 'July', 'October'], 2,
                'បុណ្យចូលឆ្នាំខ្មែរត្រូវបានប្រារព្ធជាធម្មតានៅខែណា?', ['មករា', 'មេសា', 'កក្កដា', 'តុលា']],
            ['culture', 'Which classical dance is Cambodia most famous for?', ['Apsara dance', 'Ballet', 'Flamenco', 'Kabuki'], 1,
                'តើរបាំបុរាណមួយណាដែលកម្ពុជាល្បីជាងគេ?', ['របាំអប្សរា', 'របាំបាឡេ', 'របាំហ្វ្លាមេនកូ', 'របាំកាប៊ូគី']],
            ['culture', 'The Water Festival (Bon Om Touk) marks the reversal of the flow of which river?', ['Mekong', 'Bassac', 'Tonle Sap', 'Sangker'], 3,
                'បុណ្យអុំទូកត្រូវនឹងពេលទឹកទន្លេមួយណាហូរបញ្ច្រាស?', ['ទន្លេមេគង្គ', 'ទន្លេបាសាក់', 'ទន្លេសាប', 'ទន្លេស្ទឹងសង្កែ']],

            ['food', 'Which dish is considered Cambodia\'s national dish?', ['Pad Thai', 'Tom Yum', 'Sushi', 'Fish amok'], 4,
                'តើម្ហូបមួយណាត្រូវបានចាត់ទុកថាជាម្ហូបជាតិរបស់កម្ពុជា?', ['ផាតថៃ', 'តុំយុំ', 'ស៊ូស៊ី', 'អាម៉ុកត្រី']],
            ['food', 'Num banh chok noodles are made from what?', ['Wheat', 'Rice', 'Potato', 'Corn'], 2,
                'តើនំបញ្ចុកធ្វើពីអ្វី?', ['ស្រូវសាលី', 'អង្ករ', 'ដំឡូងបារាំង', 'ពោត']],
            ['food', 'Prahok, a Khmer staple, is made from what?', ['Soybeans', 'Beef', 'Fish', 'Vegetables'], 3,
                'តើប្រហុកធ្វើពីអ្វី?', ['សណ្តែកសៀង', 'សាច់គោ', 'ត្រី', 'បន្លែ']],
        ];

        foreach ($rows as [$category, $q, $o, $correct, $qKm, $oKm]) {
            Question::updateOrCreate(['question' => $q], [
                'category' => $category,
                'option_1' => $o[0], 'option_2' => $o[1], 'option_3' => $o[2], 'option_4' => $o[3],
                'correct_option' => $correct,
                'question_km' => $qKm,
                'option_1_km' => $oKm[0], 'option_2_km' => $oKm[1], 'option_3_km' => $oKm[2], 'option_4_km' => $oKm[3],
            ]);
        }
    }
}
