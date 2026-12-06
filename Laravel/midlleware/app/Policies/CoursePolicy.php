<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    public function viewAny(User $user)
    {
        return true;
    }

    public function view(User $user, Course $course)
    {
        return true;
    }


    public function create(User $user)
    {
        return in_array($user->role, [
            'admin',
            'instructor'
        ]);
    }

    function update(User $user, Course $course){
        return $user->role == 'admin' || (
            $user->role == 'instructor' && $user->id === $course->instructor_id
        );
    }

    public function delete(User $user, Course $course){
        return $user->role === 'admin' || (
            $user->role === 'instructor' && $user->id === $course->instructor_id
        );
    }
}