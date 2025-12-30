<?php

class champvalidate_var{
 public function __construct()
 {
	 //echo 'class created';
 }
	
	public function checkEmpty($var){
		if(empty($var) || $var == "")
		return 0;
		else
		return 1;
	 }

	 public function isValidEmail($var){
	  $check=filter_var($var, FILTER_VALIDATE_EMAIL);
	  // The trick to use ! and comparing with false lies in use of operator === and value returned by filter_var i.e. either 1 or 0
	  if ($check === false)
		return false;
		else 
		return true;
	  }
	  
	  
	 public function isValidUrl($var){
	   $check=filter_var($var, FILTER_VALIDATE_URL);
	  // The trick to use ! and comparing with false lies in use of operator === and value returned by filter_var i.e. either 1 or 0
	  if (!$check === false)
		return true;
		else
		return false;
	  }
	  
	
	
	 public function isValidIp($var){
	   $check=filter_var($var, FILTER_VALIDATE_IP);
	  // The trick to use ! and comparing with false lies in use of operator === and value returned by filter_var i.e. either 1 or 0
	  if (!$check === false)
		return true;
		else
		return false;
	  }

	  
	  //funtion to validate IPv6 address with filter flag
	   public function isValidIp6($var){
	   $check=filter_var($var, FILTER_VALIDATE_IP,FILTER_FLAG_IPV6);
	  // The trick to use ! and comparing with false lies in use of operator === and value returned by filter_var i.e. either 1 or 0
	  if (!$check === false)
		return true;
		else
		return false;
	  }
	  

	  
	 public function isValidInt($var){
	  $check=filter_var($var, FILTER_VALIDATE_INT);
	  // The trick to use ! and comparing with false lies in use of operator === and value returned by filter_var i.e. either 1 or 0
	  if (filter_var($var, FILTER_VALIDATE_INT) === 0 || !$check === false)
		return true;
		else
		return false;
	  }
}