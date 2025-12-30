<?php
	include("../../include/common.php");
	$id = $_POST['id'];
	$name = $_POST['name'];
	$sql="UPDATE `marquee` SET `name`='".$name."' WHERE `id`='".$id."'";
	//echo $sql;exit;
	$data=mysqli_query($conn,$sql);
	if($data == true){
		$status = 1;
	}
	else{
		$status = 2;
	}
	header('Location:../manage_marquee.php?status='.$status);
	
	
	
?>