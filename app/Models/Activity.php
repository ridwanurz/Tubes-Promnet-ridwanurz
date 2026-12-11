<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'category',
        'activity_date',
        'description',
        'attachment',
        'status',
        'points',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function getPointsByCategory(string $category): int
    {
        return match ($category) {
            'Lomba / Prestasi' => 30,
            'Organisasi' => 20,
            'Pengabdian Masyarakat' => 15,
            'Seminar / Workshop' => 10,
            default => 5,
        };
    }
}