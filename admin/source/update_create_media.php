<?php
	include ("../../include/common.php"); 
	require_once ("../../libs/function.php"); 
	if(isset($_POST['submit'])){
		//var_dump($_FILES);exit;
		$filename = '';
		$id=$clean->sanitize($_POST['id']);
		$media_title=$clean->sanitize($_POST['media_title']);
		$media_link=$clean->sanitize($_POST['media_link']);
		$description=$clean->sanitize($_POST['description']);
		$media_type=$clean->sanitize($_POST['media_type']);
		$is_featured=$clean->sanitize($_POST['is_featured']);
		$category_id=$clean->sanitize($_POST['category_id']);
		$is_visible=$clean->sanitize($_POST['is_visible']);
		$prev_filename = $clean->sanitize($_POST['prev_filename']);
		$template_type=$clean->sanitize($_POST['template_type']);
		$lang=$clean->sanitize($_POST['lang']);
		
		if($media_type == 'audio'){
			$fileType = array("mp3");
			$target_dir = "../../uploads/other/";
			$file = $_FILES["media"];
		}
		else if($media_type == 'video'){
			$fileType = array("mp4","flv","avi","wmv");
			$target_dir = "../../uploads/other/";
			$file = $_FILES["media"];
		}
		
		else if($media_type == 'image'){
			$fileType = array("jpg","png","jpeg","gif");
			$target_dir = "../../uploads/other/";
			$file = $_FILES["media"];
		}
		else if($media_type == 'documents'){
			$fileType = array("ppt","pptx","pdf","doc","docx","txt","xls","xlsx");
			$target_dir = "../../uploads/other/";
			$file = $_FILES["media"];
		}
		
		if (!empty($file["tmp_name"])){
			$nameFile = strtolower(pathinfo($file["name"], PATHINFO_FILENAME ));
			$imageFileType = strtolower(pathinfo($file["name"],PATHINFO_EXTENSION));
			$filename = $nameFile."-".rand(0,1000).".".$imageFileType;			
			$target_file = $target_dir.$filename;
			//echo $target_file;exit;
			// Allow certain file formats
			if (in_array($imageFileType, $fileType))
			{	

					if( compress_image($file["tmp_name"], $target_file, 20)) {
					///echo "The file ". basename( $file["name"]). " has been uploaded.";
						$statusOk=1;
						$status=1;
					} 
					else {
						//echo "Sorry, there was an error uploading your file.";exit;
						//echo $target_dir;
						$status=7;
					}

				/*if (move_uploaded_file($file["tmp_name"], $target_file)) {
					//echo "The file ". basename( $file["name"]). " has been uploaded.";
					$statusOk=1;
					$status=1;
				} 
				else {
					//echo "Sorry, there was an error uploading your file.";
					//echo $target_dir;
					$status=7;
				}*/
				
			}
			else {
				// echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed."; 
				$status=6;
			} 
		}
		else{
			$filename = $prev_filename;
			$status = 1;
		}
		if($status == 1){
			$sql="UPDATE `media_library` SET `media_title`='".$media_title."',`media_description`='".$description."',`media_link`='".$media_link."',
			`media`='".$filename."',`media_type`='".$media_type."',`is_featured`='".$is_featured."',`category_id`='".$category_id."',`template_type`='".$template_type."',
			`is_visible`='".$is_visible."', `lang`='".$lang."' WHERE id='".$id."'";
			
			//echo $sql;exit;
			$result=mysqli_query($conn,$sql);
			if($result == true){
				$status=1;
				}else{
				$status=2;
			}
		}
		header('location:../manage_media_gallery.php?status='.$status);
		exit;
	}
?>