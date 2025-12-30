<?php
	include("../../include/common.php");
	if(isset($_POST['menu_id']))
	{
		$formKeyword = $_POST['menu_id'];
		$sql="SELECT * FROM `cms_options`  WHERE `id`='".$formKeyword."'";
		//echo $sql;
		$result = $conn->query($sql); 
		if ($result->num_rows > 0) { 
			$row = $result->fetch_assoc();
			if(!empty($row['term_value'])){
				echo $row['term_value'];
			}
			else{
				echo 1;
			}
			//var_dump($row);
		}
	}
?>											