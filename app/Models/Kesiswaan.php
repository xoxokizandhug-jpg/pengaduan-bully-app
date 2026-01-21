<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kesiswaan extends Model
{
    protected $table = 'kesiswaan';
    protected $primaryKey = 'id_kesiswaan';
    public $timestamps = false;
    protected $guarded = ['id_kesiswaan'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
