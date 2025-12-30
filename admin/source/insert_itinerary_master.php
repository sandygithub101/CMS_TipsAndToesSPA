<?php
	include ("../../include/common.php"); 
	require_once ("../../libs/function.php"); 
	if(isset($_POST['submit'])){  
		/*echo "<pre>";
			var_dump($_POST);
			echo "</pre>"; 
		exit;*/
		/*$key = $_POST['key'];
			$value = $_POST['value'];
			$value_type = $_POST['value_type'];
			$sqlKeyVal = "INSERT INTO `cms_options`(`term_key`, `term_value`, `term_extra_value`, `term_category`, `date_time`) 
			VALUES ('".$key."','".$value."','".$value_type."','','".$date."')";
			//echo $sql;exit;
			if ($conn->query($sqlKeyVal) === TRUE)
			{
			$status = 1;
			} 
			else 
			{
			$status = 2;
		} */
		//var_dump($_POST);exit;
		$typeValArr = array();
		foreach($_POST['value_type'] as $value) {
			$typeValArr[$value] = "2"; 
		}
		$iconValArr = array();
		foreach($_POST['icon'] as $key => $value) {
			$iconValArr[$key] = $value; 
		}
		
		for ($x = 0; $x < sizeof($_POST['key']); $x++) {
			$keyTemp = $_POST['key'][$x];
			$valueTemp = $_POST['value'][$x];
			
			if( isset($typeValArr[$x]) && !empty($typeValArr[$x]) ){
				$typeVal = $typeValArr[$x];
			}
			else{
				$typeVal = "1";
			}
			if( isset($iconValArr[$x]) && !empty($iconValArr[$x]) ){
				$iconVal = $iconValArr[$x];
			}
			else{
				$iconVal = "";
			}
			$extraArray = serialize(array("value_type" => $typeVal,"icon" => $iconVal ));
			$sqlKeyVal = "INSERT INTO `cms_options`(`term_key`, `term_value`, `term_extra_value`, `term_category`, `date_time`)
			VALUES ('".$keyTemp."','".$valueTemp."','".$extraArray."','','".$date."')";
			//echo 'Type-'.$typeTemp.' '.'Count-'.$x'<br>';//exit;
			if ($conn->query($sqlKeyVal) === TRUE)
			{
				$status = 1;
			} 
			else 
			{
				$status = 2;
			}
		}
		header('location:../add_itinerary_master.php?status='.$status);
		exit;
	}
?>