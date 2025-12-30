<?php
	include ("../../include/common.php"); 
	require_once ("../../libs/function.php"); 
	//var_dump($_POST);
	if(isset($_POST['nav_menu'])){  
		$term_key = $_POST['nav_menu'];
		$menu_id = $_POST['menue_id'];
		$term_sub_category = $_POST['block_term_category'];
		if(!empty($_POST['menu_activation'])){
			$menu_activation = $_POST['menu_activation'];
			} 
			else{
			$menu_activation = 0;
		}
		$date = date("Y-m-d")."-".date("h-i-s a"); 
		$sql="SELECT * FROM `cms_options` WHERE `id`='".$menu_id."'";
		//echo $sql;
		$result1=mysqli_query($conn,$sql);
		$row=mysqli_num_rows($result1); 
		// echo $row;exit;
		if ($row == 0) 
		{
			$sql = "INSERT INTO `cms_options`(`term_key`, `term_value`, `term_extra_value`, `term_category`, `term_sub_category`, `date_time`) 
			VALUES ('".$term_key."','','".$menu_activation."','block','".$term_sub_category."','".$date."')"; 
				//  echo $sql; exit;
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
			$sql = "UPDATE `cms_options` SET `term_key`='".$term_key."',`term_extra_value`='".$menu_activation."' ,`term_sub_category`='".$term_sub_category."' WHERE `id`='".$menu_id."'";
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
		header('location:../add_menu.php?status='.$status);
		exit;
	}
?>