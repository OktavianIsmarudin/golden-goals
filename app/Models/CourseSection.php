<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseSection extends Model
{
    protected $fillable = ['course_id', 'title', 'sort_order'];
    public function course(): BelongsTo { return $this->belongsTo(Course::class); }
    public function activities(): HasMany { return $this->hasMany(CourseActivity::class)->orderBy('sort_order'); }
}
