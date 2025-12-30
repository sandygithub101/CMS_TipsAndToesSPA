<?php
	include ("../../include/common.php"); 
	
	if(isset($_POST['id'])){
		//var_dump($_POST['post_id']);
		foreach ($_POST['id'] as $key => $value){
			$id=$_POST['id'];
			//echo $value['value'];
			$sql="DELETE FROM `media_library` WHERE `id`='".$value['value']."'";
			//echo $sql."<br>";
			$result=mysqli_query($conn,$sql);
		}
		//exit;	
		if($result==true){
				echo "1";
			}else
			{
				echo "2";
			}
	}
?>