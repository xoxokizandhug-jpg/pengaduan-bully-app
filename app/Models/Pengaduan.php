<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $table = 'pengaduan';
    protected $primaryKey = 'id_pengaduan';
    public $timestamps = true;
    protected $guarded = ['id_pengaduan'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function buktis()
    {
        return $this->hasMany(Bukti::class, 'id_pengaduan', 'id_pengaduan');
    }

    public function chats()
    {
        return $this->hasMany(Chat::class, 'id_pengaduan', 'id_pengaduan');
    }

    public function persetujuan()
    {
        return $this->hasOne(PersetujuanWali::class, 'id_pengaduan', 'id_pengaduan');
    }
}
