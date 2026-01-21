<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'user';
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'password',
        'nama',
        'foto',
        'level',
    ];

    protected $hidden = [
        'password',
    ];

    public function level_user()
    {
        return $this->belongsTo(Level::class, 'level', 'id_level');
    }
    
    // Helper to get role name
    public function getRoleAttribute()
    {
        return $this->level_user->nama_level ?? 'Unknown';
    }

    // Relationships
    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'id_user', 'id_user');
    }

    public function guru()
    {
        return $this->hasOne(Guru::class, 'id_user', 'id_user');
    }

    public function kesiswaan()
    {
        return $this->hasOne(Kesiswaan::class, 'id_user', 'id_user');
    }
}
