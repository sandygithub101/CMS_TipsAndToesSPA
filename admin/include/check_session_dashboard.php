<?php 
	//var_dump($_SESSION['admin_id']);  exit;//echo ini_get('session.save_path');
	if( !isset($_SESSION['admin_id']) || empty($_SESSION['admin_id']) ){
		header("location:index.php?status=4");
		exit();
	} 
?>