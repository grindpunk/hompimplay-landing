<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maskot extends Model
{
    protected $table = 'tb_maskot';

    protected $guarded = [
        '_token',
    ];

    protected $primaryKey = 'id_maskot';
}
