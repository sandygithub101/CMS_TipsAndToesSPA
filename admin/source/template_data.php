<?php
	//var_dump($_FILES); exit;
	include("../../include/common.php");
	if(isset($_POST))
	{
		if (isset($_FILES) AND !empty($_FILES)) {
			$target_dir = "../../assets/img/"; 
			$filenameTwo = '';
			$filename = '';
			$status = 0;
			$statusOk = 0;
			$statusOkTwo = 0;
			
 			// var_dump($_FILES);exit;
			if(!empty($_FILES["logo"]["tmp_name"])){ 
				$nameFile = strtolower(pathinfo($_FILES["logo"]["name"], PATHINFO_FILENAME ));
				$imageFileType = strtolower(pathinfo($_FILES["logo"]["name"],PATHINFO_EXTENSION));
				//$filename = "logo".".".$imageFileType; 
				$filename = $nameFile.'.'.$imageFileType; 
				///echo $filename; exit();
				$target_file = $target_dir.$filename; 
				// Allow certain file formats
				
				if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
				&& $imageFileType != "gif" ) {
					// echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed."; 
					$status=2;
				} 
				else {
					$statusOk=1;
					$status=1;
				}
				
				if($status != 2){
					if (move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file)) {
						// echo "The file ". basename( $_FILES["logo"]["name"]). " has been uploaded.";
						$statusOk=1;
						$status=1;
					} 
					else {
						//echo "Sorry, there was an error uploading your file.";
						$status=4;
					}
				}
				else {
					$statusOk=1;
					$status=1;
					
				}
			} 

			if(!empty($_FILES["block_two_image"]["tmp_name"])){ 
				$nameFileTwo = strtolower(pathinfo($_FILES["block_two_image"]["name"], PATHINFO_FILENAME ));
				$imageFileType = strtolower(pathinfo($_FILES["block_two_image"]["name"],PATHINFO_EXTENSION));
				//$filename = "block_two_image".".".$imageFileType; 
				$filenameTwo = $nameFileTwo.'.'.$imageFileType; 
				///echo $filename; exit();
				$target_file_two = $target_dir.$filenameTwo; 
				// Allow certain file formats
				
				if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
				&& $imageFileType != "gif" ) {
					// echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed."; 
					$status=2;
				} 
				else {
					$statusOkTwo=1;
					$status=1;
				}
				
				if($status != 2){
					if (move_uploaded_file($_FILES["block_two_image"]["tmp_name"], $target_file_two)) {
						// echo "The file ". basename( $_FILES["block_two_image"]["name"]). " has been uploaded.";
						$statusOkTwo=1;
						$status=1;
					} 
					else {
						echo  $target_file_two."<br>";
						echo "Sorry, there was an error uploading your file.";
						exit;
						$status=4;
					}
				}
				else {
					$statusOkTwo=1;
					$status=1;
					
				}
			} 
			
			if($statusOk){ 
				$sql2="SELECT * FROM `cms_options`  WHERE `term_key`='logo'";
				$result2=mysqli_query($conn,$sql2);
				$row2=mysqli_num_rows($result2); 
				if ($row2 == 0) {
					$sql="INSERT INTO `cms_options` (`term_key`,`term_value`) VALUES ('logo','".$filename."')";
					$result=mysqli_query($conn,$sql);
					//echo $sql; exit;
				}
				else{
					$sql="UPDATE `cms_options` SET `term_key`='logo',`term_value`='".$filename."' WHERE `term_key`='logo'";
					$query=mysqli_query($conn,$sql);
				}
			}
			else {
				$status=8;
			}

			if($statusOkTwo){ 
				$sql3="SELECT * FROM `cms_options`  WHERE `term_key`='block_two_image'";
				$result3=mysqli_query($conn,$sql3);
				$row3=mysqli_num_rows($result3); 
				if ($row3 == 0) {
					$sql="INSERT INTO `cms_options` (`term_key`,`term_value`) VALUES ('block_two_image','".$filenameTwo."')";
					$result=mysqli_query($conn,$sql);
					//echo $sql; exit;
				}
				else{
					$sql="UPDATE `cms_options` SET `term_key`='block_two_image',`term_value`='".$filenameTwo."' WHERE `term_key`='block_two_image'";
					$query=mysqli_query($conn,$sql);
				}
			}
			else {
				$status=8;
			}
		}
		foreach ($_POST as $key => $value)
		{
			$formKeyword = $clean->sanitize($key);
			//$formValue = htmlspecialchars($clean->sanitize($value));
			$formValue = ($clean->sanitize($value));
			if ($key == 'phone') {
				$formValue= implode(",", $value);
			}
			
			if ($key == 'email') {
				$formValue= implode(",", $value);
			} 
			if ($key == 'map') {
				$map=$_POST['map'];
				preg_match_all('#\bhttps?://[^\s()<>]+(?:\([\w\d]+\)|([^[:punct:]\s]|/))#', $map, $match);
				$map=implode(",", $match[0]);
				$formValue =$map;
			} 
		$sql="SELECT * FROM `cms_options`  WHERE `term_key`='".$formKeyword."'";
		$result1=mysqli_query($conn,$sql);
		$row=mysqli_num_rows($result1); 
		if ($row == 0) {
		$sql="INSERT INTO `cms_options` (`term_key`,`term_value`) VALUES ('".$formKeyword."','".$formValue."')";
		$result=mysqli_query($conn,$sql);
		//echo $sql;
		}
		else{
		$sql = "UPDATE `cms_options` SET `term_key`='".$formKeyword."',`term_value`='".$formValue."' WHERE `term_key`='".$formKeyword."'";
		$result=mysqli_query($conn,$sql);
		}
		}
		if ($result == TRUE) 
		{
		$status = 1;
		} 
		else 
		{
		$status = 2;
		} 
		header('location:../settings.php?status='.$status);
		exit;
		}
		?>