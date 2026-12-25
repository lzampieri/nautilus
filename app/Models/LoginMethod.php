<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoginMethod extends Model
{
    protected $fillable = ['driver', 'credential', 'credential2'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
