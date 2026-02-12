<?php
declare (strict_types = 1);

namespace app\event;

class UserLogin
{
	protected $user;
	
	    public function __construct($user)
	    {
	        $this->user = $user;
	    }
	
	    public function getUser()
	    {
	        return $this->user;
	    }
}
