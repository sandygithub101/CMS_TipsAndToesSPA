<?php
	//var_dump($_FILES); exit;
include ("../../include/common.php"); 
include("../include/check_session_dashboard.php");
require_once ("../../libs/function.php"); 
if(isset($_POST['submit'])){
	$status = 0;
	$filename = '';
	$media_title=$clean->sanitize($_POST['media_title']);
	$media_link=$clean->sanitize($_POST['media_link']);
	$description=$clean->sanitize($_POST['description']);
	$media_type=$clean->sanitize($_POST['media_type']);
	$is_featured=$clean->sanitize($_POST['is_featured']);
	$category_id=$clean->sanitize($_POST['category_id']);
	$is_visible=$clean->sanitize($_POST['is_visible']);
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
		}//documents
		else if($media_type == 'documents'){
			$fileType = array("ppt","pptx","pdf","doc","docx","txt","xls","xlsx");
			$target_dir = "../../uploads/other/";
			$file = $_FILES["media"];
		}
		if(isset($file["tmp_name"])){
			$length = sizeof($file["tmp_name"]);
		}
		else{
			$length = 1;
		}

		function compress_image($tmp, $urlTemp, $quality) {
				
				$info = getimagesize($tmp);
		//echo var_dump($info);
				if ($info['mime'] == 'image/jpeg')
					$image = imagecreatefromjpeg($tmp);
				
				elseif ($info['mime'] == 'image/gif')
					$image = imagecreatefromgif($tmp);
				
				elseif ($info['mime'] == 'image/png')
					$image = imagecreatefrompng($tmp);
				
				$filename = imagejpeg($image, $urlTemp, $quality);
				return $filename;
			}
		if($length == 1 ){

			if (!empty($file["tmp_name"][0])){
				
				$nameFile = strtolower(pathinfo($file["name"][0], PATHINFO_FILENAME ));
				$imageFileType = strtolower(pathinfo($file["name"][0],PATHINFO_EXTENSION));
				$filename = $nameFile."-".rand(0,1000).".".$imageFileType;
				
				$target_file = $target_dir.$filename;
				//echo $target_file;exit;
				// Allow certain file formats

				if (in_array($imageFileType, $fileType))
				{
					if( compress_image($file["tmp_name"][0], $target_file, 20)) {
					///echo "The file ". basename( $file["name"]). " has been uploaded.";
						$statusOk=1;
						$status=1;
					} 
					else {
						//echo "Sorry, there was an error uploading your file.";
						//echo $target_dir;
						$status=7;
					}
					/*if (move_uploaded_file($file["tmp_name"][0], $target_file)) {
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
			}else
			{
				$filename = '';
				$status=1;
			} 
			echo $filename; exit;

			if($status == 1){
				$sql="INSERT INTO `media_library`(`media_title`, `media_description`, `media_link`,`media`, `media_type`, `is_featured`, `category_id`, `template_type`, `is_visible`, `lang`) 
				VALUES ('".$media_title."','".$description."','".$media_link."','".$filename."','".$media_type."','".$is_featured."','".$category_id."','".$template_type."','".$is_visible."','".$lang."')";
				//echo $sql; exit;
				$result=mysqli_query($conn,$sql);
				if($result == true){
					$status=1;
				}
				else{
					$status=2;
				}
			}
		}else{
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
			}//documents
			else if($media_type == 'documents'){
				$fileType = array("ppt","pptx","pdf","doc","docx","txt","xls","xlsx");
				$target_dir = "../../uploads/other/";
				$file = $_FILES["media"];
			}
			$i = 0;
			$status=1;
			$statusOk = 0;
			$filenameMultiple = array();
			$target_dir = "../../uploads/other/";
			$length = sizeof($_FILES['media']['name']);
			//echo '<pre>'.print_r($_FILES).'</pre>';exit;
			while($i < $length){
				if(!empty($file["tmp_name"][$i])){
					$nameFile = strtolower(pathinfo($file["name"][$i], PATHINFO_FILENAME ));
					$imageFileType = strtolower(pathinfo($file["name"][0],PATHINFO_EXTENSION));
					$tempFileName =  $nameFile."-".rand(0,1000)."-".$i.".".$imageFileType;
					$target_file = $target_dir .$tempFileName;
					//echo $target_file; exit;
					$imageFileType = strtolower(pathinfo($file["name"][$i],PATHINFO_EXTENSION));
					// Allow certain file formats
					if (in_array($imageFileType, $fileType))
					{
						/*if (move_uploaded_file($file["tmp_name"][$i], $target_file)) {
							// echo "The file ". basename( $_FILES["media"]["name"]). " has been uploaded.";
							//$statusOk=1;
							$status=1;
							$statusOk++;
							array_push($filenameMultiple, $tempFileName);
						} 
						else {
							// echo "Sorry, there was an error uploading your file.";
							$status=4;
						}  */


						if( compress_image($file["tmp_name"][$i], $target_file, 60)){
					// echo "The file ". basename( $_FILES["media"]["name"]). " has been uploaded.";
							//$statusOk=1;
							$status=1;
							$statusOk++;
							array_push($filenameMultiple, $tempFileName);
						} 
						else {
						// echo "Sorry, there was an error uploading your file.";
							$status=4;
						}
						
					}
					else {
						// echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed."; 
						$status=6;
					} 
				}
				else{
					$i=$length;
					$status = 5; // File Upload Error Retry
					$statusOk=0;
				} 
				
				$i++;
			}
			//var_dump($filenameMultiple);exit;
			
			if($statusOk == $length){
				$statusOk = 0;
				foreach($filenameMultiple as $key => $content_link){
					$filename = '';
					$tempPostName = $media_title."_".$key;
					$slug = createSlug($tempPostName);
					$sql="INSERT INTO `media_library`(`media_title`, `media_description`, `media_link`,`media`, `media_type`, `is_featured`, `category_id`, `template_type`, `is_visible`, `lang`) 
					VALUES ('".$media_title."','".$description."','".$media_link."','".$content_link."','".$media_type."','".$is_featured."','".$category_id."','".$template_type."','".$is_visible."','".$lang."')";
					
					//echo $sql;exit;
					$result=mysqli_query($conn,$sql);
					if($result == true){
						$statusOk++;
					}
					else{
						$status=2;
					}
				}
			}
			if($statusOk == $length){
				$status=1;
			}
			else{
				$status=2;
			}
		}
		header('location:../media_gallery.php?status='.$status);
		exit;
	}
?>