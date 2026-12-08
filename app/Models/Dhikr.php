<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dhikr extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_th',
        'arabic_text',
        'transliteration',
        'meaning_th',
        'recommended_target',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'recommended_target' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function logs(): HasMany
    {
        return $this->hasMany(DhikrLog::class);
    }
}
