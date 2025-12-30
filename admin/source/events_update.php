<?php
include ("../../include/common.php"); 
require_once ("../../libs/function.php"); 
if(isset($_POST['submit'])){
	$event_id=$_POST['event_id'];


	$event_name=$clean->sanitize($_POST['event_name']);
	$event_title=$clean->sanitize($_POST['event_title']);
	$event_description=$clean->sanitize($_POST['event_description']);
	$event_date=$clean->sanitize($_POST['event_date']);  
	$priv_image=$clean->sanitize($_POST['priv_image']);  
	$slug = createSlug($event_name); 
	$target_dir = "../../uploads/event/";
	$filename = '';
	$status = 0;
	$statusOk = 0;

	if(!empty($_FILES["img"]["tmp_name"]) ){ 
		$imageFileType = strtolower(pathinfo($_FILES["img"]["name"],PATHINFO_EXTENSION));
		$filename = date("m-d-y")."-".rand(0,1000)."-".$_FILES["img"]["name"];
		$target_file = $target_dir.$filename;
			// Allow certain file formats

		if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" ) {
				// echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed."; 
			$status=2;
		} 
		else {
			$statusOk=1;
			$status=1;
		}

		if($status != 2){
			if (move_uploaded_file($_FILES["img"]["tmp_name"], $target_file)) {
					// echo "The file ". basename( $_FILES["image"]["name"]). " has been uploaded.";
				$statusOk=1;
				$status=1;
			} 
			else {
					// echo "Sorry, there was an error uploading your file.";
				$status=4;
			}
		}
		else {
			$statusOk=1;
			$status=2;
		}
	}else{
		$filename = $priv_image;
	}

	$sql="UPDATE `manage_event` SET `event_name`='$event_name',`event_title`='$event_title',`event_description`='$event_description',`event_date`='$event_date',`img`='$filename',`slug`='$slug' WHERE `id`='$event_id'";
		//echo $sql;exit;
	$result=mysqli_query($conn,$sql);
	if($result == true){
		$status=1;
	}else{
		$status=2;
	}


	header('location:../manage_events.php?status='.$status);
	exit;
}
?>