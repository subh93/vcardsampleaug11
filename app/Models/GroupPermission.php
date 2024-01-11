<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupPermission extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'group_permissions';
    protected $fillable = [
        'group_name', 'controller_name', 'action', 'brand_id','created_by_user_id','updated_by_user_id','status','permission_name'
    ];
}
