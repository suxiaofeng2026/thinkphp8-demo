<?php
namespace app\admin\model;
use think\Model;

// 在模型中除了可以调用数据库类的方法之外（换句话说，数据库的所有查询方法模型中都可以支持），可以定义自己的方法，所以也可以把模型看成是数据库的增强版。
class User extends Model
{
	// 默认主键为id，如果你没有使用id作为主键名，需要在模型中设置属性：
	  // protected $pk = 'uid';
	    // 设置当前模型对应的完整数据表名称
	  protected $table = 'tp_admin';
	  // 设置当前模型的数据库连接 需要在数据库配置文件中的connections参数中添加对应标识
	  // protected $connection = 'db_config';
	  
	  // 数据转换为驼峰命名
	      // protected $convertNameToCamel = true,
	// 模型初始化
    protected  function init()
    {
		echo "初始化模型";
    }
	// 获取器的场景包括：
	// 时间日期字段的格式化输出；
	// 集合或枚举类型的输出；
	// 数字状态字段的输出；
	// 组合字段的输出；
	// 将status转换成中文
	public function getStatusAttr($value)
	{
		$status = [-1=>'删除',0=>'禁用',1=>'正常',2=>'待审核'];
		return $status[$value];
	}
	public function getUserrightAttr($value)
	{
		$status = [-1=>'删除',0=>'禁用',1=>'正常',2=>'待审核'];
		return $status[$value];
	}
	 
 public function getUserrightTextAttr($value,$data)
     {
         $status = [-1=>'删除',0=>'禁用',1=>'正常',2=>'待审核'];
         return $status[$data['userright']];
     }
}