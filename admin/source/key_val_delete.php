<?php
	include ("../../include/common.php"); 
	
	if(isset($_POST['postIdTemp'])){
		
		$postIdTemp=$_POST['postIdTemp'];
		$sql="DELETE FROM `cms_options` WHERE `id`='".$postIdTemp."'";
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