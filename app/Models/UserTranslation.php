<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserTranslation extends Model
{
    public $timestamps = false;
    protected $fillable = ['employee_id','user_id', 'name','designation','image', 'contact_person', 'address', 'address2', 'city', 'state', 'country', 'landmark', 'locality', 'locale','slug'];

}
