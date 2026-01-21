<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersetujuanWali extends Model
{
    protected $table = 'persetujuan_wali';
    protected $primaryKey = 'id_persetujuan';
    public $timestamps = false;
    protected $guarded = ['id_persetujuan'];
}
