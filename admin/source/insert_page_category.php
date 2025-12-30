<?php
//var_dump($_POST);
include ("../../include/common.php"); 
require_once ("../../libs/function.php"); 
if(isset($_POST['submit'])){
	//var_dump($_POST);
	$category_name=$clean->sanitize($_POST['category_name']);
	$description=$clean->sanitize(htmlspecialchars($_POST['description']));
	$slug=$clean->sanitize($_POST['slug']);
	$priority=$clean->sanitize($_POST['priority']);
	$menu_display=$clean->sanitize($_POST['menu_display']);
	$parent_category=$clean->sanitize($_POST['parent_category']);
	$template_type=$clean->sanitize($_POST['template_type']);
	$assoc_category=$clean->sanitize($_POST['assoc_category']);
	$lang=$clean->sanitize($_POST['lang']);
	$target_dir = "../../uploads/cat_img/";
	$filename = '';
	$status = 0;
	$statusOk = 0;

	if(empty($priority)){
	 $priority = '0' ;
}
if(empty($slug)){
	$slug = createSlug($category_name); 
	 }

	if(!empty($_FILES["cat_img"]["tmp_name"]) ){ 
		$imageFileType = strtolower(pathinfo($_FILES["cat_img"]["name"],PATHINFO_EXTENSION));
		$filename = $_FILES["cat_img"]["name"]; 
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
			/*if (move_uploaded_file($_FILES["cat_img"]["tmp_name"], $target_file)) {
					// echo "The file ". basename( $_FILES["image"]["name"]). " has been uploaded.";
				$statusOk=1;
				$status=1;
			} 
			else {
					// echo "Sorry, there was an error uploading your file.";
				$status=4;
			}*/

			if( compress_image($_FILES["cat_img"]["tmp_name"], $target_file, 20)) {
					// echo "The file ". basename( $_FILES["post_image"]["name"]). " has been uploaded.";
						//$statusOk=1;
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
	}  
		$sql="INSERT INTO `page_category` (`category_name`,`category_description`,`category_slug`,`category_priority`,`menu_display`,`parent_category`,`template_type`,`cat_img`,`lang`, `assoc_category`) VALUES ('".$category_name."','".$description."','".$slug."','".$priority."','".$menu_display."','".$parent_category."','".$template_type."','".$filename."','".$lang."','".$assoc_category."')";
		//echo $sql;exit;
		$result=mysqli_query($conn,$sql);
		if($result == true){
			$status=1;
		}
		else{
			$status=2;
		} 
	

	header('location:../page_category.php?status='.$status);
	exit;
}
?>