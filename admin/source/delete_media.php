<?php
include ("../../include/common.php"); 
	if(isset($_POST['id'])){
		
	$id=$_POST['id'];
	$sql="DELETE FROM `media_library`  WHERE id='".$id."'";
	//echo $sql;exit;
	$result=mysqli_query($conn,$sql);
	if($result==true){
		echo "1";
		}else
		{
		echo "2";
		}
		
	}
?>