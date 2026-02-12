<?php
// declare (strict_types = 1);
namespace app\middleware;
// use think\facade\Request;
use think\Response;
use think\Request;
use Closure;
 

class Hello
{
    public function handle($request, \Closure $next)
    { 
		// var_dump($request);
		 echo  $request->param('hello');
        $request->hello = 'ThinkPHP 被更改';
       
    
		return $next($request);
    }
}