<?php
	include ("../../include/common.php"); 
	require_once ("../../libs/function.php"); 
	if(isset($_POST['nav_menu'])){ 
		//$menu=$_POST;
		$id=$_POST['menu_id'];
		$date = date("Y-m-d")."-".date("h-i-s a");  
		/*foreach ($menu as $key => $value)
		{
			$formKeyword = $key;
			$formValue = $value;
			$sql="SELECT * FROM `cms_options`  WHERE `term_key`='".$formKeyword."'";
			$result1=mysqli_query($conn,$sql);
			$row=mysqli_num_rows($result1); 
			if ($row == 0) 
			{
				$sql = "INSERT INTO `cms_options`(`term_key`, `term_value`, `term_category`, `date_time`) 
				VALUES ('".$formKeyword."','".$formValue."','menu','".$date."')"; 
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
				$sql = "UPDATE `cms_options` SET `term_key`='".$formKeyword."',`term_value`='".$formValue."' WHERE `term_key`='".$formKeyword."'";
				if ($conn->query($sql) === TRUE)
				{
					$status = 1;
				} 
				else 
				{
					$status = 2;
				}
			}
		}*/  
			$formValue = $_POST['nav_menu']; 
				$sql = "UPDATE `cms_options` SET `term_value`='".$formValue."' WHERE `id`='".$id."'";
				if ($conn->query($sql) === TRUE)
				{
					$status = 1;
				} 
				else 
				{
					$status = 2;
				} 
		header('location:../add_menu.php?status='.$status);
		exit;
	}
?>