<?php
	include("../../include/common.php");
	
	if(isset($_POST['Submit']))
	{
		$oldpass=md5($_POST['opwd']);
		$useremail=$_SESSION['admin_id'];
		$newpassword=md5($_POST['npwd']);
		$sql="SELECT admin_password FROM admin_login_info where admin_password='$oldpass' && admin_id='$useremail'";
		 //echo $sql; exit;
		$data=mysqli_query($conn,$sql);
		//echo $sql; exit;
		$num=mysqli_fetch_array($data);
		if($num>0)
		{
			$conn=mysqli_query($conn,"update admin_login_info set admin_password='$newpassword' where admin_id='$useremail'");
			header("location:admin_logout.php?status=5");
		}
		else
		{
			header("location:../change_password.php?status=1"); 
		}
		
	}
?>