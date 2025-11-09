<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    //no guarded, cause multi lang has unnecessary fields
    protected $fillable = ['name', 'email', 'password'];
}
