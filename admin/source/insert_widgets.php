<?php
	include ("../../include/common.php"); 
	require_once ("../../libs/function.php"); 
	if(isset($_POST['title'])){  
		$widget_id = $_POST['widget_id'];
		$term_key = $_POST['title'];
		$term_value = htmlspecialchars($_POST['term_value']);
		$term_category = $_POST['term_category'];
		$slug = createSlug($term_key);
		$date = date("Y-m-d")."-".date("h-i-s a"); 
		$sql="SELECT * FROM `cms_options` WHERE `id`='".$widget_id."'";
		//echo $sql;
		$result1=mysqli_query($conn,$sql);
		$row=mysqli_num_rows($result1); 
		//echo $slug;exit;
		if ($row == 0) 
		{
			$sql = "INSERT INTO `cms_options`(`term_key`, `term_value`, `term_extra_value`, `term_category`, `date_time`) 
			VALUES ('".$slug."','".$term_value."','".$term_key."','".$term_category."','".$date."')"; 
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
		else
		{
			$sql = "UPDATE `cms_options` SET `term_key`='".$slug."',`term_value`='".$term_value."',`term_extra_value`='".$term_key."', `term_category`='".$term_category."' WHERE `id`='".$widget_id."'";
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
		header('location:../add_widgets.php?status='.$status);
		exit;
	}
?>