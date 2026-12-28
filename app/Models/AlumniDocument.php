<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlumniDocument extends Model
{
    protected $fillable = [
        'uploaded_by',
        'title',
        'description',
        'path',
        'original_name',
    ];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(AlumniAccount::class, 'uploaded_by');
    }
}
