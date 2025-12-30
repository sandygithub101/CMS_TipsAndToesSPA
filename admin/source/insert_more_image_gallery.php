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
		$post_name=$clean->sanitize($_POST['post_name']);
		$post_title=$clean->sanitize($_POST['post_title']);
		$parent_post=$clean->sanitize($_POST['parent_post']);
		$post_content=$clean->sanitize($_POST['post_content']);
		$post_image=$clean->sanitize($_POST['post_image']);
		$featured_image=$clean->sanitize($_POST['featured_image']);
		$post_status=$clean->sanitize($_POST['post_status']);
		$post_priority=$clean->sanitize($_POST['post_priority']);
		$content_type=$clean->sanitize($_POST['content_type']);
		$post_type=$clean->sanitize($_POST['post_type']);
		$category_id="11";
		$slug = $clean->sanitize($_POST['slug']);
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
		//echo $length; echo '<pre>'.print_r($_FILES).'</pre>';exit;
		while($i < $length){
			if(!empty($file["tmp_name"][$i])){
				$nameFile = strtolower(pathinfo($file["name"][$i], PATHINFO_FILENAME ));
				$imageFileType = strtolower(pathinfo($file["name"][$i],PATHINFO_EXTENSION));
				$tempFileName =  $nameFile."-".rand(0,1000)."-".$i.".".$imageFileType;
				$target_file = $target_dir .$tempFileName;
				//echo $target_file; exit;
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
						//$statusOk=1;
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
					}*/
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
				$post_type = 'attachment';
				$post_priority='0';
				$featuredImage='';
				$content_type="image";
				$in_menu='0';
				$tempPostName = $post_title."_".$key;
				$slug = createSlug($tempPostName);
				$sql="INSERT INTO `manage_post`(`post_name`, `post_title`, `parent_post`, `post_content`, `post_image`, `featured_image`, `post_status`, `post_priority`, `content_type`,`post_type`,`content_link`,`slug`,`category_id`,`menu_display`) 
				VALUES ('".$post_name."','".$post_title."','".$parent_post."','".$post_content."','".$post_image."','".$featured_image."','".$post_status."','".$post_priority."','".$content_type."','".$post_type."','".$content_link."','".$slug."','".$category_id."','".$in_menu."')";
				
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
		
		header('location:../manage_gallery.php?status='.$status);
		exit;
	}
?>