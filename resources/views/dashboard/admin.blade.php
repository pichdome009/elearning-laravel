@extends('layouts.app')

@section('content')
<div class="page-hd">
    <div>
        <h1>Admin Dashboard</h1>
        <p>Platform overview and management</p>
    </div>
</div>

<div class="stats-grid stats-grid-4" style="grid-template-columns:repeat(4,1fr)">
    <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-label">Total Users</div>
        <div class="stat-value">{{ $totalUsers }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📖</div>
        <div class="stat-label">Total Courses</div>
        <div class="stat-value">{{ $totalCourses }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🎓</div>
        <div class="stat-label">Enrollments</div>
        <div class="stat-value">{{ $totalEnrolls }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">✅</div>
        <div class="stat-label">Active</div>
        <div class="stat-value" style="color:var(--green)">{{ $totalCourses }}</div>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
    <div class="card">
        <div class="card-header">
            <span style="font-weight:600">Recent Users</span>
            <a href="{{ route('admin.users.index') }}" class="btn btn-ghost btn-sm">View All</a>
        </div>
        <div class="card-body" style="padding:0">
            <table>
                <tbody>
                    @foreach($recentUsers as $u)
                    <tr>
                        <td>
                            <div class="user-cell">
                                <img src="{{ $u->avatarUrl() }}" class="user-av">
                                <div>
                                    <div class="user-name">{{ $u->name }}</div>
                                    <div class="user-email">{{ $u->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="role-pill pill-{{ $u->role }}">{{ $u->role }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span style="font-weight:600">Recent Courses</span>
            <a href="{{ route('courses.index') }}" class="btn btn-ghost btn-sm">View All</a>
        </div>
        <div class="card-body" style="padding:0">
            <table>
                <tbody>
                    @foreach($recentCourses as $c)
                    <tr>
                        <td>
                            <div class="user-name">{{ $c->title }}</div>
                            <div class="user-email">by {{ $c->teacher->name }}</div>
                        </td>
                        <td>
                            <span class="tag tag-{{ $c->status }}">{{ $c->status }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection