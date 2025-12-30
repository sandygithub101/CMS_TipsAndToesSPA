<?php
	
	include("../../include/common.php");
	$data_array = array();
	$data_array_result= array();
	$data_array_result['draw'] = intval($_POST['draw']);
	$sql="SELECT * FROM `manage_event` WHERE `id` > 0 ";
	$result=mysqli_query($conn,$sql);
	if($result->num_rows > 0 ){ //"draw"=> intval( $_REQUEST['draw'] ),
		$recordsTotal = $result->num_rows;
		
		$data_array_result['recordsTotal'] = $recordsTotal;
	}
	//echo $sql;
	$start = 0;
	$limit = 10;  
	$search = 0;
	//var_dump($_POST['allSearch']);
	if(empty($_POST['applyFilters']) ){
		
		if(!empty($_POST['columns'][0]['search']['value']) ){
			$keyword = $_POST['columns'][0]['search']['value'];
			$sql .= " AND `id` LIKE '".$keyword."' ";
		}
		if(!empty($_POST['columns'][1]['search']['value']) ){
			$keyword = $_POST['columns'][1]['search']['value'];
			$sql .= " AND `event_name` LIKE '".$keyword."'";
		}
		
		if(!empty($_POST['columns'][2]['search']['value']) ){
			$keyword = $_POST['columns'][2]['search']['value'];
			$sql .= " AND  `event_date` LIKE '%".$keyword."%' ";
		}
		
		$search = 1;
	}
	else{
		//var_dump($_POST['applyFilters']);
		if(!empty($_POST['applyFilters'])){
			if(!empty($_POST['byName'])){
				$keyword = $_POST['byName']; 
				$sql .= " AND `event_name` LIKE '%".$_POST['byName']."%' ";
			} 
			
			if(!empty($_POST['byDate'])){
				$keyword = $_POST['byDate']; 
				$input_date=$_POST['byDate'];
				$date=date("Y-m-d",strtotime($input_date));
				$sql .= " AND DATE(`event_date`) = '".$date."' ";
				//echo $sql;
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
				$columnName = 'event_name';
			}
			else if($colId == 3){
				$columnName = 'start_date';
			} 
			else{
				
			}
			
			$orderBy = $columnName." ".$orderState." , " ; 
		}
	}
	else{
		$orderBy = '';
	}
	$sql .= "ORDER BY ".$orderBy." `id` DESC "; 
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
	if(isset($_POST['start'])){
		$start = $_POST['start'];  
		$sql .= " LIMIT ".$start.",".$limit ; 
	}
	
	$result = mysqli_query($conn,$sql);
	//echo $sql;
	if($result->num_rows > 0 ){
		while($dataTemp=mysqli_fetch_array($result)){
			$temp =array();
			/*if($dataTemp['event_category'] == 1){
				$dataTemp['event_category'] = "School";
				}else if($dataTemp['event_category'] == 2){
				$dataTemp['event_category'] = "Class";
			}*/
			//	array_push($dataTemp, "<button>test</button>");
			array_push($temp, $dataTemp['id']);
			array_push($temp, $dataTemp['event_name']);
			array_push($temp, $dataTemp['event_date']); 
			/*array_push($temp, '<a href="'.$url.$dataTemp['slug'].'" target="_blank" >'.$url.$dataTemp['slug'].'</a><br>
				<button type="button" class="btn btn-sm btn-info qi_copy" data-clipboard-text='.$url.$dataTemp['slug'].' data-clipboard-action="copy">
				Copy Link
				</button>
			');*/
			
			//array_push($temp, $dataTemp['']);
			array_push($data_array, $temp);
			//array_push($data_array, $dataTemp);
		}
	}
	
	$data_array_result['data'] = $data_array;
	echo json_encode($data_array_result);
	
?>