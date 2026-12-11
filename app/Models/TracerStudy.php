<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TracerStudy extends Model
{
    protected $fillable = [
        'user_id',
        'graduation_year',
        'status',
        'company_name',
        'position',
        'relevance',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}