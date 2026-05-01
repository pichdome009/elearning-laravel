@extends('layouts.app')

@section('content')
<div class="page-hd">
    <div><h1>Manage Users</h1><p>{{ $users->total() }} registered users</p></div>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" action="{{ route('admin.users.index') }}" class="filter-bar" style="margin:0;flex:1;">
            <input type="text" name="search" class="fi fi-search"
                   placeholder="Search users..." value="{{ request('search') }}">
            <select name="role" class="fi">
                <option value="">All Roles</option>
                <option value="admin"   {{ request('role')=='admin'  ?'selected':'' }}>Admin</option>
                <option value="teacher" {{ request('role')=='teacher'?'selected':'' }}>Teacher</option>
                <option value="student" {{ request('role')=='student'?'selected':'' }}>Student</option>
            </select>
            <button type="submit" class="btn btn-ghost btn-sm">Filter</button>
            @if(request()->hasAny(['search','role']))
                <a href="{{ route('admin.users.index') }}" class="btn btn-ghost btn-sm">Clear</a>
            @endif
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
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
                        {{-- Admin can change roles --}}
                        @if($u->id !== auth()->id())
                        <form action="{{ route('admin.users.role', $u->id) }}" method="POST"
                              style="display:inline">
                            @csrf @method('PUT')
                            <select name="role" class="role-select"
                                    onchange="this.form.submit()">
                                <option value="admin"   {{ $u->role=='admin'  ?'selected':'' }}>👑 Admin</option>
                                <option value="teacher" {{ $u->role=='teacher'?'selected':'' }}>🎓 Teacher</option>
                                <option value="student" {{ $u->role=='student'?'selected':'' }}>📚 Student</option>
                            </select>
                        </form>
                        @else
                            <span class="role-pill pill-{{ $u->role }}">{{ $u->role }}</span>
                        @endif
                    </td>
                    <td style="color:var(--muted); font-size:12px;">
                        {{ $u->created_at->format('M d, Y') }}
                    </td>
                    <td style="text-align:right">
                        @if($u->id !== auth()->id())
                        <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST"
                              onsubmit="return confirm('Delete {{ addslashes($u->name) }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-xs">Remove</button>
                        </form>
                        @else
                            <span style="font-size:12px; color:var(--muted)">You</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">
                        <div class="empty"><div class="empty-icon">👤</div><p>No users found.</p></div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div style="padding:16px 24px;">
        <div class="pagination-wrap">
            <span class="pagination-info">{{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }}</span>
            <div class="pagination-links">
                <a href="{{ $users->previousPageUrl() }}" class="page-btn {{ $users->onFirstPage()?'disabled':'' }}">&#8249;</a>
                @foreach($users->getUrlRange(1,$users->lastPage()) as $page=>$url)
                    <a href="{{ $url }}" class="page-btn {{ $users->currentPage()==$page?'active':'' }}">{{ $page }}</a>
                @endforeach
                <a href="{{ $users->nextPageUrl() }}" class="page-btn {{ !$users->hasMorePages()?'disabled':'' }}">&#8250;</a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection