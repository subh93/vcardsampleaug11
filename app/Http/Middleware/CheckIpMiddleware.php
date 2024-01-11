<?php

namespace App\Http\Middleware;

use Closure;
use App\LoginLog;

class CheckIpMiddleware
{
    public $all = true;
    public $whiteIps = ['10.0.4.181'];

    public function handle($request, Closure $next)
    {
        $userIP = LoginLog::getUserIP();
        if($this->all) {
            return $next($request);
        }else if (!in_array($userIP, $this->whiteIps)) {
            $page = 'error';
            return response()->view('error.error',compact('page'),404);
        }
        return $next($request);
    }
}
