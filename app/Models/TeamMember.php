<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = [
        'team_id',
        'nama_pemain',
        'id_free_fire',
        'posisi',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}