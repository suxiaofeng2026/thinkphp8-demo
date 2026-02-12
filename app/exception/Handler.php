<?php
namespace app\exception;

use think\exception\Handle;

class Handler extends Handle {
    public function render($request, \Throwable $e) {
        $code = $e->getCode() ?: 500;
        return json([
            'code' => $code,
            'msg'  => $e->getMessage(),
            'data' => null
        ]);
    }
}