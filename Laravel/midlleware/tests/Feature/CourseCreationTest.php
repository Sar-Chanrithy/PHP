<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_can_create_a_course(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);

        $response = $this->actingAs($instructor)->post(route('courses.store'), [
            'title' => 'Laravel Basics',
            'description' => 'Learn Laravel fundamentals',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses', [
            'title' => 'Laravel Basics',
            'instructor_id' => $instructor->id,
        ]);
    }

    public function test_course_creation_requires_a_title(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);

        $response = $this->actingAs($instructor)
            ->from(route('courses.create'))
            ->post(route('courses.store'), ['description' => 'Missing title']);

        $response->assertRedirect(route('courses.create'));
        $response->assertSessionHasErrors('title');
        $this->assertDatabaseCount('courses', 0);
    }

    public function test_student_cannot_create_a_course(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $response = $this->actingAs($student)->get(route('courses.create'));

        $response->assertForbidden();
    }

    public function test_instructor_can_read_update_and_delete_their_course(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $course = Course::create([
            'title' => 'Laravel Basics',
            'description' => 'Original description',
            'instructor_id' => $instructor->id,
        ]);

        $this->actingAs($instructor)
            ->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Laravel Basics');

        $this->put(route('courses.update', $course), [
            'title' => 'Advanced Laravel',
            'description' => 'Updated description',
        ])->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'title' => 'Advanced Laravel',
            'description' => 'Updated description',
        ]);

        $this->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }
}
