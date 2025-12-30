<?php
session_start();
	//error_reporting(0);
	date_default_timezone_set("Asia/Calcutta");   //India time (GMT+5:30)
	define('WEB_LANG_DEFAULT','en'); 
	define('LANG_TRANSLATE',true);  // default -  false; since no translation feature required
	define('DEBUG',	true); // When Development or Testing is in Progress keep value true
	define('URL',	" ");
	define('DEMO_URL',	" ");
	define('TESTING_URL',	" ");
	
	
	function dirToArray_admin($dir) {
		
		$result = array();
		
		$cdir = scandir($dir);
		foreach ($cdir as $key => $value)
		{
			if (!in_array($value,array(".","..")))
			{
				if (!is_dir($dir . DIRECTORY_SEPARATOR . $value))
				{
					$temp = explode(".",$value);
					if($temp[1] == "php"){
						$result[] = $value;
					} 
				} 
			}
		} 
		return $result;
	} 
	require_once ('champsanitize_var.php');
	require_once ('champvalidate_var.php');
	//define('URL',	$url); // When Development or Testing is in Progress keep value true
	$url  = URL;
	
	
	
	$template_dir = "template";
	$commonSeoString = "TNS";
	
	$activeTemplate = "tns-template";
	$template_dir_abs = getcwd()."/../template/".$activeTemplate."/";
	$template_url = $url.$template_dir."/".$activeTemplate."/";
	$assetsUrl  = $url.$template_dir."/".$activeTemplate."/"."assets/";
	$cssUrl  = $url.$template_dir."/".$activeTemplate."/"."assets/css/";
	$jsUrl  = $url.$template_dir."/".$activeTemplate."/"."assets/js/";

	define('ACTIVE_TEMPLATE_DIR',	$template_dir_abs);

	$imageUrl  = $url.$template_dir."/".$activeTemplate."/"."assets/images/";
	$imageUrl2  = $url.$template_dir."/".$activeTemplate."/"."assets/img/";
	$uploadsImageUrl  = $url."uploads/";
	
	//FOR ADMIN
	$adminUrl  = $url."admin/"; 
	$admincssUrl=$adminUrl."assets/css/";
	$adminjsUrl=$adminUrl."assets/js/";
	
	$date=date('d-m-Y');
	$time=date('h.i.s a');
	
	$server_name = "localhost";
	$user_name = "root";
	$password = "tzi@1234";
	$dbName = "tns";
	$conn = mysqli_connect("$server_name","$user_name","$password","$dbName");
	
	// Check connection
	if (!$conn){
		die("Connection failed");
		
	}
	mysqli_set_charset( $conn, 'utf8');
	$clean = new champsanitize_var($conn);
	$validate=new champvalidate_var();	
	$adminTitle="ADMIN";

	function compress_image($tmp, $urlTemp, $quality) {
		
		$info = getimagesize($tmp);
		//echo var_dump($info);
		if ($info['mime'] == 'image/jpeg')
			$image = imagecreatefromjpeg($tmp);
		
		elseif ($info['mime'] == 'image/gif')
			$image = imagecreatefromgif($tmp);
		
		elseif ($info['mime'] == 'image/png')
			$image = imagecreatefrompng($tmp);
		
		$filename = imagejpeg($image, $urlTemp, $quality);
		return $filename;
	}
?>