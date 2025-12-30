<?php
	include ("../../include/common.php"); 
	//var_dump($_GET);exit;
	if(isset($_GET['id'])){
		$id=base64_decode($_GET['id']);
		$sql="DELETE FROM `cms_options` WHERE `id`='$id'";
		//echo $sql; exit;
		$result=mysqli_query($conn,$sql);
		if($result==true){
			$status = 3;
		}else
		{
			$status = 2;
		}
		header('location:../add_language.php?status='.$status);
		exit;
	}
?>