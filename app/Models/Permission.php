<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Permission extends Model
{
    // use SoftDeletes;
    protected $table    = 'permissions';
    protected $fillable = ['name','guard_name','controller','action','display_name','description','status','createdby_userid','updatedby_userid'];

    public static function scopeList($query,$norec=10){
        return $query->orderBy('controller')->paginate($norec);
    }

    public static function scopeSearch($query,$where=[]){
        return $query->where($where);
    }

    public function controllerList() {
        $mix = [];
        foreach (\Route::getRoutes()->getRoutes() as $route)
        {
            $action = $route->getAction();
            if (array_key_exists('controller', $action))
            {
                $_action = explode('@',$action['controller']);

                $_namespaces_chunks = explode('\\',$_action[0]);
                $cname = substr(end($_namespaces_chunks), 0, -10);
                if(empty($mix[$cname]) || !in_array(end($_action),$mix[$cname])) {
                    $mix[$cname][] = end($_action);
                }
            }
        }
        return $mix;
    }

    // public function actionList($controller) {
    //     $mix = [];
    //     foreach (\Route::getRoutes()->getRoutes() as $route)
    //     {
    //         $action = $route->getAction();
    //         if (array_key_exists('controller', $action))
    //         {
    //             $_action = explode('@',$action['controller']);
    //             $_namespaces_chunks = explode('\\',$_action[0]);
    //             $cname = substr(end($_namespaces_chunks), 0, -10);
    //             $mix[$cname][] = end($_action);
    //         }
    //     }
    //     return array_unique($mix[$controller]);
    // }

    public function actionList($controller) {
        $mix = [];
        if(!empty($controller)){
            $action_name = Permission::where('controller',$controller)->pluck('display_name');
            $mix = $action_name->toArray();
        }
        return array_unique($mix);
    }
}
