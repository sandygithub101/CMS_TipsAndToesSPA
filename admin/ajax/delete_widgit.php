<?php
	include("../../include/common.php");
	if(isset($_POST['widget_edit_Id']))
	{
		$id=$_POST['widget_edit_Id'];
		$sql = "DELETE FROM `cms_options` WHERE `id`='".$id."'";
		if ($conn->query($sql) === TRUE)
		{
			echo "1";
		}
		else 
		{
			echo "2";
		}
	}
?>