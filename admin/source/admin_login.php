<?php 
require_once('../../include/common.php');
require_once('../../libs/UserInfo.php');
// ob_start();
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
//require_once("../../libs/helperClass.php");
//$helperClass =  new HelperClass();  
if(isset($_POST["submit"]))
{ 
		// var_dump($_POST);exit;
	$inputEmail=$_POST["inputEmail"];
	$inputPassword=md5($_POST["inputPassword"]);
	
	$sql="SELECT * FROM `admin_login_info` WHERE `admin_username`='".$inputEmail."' AND `admin_password`='".$inputPassword."'"; 
	$result=mysqli_query($conn,$sql);
	if(mysqli_num_rows($result) == 1){
		$row=mysqli_fetch_assoc($result); 
		$_SESSION['admin_id']=$row['admin_id'];
		$_SESSION['email']=$inputEmail;
		$_SESSION['privileges']=$row['privileges'];
		$_SESSION['inputEmail']=$inputEmail;
				//var_dump($_SESSION['inputEmail']);exit;
		$date= date("Y/m/d");
		$time= date("h:i:s A");
		$ip=UserInfo::get_ip();
		$device=UserInfo::get_device();
		$os=UserInfo::get_os();
		$browser=UserInfo::get_browser();
		$useragent=UserInfo::get_user_agent();
		$admin_id=$row['admin_id'];
				//var_dump($admin_id); exit;
		$sql1="INSERT INTO `login_history` (`admin_id`,`date`,`time`,`ip`,`device`,`os`,`browser`,`useragent`) VALUES ('".$admin_id."','".$date."','".$time."','".$ip."','".$device."','".$os."','".$browser."','".$useragent."')"; 
						  // echo $sql;

			if ($conn->query($sql1) === TRUE)
			{ 
				$status = 1;
				header("location:../dashboard.php?status=".$status);
				exit;
			} 
			else 
			{
				$status = 3;
				header("location:../dashboard.php?status=".$status);
				exit;
			}
		}
		else{
			$status = 4;
			header("location:../index.php?status=".$status);
			exit;
		}
	} 
?>