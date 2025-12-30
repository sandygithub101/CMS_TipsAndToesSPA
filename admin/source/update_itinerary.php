<?php
include ("../../include/common.php"); 
require_once ("../../libs/function.php"); 
if(isset($_POST['submit'])){
	/*echo "<pre>";
	var_dump($_POST['htmlId']);
	echo "</pre>"; 
	exit;*/
		//var_dump($_POST);exit;
	$content_link = '';
	$filename = '';
	$post_id=$clean->sanitize($_POST['post_id']);
	$name=$clean->sanitize($_POST['name']);
	$post_title=$clean->sanitize($_POST['post_title']);
	$post_keyword=$clean->sanitize(ucwords($_POST['post_keyword']));
	$short_discription=$clean->sanitize($_POST['short_discription']);
	$parent_post=$clean->sanitize($_POST['parent_post']);
	$priority=$clean->sanitize($_POST['priority']);
	$post_status=$clean->sanitize($_POST['status']);
	$content_type=$clean->sanitize($_POST['content_type']);
	$featuredImage=$clean->sanitize($_POST['featuredImage']);
	$template_type=$clean->sanitize($_POST['template_type']);
	$associated_gallery=$clean->sanitize($_POST['associated_gallery']);
	$lang=$clean->sanitize($_POST['lang']);
	if(!empty($_POST['media_link'])){
		$media_link=$clean->sanitize($_POST['media_link']);
	}else if(!empty($_POST['post_video_link'])){
		$media_link = $_POST['post_video_link'];
	}else{
		$media_link = '';
	}
	$post_type=$clean->sanitize($_POST['post_type']);
	if(empty($parent_post) && $post_type == 'post'){
		$parent_post = 0;
	}
	$category_id=$clean->sanitize($_POST['in_category']);
	$slug = createSlug($name);
	//echo $slug;exit;
	$prev_content_link = $clean->sanitize($_POST['prev_content_link']);
	$prev_filename = $clean->sanitize($_POST['prev_filename']);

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

		/*if(!empty($_POST['in_menu'])){
			$in_menu = $_POST['in_menu'];
			}else{
			$in_menu = 0;
		}*/
		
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
		}
		else{
			$content_link = $prev_content_link;
			//echo $content_link; exit;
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
			
		}
		else{
			$filename = $prev_filename;
			$status=1;
		} 
		
		if($status == 1){
			$sql="UPDATE `manage_post` SET `post_name`='".$name."',`post_title`='".$post_title."',`post_keyword`='".$post_keyword."',`short_discription`='".$short_discription."',`parent_post`='".$parent_post."',
			`post_content`='".$description."',`post_image`='".$filename."',`featured_image`='".$featuredImage."',`post_status`='".$post_status."',`post_priority`='".$priority."',
			`content_type`='".$content_type."',`post_type`='".$post_type."', `content_link`='".$content_link."', `slug`='".$slug."', `menu_display`='".$in_menu."', `category_id`='".$category_id."', `template_type`='".$template_type."', `associated_gallery`='".$associated_gallery."', `video_gallery_link`='".$media_link."', `lang`='".$lang."' WHERE post_id='".$post_id."'";
			
			//echo $sql;exit;
			$result=mysqli_query($conn,$sql);
			if($result == true){
				for ($x = 0; $x < sizeof($_POST['key_val_id']); $x++) {
					$keyTemp = $_POST['key'][$x];
					$valueTemp = $_POST['value'][$x];
					$idTemp = $_POST['key_val_id'][$x];
					
					$htmlKey = $_POST['htmlKey'][$x];
					$htmlValue = $_POST['htmlValue'][$x];
					$htmlId = $_POST['htmlId'][$x];
					
					$htmlKeyTemp = 'htmlKey'.$keyTemp;
					$htmlValTemp = 'htmlValue'.$keyTemp;
					$htmlIdTemp = 'htmlId'.$keyTemp;
					
					//var_dump($htmlId);
					if(isset($idTemp) && !empty($idTemp)) {
						$sqlKeyVal = "UPDATE `cms_options` SET `term_value`='".$valueTemp."', `term_extra_value`='".$post_id."', `term_category`='', `date_time`='".$date."' WHERE `id`='".$idTemp."'";
			//echo $sql;exit;
						if ($conn->query($sqlKeyVal) === TRUE)
						{
							$status = 1;
						} 
						else 
						{
							$status = 2;
						}
					}else if(isset($idTemp) && empty($idTemp)){
						$sqlKeyVal = "INSERT INTO `cms_options`(`term_key`, `term_value`, `term_extra_value`, `term_category`, `date_time`) 
						VALUES ('".$keyTemp."','".$valueTemp."','".$post_id."','','".$date."')";
						if ($conn->query($sqlKeyVal) === TRUE)
						{
							$status = 1;
						} 
						else 
						{
							$status = 2;
						}
					}
					if(isset($htmlId) && !empty($htmlId)) {
					//echo $htmlId;
						$sqlKeyVal = "UPDATE `cms_options` SET `term_key`='".$htmlKey."', `term_value`='".$htmlValue."', `date_time`='".$date."' WHERE `id`='".$htmlId."'";
						//echo $sqlKeyVal;exit;
						if ($conn->query($sqlKeyVal) === TRUE) 
						{
							$status = 1;
						} 
						else 
						{
							$status = 2;
						}
					}
					if(!empty($_POST[$htmlKeyTemp])){
						//var_dump($_POST[$htmlKeyTemp]);
						//echo $_POST[$htmlKeyTemp];
						$extraHtmlVal = sizeof($_POST[$htmlKeyTemp]);
						//echo $extraHtmlVal;
						for ($i = 0; $i < $extraHtmlVal; $i++) {
						$keyAddTemp = $_POST[$htmlKeyTemp][$i];
						$valueAddTemp = $_POST[$htmlValTemp][$i];
						$idAddTemp = $_POST[$htmlIdTemp][$i];
						$sqlKeyVal = "INSERT INTO `cms_options`(`term_key`, `term_value`, `term_extra_value`, `term_category`, `date_time`) 
						VALUES ('".$keyAddTemp."','".$valueAddTemp."','".$post_id."','".$idAddTemp."','".$date."')";
						//echo $sqlKeyVal;//exit;
						if ($conn->query($sqlKeyVal) === TRUE)
						{
							$status = 1;
						} 
						else 
						{
							$status = 2;
						}
					}
					}
				} 
			}else{
				$status=2;
			}
		}
		header('location:../manage_itinerary.php?status='.$status);
		exit;
	}
?>