<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Unit;
use App\Models\Vocabulary;
use App\Models\ReadingPassage;
use App\Models\Quiz;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Administrator
        User::updateOrCreate(
            ['email' => 'admin@alhikmah.sch.id'],
            [
                'name' => 'Admin Al-Hikmah',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        // Core E-Module Dataset
        $unitsData = [
            'unit-1' => [
                'title' => 'Unit 1: Daily Activities',
                'sort_order' => 1,
                'vocab' => [
                    ['word' => 'Wake up', 'part_of_speech' => 'verb', 'meaning' => 'Bangun tidur', 'example' => 'I wake up at 4:30 AM every morning for Subuh prayer.'],
                    ['word' => 'Sweep', 'part_of_speech' => 'verb', 'meaning' => 'Menyapu', 'example' => 'Students sweep the dormitory floor to keep it clean.'],
                    ['word' => 'Recite', 'part_of_speech' => 'verb', 'meaning' => 'Membaca / Menghafal (Al-Quran)', 'example' => 'We recite the Holy Quran after Maghrib prayer.'],
                    ['word' => 'Dormitory', 'part_of_speech' => 'noun', 'meaning' => 'Asrama', 'example' => 'The dormitory is clean and tidy.'],
                    ['word' => 'Congregation', 'part_of_speech' => 'noun', 'meaning' => 'Jama\'ah', 'example' => 'We perform five times obligatory prayers in congregation.']
                ],
                'passage' => [
                    'title' => 'A Day in Pondok Modern Al-Hikmah',
                    'text' => 'Life in the **dormitory** at Pondok Modern Al-Hikmah Utan is full of discipline and learning. Every morning, students **wake up** early at 4:30 AM to perform the Subuh prayer in **congregation**. After that, they clean their rooms and **sweep** the hallways together to maintain cleanliness. In the evening, after the Maghrib prayer, students gather in the mosque to **recite** the Holy Quran and memorize new vocabulary words. This daily routine helps them build strong character and good habits.'
                ],
                'quiz' => [
                    [
                        'question' => 'What time do the students wake up in the morning?',
                        'options' => ['At 6:00 AM', 'At 4:30 AM', 'At 5:30 AM', 'At 7:00 AM'],
                        'answer' => 1,
                        'explanation' => 'According to the text, students wake up early at 4:30 AM to perform the Subuh prayer.'
                    ],
                    [
                        'question' => 'What do the students sweep to maintain cleanliness?',
                        'options' => ['The school yard', 'The dormitory hallways', 'The football field', 'The library'],
                        'answer' => 1,
                        'explanation' => 'The text states that they clean their rooms and sweep the hallways together.'
                    ],
                    [
                        'question' => 'Where do students recite the Holy Quran after Maghrib prayer?',
                        'options' => ['In the classroom', 'In the canteen', 'In the mosque', 'In the laboratory'],
                        'answer' => 2,
                        'explanation' => 'According to the text, students gather in the mosque to recite the Holy Quran.'
                    ],
                    [
                        'question' => 'What is the English word for \'Asrama\'?',
                        'options' => ['Library', 'Mosque', 'Dormitory', 'Classroom'],
                        'answer' => 2,
                        'explanation' => '\'Dormitory\' is the English word for \'Asrama\'.'
                    ],
                    [
                        'question' => 'What does the word \'Congregation\' mean in Indonesian?',
                        'options' => ['Membaca', 'Jama\'ah', 'Disiplin', 'Mandiri'],
                        'answer' => 1,
                        'explanation' => '\'Congregation\' means \'Jama\'ah\' (performing prayers together).'
                    ]
                ]
            ],
            'unit-2' => [
                'title' => 'Unit 2: Academic Life',
                'sort_order' => 2,
                'vocab' => [
                    ['word' => 'Classroom', 'part_of_speech' => 'noun', 'meaning' => 'Ruang kelas', 'example' => 'Our classroom has a whiteboard, a projector, and comfortable chairs.'],
                    ['word' => 'Discuss', 'part_of_speech' => 'verb', 'meaning' => 'Mendiskusikan', 'example' => 'Students love to discuss interesting topics during class.'],
                    ['word' => 'Assignment', 'part_of_speech' => 'noun', 'meaning' => 'Tugas', 'example' => 'The teacher gave us an assignment to write an essay in English.'],
                    ['word' => 'Library', 'part_of_speech' => 'noun', 'meaning' => 'Perpustakaan', 'example' => 'You can find various reference books and Islamic literature in the library.'],
                    ['word' => 'Exams', 'part_of_speech' => 'noun', 'meaning' => 'Ujian', 'example' => 'We must study hard before final exams start.']
                ],
                'passage' => [
                    'title' => 'Pursuing Knowledge in Class',
                    'text' => 'Academic life at Pondok Modern Al-Hikmah is both challenging and exciting. Inside the **classroom**, students are encouraged to actively **discuss** science, language, and Islamic theology. Every week, the teachers assign an **assignment** to check students\' understanding of the material. To complete their homework, students often visit the school **library** to read reference books and search for reliable sources. When the final **exams** arrive, they study diligently, hoping to pass with flying colors and make their parents proud.'
                ],
                'quiz' => [
                    [
                        'question' => 'What are students encouraged to do inside the classroom?',
                        'options' => ['Play games', 'Sleep', 'Actively discuss science, language, and Islamic theology', 'Eat lunch'],
                        'answer' => 2,
                        'explanation' => 'The text mentions that inside the classroom, students are encouraged to actively discuss science, language, and Islamic theology.'
                    ],
                    [
                        'question' => 'Where do students go to read reference books for their homework?',
                        'options' => ['The canteen', 'The library', 'The dormitory', 'The sports hall'],
                        'answer' => 1,
                        'explanation' => 'According to the text, students often visit the school library to read reference books.'
                    ],
                    [
                        'question' => 'What is given to students every week to check their understanding?',
                        'options' => ['A gift', 'An assignment', 'A vacation', 'A textbook'],
                        'answer' => 1,
                        'explanation' => 'The text states that every week, teachers assign an assignment to check students\' understanding.'
                    ],
                    [
                        'question' => 'What is the meaning of \'Discuss\'?',
                        'options' => ['Membaca', 'Mendiskusikan', 'Menulis', 'Mendengarkan'],
                        'answer' => 1,
                        'explanation' => '\'Discuss\' translates to \'Mendiskusikan\'.'
                    ],
                    [
                        'question' => 'Why do students study diligently when the exams arrive?',
                        'options' => ['To play games', 'To go home early', 'To pass with flying colors and make parents proud', 'To avoid homework'],
                        'answer' => 2,
                        'explanation' => 'The text says they study diligently, hoping to pass with flying colors and make their parents proud.'
                    ]
                ]
            ],
            'unit-3' => [
                'title' => 'Unit 3: Technology',
                'sort_order' => 3,
                'vocab' => [
                    ['word' => 'Computer', 'part_of_speech' => 'noun', 'meaning' => 'Komputer', 'example' => 'The computer lab is equipped with modern PCs for student practice.'],
                    ['word' => 'Internet', 'part_of_speech' => 'noun', 'meaning' => 'Internet', 'example' => 'We use the internet to access digital learning materials.'],
                    ['word' => 'Digital', 'part_of_speech' => 'adjective', 'meaning' => 'Digital (elektronik)', 'example' => 'The school library has a digital catalog for e-books.'],
                    ['word' => 'Software', 'part_of_speech' => 'noun', 'meaning' => 'Perangkat lunak', 'example' => 'We learn how to use word processing software in class.'],
                    ['word' => 'Online', 'part_of_speech' => 'adjective/adverb', 'meaning' => 'Daring (dalam jaringan)', 'example' => 'Students can take online quizzes to test their knowledge.']
                ],
                'passage' => [
                    'title' => 'Technology in Modern Islamic Education',
                    'text' => 'Even as a traditional boarding school, Pondok Modern Al-Hikmah embraces modern technology. In the lab, students learn how to operate a **computer** and navigate the **internet** safely for research. The school provides a **digital** library system, allowing students to read classic Islamic texts alongside science e-books. During IT classes, they are introduced to standard **software** tools like spreadsheet and coding basics. The boarding school also hosts an **online** platform for student quizzes and reports, preparing them for a tech-driven future.'
                ],
                'quiz' => [
                    [
                        'question' => 'What do students learn to operate in the laboratory?',
                        'options' => ['A microscope', 'A computer', 'A smart television', 'A printing machine'],
                        'answer' => 1,
                        'explanation' => 'The text states that in the lab, students learn how to operate a computer.'
                    ],
                    [
                        'question' => 'How do students read classic Islamic texts and science e-books?',
                        'options' => ['Through newspapers', 'Using the digital library system', 'By buying them at the market', 'By printing them out'],
                        'answer' => 1,
                        'explanation' => 'The text mentions the school provides a digital library system, allowing students to read classic Islamic texts alongside science e-books.'
                    ],
                    [
                        'question' => 'What kind of software tools are students introduced to in IT classes?',
                        'options' => ['Gaming software', 'Video editors', 'Spreadsheet and coding basics', 'Hacking software'],
                        'answer' => 2,
                        'explanation' => 'According to the passage, they are introduced to standard software tools like spreadsheet and coding basics.'
                    ],
                    [
                        'question' => 'What is the meaning of the word \'Online\'?',
                        'options' => ['Mati', 'Offline', 'Daring (dalam jaringan)', 'Mengunduh'],
                        'answer' => 2,
                        'explanation' => '\'Online\' translates to \'Daring\' or \'Dalam Jaringan\' in Indonesian.'
                    ],
                    [
                        'question' => 'Why does the boarding school embrace technology?',
                        'options' => ['To play video games all day', 'To replace traditional teachers', 'To prepare students for a tech-driven future', 'To make students stay awake'],
                        'answer' => 2,
                        'explanation' => 'The text states that using these tools is \'preparing them for a tech-driven future\'.'
                    ]
                ]
            ],
            'unit-4' => [
                'title' => 'Unit 4: Health and Environment',
                'sort_order' => 4,
                'vocab' => [
                    ['word' => 'Healthy', 'part_of_speech' => 'adjective', 'meaning' => 'Sehat', 'example' => 'Eating vegetables and getting enough sleep keeps you healthy.'],
                    ['word' => 'Hygiene', 'part_of_speech' => 'noun', 'meaning' => 'Kebersihan diri', 'example' => 'Good personal hygiene prevents the spread of diseases.'],
                    ['word' => 'Environment', 'part_of_speech' => 'noun', 'meaning' => 'Lingkungan', 'example' => 'We must protect our environment by planting trees and cleaning up.'],
                    ['word' => 'Cleanliness', 'part_of_speech' => 'noun', 'meaning' => 'Kebersihan', 'example' => 'Cleanliness is a part of faith in Islam.'],
                    ['word' => 'Exercise', 'part_of_speech' => 'noun/verb', 'meaning' => 'Olahraga / Latihan', 'example' => 'We exercise every Friday morning to stay fit.']
                ],
                'passage' => [
                    'title' => 'Clean Environment, Healthy Mind',
                    'text' => 'Maintaining a **healthy** body and clean surroundings is highly encouraged at Pondok Modern Al-Hikmah. In Islam, **cleanliness** is half of faith, so students participate in cleaning campaigns every week. They learn to maintain personal **hygiene** by washing their clothes and keeping their rooms neat. The school grounds are surrounded by trees, creating a green and fresh **environment**. Furthermore, students perform regular physical **exercise**, such as jogging and football, to build physical stamina alongside their spiritual growth.'
                ],
                'quiz' => [
                    [
                        'question' => 'According to Islam, what is half of faith?',
                        'options' => ['Wealth', 'Cleanliness', 'Knowledge', 'Strength'],
                        'answer' => 1,
                        'explanation' => 'The text mentions: \'In Islam, cleanliness is half of faith\'.'
                    ],
                    [
                        'question' => 'How do students maintain personal hygiene?',
                        'options' => ['By sleeping late', 'By washing their clothes and keeping rooms neat', 'By eating fast food', 'By playing sports'],
                        'answer' => 1,
                        'explanation' => 'The text states: \'They learn to maintain personal hygiene by washing their clothes and keeping their rooms neat.\''
                    ],
                    [
                        'question' => 'What physical exercises do students regularly perform to build stamina?',
                        'options' => ['Swimming and horse riding', 'Jogging and football', 'Tennis and cycling', 'Gymnastics and hiking'],
                        'answer' => 1,
                        'explanation' => 'The passage lists: \'jogging and football\' as regular physical exercises.'
                    ],
                    [
                        'question' => 'What is the Indonesian translation for \'Environment\'?',
                        'options' => ['Kebersihan', 'Kesehatan', 'Lingkungan', 'Olahraga'],
                        'answer' => 2,
                        'explanation' => '\'Environment\' translates to \'Lingkungan\' in Indonesian.'
                    ],
                    [
                        'question' => 'Why does the school have a green environment?',
                        'options' => ['Because the school is surrounded by trees', 'Because it is painted green', 'Because of plastic grass', 'Because of dark clouds'],
                        'answer' => 0,
                        'explanation' => 'The text mentions: \'The school grounds are surrounded by trees, creating a green and fresh environment.\''
                    ]
                ]
            ],
            'unit-5' => [
                'title' => 'Unit 5: Social Issues',
                'sort_order' => 5,
                'vocab' => [
                    ['word' => 'Community', 'part_of_speech' => 'noun', 'meaning' => 'Masyarakat / Komunitas', 'example' => 'Living in a boarding school builds a strong sense of community.'],
                    ['word' => 'Respect', 'part_of_speech' => 'noun/verb', 'meaning' => 'Menghormati / Rasa Hormat', 'example' => 'We must respect our teachers and elder students.'],
                    ['word' => 'Cooperation', 'part_of_speech' => 'noun', 'meaning' => 'Kerja sama', 'example' => 'Cooperation makes heavy work feel light and easy.'],
                    ['word' => 'Harmony', 'part_of_speech' => 'noun', 'meaning' => 'Keharmonisan / Kerukunan', 'example' => 'Living in harmony makes the boarding school peaceful.'],
                    ['word' => 'Kindness', 'part_of_speech' => 'noun', 'meaning' => 'Kebaikan', 'example' => 'A simple smile is an act of kindness in Islam.']
                ],
                'passage' => [
                    'title' => 'Harmony and Brotherhood in Boarding School',
                    'text' => 'A boarding school is a small **community** where students from different regions live under one roof. To maintain **harmony**, they must practice mutual **respect** regardless of their differences. Working together or **cooperation** (gotong-royong) is a daily habit, whether they are preparing for school events or cleaning the dormitory. Students are taught to show **kindness** to everyone, helping peers who are struggling with lessons or feeling homesick. This strong bond of brotherhood creates a friendly and supportive atmosphere.'
                ],
                'quiz' => [
                    [
                        'question' => 'What must students practice to maintain harmony?',
                        'options' => ['Competition', 'Mutual respect', 'Ignoring each other', 'Loud music'],
                        'answer' => 1,
                        'explanation' => 'According to the passage, to maintain harmony, they must practice mutual respect.'
                    ],
                    [
                        'question' => 'What is the equivalent Indonesian term for \'Cooperation\' used in the text?',
                        'options' => ['Kerja bakti', 'Gotong-royong', 'Saling bantu', 'Musyawarah'],
                        'answer' => 1,
                        'explanation' => 'The text links cooperation directly to \'gotong-royong\' in parentheses: \'cooperation (gotong-royong)\'.'
                    ],
                    [
                        'question' => 'How can students show kindness to peer students who feel homesick?',
                        'options' => ['By teasing them', 'By helping them and showing kindness', 'By ignoring them', 'By sending them home'],
                        'answer' => 1,
                        'explanation' => 'The text states: \'Students are taught to show kindness to everyone, helping peers who are struggling with lessons or feeling homesick.\''
                    ],
                    [
                        'question' => 'What is the meaning of \'Community\' in Indonesian?',
                        'options' => ['Keluarga', 'Masyarakat / Komunitas', 'Teman', 'Tetangga'],
                        'answer' => 1,
                        'explanation' => '\'Community\' means \'Masyarakat\' or \'Komunitas\'.'
                    ],
                    [
                        'question' => 'What creates the friendly and supportive atmosphere in the boarding school?',
                        'options' => ['Large televisions', 'Strict rules only', 'The strong bond of brotherhood', 'Good food'],
                        'answer' => 2,
                        'explanation' => 'The final sentence notes: \'This strong bond of brotherhood creates a friendly and supportive atmosphere.\''
                    ]
                ]
            ],
            'unit-6' => [
                'title' => 'Unit 6: Career and Future',
                'sort_order' => 6,
                'vocab' => [
                    ['word' => 'Goal', 'part_of_speech' => 'noun', 'meaning' => 'Tujuan / Target', 'example' => 'Set a clear goal for your studies to stay motivated.'],
                    ['word' => 'Ambition', 'part_of_speech' => 'noun', 'meaning' => 'Ambisi / Cita-cita', 'example' => 'Her ambition is to become a medical doctor and serve her village.'],
                    ['word' => 'University', 'part_of_speech' => 'noun', 'meaning' => 'Universitas', 'example' => 'Many graduates of Al-Hikmah continue their studies at top universities.'],
                    ['word' => 'Profession', 'part_of_speech' => 'noun', 'meaning' => 'Profesi / Pekerjaan', 'example' => 'Teaching is a very noble profession.'],
                    ['word' => 'Skills', 'part_of_speech' => 'noun', 'meaning' => 'Keahlian / Keterampilan', 'example' => 'Learning English and computer coding are important skills for the future.']
                ],
                'passage' => [
                    'title' => 'Stepping into the Future',
                    'text' => 'Graduating from Pondok Modern Al-Hikmah is not the end of the journey, but a step toward a bright future. Every student is encouraged to set a personal **goal** and pursue their high **ambition**. Whether they want to study at a prestigious Islamic **university** or a secular institution, they are equipped with academic knowledge and spiritual strength. They learn various practical **skills**, such as public speaking and digital literacy, to prepare for their future **profession**. Ultimately, the goal is for graduates to become leaders who benefit society.'
                ],
                'quiz' => [
                    [
                        'question' => 'What is a student encouraged to set to stay focused on their studies?',
                        'options' => ['A alarm clock', 'A personal goal and pursue their high ambition', 'A video game timer', 'A strict diet'],
                        'answer' => 1,
                        'explanation' => 'The passage notes: \'Every student is encouraged to set a personal goal and pursue their high ambition.\''
                    ],
                    [
                        'question' => 'What practical skills do students learn at school to prepare for the future?',
                        'options' => ['Cooking and farming', 'Public speaking and digital literacy', 'Painting and sewing', 'Driving and swimming'],
                        'answer' => 1,
                        'explanation' => 'The text mentions they learn practical skills \'such as public speaking and digital literacy\'.'
                    ],
                    [
                        'question' => 'What is the ultimate goal of graduates from Al-Hikmah?',
                        'options' => ['To travel the world', 'To get rich quickly', 'To become leaders who benefit society', 'To play games'],
                        'answer' => 2,
                        'explanation' => 'The text concludes: \'Ultimately, the goal is for graduates to become leaders who benefit society.\''
                    ],
                    [
                        'question' => 'What is the meaning of \'Profession\'?',
                        'options' => ['Hobi', 'Sekolah', 'Profesi / Pekerjaan', 'Uang'],
                        'answer' => 2,
                        'explanation' => '\'Profession\' translates to \'Profesi\' or \'Pekerjaan\'.'
                    ],
                    [
                        'question' => 'Where do many graduates continue their studies?',
                        'options' => ['High school', 'Top universities', 'Primary school', 'Workshops'],
                        'answer' => 1,
                        'explanation' => 'The text says students are equipped to study at a university: \'prestigious Islamic university or secular institution\'.'
                    ]
                ]
            ]
        ];

        // Seed data in transactions
        foreach ($unitsData as $key => $data) {
            $unit = Unit::updateOrCreate(
                ['slug' => $key],
                [
                    'title' => $data['title'],
                    'sort_order' => $data['sort_order'],
                    'is_published' => true,
                ]
            );

            // Recreate Vocabularies
            $unit->vocabularies()->delete();
            foreach ($data['vocab'] as $v) {
                $unit->vocabularies()->create($v);
            }

            // Recreate Reading Passage
            $unit->passage()->delete();
            $unit->passage()->create([
                'title' => $data['passage']['title'],
                'text' => $data['passage']['text']
            ]);

            // Recreate Quizzes
            $unit->quizzes()->delete();
            foreach ($data['quiz'] as $q) {
                $unit->quizzes()->create([
                    'question' => $q['question'],
                    'options' => $q['options'],
                    'answer' => $q['answer'],
                    'explanation' => $q['explanation'],
                ]);
            }
        }
    }
}
