<?php
namespace app\common;
class Result {
    public static function success($data) {
        return json([
            'code' => 0,
            'msg'  => 'success',
            'data' => $data
        ]);
    }

    public static function error($code, $msg) {
        return json([
            'code' => $code,
            'msg'  => $msg,
            'data' => null
        ]);
    }
}