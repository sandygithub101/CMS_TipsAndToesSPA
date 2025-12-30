<?php
	//var_dump($_FILES);echo "ranjeet"; exit;
include ("../../include/common.php"); 
include("../include/check_session_dashboard.php");
require_once ("../../libs/function.php"); 
if(isset($_POST['submit'])){
	$i = 0;
	$content_link = '';
	$filename = '';
	$file = $_FILES["media"];
	$media_title=$clean->sanitize($_POST['media_title']);
	$parent_post="0";
	$description=$clean->sanitize($_POST['description']);
	$category_id=$clean->sanitize($_POST['in_category']);
	$is_visible=$clean->sanitize($_POST['is_visible']);
	$template_type=$clean->sanitize($_POST['template_type']);
	$media_type="image";
	$is_featured="0";
	$content_type="descriptive";
	$post_type="post";
	$slug = createSlug($media_title);
	
	$sql="INSERT INTO `manage_post`(`post_name`, `post_title`, `parent_post`, `post_content`, `post_image`, `post_status`, `post_priority`, `content_type`, `post_type`, `content_link`, `slug`, `menu_display`, `wp_post_id`, `category_id`, `template_type`) VALUES ('$media_title','$media_title','$parent_post','$description','','1','0','$content_type','$post_type','$content_link','$slug','0','','$category_id','".$template_type."')";
		// echo $sql; exit; 
	$result=mysqli_query($conn,$sql);
	if($result == true){
		$last_id=mysqli_insert_id($conn);
		$status=1;
	}
	else{
		$status=2;
	}
	if(isset($file["tmp_name"])){
		$length = sizeof($file["tmp_name"]);
			//var_dump($length); exit;
	}
	
	else{
		$length = 1;
	}
	
	$i = 0;
	$status=1;
	$statusOk = 0;
	$filenameMultiple = array();
	$target_dir = "../../uploads/attachment/image/";
	$length = sizeof($file['name']);
			// echo $length; echo '<pre>'.print_r($_FILES).'</pre>';exit;
	while($i < $length){
		if(!empty($file["tmp_name"][$i])){
			$nameFile = strtolower(pathinfo($file["name"][$i], PATHINFO_FILENAME ));
			$imageFileType = strtolower(pathinfo($file["name"][$i],PATHINFO_EXTENSION));
			$tempFileName =  $nameFile."-".rand(0,1000)."-".$i.".".$imageFileType;
			$target_file = $target_dir .$tempFileName;
					//echo $target_file; exit;
					// echo $tempFileName; exit;
			$imageFileType = strtolower(pathinfo($file["name"][$i],PATHINFO_EXTENSION));
					// Allow certain file formats
			
			if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
				&& $imageFileType != "gif" ) {
						echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";//exit;
					$status=2;
				} 
				else {
					
					if( compress_image($file["tmp_name"][$i], $target_file, 20)) {
					// echo "The file ". basename( $_FILES["post_image"]["name"]). " has been uploaded.";
							// $statusOk=1;
						$status=1;
						$statusOk++;
						array_push($filenameMultiple, $tempFileName);
					} 
					else {
						// echo "Sorry, there was an error uploading your file.";
						$status=4;
					}

						/*if (move_uploaded_file($file["tmp_name"][$i], $target_file)) {
							// echo "The file ". basename( $_FILES["post_image"]["name"]). " has been uploaded.";
							//$statusOk=1;
							$status=1;
							$statusOk++;
							array_push($filenameMultiple, $tempFileName);
						} 
						else {
							// echo "Sorry, there was an error uploading your file.";
							$status=4;
						}  */
					} 
				}
				else{
					$i=$length;
					$status = 5; // File Upload Error Retry
					$statusOk=0;
				} 
				
				$i++;
			}
			// var_dump($statusOk);exit;
			
			if($statusOk == $length){
				$statusOk = 0;
				foreach($filenameMultiple as $key => $content_link){
					$filename = '';
					$post_type = 'attachment';
					$priority='0';
					$featuredImage='';
					$content_type="image";
					$in_menu='0';
					$tempPostName = $media_title."_".$key;
					$slug = createSlug($tempPostName);
					$sql="INSERT INTO `manage_post`(`post_name`, `post_title`, `parent_post`, `post_content`, `post_image`, `featured_image`, `post_status`, `post_priority`, `content_type`,`post_type`,`content_link`,`slug`,`category_id`,`template_type`,`menu_display`) 
					VALUES ('".$tempPostName."','".$media_title."','".$last_id."','".$description."','".$filename."','".$featuredImage."','1','".$priority."','".$content_type."','".$post_type."','".$content_link."','".$slug."','".$category_id."','".$template_type."','".$in_menu."')";
					
					// echo $sql;exit;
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
			
			header('location:../gallery.php?status='.$status);
			exit;
		}
	?>