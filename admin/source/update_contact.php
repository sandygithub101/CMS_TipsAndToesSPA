<?php
	include("../../include/common.php");
	$id=$_POST['contactId'];
	$status=$_POST['statusType'];
	
	if($status=='read'){
		$sql="UPDATE `contact` SET `action`='1',`status`='1' WHERE contact_id='$id'";
		//echo $sql; exit;
		$data = mysqli_query($conn, $sql);
		if($data == true){
			$status = 5;
		}
		else{
			$status = 2;
		}
		
	}
	else 
		if($status=='unread'){
		
		$sql="UPDATE `contact` SET `action`='2',`status`='2' WHERE contact_id='$id'";
		//echo $sql; exit;
		$data=mysqli_query($conn,$sql);
		if($data == true){
			$status = 6;
		}
		else{
			$status = 2;
		} 
	}
	echo $status;
	//header('Location:../view_contact.php?status='.$status);
	
	
	
?>