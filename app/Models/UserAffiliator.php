<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAffiliator extends Model
{
    protected $table = 'user_affiliator';

    protected $guarded = [
        '_token',
    ];

    protected $primaryKey = 'id_user_affiliator';
}
