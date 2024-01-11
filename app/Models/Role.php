<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    // use SoftDeletes;
    protected $table    = 'roles';
    protected $fillable = ['guard_name','permissions','name','description','status','createdby_userid','updatedby_userid'];
    
    public static function scopeList($query,$norec=10){
        return $query->paginate($norec);
    } 
    
    public static function scopeSearch($query,$where=[]){
        return $query->where($where);
    }
    
    public function userRolePermission(){
        return $this->hasMany('App\UserRolePermission');
    }
    
    public function getRole() {
        $where = [];
        $lists = Role::where($where)->get();
    }
}
