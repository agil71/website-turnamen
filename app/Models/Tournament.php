<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tournament extends Model
{
    protected $fillable = [
        'nama_turnamen',
        'poster',
        'jadwal',
        'lokasi',
        'mode',
        'aturan',
        'hadiah',
        'status',
    ];

    protected $casts = [
        'jadwal' => 'datetime',
    ];

    public function teams()
    {
        return $this->hasMany(Team::class);
    }
}