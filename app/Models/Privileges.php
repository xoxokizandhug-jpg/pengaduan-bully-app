<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Privileges extends Model
{
    protected $table = 'privileges';
    protected $primaryKey = 'id_privileges';
    public $timestamps = false;
    protected $guarded = ['id_privileges'];
}
