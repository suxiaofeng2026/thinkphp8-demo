<?php
declare (strict_types = 1);

namespace app\index\controller;

use app\BaseController;
use think\Request;

class Index extends BaseController
{

	protected $request;
		// 在config middleware中注册别名
		protected $middleware = [ 
		    	// 'auth' 	=> ['except' 	=> ['hello'] ],
		        'Check' => ['only' 		=> ['hello'] ],
				 'Hello' => ['only'=> ['think'] ],
		    ];
	 
		public function __construct(Request $request)
		{
		    $this->request = $request;
		}
			
	 
		public function index()
	    {
	       
		    $data = 'index 输出html1';
			return response($data);
			 // return 'index 表达式 输出html2';
	    }
	
		public function index2()
		{
			return '您好！这是一个[index]示例应用';
		}
	 
		public function think(Request $request)
		    {
		        return '被中间件修改了值think</br>'. $this->request->hello;;
		    }
	// http://localhost/index/hello?name=ss
	    public function hello($name = 'ThinkPHP8')
	    {
			 
	        return 'hello,' . $name;
	    }
		public function hello2($name = 'ThinkPHP8')
		{
			 
		    return 'hello,' . $name;
		}
		public function sayhi()
		{
		    return "动作行为:".$this->request->action();
		}
		// 重定向
		public function redirect()
		    {
		        return redirect('http://www.baidu.com');
		    }
			
	public function redirect2()
	    {
	        return redirect('/index/hello2');
	    }
		
		 public function json()
		    {
		        $data = ['name' => 'thinkphp', 'status' => '1'];
		        return json($data);
		    }
		public function json2()
		   {
		       $data = ['name' => 'thinkphp', 'status' => '2'];
		       return json()->data($data);
		   } 
		public function json3()
		      {
		          $data = ['name' => 'thinkphp', 'status' => '3'];
		          // return json()->data($data)->code(201);
				  // return json($data,201);
				  return json($data)->code(201)->header([
				      'Cache-control' => 'no-cache,must-revalidate'
				  ]);
		      } 
}
