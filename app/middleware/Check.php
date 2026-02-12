<?php
declare (strict_types = 1);

namespace app\middleware;
use Closure;
use think\facade\Request;
use think\Response;
class Check
{
    /**
     * 处理请求
     *
     * @param \think\Request $request
     * @param \Closure       $next
     * @return Response
     */
    public function handle($request, \Closure $next)
    {
        //
		echo "中间件";
		echo $request->name;
		if ($request->name = 'think') {
			
		    return redirect('/index/index/think');
		}
		  
		return $next($request);
    }
}
