<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    protected $table = 'user_role';
    protected $fillable = ['id','user_id','role'];
    
    /*
     * user role association
     */
    public function proles()
    {
        return $this->hasOne('App\RoleView','id','role');
    }
}
