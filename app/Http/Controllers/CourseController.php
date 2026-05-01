<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Course::with('teacher')->withCount('enrollments');

        // Teacher sees only own courses
        if ($user->isTeacher()) {
            $query->where('user_id', $user->id);
        } elseif ($user->isStudent()) {
            $query->where('status', 'published');
        }

        $courses = $query
            ->when($request->search, fn($q, $s) =>
                $q->where('title', 'LIKE', "%$s%"))
            ->when($request->category, fn($q, $c) =>
                $q->where('category', $c))
            ->when($request->level, fn($q, $l) =>
                $q->where('level', $l))
            ->latest()->paginate(12);

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        $this->authorize('create', Course::class);
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Course::class);

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'required|string',
            'level'       => 'required|in:beginner,intermediate,advanced',
            'price'       => 'required|numeric|min:0',
            'status'      => 'required|in:draft,published',
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')
                                         ->store('thumbnails', 'public');
        }

        $data['user_id'] = auth()->id();
        Course::create($data);

        return redirect()->route('courses.index')
                         ->with('success', 'Course created successfully!');
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);
        $this->authorize('update', $course);
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        $this->authorize('update', $course);

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'required|string',
            'level'       => 'required|in:beginner,intermediate,advanced',
            'price'       => 'required|numeric|min:0',
            'status'      => 'required|in:draft,published',
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')
                                         ->store('thumbnails', 'public');
        }

        $course->update($data);

        return redirect()->route('courses.index')
                         ->with('success', 'Course updated successfully!');
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        $this->authorize('delete', $course);

        if ($course->thumbnail) {
            Storage::disk('public')->delete($course->thumbnail);
        }

        $course->delete();
        return redirect()->route('courses.index')
                         ->with('success', 'Course removed successfully!');
    }
}