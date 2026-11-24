<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningMaterial extends Model
{
    protected $fillable = ['mentor_id', 'title', 'body', 'file_path', 'file_name'];
    public function mentor(): BelongsTo { return $this->belongsTo(User::class, 'mentor_id'); }
}
