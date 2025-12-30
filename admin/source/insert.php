<?php
	include("../../include/common.php");
	if(isset($_POST['submit'])){
		$name=$_POST['name'];
		$username=$_POST['username'];
		$password=md5($_POST['password']);
		$phone=$_POST['phone'];
		$privileges=$_POST['privileges'];
		$sql="INSERT INTO admin_login_info (`name`,`admin_username`,`admin_password`,`phone`,`privileges`)VALUES('".$name."','".$username."','".$password."','".$phone."','".$privileges."')";
		//echo $sql; exit;
		$result=mysqli_query($conn,$sql);
		if($result= true){
			$status=1;
		}
		else{
			$status=2;
		}
		header("location:../sub_admin.php?status=".$status);
	}
?>