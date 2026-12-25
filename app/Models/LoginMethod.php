<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class LoginMethod extends Model
{
    protected $fillable = ['driver', 'credential', 'credential2'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    public function login() {
        if( !$this->user )
            abort(403, "Utente non riconosciuto");
        Auth::login($this->user);
        request()->session()->regenerate();
        request()->session()->put('auth.credential', $this->credential);
    }
}
