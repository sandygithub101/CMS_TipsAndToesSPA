<?php
	include ("../../include/common.php"); 
	require_once ("../../libs/function.php"); 
	//var_dump($_POST);
	if(isset($_POST['submit']))
	{
	//var_dump($_POST['template_type']);exit;
	//var_dump($_POST);exit;
		$content_link = '';
		$filename = '';
		$name=$clean->sanitize($_POST['name']);
		$post_title=$clean->sanitize($_POST['post_title']);
		$parent_post=$clean->sanitize($_POST['parent_post']);
		$priority=$clean->sanitize($_POST['priority']);
		$post_status=$clean->sanitize($_POST['status']);
		$content_type=$clean->sanitize($_POST['content_type']);
		$featuredImage=$clean->sanitize($_POST['featuredImage']);
		$associated_gallery=$clean->sanitize($_POST['associated_gallery']);
		$template_type=$clean->sanitize($_POST['template_type']);
		$post_type=$clean->sanitize($_POST['post_type']);
		$category_id=$clean->sanitize($_POST['in_category']);
		$lang=$clean->sanitize($_POST['lang']);
		$slug = createSlug($name); 
		if(!empty($_POST['in_menu'])){
			$in_menu = $_POST['in_menu'];
			}else{
			$in_menu = 0;
		}
		
		if(!empty($_POST['description'])){
			$description = $_POST['description'];
			}else{
			$description = '';
		}
		
		if($content_type == 'audio'){
			$fileType = array("mp3");
			$target_dir = "../../uploads/".$post_type."/audio/";
			$file = $_FILES["post_audio"];
			$fileContent ='';
		}
		else if($content_type == 'descriptive'){
			$fileType = array("jpg","png","jpeg","gif");
			$fileContent = $_FILES['post_content_image'];
			$file = '';
			//var_dump($file);exit;
			$target_dir = "../../uploads/".$post_type."/descriptive/";
			//echo $target_dir;echo;
		}
		else if($content_type == 'video'){
			$fileType = array("mp4","flv","avi","wmv");
			$file = $_FILES['post_video'];
			$target_dir = "../../uploads/".$post_type."/video/";
			$fileContent ='';
		}
		
		else if($content_type == 'image'){
			$fileType = array("jpg","png","jpeg","gif");
			$file = $_FILES["post_image"];
			$target_dir = "../../uploads/".$post_type."/image/";
			$fileContent = '';
		}
		else if($content_type == 'document'){
			$fileType = array("ppt","pptx","pdf","doc","docx","txt","xls","xlsx");
			$file = $_FILES["post_documnet"];
			//var_dump($file);exit;
			$target_dir = "../../uploads/".$post_type."/document/";
			$fileContent = '';
		}
		
		if (!empty($file["tmp_name"])){
			
			$nameFile = strtolower(pathinfo($file["name"], PATHINFO_FILENAME ));
			$imageFileType = strtolower(pathinfo($file["name"],PATHINFO_EXTENSION));
			$content_link = $nameFile."-".rand(0,1000).".".$imageFileType;
			
			$target_file = $target_dir.$content_link;
			// Allow certain file formats
			if (in_array($imageFileType, $fileType))
			{
				if (move_uploaded_file($file["tmp_name"], $target_file)) {
					//echo "The file ". basename( $file["name"]). " has been uploaded.";
					$statusOk=1;
					$status=1;
				} 
				else {
					//echo "Sorry, there was an error uploading your file.";
					//echo $target_dir;
					$status=7;
				}
				
			}
			else {
				// echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed."; 
				$status=6;
			} 
		}else{
			$content_link = '';
			$status=1;
			} 
		
		if (!empty($fileContent['tmp_name'])){
			$nameFile = strtolower(pathinfo($fileContent["name"], PATHINFO_FILENAME ));
			$imageFileType = strtolower(pathinfo($fileContent["name"],PATHINFO_EXTENSION));
			$filename = $nameFile."-".rand(0,1000).".".$imageFileType;
			
			$target_file = $target_dir.$filename;
			// Allow certain fileContent formats
			if (in_array($imageFileType, $fileType))
			{
				if (move_uploaded_file($fileContent["tmp_name"], $target_file)) {
					//echo "The file ". basename( $fileContent["name"]). " has been uploaded.";
					$statusOk=1;
					$status=1;
				} 
				else {
					//echo "Sorry, there was an error uploading your file.";
					//echo $target_dir;
					$status=7;
				}
				
			}
			else {
				// echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed."; 
				$status=6;
			} 
			
		}else{
			$filename = '';
			$status=1;
		} 
		
		
		if($status == 1){
			$sql="INSERT INTO `manage_post`(`post_name`, `post_title`, `parent_post`, `post_content`, `post_image`, `featured_image`, `post_status`, `post_priority`, `content_type`,`post_type`,`content_link`,`slug`,`category_id`,`menu_display`,`template_type`,`associated_gallery`,`lang`) 
			VALUES ('".$name."','".$post_title."','".$parent_post."','".$description."','".$filename."','".$featuredImage."','".$post_status."','".$priority."','".$content_type."','".$post_type."','".$content_link."','".$slug."','".$category_id."','".$in_menu."','".$template_type."','".$associated_gallery."','".$lang."')";
			
			//echo $sql;exit;
			$result=mysqli_query($conn,$sql);
			if($result == true){
				$status=1;
				}else{
				$status=2;
			}
		}
		header('location:../create_page.php?status='.$status);
		exit;
	}
?>