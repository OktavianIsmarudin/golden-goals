<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityProgress extends Model
{
    protected $fillable = ['course_activity_id', 'student_id', 'completed_at'];
    protected function casts(): array { return ['completed_at' => 'datetime']; }
}
