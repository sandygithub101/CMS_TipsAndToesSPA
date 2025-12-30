<?php
class HelperClass{
	public function __construct()
	{
			//echo 'class created';
	}
	function isMobile() {
		return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
	}

	function trunc($phrase, $max_words) {
		$phrase_array = explode(' ',$phrase);
		if(count($phrase_array) > $max_words && $max_words > 0)
			$phrase = implode(' ',array_slice($phrase_array, 0, $max_words)).'...';
		return $phrase;
	}

	function createSlug($string){
		return strtolower(trim(preg_replace('‘/[^A-Za-z0-9-]+/', '-', $string)));
	}

	function curl_get_contents($url)
	{
		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
		$data = curl_exec($ch);
		curl_close($ch);
		return $data;
	} 


		function getContentType($content, $infoType)  {  # $infoType 1 = string of mimetype, 2= a file is given
			$contenTypeSet = array(
				"document" => array("text","application","font","chemical","model","message","x-conference",),
				"image" => array("image"),
				"video" => array("video"),
				"audio" => array("audio"),
			);

			$searchValue = explode("/",$content);
			if($infoType == 1){

				foreach($contenTypeSet as $key => $value){ 
					if($searchValue[0] == $key){
						return $key;
					}
					else if( in_array( $searchValue[0], $value )){
						return $key; 
					} 
				}
				return 'descriptive';
			}

		}
		
		function checkLink($text){ 
			$reg_exUrl = "/(http|https|ftp|ftps)\:\/\/[a-zA-Z0-9\-\.]+\.[a-zA-Z]{2,3}(\/\S*)?/";

			if(preg_match($reg_exUrl, $text, $url)) {
				$len = sizeof($url);
		//var_dump($url);
				if($len > 0){
					return $url;
				} 
				else { 
					return false; 
				}
			} 
			else { 
				return false; 
			}

		}

		function displayContent($html, $image_link, $newsPost)  {
			global $conn;
			$image_link = '';
			$tempCheck = $this->checkLink($html); 
			if(is_array($tempCheck)){
				if(sizeof($tempCheck) ==  3){
					if (strpos($tempCheck[0], "youtube.com") !== false) {
						return $this->getEmbedLink($tempCheck[0]);
					}
				}	  
			}	  

			$doc = new DOMDocument();
			$doc->loadHTML(htmlspecialchars_decode($html), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
			$count=1;
			$imgs = $doc->getElementsByTagName('img');

			//var_dump($html, $imgs);

			foreach($imgs as $img)
			{
				$img->removeAttribute('style');
				if($newsPost == 1){
					$img->setAttribute('class','img-fluid newsImage'); 
				}
				else{
					$img->setAttribute('class','img-fluid'); 
				}
			}
/*
			$anchors = $doc->getElementsByTagName('a');
	//var_dump($imgs, $html);
			foreach($anchors as $a)
			{ 
				$a->setAttribute('class','text-warning'); 
			}
			$html = $doc->saveHTML();
	//var_dump($html);
	$removeUrls =  array("http://thefoundationschool.edu.in/tfswordpress/",
	"http://thefoundationschool.edu.in/",
	"http://new.thefoundationschool.edu.in/");
	$html  = str_ireplace($removeUrls,URL,$html); 
	$html= preg_replace('/\[.*\]/', '', $html); ;*/
	$text = $html;
	/*
	preg_match_all("/\[([^\]]*)\]/", $text, $matches);
	if(!empty($matches[1][0])){
		$imageId = explode('ids=', $matches[1][0]);
	}else{
		$imageId = '';
	}
	if(!empty($imageId[1])){
		$imageTemp = explode('","', $imageId[1]);
	}else{
		$imageTemp = '';
	}
	if(!empty($imageId[1])){
		$temp = trim($imageId[1],'"');
	}else{
		$temp = '';
	}
	$tempId = explode(',', $temp);
	*/
	//var_dump($tempId);
	if(!DEBUG){
	$removeUrls =  array(DEMO_URL, TESTING_URL);
	$html  = str_ireplace($removeUrls,URL,$html); 
}

/*
	//var_dump($image);
	foreach ($tempId as $key => $value){
		$sql = "SELECT `content_link` FROM `manage_post` WHERE `wp_post_id`='".$value."' AND `content_link`!=''";
	//echo $sql.'<br>';
		$result = $conn->query($sql);
		if ( $result->num_rows > 0 ) {
			$row = $result->fetch_assoc();
			$temp = '<div class="col-md-2 float-left mt-2"><center><img src="http://thefoundationschool.edu.in/uploads/attachment/image/'.$row['content_link'].'"  class="img-fluid " style="width:125px; height:125px;"></center></div>';
			$image_link .= $temp;
		}
	}
	
	
	if(!empty($image_link)){
		$temp = $image_link ;
		$image_link ="<div class='row clearfix my-1 '>";
		$image_link .= $temp;
		$image_link .="</div>";
	}
	$html= preg_replace('/\[.*\]/', $image_link, $html);
	*/
	// var_dump($image_link);
	
	return $html; 
}

function getShortLink($url)  {  
	return file_get_contents('http://tinyurl.com/api-create.php?url='.$url);
}

function getEmbedLink($url){
	return preg_replace("/\s*[a-zA-Z\/\/:\.]*youtube.com\/watch\?v=([a-zA-Z0-9\-_]+)([a-zA-Z0-9\/\*\-\_\?\&\;\%\=\.]*)/i"," <div class='mx-auto'>
		<center><iframe  src=\"//www.youtube.com/embed/$1\" allow='accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture'  class='embeded-items' frameborder=\"0\" allowfullscreen></iframe></center></div>", urldecode($url));
}

function getPost() {
	global $conn;
	$sql1 = "SELECT * FROM `manage_post` where post_id >0";
	$result1 = $conn->query($sql1);
	$posts = array();
	
	while ($row1 = $result1->fetch_assoc()) {
	//$employee = new HelperClass;
		array_push($posts, $row1);
	}
	return $posts;
}


}

?>	