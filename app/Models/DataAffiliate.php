<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataAffiliate extends Model
{
    protected $table = 'data_affiliate';

    protected $guarded = [
        '_token',
    ];

    protected $primaryKey = 'id_data_affiliate';
}
