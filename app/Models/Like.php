<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Chirp;
use App\Models\User;

class Like extends Model
{
    protected $fillable = [
        'user_id',
        'chirp_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function chirp()
    {
        return $this->belongsTo(Chirp::class);
    }
}
