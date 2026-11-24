<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseActivitySubmission extends Model
{
    protected $table = 'activity_submissions';
    protected $fillable = ['course_activity_id', 'student_id', 'answer', 'url', 'file_path', 'submitted_at', 'is_late', 'deadline_delta_seconds'];
    protected function casts(): array { return ['submitted_at' => 'datetime', 'is_late' => 'boolean']; }
    public function formattedDeadlineDelta(): string
    {
        $seconds = abs((int) $this->deadline_delta_seconds);
        $units = [
            'bulan' => 30 * 24 * 60 * 60,
            'hari' => 24 * 60 * 60,
            'jam' => 60 * 60,
            'menit' => 60,
            'detik' => 1,
        ];
        $parts = [];

        foreach ($units as $label => $unit) {
            $value = intdiv($seconds, $unit);
            if ($value > 0) {
                $parts[] = $value . ' ' . $label;
                $seconds %= $unit;
            }
        }

        return $parts ? implode(' ', $parts) : '0 detik';
    }
    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
    public function activity(): BelongsTo { return $this->belongsTo(CourseActivity::class, 'course_activity_id'); }
}
