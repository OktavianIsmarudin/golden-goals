<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = ['mentor_id', 'intake_day', 'title', 'description', 'capacity', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function mentor(): BelongsTo { return $this->belongsTo(User::class, 'mentor_id'); }
    public function sections(): HasMany { return $this->hasMany(CourseSection::class)->orderBy('sort_order'); }
    public function enrollments(): HasMany { return $this->hasMany(CourseEnrollment::class); }
    public function requests(): HasMany { return $this->hasMany(StudentMentorRequest::class); }
}
