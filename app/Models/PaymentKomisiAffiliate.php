<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentKomisiAffiliate extends Model
{
    protected $table = 'payment_komisi_affiliate';

    protected $guarded = [
        '_token',
    ];

    protected $primaryKey = 'id_payment_komisi_affiliate';
}
