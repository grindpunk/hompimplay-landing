<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactCustomer extends Model
{
    protected $table = 'contact_customer';

    protected $guarded = [
        '_token',
    ];

    protected $primaryKey = 'id_contact_customer';
}
