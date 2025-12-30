<?php
//var_dump($_POST); exit;
include ("../../include/common.php"); 
require_once ("../../libs/function.php");
$cat_id=$_POST['cat_id'];  
if(isset($_POST['submit'])){
	$category_name=$clean->sanitize($_POST['category_name']);
	$category_slug=$clean->sanitize($_POST['category_slug']);
	$description=$clean->sanitize(($_POST['description']));
	$priority=$clean->sanitize($_POST['priority']);
	$menu_display=$clean->sanitize($_POST['menu_display']);
	$template_type=$clean->sanitize($_POST['template_type']);
	$prev_cat_img=$clean->sanitize($_POST['prev_cat_img']);
	$assoc_category=$clean->sanitize($_POST['assoc_category']);
	$lang=$clean->sanitize($_POST['lang']);
	$target_dir = "../../uploads/cat_img/";
	$filename = '';
	$status = 0;
	$statusOk = 0;

	if(empty($category_slug)){
		$category_slug = createSlug($category_name);  
	}
	if($_POST['menu_display']== 0){
		$parent_category=$clean->sanitize($_POST['parent_category']);
	}
	else if ($_POST['menu_display']== 1) {
		$parent_category='0';	
	}
	else if ($_POST['menu_display']== 2) {
		$parent_category='0';
	}
//var_dump($parent_category); exit;
	if(!empty($_FILES["cat_img"]["tmp_name"]) ){ 
		$nameFile = strtolower(pathinfo($_FILES["cat_img"]["name"], PATHINFO_FILENAME ));
				$imageFileType = strtolower(pathinfo($_FILES["cat_img"]["name"],PATHINFO_EXTENSION));
				$filename =  date("m-d-y")."-".$nameFile."-".rand(0,1000).".".$imageFileType;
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
			$status=1;

		}
	} 
	else{
		$filename=$prev_cat_img;
		$statusOk=1;
	}
	if($statusOk){
		$sql="UPDATE `page_category` SET `category_name`='".$category_name."',`category_slug`='".$category_slug."',`category_description`='".$description."',`category_priority`='".$priority."',`menu_display`='".$menu_display."',`parent_category`='".$parent_category."',`template_type`='".$template_type."',`cat_img`='".$filename."', `lang`='".$lang."', `assoc_category`='".$assoc_category."' WHERE category_id='".$cat_id."'";
		//echo $sql;exit;
		$result=mysqli_query($conn,$sql);
		if($result == true){
			$status=5;
		}
		else{
			$status=6;
		}
	}
	else {
		$status=7;
	}
		header('location:../page_category.php?status='.$status);
	exit;
}
?>