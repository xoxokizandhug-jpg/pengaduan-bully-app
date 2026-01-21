<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bukti extends Model
{
    protected $table = 'bukti';
    protected $primaryKey = 'id_bukti';
    public $timestamps = true;
    const UPDATED_AT = null;
    protected $guarded = ['id_bukti'];
}
