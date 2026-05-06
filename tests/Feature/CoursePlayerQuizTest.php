<?php

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('user can submit quiz and see results', function () {
    $user = \App\Models\User::factory()->create();
    $course = \App\Models\Course::factory()->create();
    $enrollment = \App\Models\Enrollment::create(['user_id' => $user->id, 'course_id' => $course->id]);
    $section = $course->sections()->create(['title' => 'Test Section', 'sort_order' => 1]);
    $lesson = $section->lessons()->create(['title' => 'Quiz Lesson', 'type' => 'quiz', 'sort_order' => 1]);
    
    $quiz = $lesson->quiz()->create([
        'title' => 'Test Quiz',
        'passing_score' => 50,
    ]);
    
    $q1 = $quiz->questions()->create(['question_text' => 'Q1', 'question_type' => 'multiple_choice', 'sort_order' => 1]);
    $o1 = $q1->options()->create(['option_text' => 'Correct', 'is_correct' => true]);
    $o2 = $q1->options()->create(['option_text' => 'Wrong', 'is_correct' => false]);

    $this->actingAs($user);

    \Livewire\Livewire::test(\App\Livewire\Pages\Learn\CoursePlayer::class, ['course' => $course, 'lesson' => $lesson])
        ->set('quizAnswers.' . $q1->id, $o1->id)
        ->call('submitQuiz')
        ->assertSet('showQuizResults', true)
        ->assertSet('quizResults.score', 100)
        ->assertSet('quizResults.passed', true);
});
