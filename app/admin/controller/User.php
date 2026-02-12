<?php
namespace app\admin\controller;

use app\BaseController;
use app\admin\model\User as UserModel;
 
class User extends BaseController
{		
		// protected $beforeActionList = [
		//         'first',
		//         'second' =>  ['except'=>'hello'],
		//         'three'  =>  ['only'=>'hello,data'],
		//     ];
	
	// ['except' => '方法名,方法名']
	// 表示这些方法不使用前置方法，
	
	// ['only' => '方法名,方法名']
	// 表示只有这些方法使用前置方法。
		protected function initialize()
	    {
	        echo 'init<br/>';
	    }
		
		public function hello()
		{
			echo "hello";
		}
		
		public function zzz()
		{
			echo "zzz";
		}

// 调用model中定义的数据连接

		
		public function select(){
			 
			 
			  // $user =model("user")::where('id','=',1)->select();
			   $user =UserModel::find(1);
			// echo $user->name;
			// 使用查询构造器查询满足条件的数据 最近的一条数据
	// $user->getStatusAttr($user->userright)
			
			// 调用获取器  getStatusAttr;
			echo "<br/>";
			echo $user->status;
			// echo $user->name;
			// // 获取原始数据
			// // 如果你定义了获取器的情况下，希望获取数据表中的原始数据，可以使用
			// // 获取原始字段数据
			echo "<br/>";
			echo $user->userright_text;
			// echo $user->getData('userright');
			// 获取全部原始数据
			dump($user->getData());
			dump($user);
			return $user->toJson();
		}
		public function delete(){
			// $user = model("user")::get(1);
			// $user->delete();
			// 或者
			model("user")::destroy(3);
		}
		
		public function update(){
			$user = model("user");
			$user->save([
			'name' => '重置名称',
			'email' => 'reset@qq.com'
			],['id' => 4]);
		}
		public function getInfo()
	    {
			// $user           = new User;
			// $user->name     = 'thinkphp';
			// $user->email    = 'thinkphp@qq.com';
			// $user->save();
			// 调用model
			$user=model("user");
			$user->name     = 'model-thinkphp';
			$user->email    = 'model-thinkphp@qq.com';
			$user->save();

        // //模型赋值1(此方式会调用模型修改器方法)
        // $user = new UserModel();
        // $user->name = 'thinkphp';
        // $user->score = 100;

        // //模型赋值2(此方式会调用模型修改器方法)
        // $user = new UserModel();
        // $data['name'] = 'thinkphp';
        // $data['score'] = 100;
        // //第二个参数为true则会调用模型修改器的方法
        // $user->data($data, true);
        // //第三个参数是字段过滤   只更新data数组里的name和score字段
        // $user->data($data, true, ['name','score']);

        // //模型赋值3(不会调用模型修改器方法)
        // $user = new UserModel();
        // $data['name'] = 'thinkphp';
        // $data['score'] = 100;
        // $user->data($data);
        // //赋值完成 执行

        // //模型赋值4(不会调用模型修改器方法)
        // $data['name'] = 'thinkphp';
        // $data['score'] = 100;
        // $user = new UserModel($data);

        // //注意此时模型赋值并没有插入数据库 
        // //save方法就是将赋值好值的字段插入数据库
        // //模型新增：save   成功返回1
        // $user->save();
	    }
	
		public function test1(){
			// 视图过滤器 数据进行处理
			// 如果希望是全局视图过滤 这把代码放在initialize中
			 $this->filter(function($content){
				return str_replace("\r\n",'<br/>',$content);
				});
			
			$this->assign([
			'name' => 'ThinkPHP 
			水电费',
			'title' => '标题设置'
			]);
			
			$data['name'] = 'data-ThinkPHP';
			$data['content'] = 'data-thinkphp@qq.com';
			$this->assign('data',$data);
			return $this->fetch('index'); 
		}
	public function test2(){
		$this->assign([
		'name' => 'ThinkPHP 
		水电费',
		'title' => 'layout-title'
		]);
		
		$data['name'] = 'data-ThinkPHP';
		$data['content'] = 'data-thinkphp@qq.com';
		$this->assign('data',$data);
		// 设置支持模板布局
		$this->view->engine->layout(true);
		// 临时关闭当前模板的布局功能
		// $this->view->engine->layout(false);
		return $this->fetch('index2'); 
	}
	
	public function test3(){
		$this->assign([
		'name' => 'ThinkPHP 
		水电费',
		'title' => 'layout-title'
		]);
		
		$list=[
				["id" => "1","title" => "foo","content"=>"我的内容一"],
				["id" => "2","title" => "资本的国度","content"=>"我的内容二"],
			];
		
		$data['name'] = 'data-ThinkPHP';
		$data['content'] = 'data-thinkphp@qq.com';
		$this->assign('data',$data);
		$this->assign('list',$list);
		$this->assign('news',$list);

		return $this->fetch('index3'); 
	}
	
	    public function view()
	    {
			// 使用 view 助手函数进行模板渲染输出的话
			// 渲染模板输出
			return view('index', ['title' => '我是设置的模板标题','name' => 'thinkphp']);
			
			// 模板变量赋值
			// $this->assign('name','ThinkPHP');
			// $this->assign('email','thinkphp@qq.com');
			// // 或者批量赋值
			// $this->assign([
			// 'name' => 'ThinkPHP',
			// 'email' => 'thinkphp@qq.com'
			// ]);
			// return $this->fetch('index'); 
			
			
			// 表示调用当前控制器下面的index模板
			
			// return $this->fetch('member/read');
			// 表示调用Member控制器下面的read模板。
			
			// 跨模块渲染模板
			
			// return $this->fetch('admin@member/edit');
			
			// 支持从视图根目录开始读取模板，例如：
			
			// return $this->fetch('/menu');
			// 表示读取的模板是
			
			// 当前模块/view/menu.html
	    }
	
	    public function postInfo()
	    {
$name="runoob";
$a= <<<EOF
        "abc"$name
        "123"
EOF;
// 结束需要独立一行且前后不能空格
echo $a;
	    }
	
	    public function putInfo()
	    {
	    }
	
	    public function deleteInfo()
	    {
	    }
		
		protected function first()
		    {
		        echo 'first<br/>';
		    }
		    
		    protected function second()
		    {
		        echo 'second<br/>';
		    }
		    
		    protected function three()
		    {
		        echo 'three<br/>';
		    }

	}