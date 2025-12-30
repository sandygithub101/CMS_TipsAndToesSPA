<?php
	
	include("../../include/common.php");
	$data_array = array();
	$data_array_result= array();
	$data_array_result['draw'] = intval($_POST['draw']);
	$sql="SELECT  * FROM `media_library` WHERE `is_archive` = 0 ";
	$result=mysqli_query($conn,$sql);
	if($result->num_rows > 0 ){ //"draw"=> intval( $_REQUEST['draw'] ),
		$recordsTotal = $result->num_rows; 
		$data_array_result['recordsTotal'] = $recordsTotal;
	}
	// echo $sql;
	$start = 0;
	$limit = 10;  
	$search = 0;
	
	//var_dump($_POST['allSearch']);
	if(empty($_POST['applyFilters']) ){
		
		if(!empty($_POST['columns'][0]['search']['value']) ){
			$keyword = $_POST['columns'][0]['search']['value'];
			$sql .= "  AND `id` LIKE '".$keyword."' ";
		}
		
		if(!empty($_POST['columns'][1]['search']['value']) ){
			$keyword = $_POST['columns'][1]['search']['value'];
			$sql .= " AND  `media_title`LIKE '%".$keyword."%' ";
		}
		
		if(!empty($_POST['columns'][2]['search']['value']) ){
			$keyword = $_POST['columns'][2]['search']['value'];
			$sql .= " AND  `media_description`LIKE '%".$keyword."%' ";
		}
		
		if(!empty($_POST['columns'][3]['search']['value']) ){
			$keyword = $_POST['columns'][3]['search']['value'];
			$sql .= "  AND `media_type` LIKE '%".$keyword."%' ";
		}
		$search = 1;
	}
	else{
	//var_dump($_POST['applyFilters']);
		if(!empty($_POST['applyFilters'])){
			 
			if(!empty($_POST['searchAll'])){
				$keyword = $_POST['searchAll']; 
				$sql .= " AND ( `id` LIKE '%".$keyword."%' OR `media_type` LIKE '%".$keyword."%' OR `media_description`LIKE '%".$keyword."%' OR `media_title`LIKE '%".$keyword."%'  )  ";
			}
			
			if(!empty($_POST['mediaType'])){
				$keyword = $_POST['mediaType']; 
				$sql .= " AND `media_type` LIKE '%".$_POST['mediaType']."%' ";
			} 
			
			if(!empty($_POST['byDate'])){
				$keyword = $_POST['byDate']; 
				$input_date=$_POST['byDate'];
				$date=date("Y-m-d",strtotime($input_date));
				$sql .= " AND DATE(`creation_date`) = '".$date."' ";
				//echo $sql;
			}
			
			if(!empty($_POST['searchByCategory'])){
				$keyword = $_POST['searchByCategory']; 
				$sql .= " AND `category_id` = '".$_POST['searchByCategory']."' ";
			}
			//$sql .= " `media_type` LIKE '%".$_POST['mediaType']."%' AND `category_date `LIKE '%".$_POST['byDate']."%' AND `category_id` = '".$_POST['searchByCategory']."'";
		
		}
	//echo $sql;
	$search = 1;
	}
 //
	if(isset($_POST ['order'][0]['column']) && isset($_POST ['order'][0]['column']) && !empty($_POST ['order'][0]['column']) && !empty($_POST ['order'][0]['column']) ){
		$colId = $_POST ['order'][0]['column'];
		$orderState = $_POST ['order'][0]['dir'];
		if($orderState == 'desc' || $orderState == 'asc' ){
			if($colId == 1){
				$columnName = 'id';
			}
			else if($colId == 2){
				$columnName = 'media_title';
			}
			else if($colId == 3){
				$columnName = 'media_description';
			}
			else if($colId == 4){
			$columnName = 'media_type';
			}
			else{
				
			}
			
			$orderBy = $columnName." ".$orderState." , " ; 
		}
	}
	else{
		$orderBy = '';
	}
	$sql .= "ORDER BY ".$orderBy." id DESC  "; 
	if(!empty($search)){
		$result=mysqli_query($conn,$sql);
		if($result->num_rows > 0 ){
			$recordsFiltered = $result->num_rows;
			$data_array_result['recordsFiltered'] = $recordsFiltered;
		}
	}
	else{
		$data_array_result['recordsFiltered'] = $recordsTotal;
	}
	unset($result);
	if(isset($_POST['start']) ){
		$start = $_POST['start'];  
		$sql .= " LIMIT ".$start.",".$limit ; 
	}
	
	$result=mysqli_query($conn,$sql);
	//echo $sql;
	if($result->num_rows > 0 ){
	while($dataTemp=mysqli_fetch_array($result)){
		$temp =array();
		array_push($temp, $dataTemp['id']);
		$mediaUrl = $url.'uploads/other/'.$dataTemp["media"];
		if($dataTemp['media_type'] != "documents"){
		$tempData2 = $dataTemp['media_title']."<br><img src='".$mediaUrl."' style='width:auto; height:75px;' >";
		}
		else{
	    	$tempData2 = $dataTemp['media_title'];
		}
		array_push($temp, $tempData2);
		$mydatetime = $dataTemp['creation_date'];
		$datetimearray = explode(" ", $mydatetime);
		$dateDate = $datetimearray[0];
		$timeTime = $datetimearray[1];
		//array_push($temp, $dataTemp['media_description']);
		array_push($temp, $dataTemp['media_type']);
		array_push($temp, "<b>Publish Date-</b>".$dateDate."<br>".'<a href="'.$mediaUrl.'" target="_blank" >'.$url.'uploads/other/'.$dataTemp["media"].'</a><br>
		<button type="button" class="btn btn-sm btn-info qi_copy" data-clipboard-text="'.$url.'uploads/other/'.$dataTemp["media"].'" data-clipboard-action="copy">
		<i class="fas fa-copy"></i>&nbsp;&nbsp;Copy Link
		</button>
		');
		
		//array_push($temp, $dataTemp['']);
		array_push($data_array, $temp);
		//array_push($data_array, $dataTemp);
	}
	}
	$data_array_result['data'] = $data_array;
	echo json_encode($data_array_result);
	
?>