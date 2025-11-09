<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;

class CustomersShare extends Authenticatable
{
    //no guarded, cause multi lang has unnecessary fields
    protected $fillable = ['type', 'value', 'customer_id'];

    public function customer()
    {
        return $this->belongsTo('App\Customer');
    }
}