<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assignment extends Model
{
    protected $fillable = ['mentor_id', 'title', 'instructions', 'deadline', 'late_tolerance_seconds'];
    protected function casts(): array { return ['deadline' => 'datetime']; }
    public function mentor(): BelongsTo { return $this->belongsTo(User::class, 'mentor_id'); }
}
