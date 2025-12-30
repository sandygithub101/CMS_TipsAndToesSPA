<?php
	include ("../../include/common.php"); 
	require_once ("../../libs/function.php"); 
	if(isset($_POST['submit'])){ 
		$key=$clean->sanitize($_POST['key']);
		$value=$clean->sanitize($_POST['value']); 
		if( isset($_POST['value_type']) && !empty($_POST['value_type']) ){
			$value_type=$clean->sanitize($_POST['value_type']);
		}
		else{
			$value_type = "1";
		}
		
		if( isset($_POST['icon']) && !empty($_POST['icon']) ){
			$icon=$clean->sanitize($_POST['icon']);
		}
		else{
			$icon = "";
		} 
		
		$extraArray = serialize(array("value_type" => $value_type,"icon" => $icon ));
		$cat_id=$clean->sanitize(ucwords($_POST['cat_id']));
		$sql="UPDATE `cms_options` SET `term_key`='".$key."',`term_value`='".$value."',`term_extra_value`='".$extraArray."' WHERE `id`='".$cat_id."'";
		$result=mysqli_query($conn,$sql);
		if($result == true){
			$status=1;
		}
		else{
			$status=2;
		}
		header('location:../add_itinerary_master.php?status='.$status);
		exit;
	}
?>