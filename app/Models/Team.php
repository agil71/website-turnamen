<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = [
        'tournament_id',
        'nama_tim',
        'no_wa_kapten',
        'bukti_pembayaran',
        'status_verifikasi',
        'alasan_penolakan',
    ];

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    public function members()
    {
        return $this->hasMany(TeamMember::class);
    }
}