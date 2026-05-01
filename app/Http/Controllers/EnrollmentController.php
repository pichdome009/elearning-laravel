<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;

class EnrollmentController extends Controller
{
    // Student enrolls in course
    public function store($courseId)
    {
        $course = Course::findOrFail($courseId);
        $this->authorize('enroll', $course);

        Enrollment::create([
            'user_id'     => auth()->id(),
            'course_id'   => $course->id,
            'enrolled_at' => now(),
        ]);

        return redirect()->back()
                         ->with('success', "Enrolled in \"{$course->title}\" successfully!");
    }

    // Student un-enrolls
    public function destroy($courseId)
    {
        Enrollment::where('user_id', auth()->id())
                  ->where('course_id', $courseId)
                  ->firstOrFail()
                  ->delete();

        return redirect()->back()
                         ->with('success', 'You have left the course.');
    }
}