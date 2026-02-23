<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BotResponse extends Model
{
    protected $fillable = ['bot_id', 'keyword', 'response', 'priority'];

    public function bot(): BelongsTo
    {
        return $this->belongsTo(Bot::class);
    }
}
