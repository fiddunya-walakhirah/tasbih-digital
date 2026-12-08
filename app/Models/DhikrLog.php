<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DhikrLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'dhikr_id',
        'log_date',
        'count',
        'rounds_completed',
        'last_counted_at',
    ];

    protected function casts(): array
    {
        return [
            'log_date' => 'date',
            'count' => 'integer',
            'rounds_completed' => 'integer',
            'last_counted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dhikr(): BelongsTo
    {
        return $this->belongsTo(Dhikr::class);
    }
}
