<?php
	
	include("../../include/common.php");
	$data_array = array();
	$data_array_result= array();
	$data_array_result['draw'] = intval($_POST['draw']);
	$sql="SELECT * FROM `manage_post` WHERE `post_type`='page'  ";
	$result=mysqli_query($conn,$sql);
	
	if($result->num_rows > 0 ){ //"draw"=> intval( $_REQUEST['draw'] ),
		$recordsTotal = $result->num_rows;
		
		$data_array_result['recordsTotal'] = $recordsTotal;
	}
	//echo $sql;
	$start = 0;
	$limit = 20;  
	$search = 0;
	if(empty($_POST['applyFilters']) ){
		if(!empty($_POST['columns'][0]['search']['value']) ){
			$keyword = $_POST['columns'][0]['search']['value'];
			$sql .= " AND `post_id` LIKE '".$keyword."' ";
		}
		
		if(!empty($_POST['columns'][1]['search']['value']) ){
			$keyword = $_POST['columns'][1]['search']['value'];
			$sql .= "  AND `post_name`LIKE '%".$keyword."%' ";
		}
		
		if(!empty($_POST['columns'][2]['search']['value']) ){
			$keyword = $_POST['columns'][2]['search']['value'];
			$sql .= " AND  `post_title`LIKE '%".$keyword."%' ";
		}
		$search = 1;
	}
	else{
		if(!empty($_POST['applyFilters'])){
			
			if(!empty($_POST['searchAll'])){
				$keyword = $_POST['searchAll']; 
				$sql .= " AND (  `post_name` LIKE '%".$keyword."%'  OR `post_title` LIKE '%".$keyword."%'  )  ";
			}
			
			if(!empty($_POST['pageName'])){
				$keyword = $_POST['pageName']; 
				$sql .= " AND `post_name` LIKE '%".$_POST['pageName']."%' ";
			} 
			
			if(!empty($_POST['byDate'])){
				$keyword = $_POST['byDate']; 
				$input_date=$_POST['byDate'];
				$date=date("Y-m-d",strtotime($input_date));
				$sql .= " AND DATE(`post_date`) = '".$date."' ";
				//echo $sql;
			}
			
			if(!empty($_POST['searchByCategory'])){
				$keyword = $_POST['searchByCategory']; 
				$sql .= " AND `category_id` = '".$_POST['searchByCategory']."' ";
			}
			//$sql .= " `media_type` LIKE '%".$_POST['mediaType']."%' AND `category_date `LIKE '%".$_POST['byDate']."%' AND `category_id` = '".$_POST['searchByCategory']."'";
			
		}
		$search = 1;
	}
	if(isset($_POST ['order'][0]['column']) && isset($_POST ['order'][0]['column']) && !empty($_POST ['order'][0]['column']) && !empty($_POST ['order'][0]['column']) ){
		$colId = $_POST ['order'][0]['column'];
		$orderState = $_POST ['order'][0]['dir'];
		if($orderState == 'desc' || $orderState == 'asc' ){
			if($colId == 1){
				$columnName = 'post_id';
			}
			else if($colId == 2){
				$columnName = 'post_name';
			}
			else if($colId == 3){
				$columnName = 'post_title';
			}
			else if($colId == 4){
				$columnName = 'content_link';
			}
			else{
				
			}
			
			$orderBy = $columnName." ".$orderState." , " ; 
		} 
	}
	else{
		$orderBy = '';
	}
	$sql .= "  ORDER BY ".$orderBy." post_id DESC  ";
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
	if(isset($_POST['start'])  ){
		$start = $_POST['start'];  
		$sql .= " LIMIT ".$start.",".$limit ; 
	} 
	
	$result=mysqli_query($conn,$sql);
	//echo $sql;
	if($result->num_rows > 0 ){
		//$recordsFiltered = $result->num_rows;
		//$data_array_result['recordsFiltered'] = $recordsFiltered;
		while($dataTemp=mysqli_fetch_array($result)){
			$temp =array();
			$sql="SELECT `category_name` FROM `page_category` WHERE `category_id`='".$dataTemp['category_id']."'";
			$result1=mysqli_query($conn,$sql);
			$dataTemp1=mysqli_fetch_array($result1);
			//	array_push($dataTemp, "<button>test</button>");
			$mydatetime = $dataTemp['post_date'];
			$datetimearray = explode(" ", $mydatetime);
			$dateDate = $datetimearray[0];
			$timeTime = $datetimearray[1];
			array_push($temp, $dataTemp['post_id']);
			array_push($temp, $dataTemp['post_name']);
			array_push($temp, $dataTemp['post_title']);
			array_push($temp, $dataTemp1['category_name']);
			array_push($temp, "<b>Publish Date-</b>".$dateDate."<br>".'<a href="'.$url.$dataTemp['slug'].'" target="_blank" >'.$url.$dataTemp['slug'].'</a><br>
			<button type="button" class="btn btn-sm btn-info qi_copy" data-clipboard-text="'.$url.$dataTemp['slug'].'" data-clipboard-action="copy">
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