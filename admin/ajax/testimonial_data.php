<?php

include("../../include/common.php");
$data_array = array();
$data_array_result= array();
$data_array_result['draw'] = intval($_POST['draw']);
$sql="SELECT * FROM `manage_post` WHERE (`post_type`='post') AND `category_id`='34' ";
$result=mysqli_query($conn,$sql);
	if($result->num_rows > 0 ){ //"draw"=> intval( $_REQUEST['draw'] ),
	$recordsTotal = $result->num_rows;

	$data_array_result['recordsTotal'] = $recordsTotal;
}
	// echo $sql;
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
	if(!empty($_POST['columns'][3]['search']['value']) ){
		$keyword = $_POST['columns'][3]['search']['value'];
		$sql .= " AND  `post_priority` = '".$keyword."' ";
	}
	$search = 1;
}
else{
	if(!empty($_POST['applyFilters'])){

		if(!empty($_POST['searchAll'])){
			$keyword = $_POST['searchAll']; 
			$sql .= " AND (  `post_name` LIKE '%".$keyword."%'  OR `post_title` LIKE '%".$keyword."%'  )  ";
		}

		if(!empty($_POST['postName'])){
			$keyword = $_POST['postName']; 
			$sql .= " AND `post_type` LIKE '%".$_POST['postName']."%' ";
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
	//echo $sql;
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
			$columnName = 'post_priority';
		}
		else{

		}

		$orderBy = $columnName." ".$orderState." , " ; 
	}
}
else{
	$orderBy = '';
}
$sql .= "  ORDER BY ".$orderBy." post_priority DESC  "; 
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

$result=mysqli_query($conn,$sql);
	//echo $sql;
if($result->num_rows > 0 ){
	while($dataTemp = mysqli_fetch_array($result)){
		$temp =array();
		$sql="SELECT `category_name` FROM `page_category` WHERE `category_id`='".$dataTemp['category_id']."'";
		$result1=mysqli_query($conn,$sql);
		$dataTemp1=mysqli_fetch_array($result1);
		//	array_push($dataTemp, "<button>test</button>");
		array_push($temp, $dataTemp['post_id']);//array_push($temp, '<input name="checkbox[]"   class="multipleDelete checkbox" type="checkbox" value="">&nbsp;'.$dataTemp['post_id']);
		$mydatetime = $dataTemp['post_date'];
		$datetimearray = explode(" ", $mydatetime);
		$dateDate = $datetimearray[0];
		$timeTime = $datetimearray[1];

		$sqlCount = "SELECT COUNT(`post_id`) AS 'count' FROM `manage_post` WHERE `parent_post` = '".$dataTemp['post_id']."' AND `post_type` = 'attachment'"; 
		//echo $sqlCount;
		$countResult = $conn->query($sqlCount); 
		if ( $countResult->num_rows > 0 ) {
			$totalCount = $countResult->fetch_assoc();
			$totalAssociatePost = "<b>Total Associated Post-</b>".$totalCount['count'];
			
		}

		array_push($temp, $dataTemp['post_name']);
		array_push($temp, $dataTemp['post_title']);
		array_push($temp, $dataTemp['post_priority']); 
		
		//array_push($temp, $dataTemp['']);
		array_push($data_array, $temp);
		//array_push($data_array, $dataTemp);
	}
}
$data_array_result['data'] = $data_array;
echo json_encode($data_array_result);

?>