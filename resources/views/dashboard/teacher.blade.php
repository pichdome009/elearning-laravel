@extends('layouts.app')

@section('content')
<div class="page-hd">
    <div>
        <h1>Teacher Dashboard</h1>
        <p>Manage your courses and students</p>
    </div>
    <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Create Course</a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">📖</div>
        <div class="stat-label">My Courses</div>
        <div class="stat-value">{{ $totalCourses }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🎓</div>
        <div class="stat-label">Total Students</div>
        <div class="stat-value" style="color:var(--accent)">{{ $totalStudents }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">⭐</div>
        <div class="stat-label">Published</div>
        <div class="stat-value" style="color:var(--green)">
            {{ $myCourses->where('status','published')->count() }}
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span style="font-weight:600">My Courses</span></div>
    <div class="card-body" style="padding:0">
        @if($myCourses->isEmpty())
        <div class="empty">
            <div class="empty-icon">📝</div>
            <h3>No courses yet</h3>
            <p>Create your first course to get started</p>
        </div>
        @else
        <table>
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Level</th>
                    <th>Students</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($myCourses as $c)
                <tr>
                    <td>
                        <div class="user-name">{{ $c->title }}</div>
                        <div class="user-email">{{ $c->category }}</div>
                    </td>
                    <td><span class="tag tag-{{ $c->level }}">{{ $c->level }}</span></td>
                    <td style="font-weight:600">{{ $c->enrollments_count }}</td>
                    <td style="color:var(--accent); font-weight:600">
                        {{ $c->price > 0 ? '$'.number_format($c->price,2) : 'Free' }}
                    </td>
                    <td><span class="tag tag-{{ $c->status }}">{{ $c->status }}</span></td>
                    <td style="text-align:right">
                        <div style="display:flex;gap:6px;justify-content:flex-end">
                            <a href="{{ route('courses.edit', $c->id) }}" class="btn btn-amber btn-xs">Edit</a>
                            <form action="{{ route('courses.destroy', $c->id) }}" method="POST"
                                  onsubmit="return confirm('Delete this course?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-xs">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection