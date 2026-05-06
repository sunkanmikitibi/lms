<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lesson = \App\Models\Lesson::first();
        if (!$lesson) return;

        $lesson->update(['type' => 'quiz']);

        $quiz = \App\Models\Quiz::create([
            'lesson_id' => $lesson->id,
            'title' => 'Introduction Quiz',
            'description' => 'Test your knowledge on the basics of this course.',
            'passing_score' => 70,
        ]);

        $q1 = $quiz->questions()->create([
            'question_text' => 'What is the primary focus of this course?',
            'question_type' => 'multiple_choice',
            'points' => 10,
            'sort_order' => 1,
        ]);

        $q1->options()->create(['option_text' => 'Web Development', 'is_correct' => true]);
        $q1->options()->create(['option_text' => 'Gourmet Cooking', 'is_correct' => false]);
        $q1->options()->create(['option_text' => 'Architecture', 'is_correct' => false]);
        $q1->options()->create(['option_text' => 'Quantum Physics', 'is_correct' => false]);

        $q2 = $quiz->questions()->create([
            'question_text' => 'Is EduLearn Pro the best LMS platform?',
            'question_type' => 'true_false',
            'points' => 10,
            'sort_order' => 2,
        ]);

        $q2->options()->create(['option_text' => 'True', 'is_correct' => true]);
        $q2->options()->create(['option_text' => 'False', 'is_correct' => false]);
        
        // Add a note
        \App\Models\StudentNote::create([
            'user_id' => \App\Models\User::first()->id,
            'lesson_id' => $lesson->id,
            'content' => 'This is a sample note captured during the introductory lesson.'
        ]);
        
        // Add an attachment
        \App\Models\LessonAttachment::create([
            'lesson_id' => $lesson->id,
            'file_name' => 'Course_Syllabus.pdf',
            'file_path' => 'attachments/syllabus.pdf',
            'file_size' => '1.2 MB'
        ]);
    }
}
