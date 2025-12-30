<?php 
	include ("../../include/common.php"); 
	require_once ("../../libs/function.php");
	$cat_id=$_GET['cat_id'];  
	
		$sql="DELETE FROM `page_category`  WHERE category_id='".$cat_id."'";
		//echo $sql;exit;
		$result=mysqli_query($conn,$sql);
		if($result == true){
			$status=7;
			}else{
			$status=8;
		}
		header('location:../page_category.php?status='.$status);
		exit;
?>