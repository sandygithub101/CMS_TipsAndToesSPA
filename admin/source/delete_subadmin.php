<?php
	include ("../../include/common.php"); 
	
	if(isset($_GET['id'])){
		
		$id=$_GET['id'];
		$sql="DELETE FROM `admin_login_info` WHERE `admin_id`='".$id."'";
		//echo $sql;exit;
		$result=mysqli_query($conn,$sql);
		if($result==true){
			$status=3;
		}else
		{
			$status=4;
		}
		header("location:../sub_admin.php?status=".$status);
	}
?>