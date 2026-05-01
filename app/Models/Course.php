<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'title', 'description', 'thumbnail',
        'category', 'level', 'price', 'status',
    ];

    // ── Relationships ──
    public function teacher()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'enrollments')
                    ->withPivot('status', 'enrolled_at');
    }

    // ── Helpers ──
    public function thumbnailUrl(): string
    {
        return $this->thumbnail
            ? asset('storage/' . $this->thumbnail)
            : 'https://placehold.co/600x340/6366f1/fff?text=' . urlencode($this->title);
    }

    public function isEnrolledBy(User $user): bool
    {
        return $this->enrollments()
                    ->where('user_id', $user->id)
                    ->exists();
    }

    public function levelColor(): string
    {
        return match($this->level) {
            'beginner'     => '#22c55e',
            'intermediate' => '#f59e0b',
            'advanced'     => '#ef4444',
        };
    }
}