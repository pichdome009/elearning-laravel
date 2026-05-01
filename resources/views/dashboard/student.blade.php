@extends('layouts.app')

@section('content')
<div class="page-hd">
    <div>
        <h1>My Learning</h1>
        <p>Track your progress and explore new courses</p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🎯</div>
        <div class="stat-label">Enrolled Courses</div>
        <div class="stat-value" style="color:var(--accent)">{{ $enrolledCourses->count() }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">✅</div>
        <div class="stat-label">Completed</div>
        <div class="stat-value" style="color:var(--green)">
            {{ $enrolledCourses->where('pivot.status','completed')->count() }}
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📚</div>
        <div class="stat-label">In Progress</div>
        <div class="stat-value" style="color:var(--amber)">
            {{ $enrolledCourses->where('pivot.status','active')->count() }}
        </div>
    </div>
</div>

@if($enrolledCourses->isNotEmpty())
<h2 style="font-family:'Fraunces',serif; font-size:18px; margin-bottom:14px;">My Courses</h2>
<div class="course-grid" style="margin-bottom:32px">
    @foreach($enrolledCourses as $course)
    <div class="course-card">
        <div class="course-thumb">
            <img src="{{ $course->thumbnailUrl() }}" alt="{{ $course->title }}">
        </div>
        <div class="course-body">
            <div class="course-meta">
                <span class="tag tag-category">{{ $course->category }}</span>
                <span class="tag tag-{{ $course->level }}">{{ $course->level }}</span>
            </div>
            <div class="course-title">{{ $course->title }}</div>
            <div class="course-teacher">by {{ $course->teacher->name }}</div>
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <span class="enrolled-badge">✓ Enrolled</span>
                <form action="{{ route('enroll.destroy', $course->id) }}" method="POST"
                      onsubmit="return confirm('Leave this course?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-xs">Leave</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

@if($allCourses->isNotEmpty())
<h2 style="font-family:'Fraunces',serif; font-size:18px; margin-bottom:14px;">Explore More</h2>
<div class="course-grid">
    @foreach($allCourses as $course)
    <div class="course-card">
        <div class="course-thumb">
            <img src="{{ $course->thumbnailUrl() }}" alt="{{ $course->title }}">
        </div>
        <div class="course-body">
            <div class="course-meta">
                <span class="tag tag-category">{{ $course->category }}</span>
                <span class="tag tag-{{ $course->level }}">{{ $course->level }}</span>
            </div>
            <div class="course-title">{{ $course->title }}</div>
            <div class="course-teacher">by {{ $course->teacher->name }}</div>
            <div class="course-footer">
                <div>
                    @if($course->price > 0)
                        <span class="course-price">${{ number_format($course->price,2) }}</span>
                    @else
                        <span class="course-free">Free</span>
                    @endif
                </div>
                <form action="{{ route('enroll.store', $course->id) }}" method="POST">
                    @csrf
                    <button class="btn btn-green btn-sm">Enroll Now</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection