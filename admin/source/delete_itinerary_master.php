<?php 
	include ("../../include/common.php"); 
	require_once ("../../libs/function.php");
	$cat_id=$_GET['cat_id'];  
	
		$sql="DELETE FROM `cms_options`  WHERE id='".$cat_id."'";
		//echo $sql;exit;
		$result=mysqli_query($conn,$sql);
		if($result == true){
			$status=7;
			}else{
			$status=8;
		}
		header('location:../add_itinerary_master.php?status='.$status);
		exit;
?>