<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignmentSubmission extends Model
{
    protected $fillable = ['assignment_id', 'student_id', 'answer', 'link', 'file_path', 'submitted_at', 'is_late'];
    protected function casts(): array { return ['submitted_at' => 'datetime', 'is_late' => 'boolean']; }
    public function assignment(): BelongsTo { return $this->belongsTo(Assignment::class); }
}
