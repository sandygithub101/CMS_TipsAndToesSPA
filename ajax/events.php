<?php
	include('../include/common.php');
	include('../libs/UserInfo.php');

	$calendarStart =$_GET['start'];
	$calendarEnd =$_GET['end'];

	$sql = "SELECT * FROM `manage_events` WHERE  event_start >= '".$calendarStart."' AND event_start <= '".$calendarEnd."' ORDER BY `event_id` DESC "; 
	//echo $sql; exit;
	$subMenuResult = $conn->query($sql); 
	//echo $subMenuResult->num_rows;
	if ( $subMenuResult->num_rows > 0 ) {
		$dataTemp = array();
		$dataResult = array();
		while($postInfo = $subMenuResult->fetch_assoc()){
			$dataTemp['id'] = $postInfo['event_id'];
			$dataTemp['title'] = $postInfo['event_name'];
			$dataTemp['start'] = $postInfo['event_start'];
			if(isset($postInfo['event_end']) && !empty($postInfo['event_end'])){
			$dataTemp['end'] = (date('Y-m-d', strtotime("+1 day", strtotime($postInfo['event_end']))));
		}
			$dataTemp['category'] = $postInfo['event_category'];
			$dataTemp['textColor'] = "#ffffff";
			if($dataTemp['category'] == 1){
				$dataTemp['color'] = "#992200";
			}
			else if($dataTemp['category'] == 2){
				$dataTemp['color'] = "#0000aa";
			}
			/**
			if(!empty($dataTemp['event_type']) && $dataTemp['event_type'] != "no_end"){
				//echo ;
				$dataTemp['end'] = (date('Y-m-d', strtotime("+1 day", strtotime($postInfo['event_end']))));
			}
			if(!empty($dataTemp['event_type']) && $dataTemp['event_type'] != "all_day"){ 
				$dataTemp['end'] = date('Y-m-d', strtotime("+1 day", strtotime($postInfo['event_end'])));;
			}
			*/
			array_push($dataResult,$dataTemp);
		}
	}
	echo json_encode($dataResult);
?>