<?php 
include ("../../include/common.php"); 
//require_once ("../../libs/function.php");

$menu_id=base64_decode($_GET['id']); 


		$sql="DELETE FROM `cms_options` WHERE id='".$menu_id."'";

		//echo $sql;
		
		$result=mysqli_query($conn,$sql);
		
		 
		if($result == true){
			$status=9;
		}else{
			$status=10;
		}
		header("location:../add_menu.php?status=".$status);
		


?>