<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingChallenge extends Model
{
    protected $fillable = ['user_id', 'year', 'goal'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
