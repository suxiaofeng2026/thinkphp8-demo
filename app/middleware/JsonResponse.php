<?php
namespace app\middleware;

class JsonResponse {
    public function handle($request, \Closure $next) {
        $response = $next($request);
        if ($response instanceof \think\Response) {
            $data = $response->getData();
            $formatted = [
                'code' => 200,
                'msg'  => 'success',
                'data' => $data
            ];
            return json($formatted);
        }
        return $response;
    }
}