<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    // Admin bypass all
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) return true;
        return null;
    }

    // Anyone can view published courses
    public function viewAny(?User $user): bool { return true; }
    public function view(?User $user, Course $course): bool
    {
        return $course->status === 'published' || $user?->id === $course->user_id;
    }

    // Only teachers can create
    public function create(User $user): bool
    {
        return $user->isTeacher();
    }

    // Only course owner (teacher)
    public function update(User $user, Course $course): bool
    {
        return $user->isTeacher() && $user->id === $course->user_id;
    }

    public function delete(User $user, Course $course): bool
    {
        return $user->isTeacher() && $user->id === $course->user_id;
    }

    // Only students can enroll
    public function enroll(User $user, Course $course): bool
    {
        return $user->isStudent() && !$course->isEnrolledBy($user);
    }
}