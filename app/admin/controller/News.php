<?php
namespace app\admin\controller;

use app\BaseController;
use app\admin\model\News as NewsModel;
 
use app\common\Result;
 use think\Request;
 
class News extends BaseController
{		
 
	protected $request;
		// 在config middleware中注册别名
		protected $middleware = [ 
		    	// 'auth' 	=> ['except' 	=> ['hello'] ],
		        'JsonResponse' => ['only' 		=> ['select'] ],
 
		    ];
	 
		public function __construct(Request $request)
		{
		    $this->request = $request;
		}
 

		
		public function select(){
			 
			 
			   $news =NewsModel::findOrEmpty(1);
			   if ($news->isEmpty()) {
				   echo "empty";
				   }
		// 自定义 Result 工具类 并在controller中调用	   
	 // return Result::success($news);;
			// return $news->toJson();
			return $news; // 利用中间件格式化数据
		}
		public function delete(){
			// $news = NewsModel::find(1);
			// $news->delete();
			// 或者
			NewsModel::destroy(3);
			echo "success";
		}
		
		public function update(){
			 $news = NewsModel::find(1);
			$news->save([
			'title' => '重置名称1',
			'content' => 'reset@qq1.com'
			] );
			echo $news->id;
			// NewsModel::update([
			// 'title' => '重置名称2',
			// 'content' => 'reset@qq.com2'
			// ],['id' => 2]);
			
		}
		public function add()
	    {
			// $news           = new User;
			// $news->name     = 'thinkphp';
			// $news->email    = 'thinkphp@qq.com';
			// $news->save();
			// 调用model
			$news=new NewsModel;
			$news->title     = 'model-thinkphp';
			$news->content    = 'model-thinkphp@qq.com';
			$news->save();
			echo $news->id;

        // //模型赋值1(此方式会调用模型修改器方法)
        // $news = new NewsModel;
        // $news->name = 'thinkphp';
        // $news->score = 100;

        // //模型赋值2(此方式会调用模型修改器方法)
        // $news = new NewsModel;
			//   $news->save([
			// 	'title'  =>  'thinkphp',
			// 	'content' =>  'thinkphp@qq.com'
			// ]);
        // //第二个参数为true则会调用模型修改器的方法
        // $news->data($data, true);
        // //第三个参数是字段过滤   只更新data数组里的name和score字段
        // $news->data($data, true, ['name','score']);

        // //模型赋值3(不会调用模型修改器方法)
        // $news = new NewsModel;
        // $data['name'] = 'thinkphp';
        // $data['score'] = 100;
        // $news->data($data);
        // //赋值完成 执行

        // //模型赋值4(不会调用模型修改器方法)
        // $data['name'] = 'thinkphp';
        // $data['score'] = 100;
        // $news = new NewsModel($data);

        // //注意此时模型赋值并没有插入数据库 
        // //save方法就是将赋值好值的字段插入数据库
        // //模型新增：save   成功返回1
        // $news->save();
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
	
	    
	}