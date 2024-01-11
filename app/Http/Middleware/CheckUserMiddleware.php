<?php

namespace App\Http\Middleware;

use App\Helpers\Common;
use Closure;
use Illuminate\Http\Request;

class CheckUserMiddleware
{
    public $all = true;
    public function handle(Request $request, Closure $next)
    {
        // $public = ['login', 'showLoginForm', 'qr'];
        // $routeArray =  $request->route()->getAction();
        // $control = $routeArray['controller'];
        // $pattern = '/([A-Za-z0-9]+)@(.*)$/i';
        // preg_match($pattern, $control, $res);
        // $controller = $res[1];
        // $action = $res[2];
        // if ($this->all) {
        //     //Publically Allowed
        //     if (in_array($action, $public)) {
        //         return $next($request);
        //     }
        //     //apply check
        //     $check = Common::checkAccessPermission($controller, $action);
        //     if ($check) {
        //         return $next($request);
        //     } else {
        //         return abort(403,'You do not have permission to access this resource.');
        //     }
        // } else {
        //     //Everything allowed
        //     return $next($request);
        // }

        return $next($request);

    }
}
