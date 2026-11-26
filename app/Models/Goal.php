<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Goal extends Model
{
    protected $fillable = [
        'name',
        'target_cents',
        'saved_cents',
        'target_date',
    ];

    protected function casts(): array
    {
        return [
            'target_cents' => 'integer',
            'saved_cents' => 'integer',
            'target_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
