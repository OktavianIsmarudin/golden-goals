<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseActivity extends Model
{
    protected $fillable = ['course_section_id', 'type', 'title', 'body', 'url', 'file_path', 'file_name', 'deadline', 'late_tolerance_seconds', 'sort_order'];
    protected function casts(): array { return ['deadline' => 'datetime']; }
    public function section(): BelongsTo { return $this->belongsTo(CourseSection::class, 'course_section_id'); }
    public function submissions(): HasMany { return $this->hasMany(CourseActivitySubmission::class, 'course_activity_id'); }
}
