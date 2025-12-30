<?php
	ob_start();
	include ("../../include/common.php"); 
	require_once ("../../libs/function.php"); 
	if(isset($_POST['submit'])){
		/*echo "<pre>";
			var_dump($_POST);
		echo "</pre>";exit;*/
		$i = 0;
		$content_link = '';
		$filename = '';
		$name=$clean->sanitize($_POST['name']);
		$post_title=$clean->sanitize($_POST['post_title']);
		$post_keyword=$clean->sanitize(ucwords($_POST['post_keyword']));
		$short_discription=$clean->sanitize($_POST['short_discription']);
		$parent_post=$clean->sanitize($_POST['parent_post']);
		$post_type=$clean->sanitize($_POST['post_type']);
		$priority=$clean->sanitize($_POST['priority']);
		$post_status=$clean->sanitize($_POST['status']);
		$content_type=$clean->sanitize($_POST['content_type']);
		$category_id=$clean->sanitize($_POST['in_category']);
		$featuredImage=$clean->sanitize($_POST['featuredImage']);
		$template_type=$clean->sanitize($_POST['template_type']);
		$associated_gallery=$clean->sanitize($_POST['associated_gallery']);
		$lang=$clean->sanitize($_POST['lang']);
		if(!empty($_POST['media_link'])){
			$media_link=$clean->sanitize($_POST['media_link']);
			}else if(!empty($_POST['post_video_link'])){
			$media_link = explode(',',$_POST['post_video_link']);
			}else{
			$media_link = '';
		}
		
		$slugTemp = createSlug($name);
		
		$sqlCheckSlug = "SELECT `slug` FROM `manage_post` WHERE `slug`='".$slugTemp."'";
		$resultCheckSlug = $conn->query($sqlCheckSlug); 
		if ($resultCheckSlug->num_rows > 0) { 
			$slug = $slugTemp."-".rand(1,10);
			}else{
			$slug = $slugTemp;
		}
		
		
		if(empty($parent_post) && $post_type == 'post'){
			$parent_post = 0;
		}
		if(!empty($_POST['in_menu'])){
			$in_menu = $_POST['in_menu'];
			}else{
			$in_menu = 0;
		}
		
		if(!empty($_POST['description'])){
			$description = $_POST['description'];
		}
		else{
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
		if(isset($file["tmp_name"])){
			$length = sizeof($file["tmp_name"]);
		}
		else{
			$length = 1;
		}
		//var_dump($length);exit;
		//var_dump($media_link);exit;
		if(!empty($_POST['post_video_link'])){
			foreach($media_link as $key => $mediaLink){
				$filename = '';
				$tempPostName = $name."_".$key;
				$slug = createSlug($tempPostName);
				$sql="INSERT INTO `manage_post`(`post_name`, `post_title`, `post_keyword`, `short_discription`, `parent_post`, `post_content`, `post_image`, `featured_image`, `post_status`, `post_priority`, `content_type`,`post_type`,`content_link`,`slug`,`category_id`,`menu_display`,`template_type`,`associated_gallery`,`video_gallery_link`,`lang`) 
				VALUES ('".$tempPostName."','".$post_title."','".$post_keyword."','".$short_discription."','".$parent_post."','".$description."','".$filename."','".$featuredImage."','".$post_status."','".$priority."','".$content_type."','".$post_type."','".$content_link."','".$slug."','".$category_id."','".$in_menu."','".$template_type."','".$associated_gallery."','".$mediaLink."','".$lang."')";
				
				//echo $sql;exit;
				if ($conn->query($sql) === TRUE) {
					$last_id = $conn->insert_id;
					for ($x = 0; $x < sizeof($_POST['key']); $x++) {
						$keyTemp = $_POST['key'][$x];
						$valueTemp = $_POST['value'][$x];
						$sqlKeyVal = "INSERT INTO `cms_options`(`term_key`, `term_value`, `term_extra_value`, `term_category`, `date_time`) 
						VALUES ('".$keyTemp."','".$valueTemp."','".$last_id."','','".$date."')";
						//echo $sql;exit;
						if ($conn->query($sqlKeyVal) === TRUE)
						{
							$status = 1;
						} 
						else 
						{
							$status = 2;
						}
					}
					for ($x = 0; $x < sizeof($_POST['superKeyValue']); $x++) {
						$superKeyValueId = $_POST['superKeyValue'][$x];
						$htmlKeyTemp = 'htmlKey'.$superKeyValueId;
						$htmlValTemp = 'htmlValue'.$superKeyValueId;
						$htmlKey = $_POST[$htmlKeyTemp]; 
						/*foreach ( $_POST[$htmlKeyTemp] as $value) {
							echo $value."<br>".$superKeyValueId;
							$sqlKeyVal = "INSERT INTO `cms_options`(`term_key`, `term_value`, `term_extra_value`, `term_category`, `date_time`) 
							VALUES ('".$keyTemp."','".$valueTemp."','".$last_id."','','".$date."')";
							//echo $sql;exit;
							if ($conn->query($sqlKeyVal) === TRUE)
							{
							$status = 1;
							} 
							else 
							{
							$status = 2;
							}
						}*/
						if(!empty($_POST[$htmlKeyTemp]))
						{
							foreach (array_combine($_POST[$htmlKeyTemp], $_POST[$htmlValTemp]) as $key => $value) {
								//print $key . 'is your key and <br>'  . $value . 'is your value <br>';
								$sqlKeyVal = "INSERT INTO `cms_options`(`term_key`, `term_value`, `term_extra_value`, `term_category`, `date_time`) 
								VALUES ('".$key."','".$value."','".$last_id."','".$superKeyValueId."','".$date."')";
								//echo $sql;exit;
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
					
				}
				else{
					$status=2;
				}
			}
			}else{
			if($length == 1 ){
				if (!empty($file["tmp_name"][0])){
					
					$nameFile = strtolower(pathinfo($file["name"][0], PATHINFO_FILENAME ));
					$imageFileType = strtolower(pathinfo($file["name"][0],PATHINFO_EXTENSION));
					$content_link = $nameFile."-".rand(0,1000).".".$imageFileType;
					
					$target_file = $target_dir.$content_link;
					// Allow certain file formats
					if (in_array($imageFileType, $fileType))
					{
						if (move_uploaded_file($file["tmp_name"][0], $target_file)) {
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
				else
				{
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
					
				}
				else{
					$filename = '';
					$status=1;
				} 
				
				
				if($status == 1){
					$sql="INSERT INTO `manage_post`(`post_name`, `post_title`, `post_keyword`, `short_discription`, `parent_post`, `post_content`, `post_image`,`featured_image`, `post_status`, `post_priority`, `content_type`,`post_type`,`content_link`,`slug`,`category_id`,`menu_display`,`template_type`, `associated_gallery`,`video_gallery_link`,`lang`) 
					VALUES ('".$name."','".$post_title."','".$post_keyword."','".$short_discription."','".$parent_post."','".$description."','".$filename."','".$featuredImage."','".$post_status."','".$priority."','".$content_type."','".$post_type."','".$content_link."','".$slug."','".$category_id."','".$in_menu."','".$template_type."','".$associated_gallery."','".$media_link."','".$lang."')";
					
					//echo $sql;exit;
					
					if ($conn->query($sql) === TRUE) {
						$last_id = $conn->insert_id;
						for ($x = 0; $x < sizeof($_POST['key']); $x++) {
							$keyTemp = $_POST['key'][$x];
							$valueTemp = $_POST['value'][$x];
							$sqlKeyVal = "INSERT INTO `cms_options`(`term_key`, `term_value`, `term_extra_value`, `term_category`, `date_time`) 
							VALUES ('".$keyTemp."','".$valueTemp."','".$last_id."','','".$date."')";
							//echo $sql;exit;
							if ($conn->query($sqlKeyVal) === TRUE)
							{
								$status = 1;
							} 
							else 
							{
								$status = 2;
							}
						} 
						for ($x = 0; $x < sizeof($_POST['superKeyValue']); $x++) {
							$superKeyValueId = $_POST['superKeyValue'][$x];
							$htmlKeyTemp = 'htmlKey'.$superKeyValueId;
							$htmlValTemp = 'htmlValue'.$superKeyValueId;
							$htmlKey = $_POST[$htmlKeyTemp]; 
							/*foreach ( $_POST[$htmlKeyTemp] as $value) {
								echo $value."<br>".$superKeyValueId;
								$sqlKeyVal = "INSERT INTO `cms_options`(`term_key`, `term_value`, `term_extra_value`, `term_category`, `date_time`) 
								VALUES ('".$keyTemp."','".$valueTemp."','".$last_id."','','".$date."')";
								//echo $sql;exit;
								if ($conn->query($sqlKeyVal) === TRUE)
								{
								$status = 1;
								} 
								else 
								{
								$status = 2;
								}
							}*/
							if(!empty($_POST[$htmlKeyTemp]))
							{
								foreach (array_combine($_POST[$htmlKeyTemp], $_POST[$htmlValTemp]) as $key => $value) {
									//print $key . 'is your key and <br>'  . $value . 'is your value <br>';
									$sqlKeyVal = "INSERT INTO `cms_options`(`term_key`, `term_value`, `term_extra_value`, `term_category`, `date_time`) 
									VALUES ('".$key."','".$value."','".$last_id."','".$superKeyValueId."','".$date."')";
									//echo $sql;exit;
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
					}
					else{
						$status=2;
					}
				}
				//echo $status;  exit;
			}
			else{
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
					//var_dump($file);exit;
					$target_dir = "../../uploads/".$post_type."/document/";
					$fileContent = '';
				}
				$i = 0;
				$status=1;
				$statusOk = 0;
				$filenameMultiple = array();
				$target_dir = "../../uploads/".$post_type."/image/";
				$length = sizeof($file['name']);
				//echo '<pre>'.//print_r($_FILES).'</pre>';exit;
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
							if (move_uploaded_file($file["tmp_name"][$i], $target_file)) {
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
						$tempPostName = $name."_".$key;
						$slug = createSlug($tempPostName);
						$sql="INSERT INTO `manage_post`(`post_name`, `post_title`, `post_keyword`, `short_discription`, `parent_post`, `post_content`, `post_image`, `featured_image`, `post_status`, `post_priority`, `content_type`,`post_type`,`content_link`,`slug`,`category_id`,`menu_display`,`template_type`,`associated_gallery`,`video_gallery_link`,`lang`) 
						VALUES ('".$tempPostName."','".$post_title."','".$post_keyword."','".$short_discription."','".$parent_post."','".$description."','".$filename."','".$featuredImage."','".$post_status."','".$priority."','".$content_type."','".$post_type."','".$content_link."','".$slug."','".$category_id."','".$in_menu."','".$template_type."','".$associated_gallery."','".$media_link."','".$lang."')";
						
						//echo $sql;exit;
						if ($conn->query($sql) === TRUE) {
							$last_id = $conn->insert_id;
							for ($x = 0; $x < sizeof($_POST['key']); $x++) {
								$keyTemp = $_POST['key'][$x];
								$valueTemp = $_POST['value'][$x];
								$sqlKeyVal = "INSERT INTO `cms_options`(`term_key`, `term_value`, `term_extra_value`, `term_category`, `date_time`) 
								VALUES ('".$keyTemp."','".$valueTemp."','".$last_id."','','".$date."')";
								//echo $sql;exit;
								if ($conn->query($sqlKeyVal) === TRUE)
								{
									$status = 1;
								} 
								else 
								{
									$status = 2;
								}
							} 
							for ($x = 0; $x < sizeof($_POST['superKeyValue']); $x++) {
								$superKeyValueId = $_POST['superKeyValue'][$x];
								$htmlKeyTemp = 'htmlKey'.$superKeyValueId;
								$htmlValTemp = 'htmlValue'.$superKeyValueId;
								$htmlKey = $_POST[$htmlKeyTemp]; 
								/*foreach ( $_POST[$htmlKeyTemp] as $value) {
									echo $value."<br>".$superKeyValueId;
									$sqlKeyVal = "INSERT INTO `cms_options`(`term_key`, `term_value`, `term_extra_value`, `term_category`, `date_time`) 
									VALUES ('".$keyTemp."','".$valueTemp."','".$last_id."','','".$date."')";
									//echo $sql;exit;
									if ($conn->query($sqlKeyVal) === TRUE)
									{
									$status = 1;
									} 
									else 
									{
									$status = 2;
									}
								}*/
								if(!empty($_POST[$htmlKeyTemp]))
								{
									$arrayTemp = array_combine($_POST[$htmlKeyTemp], $_POST[$htmlValTemp]);
									foreach ($arrayTemp as $key => $value) {
										//print $key . 'is your key and <br>'  . $value . 'is your value <br>';
										$sqlKeyVal = "INSERT INTO `cms_options`(`term_key`, `term_value`, `term_extra_value`, `term_category`, `date_time`) 
										VALUES ('".$key."','".$value."','".$last_id."','".$superKeyValueId."','".$date."')";
										//echo $sql;exit;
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
		}
		header('location:../manage_itinerary.php?status='.$status);
		exit;
	}
	ob_end_flush();
?>