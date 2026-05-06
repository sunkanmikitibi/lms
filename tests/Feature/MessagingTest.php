<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Course;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MessagingTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_start_conversation_with_instructor()
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $course = Course::factory()->create(['user_id' => $instructor->id]);

        // Create section and lesson for CoursePlayer to work correctly
        $section = \App\Models\CourseSection::factory()->create(['course_id' => $course->id]);
        $lesson = \App\Models\Lesson::factory()->create(['course_section_id' => $section->id]);

        $this->actingAs($student);

        // Fix: Create enrollment so mount() succeeds
        \App\Models\Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);

        // Simulate clicking 'Message Instructor' from CoursePlayer
        Livewire::test(\App\Livewire\Pages\Learn\CoursePlayer::class, ['course' => $course])
            ->call('messageInstructor')
            ->assertRedirect(route('dashboard.messages', ['conversation' => 1]));

        $this->assertDatabaseHas('conversations', [
            'student_id' => $student->id,
            'instructor_id' => $instructor->id,
        ]);
    }

    public function test_instructor_can_see_conversation_and_reply()
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        
        $conversation = Conversation::create([
            'student_id' => $student->id,
            'instructor_id' => $instructor->id,
        ]);

        $this->actingAs($instructor);

        Livewire::test(\App\Livewire\Components\ChatSystem::class)
            ->set('activeConversationId', $conversation->id)
            ->set('newMessage', 'Hello Student')
            ->call('sendMessage');

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversation->id,
            'sender_id' => $instructor->id,
            'body' => 'Hello Student',
        ]);
    }

    public function test_cannot_message_self()
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $course = Course::factory()->create(['user_id' => $instructor->id]);
        
        // Create section and lesson for CoursePlayer to work correctly
        $section = \App\Models\CourseSection::factory()->create(['course_id' => $course->id]);
        $lesson = \App\Models\Lesson::factory()->create(['course_section_id' => $section->id]);

        $this->actingAs($instructor);

        // Fix: Create enrollment so mount() succeeds
        \App\Models\Enrollment::create([
            'user_id' => $instructor->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);

        Livewire::test(\App\Livewire\Pages\Learn\CoursePlayer::class, ['course' => $course])
            ->call('messageInstructor')
            ->assertStatus(200); // Should stay on page

        $this->assertDatabaseCount('conversations', 0);
    }
}
