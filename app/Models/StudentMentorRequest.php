<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentMentorRequest extends Model
{
    protected $fillable = ['student_id', 'mentor_id', 'mentor_slot_id', 'course_id', 'intake_day', 'status', 'approved_at'];

    protected function casts(): array
    {
        return ['approved_at' => 'datetime'];
    }

    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
    public function mentor(): BelongsTo { return $this->belongsTo(User::class, 'mentor_id'); }
    public function slot(): BelongsTo { return $this->belongsTo(MentorSlot::class, 'mentor_slot_id'); }
    public function course(): BelongsTo { return $this->belongsTo(Course::class); }
}
