<?php
	include ("../../include/common.php"); 
	
	if(isset($_POST['id'])){
		//var_dump($_POST['post_id']);
		foreach ($_POST['id'] as $key => $value){
			//echo $value['value'];
			$sql="DELETE FROM `manage_post` WHERE `post_id`='".$value['value']."'";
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