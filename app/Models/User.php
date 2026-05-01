<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'avatar', 'bio',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['email_verified_at' => 'datetime'];

    // ── Roles ──
    public function isAdmin(): bool   { return $this->role === 'admin'; }
    public function isTeacher(): bool { return $this->role === 'teacher'; }
    public function isStudent(): bool { return $this->role === 'student'; }

    public function isTeacherOrAdmin(): bool
    {
        return in_array($this->role, ['admin', 'teacher']);
    }

    // ── Relationships ──
    public function courses()     // teacher's courses
    {
        return $this->hasMany(Course::class);
    }

    public function enrollments() // student's enrollments
    {
        return $this->hasMany(Enrollment::class);
    }

    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')
                    ->withPivot('status', 'enrolled_at')
                    ->withTimestamps();
    }

    // ── Helpers ──
    public function avatarUrl(): string
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name)
              . '&background=6366f1&color=fff&size=128';
    }

    public function roleBadge(): string
    {
        return match($this->role) {
            'admin'   => '👑 Admin',
            'teacher' => '🎓 Teacher',
            'student' => '📚 Student',
        };
    }
}