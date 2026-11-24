<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MentorSlot extends Model
{
    protected $fillable = ['mentor_id', 'intake_day', 'weekday', 'starts_at', 'ends_at', 'capacity', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(StudentMentorRequest::class, 'mentor_slot_id');
    }
}
