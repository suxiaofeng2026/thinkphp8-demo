<?php
declare (strict_types = 1);

namespace app\admin\controller;

use app\BaseController;
use think\Request;
use think\facade\Db;

use app\validate\News;
use think\exception\ValidateException;


class Index extends BaseController
{

	protected $request;
		// 在config middleware中注册别名
		 
		public function __construct(Request $request)
		{
		    $this->request = $request;
		}
			
    public function index()
    {
        return '您好！这是一个[admin]示例应用';
    }
	public function getUserDetails()
	{
		return json(Db::table('tp_admin')->where('id',1)->find());
		 
	}
	public function test1()
	    {
			$data=[
	                'name'  => 'thinkphp',
	                'email' => 'thinkphp@qq.com',
					'age'=>121,
	            ];
	        try {
	            validate(News::class)->check($data);
	        } catch (ValidateException $e) {
	            // 验证失败 
	            dump($e->getError()); // 输出错误信息
	            dump($e->getKey()); // 验证错误的字段名
	        }
	    }
}
