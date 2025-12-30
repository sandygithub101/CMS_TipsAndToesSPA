<?php
	
	function createSlug($string){
		return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
	}

	function updateUrl($fetauredImage)
		{
			return str_replace("https://plustech.tzisolutions.com/main_website/",$url,$fetauredImage);//old-url , new-url,fetaured image url
		} 
?>