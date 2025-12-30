<?php 
	$home = 0;
	include("include/common.php");
	include_once("libs/helperClass.php");
	include_once("libs/ManagePost.php");  
	include_once("libs/function.php");  
	$helperClass =  new HelperClass();
	$managePost =  new ManagePost($conn,$clean,$helperClass);
	define('ABS_TEMPLATE_PATH',getcwd().'/'.$template_dir.'/'.$activeTemplate); 
	if(!empty($_GET['slug']) && isset($_GET['slug'])){
		$slug =  $clean->sanitize($_GET['slug']);
		$template = explode("/",$slug); 
		$lang_check = $template[0];
		
		if(isset($_GET['lang']) && !empty($_GET['lang']) ){
			$lang_check =  $clean->sanitize($_GET['lang']);
			//var_dump($managePost->checkOptionsKeyExist($lang_check,"lang"));exit;
			if( $managePost->checkOptionsKeyExist($lang_check,"lang") ){
				unset($_SESSION['lang']);
				if( $managePost->checkOptionsKeyExist($template[0],"lang") ){
					unset($template[0]);
				}
				
				// 1. First check for assoc_post if  
				if($lang_check != WEB_LANG_DEFAULT){
					//echo WEB_LANG_DEFAULT;
					//var_dump($template);exit;
					if(isset($template[0]) && $template[0] == WEB_LANG_DEFAULT)
					{
						$sqlCheckAssocCatId = "SELECT `category_id` FROM `page_category` WHERE `category_slug`='".$template[0]."'"; 
					}
					else
					{
						$sqlCheckAssocCatId = "SELECT `category_id` FROM `page_category` WHERE `category_slug`='".$template[1]."'";
					}
					
					//echo $sqlCheckAssocCatId;exit;
					$resultCheckAssocCatId = $conn->query($sqlCheckAssocCatId); 
					if ($resultCheckAssocCatId->num_rows > 0) 
					{ 
						$assocCatId = $resultCheckAssocCatId->fetch_assoc();
						$sqlCatSlug = "SELECT `category_slug` FROM `page_category` WHERE `assoc_category`='".$assocCatId['category_id']."'";
						//echo $sqlCatSlug;exit;
						$resultCatSlug = $conn->query($sqlCatSlug); 
						if ($resultCatSlug->num_rows > 0)
						{ 
							$catSlug = $resultCatSlug->fetch_assoc();
							if(isset($template[0]) && $template[0] == WEB_LANG_DEFAULT){
								$template[0] = $catSlug['category_slug']; 
								}else{
								$template[1] = $catSlug['category_slug'];
							}
						}
					}
					//echo "Lang Not Set2";exit;
					//here check for the assoc_post for current display language and save in $assoc_post_id
					//  then check for require lang and  assoc_post_id combination WHERE lang = $lang_check AND assoc_post = $assoc_post_id
				}
				else
				{
					//echo "Lang Not Set";exit;
					// here get assoc_post for current display language and save in $assoc_post_id
					// then get the slug of the assoc_post 
					//var_dump($template);exit;
					if(isset($template[0]) && $template[0] == WEB_LANG_DEFAULT){
						$sqlCheckAssocCatId = "SELECT `assoc_category` FROM `page_category` WHERE `category_slug`='".$template[0]."'";
						
						}else{
						$sqlCheckAssocCatId = "SELECT `assoc_category` FROM `page_category` WHERE `category_slug`='".$template[1]."'";
					}
					
					//echo $sqlCheckAssocCatId;exit;
					$resultCheckAssocCatId = $conn->query($sqlCheckAssocCatId); 
					if ($resultCheckAssocCatId->num_rows > 0) 
					{ 
						$assocCatId = $resultCheckAssocCatId->fetch_assoc();
						$sqlCatSlug = "SELECT `category_slug` FROM `page_category` WHERE `category_id`='".$assocCatId['assoc_category']."'";
						///echo $sqlCatSlug;exit;
						$resultCatSlug = $conn->query($sqlCatSlug); 
						if ($resultCatSlug->num_rows > 0)
						{ 
							$catSlug = $resultCatSlug->fetch_assoc();
							if(isset($template[0]) && $template[0] == WEB_LANG_DEFAULT){
								$template[0] = $catSlug['category_slug']; 
								}else{
								$template[1] = $catSlug['category_slug'];
							}
						}
					}
					
				}
				//var_dump($template);exit;
				setcookie("lang","", time() - 3600);
				$redirectLangUrl = URL.$lang_check."/".implode("/",$template);
			}
			else
			{
				echo "Lang Not Set1";exit;
				$redirectLangUrl = URL.WEB_LANG_DEFAULT."/".$slug;
			}
			//echo $redirectLangUrl;exit;
			header("location:".$redirectLangUrl);
			exit; 
		}
		else
		{ 
			//var_dump($template);exit;
			//echo "Lang Not Set1";exit;
			
		}
		
		if(LANG_TRANSLATE && $managePost->checkOptionsKeyExist($lang_check,"lang") ){
			
			
			if(isset($_SESSION['lang']) && !empty($_SESSION['lang']) )
			{
				$lang = $_SESSION['lang'];
			}
			else if(isset($_COOKIE['lang']) && !empty($_COOKIE['lang']) )
			{
				$lang = $_COOKIE['lang'];
			}
			else if( $managePost->checkOptionsKeyExist($lang_check,"lang") ){
				$lang =  $lang_check;  
				if(isset($template[1])){
					$slug_zero = $template[1];
				}
				if(isset($template[2])){
					$slug_one = $template[2];
				} 
				if(isset($template[3])){
					$slug_two = $template[3];
					$slug_three = $template[4];
				} 
				
				setcookie('lang', $lang, time() + (3600 * 24 * 30)); 
			} 
			else
			{ 
				if(isset($template[0])){
					$slug_zero = $template[0];
				}
				if(isset($template[1])){
					$slug_one = $template[1];
				} 
				$lang = WEB_LANG_DEFAULT; 
				$_SESSION['lang'] = $lang; 
				if(isset($template[2])){
					$slug_two = $template[2];
					$slug_three = $template[3];
				}  
			} 
			if(!isset($slug_zero) && empty($slug_zero)){
				if(isset($template[1])){
					$slug_zero = $template[1];
				}
				if(isset($template[2])){
					$slug_one = $template[2];
				} 
				if(isset($template[3])){
					$slug_two = $template[3];
					$slug_three = $template[4];
				} 
				
			}
			define('WEB_LANG',$lang);
			//var_dump($slug_zero, $slug_one,$template);exit;
			$lang_file_path ='lang/'.WEB_LANG.'.php';
			require_once ($lang_file_path);
			
		}
		else
		{
			define('WEB_LANG',WEB_LANG_DEFAULT);
			if(isset($template[0])){
				$slug_zero = $template[0];
			}
			if(isset($template[1])){
				$slug_one = $template[1];
			} 
			if(isset($template[2])){
				$slug_two = $template[2];
			}
		}
		
		if (isset($slug_one) && !empty($slug_one)) {
		//echo $slug_one;exit;
			$checkZeroSlug = "SELECT * FROM `page_category` WHERE category_slug = '".$slug_zero."'";
			//echo $checkZeroSlug;exit();
			$resultZeroSlug = $conn->query($checkZeroSlug); 
			if ($resultZeroSlug->num_rows > 0)
			{  
				$sql_type="SELECT * FROM `manage_post` WHERE `slug` = '".$slug_one."'"; 
				//echo $sql_type;
				$result_type=mysqli_query($conn,$sql_type);
				if(mysqli_num_rows($result_type) > 0){ 
					$data_type=mysqli_fetch_assoc($result_type);	
					//var_dump($data_type);exit;
					if ($data_type['post_type'] == 'page') {
						if (!empty($data_type['template_type'])) {
							if($data_type['template_type'] == 'default')
							{
								$checkCategory = "SELECT `category_slug` FROM `page_category` WHERE `category_id`='".$data_type['category_id']."'";
								$resultCategory = $conn->query($checkCategory); 
								if ($resultCategory->num_rows > 0)
								{ 
									$slugCategory = $resultCategory->fetch_assoc();
									if($slugCategory['category_slug'] == $slug_zero)
									{
										$template_file="blog_description.php";
										$slug = $slug_one;
									}
									else
									{
										$template_file = "template_404.php";
									}
								} 
								else
								{
									$template_file = "template_404.php";
								}
								
							}
							else
							{
								$checkCategory = "SELECT `category_slug` FROM `page_category` WHERE `category_id`='".$data_type['category_id']."'";
								$resultCategory = $conn->query($checkCategory); 
								if ($resultCategory->num_rows > 0)
								{ 
									$slugCategory = $resultCategory->fetch_assoc();
									if($slugCategory['category_slug'] == $slug_zero)
									{
										$template_file=$data_type['template_type'];
										$slug = $slug_one;
										//echo $slug;exit();
									}
									else
									{
										$template_file = "template_404.php";
									}
								} 
								else
								{
									$template_file = "template_404.php";
								}
							} 
						}
						else
						{
							$template_file = "template_404.php";
						}
					}
					else if ($data_type['post_type'] == 'post'){  
						if (!empty($data_type['template_type'])) {
						//echo $data_type['template_type'];exit;
							$subCatSql="SELECT * FROM `page_category` WHERE parent_category = '".$data['category_id']."'";
				/*$resultCat=mysqli_query($conn,$subCatSql);
				if(mysqli_num_rows($resultCat) > 0){
					$subCatArray = array();
					while($dataCat=mysqli_fetch_assoc($resultCat)){
							array_push($subCatArray, $dataCat['category_id']);
					}
						$allSubCat = implode(',', $subCatArray);
						var_dump($allSubCat);exit;
				}*/
							if($data_type['template_type'] == 'default')
							{
								$checkCategory = "SELECT `category_slug` FROM `page_category` WHERE `category_id`='".$data_type['category_id']."'";
								$resultCategory = $conn->query($checkCategory); 
								if ($resultCategory->num_rows > 0)
								{ 
									$slugCategory = $resultCategory->fetch_assoc();
									if($slugCategory['category_slug'] == $slug_zero)
									{
										$template_file="blog_description.php";
										
									}
									else
									{
										$template_file = "template_404.php";
									}
								} 
								else
								{
									$template_file = "template_404.php";
								}
								
							}
							else
							{
								//echo $slug_one;exit;
								$template_file=$data_type['template_type'];
							} 
						}
						else{
							$template_file = "template_404.php";
						}
					}
				}
				else
				{
					$template_file = "template_404.php";
				}
			} else
			{
				$template_file = "template_404.php";
			}
		} 
		else if(isset($slug_zero) && !empty($slug_zero))
		{
			//echo $slug_zero;exit;
			$sql="SELECT * FROM `page_category` WHERE category_slug = '".$slug_zero."'";
			// echo $sql;exit;
			$result=mysqli_query($conn,$sql);
			if(mysqli_num_rows($result) > 0){
				$data=mysqli_fetch_assoc($result);
				$chekPostCountSql = "SELECT * FROM `manage_post` WHERE `category_id`='".$data['category_id']."'"; 
				$resultchekPostCountSql = $conn->query($chekPostCountSql); 
				if ($resultchekPostCountSql->num_rows == 1) 
				{ 
					if(!empty($data['template_type']) && $data['template_type'] != "default")
					{
						$template_file=$data['template_type'];	
					}
					else
					{
						$template_file = "blog_list.php";
					}
				} 
				else
				{ 
					if(!empty($data['template_type']) && $data['template_type'] != "default")
					{
						$template_file=$data['template_type'];	
					}
					else
					{
						$template_file = "blog_list.php";
					}
				} 
			}
			else
			{
				$template_file = "template_404.php";
			}	
		}
		else{
			$template_file = 'template_home.php';
			$home = 1;
		}
		
		if(isset($slug_two) && !empty($slug_two)){
			//echo "slug_two";exit();
			//echo $slug_one;exit;
			/*$checkZeroSlug = "SELECT * FROM `page_category` WHERE category_slug = '".$slug_one."'";
			//echo $checkZeroSlug;exit();
			$resultZeroSlug = $conn->query($checkZeroSlug); 
			if ($resultZeroSlug->num_rows > 0)
			{  
				$sql_type="SELECT * FROM `manage_post` WHERE `slug` = '".$slug_two."'"; 
				//echo $sql_type;exit();
				$result_type=mysqli_query($conn,$sql_type);
				if(mysqli_num_rows($result_type) > 0){ 
					$data_type=mysqli_fetch_assoc($result_type);	
					//var_dump($data_type);exit;
					if ($data_type['post_type'] == 'page') {
						if (!empty($data_type['template_type'])) {
							if($data_type['template_type'] == 'default')
							{
								$checkCategory = "SELECT `category_slug` FROM `page_category` WHERE `category_id`='".$data_type['category_id']."'";
								$resultCategory = $conn->query($checkCategory); 
								if ($resultCategory->num_rows > 0)
								{ 
									$slugCategory = $resultCategory->fetch_assoc();
									if($slugCategory['category_slug'] == $slug_zero)
									{
										$template_file="blog_description.php";
										$slug = $slug_one;
									}
									else
									{
										$template_file = "template_404.php";
									}
								} 
								else
								{
									$template_file = "template_404.php";
								}
								
							}
							else
							{
								$checkCategory = "SELECT `category_slug` FROM `page_category` WHERE `category_id`='".$data_type['category_id']."'";echo $checkCategory;exit;
								$resultCategory = $conn->query($checkCategory); 
								if ($resultCategory->num_rows > 0)
								{ 
									$slugCategory = $resultCategory->fetch_assoc();
									if($slugCategory['category_slug'] == $slug_zero)
									{
										$template_file=$data_type['template_type'];
										$slug = $slug_one;
										//echo $slug;exit();
									}
									else
									{
										$template_file = "template_404.php";
									}
								} 
								else
								{
									$template_file = "template_404.php";
								}
							} 
						}
						else
						{
							$template_file = "template_404.php";
						}
					}
					else if ($data_type['post_type'] == 'post'){  
						if (!empty($data_type['template_type'])) {
						//echo $data_type['template_type'];exit;filla4hn_plustech_demo
							$subCatSql="SELECT * FROM `page_category` WHERE parent_category = '".$data['category_id']."'";
				/*$resultCat=mysqli_query($conn,$subCatSql);
				if(mysqli_num_rows($resultCat) > 0){
					$subCatArray = array();
					while($dataCat=mysqli_fetch_assoc($resultCat)){
							array_push($subCatArray, $dataCat['category_id']);
					}
						$allSubCat = implode(',', $subCatArray);
						var_dump($allSubCat);exit;
				}*/
						/*	if($data_type['template_type'] == 'default')
							{
								$checkCategory = "SELECT `category_slug` FROM `page_category` WHERE `category_id`='".$data_type['category_id']."'";
								echo $checkCategory;exit;
								$resultCategory = $conn->query($checkCategory); 
								if ($resultCategory->num_rows > 0)
								{ 
									$slugCategory = $resultCategory->fetch_assoc();
									if($slugCategory['category_slug'] == $slug_zero)
									{
										$template_file="blog_description.php";
										
									}
									else
									{
										$template_file = "template_404.php";
									}
								} 
								else
								{
									$template_file = "template_404.php";
								}
								
							}
							else
							{
								//echo $slug_one;exit;
								$template_file=$data_type['template_type'];
							} 
						}
						else{
							$template_file = "template_404.php";
						}
					}
				}
				else
				{
					$template_file = "template_404.php";
				}
			} else
			{
				$template_file = "template_404.php";
			}*/
		} 
			/*if( $slug_two == "page" ){
				if( isset($slug_three) ){
					$start =  $slug_three;
				}
				else
				{
					$start = 0;
					$prevUrl = '';
					$nextUrl = '';
				}
			}
		}
		else{
			$start = 0;
		}
		$limit = 10;*/
	}
	else if(!empty($_GET['search']) && isset($_GET['search'])){
		$search_keyword = $_GET['search'];
		$template_file = 'template_search.php';
	} 
	else{
		$template_file = 'template_home.php';
		$home = 1;
	} 
			$fileToLoad = $template_dir."/".$activeTemplate."/".$template_file; 
///	echo $slug;exit();
	//echo $fileToLoad;exit;
	if(!file_exists($fileToLoad)){
		//header("HTTP/1.0 404 Not Found");
	$fileToLoad = $template_dir."/".$activeTemplate."/".'template_404.php';
	}
	$slug = $slug_zero;
	$pageqrCodeUrl = URL.$slug."/".$slug_one;
	require_once($fileToLoad);
	exit;
	?>
	
		