@extends('layouts.app')

@section('content')
<div class="page-hd">
    <div>
        <h1>
            @if(auth()->user()->isTeacher()) My Courses
            @elseif(auth()->user()->isAdmin()) All Courses
            @else Explore Courses @endif
        </h1>
        <p>{{ $courses->total() }} courses available</p>
    </div>
    @can('create', App\Models\Course::class)
        <a href="{{ route('courses.create') }}" class="btn btn-primary">+ New Course</a>
    @endcan
</div>

{{-- Filters --}}
<form method="GET" action="{{ route('courses.index') }}" class="filter-bar">
    <input type="text" name="search" class="fi fi-search"
           placeholder="Search courses..." value="{{ request('search') }}">
    <select name="category" class="fi">
        <option value="">All Categories</option>
        @foreach(['Programming','Design','Business','Marketing','Science'] as $cat)
            <option value="{{ $cat }}" {{ request('category')==$cat?'selected':'' }}>{{ $cat }}</option>
        @endforeach
    </select>
    <select name="level" class="fi">
        <option value="">All Levels</option>
        <option value="beginner"     {{ request('level')=='beginner'    ?'selected':'' }}>Beginner</option>
        <option value="intermediate" {{ request('level')=='intermediate'?'selected':'' }}>Intermediate</option>
        <option value="advanced"     {{ request('level')=='advanced'    ?'selected':'' }}>Advanced</option>
    </select>
    <button type="submit" class="btn btn-ghost">Filter</button>
    @if(request()->hasAny(['search','category','level']))
        <a href="{{ route('courses.index') }}" class="btn btn-ghost">Clear</a>
    @endif
</form>

@if($courses->isEmpty())
<div class="empty">
    <div class="empty-icon">📭</div>
    <h3>No courses found</h3>
    <p>Try different filters or create a new course</p>
</div>
@else
<div class="course-grid">
    @foreach($courses as $course)
    <div class="course-card">
        <div class="course-thumb">
            <img src="{{ $course->thumbnailUrl() }}" alt="{{ $course->title }}">
        </div>
        <div class="course-body">
            <div class="course-meta">
                <span class="tag tag-category">{{ $course->category }}</span>
                <span class="tag tag-{{ $course->level }}">{{ $course->level }}</span>
                @if(auth()->user()->isTeacherOrAdmin())
                    <span class="tag tag-{{ $course->status }}">{{ $course->status }}</span>
                @endif
            </div>
            <div class="course-title">{{ $course->title }}</div>
            <div class="course-teacher">🎓 {{ $course->teacher->name }}</div>

            <div class="course-footer">
                <div>
                    @if($course->price > 0)
                        <span class="course-price">${{ number_format($course->price,2) }}</span>
                    @else
                        <span class="course-free">✓ Free</span>
                    @endif
                </div>
                <span class="course-enroll-count">{{ $course->enrollments_count }} students</span>
            </div>

            <div class="course-actions">
                {{-- Student: enroll / enrolled --}}
                @if(auth()->user()->isStudent())
                    @if($course->isEnrolledBy(auth()->user()))
                        <span class="enrolled-badge" style="flex:1; justify-content:center;">✓ Enrolled</span>
                    @else
                        <form action="{{ route('enroll.store', $course->id) }}" method="POST" style="flex:1">
                            @csrf
                            <button class="btn btn-green btn-sm" style="width:100%; justify-content:center;">Enroll</button>
                        </form>
                    @endif
                @endif

                {{-- Teacher/Admin: edit + delete --}}
                @can('update', $course)
                    <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-amber btn-sm">Edit</a>
                @endcan

                @can('delete', $course)
                    <form action="{{ route('courses.destroy', $course->id) }}" method="POST"
                          onsubmit="return confirm('Delete this course?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                @endcan
            </div>
        </div>
    </div>
    @endforeach
</div>

@if($courses->hasPages())
<div class="pagination-wrap">
    <span class="pagination-info">
        {{ $courses->firstItem() }}–{{ $courses->lastItem() }} of {{ $courses->total() }}
    </span>
    <div class="pagination-links">
        <a href="{{ $courses->previousPageUrl() }}"
           class="page-btn {{ $courses->onFirstPage()?'disabled':'' }}">&#8249;</a>
        @foreach($courses->getUrlRange(1,$courses->lastPage()) as $page=>$url)
            <a href="{{ $url }}"
               class="page-btn {{ $courses->currentPage()==$page?'active':'' }}">{{ $page }}</a>
        @endforeach
        <a href="{{ $courses->nextPageUrl() }}"
           class="page-btn {{ !$courses->hasMorePages()?'disabled':'' }}">&#8250;</a>
    </div>
</div>
@endif
@endif
@endsection