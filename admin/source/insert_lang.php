<?php
	include ("../../include/common.php"); 
	require_once ("../../libs/function.php"); 
	//var_dump($_POST);
	if(isset($_POST['short_name'])){  
		$term_key = $_POST['short_name'];
		$term_value = $_POST['full_name'];
		$menue_id = $_POST['menue_id'];
		if(!empty($_POST['menu_activation'])){
			$menu_activation = $_POST['menu_activation'];
			} else{
			$menu_activation = 0;
		}
		$date = date("Y-m-d")."-".date("h-i-s a"); 
		$sql="SELECT * FROM `cms_options` WHERE `id`='".$menue_id."'";
		//echo $sql;
		$result1=mysqli_query($conn,$sql);
		$row=mysqli_num_rows($result1); 
		//echo $row;exit;
		if ($row == 0) 
		{
			$sql = "INSERT INTO `cms_options`(`term_key`, `term_value`, `term_extra_value`, `term_category`, `date_time`) 
			VALUES ('".$term_key."','".$term_value."','".$menu_activation."','lang','".$date."')"; 
			if ($conn->query($sql) === TRUE)
			{
				$status = 1;
			} 
			else 
			{
				$status = 2;
			}
		}
		else
		{
			$sql = "UPDATE `cms_options` SET `term_key`='".$term_key."',`term_value`='".$term_value."',`term_extra_value`='".$menu_activation."' WHERE `id`='".$menue_id."'";
			//echo $sql;exit;
			if ($conn->query($sql) === TRUE)
			{
				$status = 1;
			} 
			else 
			{
				$status = 2;
			}
		} 
		header('location:../add_language.php?status='.$status);
		exit;
	}
?>