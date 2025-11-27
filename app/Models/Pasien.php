<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $fillable = [
        'user_id',
        'golonganDarah'
    ];

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
