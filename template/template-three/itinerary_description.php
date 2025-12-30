<?php
require_once (ABS_TEMPLATE_PATH . "/include/simple_html_dom.php");
$category_slug = $slug_one;
$postInfo = $managePost->getAllPostByCategorySlugDetails($category_slug);
	//var_dump($postInfo);
if($postInfo)
{
	$itenerary_name = $postInfo['post_title'];
	$catDescription = htmlspecialchars_decode($postInfo['short_discription']);
	if($postInfo['featured_image'] !=''){
		$tempUrl = $postInfo['featured_image'];
	}else{
		$tempUrl = $imageUrl2."default-image.jpg";
	}
}
else
{
	$itenerary_name = "";
	$tempUrl = $imageUrl2."default-image.jpg";
} 
$title=$itenerary_name;
$keywords= $catDescription;
$description= $itenerary_name;
$pageImage= $tempUrl;
	$album =0; //if album is active
	
	$category_id = $managePost->getCategoryId($slug);
	//var_dump($category_id);
	if ($category_id) {
		$displayContent = $managePost->getAllPageByCategoryId($category_id);
		//var_dump($category_id);
		if ($displayContent) {
			foreach ($displayContent as $key => $displayInfo) {
				$postImageUrl = $uploadsImageUrl . $displayInfo['post_type'] . "/" . $displayInfo['content_type'] . "/" . $displayInfo['post_image'];
				if (!empty($displayInfo['featured_image'])) { 
					$imageFeatured = explode(",", $displayInfo['featured_image']);
					$percentDiv = ceil(100 / sizeof($imageFeatured));
					foreach ($imageFeatured as $featuredImage) {
						$featuredImage = updateUrl($featuredImage); 
						/*<img src="<?php echo $featuredImage; ?>" class="h-<?php echo $percentDiv; ?> " style="width: 100%;">*/
					} 
					if (!empty($displayInfo['post_content'])) {
						$post_content = $helperClass->displayContent(($displayInfo['post_content']), "", 0);
					} 
				} 
				else { 
					if (!empty($displayInfo['post_content'])) {
						$post_content =  $helperClass->displayContent(($displayInfo['post_content']), "", 0);
					}
				}
			}
		}
		else if (!empty(trim($catDescription))) {
			//var_dump($postInfo);
			$itinearyPostDescription =  $helperClass->displayContent($catDescription, "", 0);
		}
		else { 
			
		}
	}
	else {
		
	} 
	//var_dump($postInfo);
	
	$term_key = "itinerary_cat";
	$itinerary_cat_label = $managePost->getItineraryMasterByKey($term_key);
	?>
	<!DOCTYPE html>
	<html lang="en">
	
	<head>
		
		<title><?php echo $title; ?></title>
		<?php require_once(ABS_TEMPLATE_PATH."/include/common_meta.php");?>
		<!-- Favicons -->
		<link rel="icon" type="image/png" href="https://www.tzisolutions.com/assets/images/favicon-32x32.png" sizes="32x32" />
		<link rel="icon" type="image/png" href="https://www.tzisolutions.com/assets/images/favicon-16x16.png" sizes="16x16" />
		
		<!-- Vendor CSS Files -->
		<?php require_once ABS_TEMPLATE_PATH . "/include/common_css.php";?>
		<style> 
		.itenerary-card-image{
			height: 250px;
		}
		.itinerary-details  > h1, .itinerary-details  >.itinerary-details  >h2, .itinerary-details  >h3,.itinerary-details  >h4, .itinerary-details  >h5,.itinerary-details  >h6{
			color: var(--theme-color-blue); 
		}
		.itenerary-sub-heading{
			border-bottom : 1px dotted #dee2e6  !important;
			font-size: 26px;
		}

		hr.divider{
			border-bottom : 0px dotted #dee2e6 !important;
			height:0px !important;
		}

		.text-quote{
			line-height: 1.6;
		}
		.text-quote > u {
			border-bottom: 5px solid #fff;
			padding: 0 0 0px;
		}
		.text-quote{
			line-height: 1.6;
		}
		.text-quote > u {
			border-bottom: 5px solid #fff;
			padding: 0 0 0px;
		}
		.trip-card-text .text-icons{
			font-size: 17px;
		}

		.trip-card-text{
			font-size:14px;
			padding:10px;
		}
		.trip-halfwidth-heading{
			margin-top: 20px;
		}

		.cta-btn-sidebar {
			width: 100%;
			height: 60px;
			cursor: pointer;
			background: #0068a7; 
			outline: none;
			font-weight:700;
			transition: 1s ease-in-out;
			border-radius: 25px;
			margin-top: 25px;
		}

		.cta-btn {
			width: 250px;
			height: 60px;
			cursor: pointer;
			background: #3eabdd; 
			outline: none;
			font-weight:700;
			transition: 1s ease-in-out;
		}

		.btn-svg {
			position: absolute;
			left: 0;
			top: 0;
			border-radius:25px;
			fill: none;
			stroke: #fff;
			stroke-dasharray: 150 480;
			stroke-dashoffset: 150;
			transition: 1s ease-in-out;
		}

		.btn-svg-sidebar {
			position: absolute;
			left: 0;
			top: 0;
			border-radius: 25px;
			fill: none;
			stroke: #fff;
			stroke-dasharray: 150 480;
			stroke-dashoffset: 150;
			transition: 1s ease-in-out;
			width: -moz-available;
			height: -moz-fit-content;
		}

		.cta-btn:hover {
			transition: 1s ease-in-out;
			background: #4F95DA;
		}

		.cta-btn-sidebar:hover {
			transition: 1s ease-in-out;
			background: #4F95DA;
		}

		.cta-btn:hover svg {
			stroke-dashoffset: -480;
		}

		.cta-btn-sidebar:hover svg {
			stroke-dashoffset: -480;
		}

		.cta-btn span {
			color: white;
			font-size: 18px;
			font-weight: 100;
		}

		.cta-btn-sidebar span {
			color: white;
			font-size: 18px;
			font-weight: 100;
		}
		.pulse-bg {  
			cursor: pointer;
			box-shadow: 20px 20px 50px rgb(62, 171, 221, 0.99);
			animation: pulse-anim 1s infinite;
		} 

		@-webkit-keyframes pulse-anim {
			0% {
				-webkit-box-shadow: 0 0 0 0 rgba(62, 171, 221, 0.7);
			}
			70% {
				-webkit-box-shadow: 0 0 0 20px rgba(62, 171, 221, 0);
			}
			100% {
				-webkit-box-shadow: 0 0 0 0 rgba(62, 171, 221, 0);
			}
		}
		@keyframes pulse-anim {
			0% {
				-moz-box-shadow: 0 0 0 0 rgba(62, 171, 221, 0.7);
				box-shadow: 0 0 0 0 rgba(62, 171, 221, 0.4);
			}
			70% {
				-moz-box-shadow: 0 0 0 10px rgba(62, 171, 221, 0);
				box-shadow: 0 0 0 20px rgba(62, 171, 221, 0);
			}
			100% {
				-moz-box-shadow: 0 0 0 0 rgba(62, 171, 221, 0);
				box-shadow: 0 0 0 0 rgba(62, 171, 221, 0);
			}
		}
		.cta-outer{
			position:absolute;
			bottom:2px; 
			left:0px;
		}
		.text-icons > .fas{
			font-size: 1.5em;
		}
		.text-icon-size{
			font-size: 16px!important;
		}
		.text-icons{
			font-family: 'Roboto Condensed', sans-serif !important;
			font-weight:200;
			color: #fff;
			/*color: #0068a7;*/
		}

		#backgroundHlf{
			min-height: 75vh!important;
		}

		.accordion a {
			position: relative;
			display: -webkit-box; 
			-webkit-box-orient: vertical;
			-webkit-box-direction: normal;
			-webkit-flex-direction: column;
			flex-direction: column;
			width: 100%;
			padding: 1rem 3rem 1rem 1rem;
			color: #0068a7;
			font-size: 1.15rem;
			font-weight: 400;
			border-bottom: 1px solid #e5e5e5;
		}

		.accordion a:hover,
		.accordion a:hover::after {
			cursor: pointer;
			color: #0068a7;
		}

		.accordion a:hover::after {
			border: 1px solid #0068a7;
		}

		.accordion a.active {
			color: #0068a7;
			border-bottom: 1px solid #0068a7;
		}

		.accordion a::after {
			font-family: 'Ionicons';
			content: '\f218';
			position: absolute;
			float: right;
			right: 1rem;
			font-size: 1rem;
			color: #0068a7;
			padding: 5px;
			width: 30px;
			height: 30px;
			-webkit-border-radius: 50%;
			-moz-border-radius: 50%;
			border-radius: 50%;
			border: 1px solid #0068a7;
			text-align: center;
			line-height: 20px;
		}

		.accordion a.active::after {
			font-family: 'Ionicons';
			content: '\f209';
			color: #0068a7;
			border: 1px solid #0068a7;
		}

		.accordion .content {
			display: none;
			padding: 1rem;
			border-bottom: 1px solid #e5e5e5;
			overflow: hidden;
		}

		.accordion .content p {
			font-size: 1rem;
			font-weight: 300;
		}

		#navigation-menu .a{
			color: inherit;
			text-decoration: none;
			-webkit-transition: all .3s ease-in-out; -moz-transition: all .3s ease-in-out; -o-transition: all .3s ease-in-out; transition: all .3s ease-in-out;
		}

		@media only screen and (min-width: 1140px){
			
			#navigation-menu{
				font-size: 1em;
				top: -1em;
			}
			
			#navigation-menu ul{
				-moz-border-radius: 17px; -webkit-border-radius: 17px; border-radius: 17px;
				padding: 0px;
			}
			
			#navigation-menu li{
				float: left;
				margin: 3px 5px;
				font-size: 14px;
				font-weight: 600;
			}
			
			#navigation-menu a{
				-moz-border-2adius: 00px; -webkit-border-radius: 00px;
				border-left: 2px solid #131517;
				height: 44px;
				color: #131517;
				padding-top: 12px;

			}
		}

		#navigation-menu{
			-webkit-backface-visibility: hidden;
			z-index: 999;
			position: fixed;
			top: 20%;
			left: 175px;; 
			margin-top: 200px;
			width: 175px;
			opacity: 0.75;
			transform: translate(-100%,-178px);
		}

		#navigation-menu ul{
			background: #564a44;
			background: rgba(0,0,0,0.5);
			-moz-border-radius: 5px; -webkit-border-radius: 5px; border-radius: 5px;
			list-style: none;
		}

		#navigation-menu li{
			margin: 8px;
		}

		#navigation-menu a{
			display: block; 
			padding: 5px;
		}

		#navigation-menu a:hover, #navigation-menu a.mPS2id-highlight{
			color: var(--theme-color);;
			padding-top: 12px;
			border-left: 2px solid var(--theme-color);;
			height: 44px;
		}




		.tour-description ul {
			list-style: none;
			margin-left: 1.3em;
			padding: 0;
		}
		.tour-description li {
			padding-left: 1.3em;
		}
		.tour-description li:before { 
			font-family: "Font Awesome 5 Free"; font-weight: 900; content: "\f101";
			display: inline-block;
			color : var(--theme-color-blue);
			/* same as padding-left set on li */
			width: 1.3em; /* same as padding-left set on li */
		}

		.floatWhatsapp{
			bottom: 70px;
			background-color: #128c7e;
		}
		.floatTelegram{
			bottom: 127px;
			background-color: #0088cc;
		}
		.floatFacebook {
			bottom: 186px;
			background-color: #4267B2;
		}

		.floatWhatsapp, .floatTelegram, .floatFacebook {
			position: fixed;
			width: 40px;
			height: 40px;
			right: 15px;
			color: #FFF;
			border-radius: 50px;
			text-align: center;
			font-size: 24px;
			/*box-shadow: 2px 2px 3px #999;*/
			z-index: 100;
		}

		.text-icons-block {
			font-family: 'Roboto Condensed', sans-serif !important;
			font-weight: 200;
			color: #0068a7;
			font-size: 1.15rem;
		}
	</style>

</head>

<body id='hightCal' data-bs-spy="scroll"  data-bs-target="#list-sidebar" data-bs-offset="50"  tabindex="0">

	<!-- ======= Header ======= -->
	<?php require_once ABS_TEMPLATE_PATH . "/include/header.php";?>
	<!-- End Header -->

	<div  class="p-5 shadow-sm" style="background-image:url('<?php echo $tempUrl; ?>');"  id="backgroundHlf">
		<div class="layer"></div>
		<div class="  transbox ">
			<div class="container"> 
				<div class="row"> 
					<div class="col">
						<h1 title="<?php echo $commonSeoString;?>"><?php echo $itenerary_name; ?></h1><br> 
						<?php 
						if(  !empty($catDescription) ){ ?>
							<div class=" h6 text-white"> 
								<?php echo $helperClass->trunc($helperClass->displayContent(($catDescription),'',''),$max_words_to_display); ?> 
							</div>
							<?php
						} 
						?>
					</div>
				</div>
			</div> 
			<br>
			<div class="container d-none d-md-block d-lg-block ">
				<div class="row   trip-card-text trip-halfwidth-heading  p-1">
					<?php   
							//var_dump($itinerary_cat_label); 
					foreach($itinerary_cat_label as $key => $itinerary_cat_label_info)
					{ 
						$extraArrVal = unserialize($itinerary_cat_label_info['term_extra_value']);
						if(!empty($extraArrVal["icon"]) && $extraArrVal["value_type"] == 1 ){
							$itinerary_cat_value = $managePost->getOptionsByKeyTermExtraVal($itinerary_cat_label_info['id'],$postInfo['post_id']);
							$value = ucwords(strip_tags($itinerary_cat_value['term_value']));
							if(!empty($value)){
								?>  
								<div class="col text-white text-icons"> 
									<p class="text-center text-icons text-icon-size">
										<?php echo $value;?><br>
									</p>
									<hr size=0 >
									<i class="<?php echo $extraArrVal['icon']; ?> fa-3x"></i>
								</div> 
								<?php
							}
						}
					}
					?>
				</div> 
			</div> 
		</div>
		<div class="transbox_footer ">  
			<button class="pulse-bg cta-btn position-relative contactone" href="#"> 
				<svg width="250px" height="60px" viewBox="0 0 250 60" class="  btn-svg">
					<polyline points="249,1 249,59 1,59 1,1 249,1" class="bg-line" />
					<polyline points="249,1 249,59 1,59 1,1 249,1" class="hl-line" />
				</svg>
				<span><i class="fa fa-calendar-alt"></i>Book Us Now</span>
			</button>
		</div>
	</div>
	<main id="main-page">

		<!-- ======= Breadcrumbs Section ======= -->
		<section class="breadcrumbs">
			<div class="container">

				<div class="d-flex justify-content-between align-items-center">
					<h2 title="<?php echo $commonSeoString;?>"><?php #echo $title;?></h2>
					<ol>
						<li><a title="<?php echo $commonSeoString; ?>" alt='Home' href="<?php echo $url?>">Home</a></li>
						<li><a title="<?php echo $slug; ?>" alt='<?php echo $slug; ?>' href="<?php echo $url.$slug?>"><?php echo $slug; ?></a></li>
						<li><?php echo $title; ?></li>
					</ol>
				</div>

			</div>

		</section><!-- End Breadcrumbs Section -->

		<div class="container-fluid  ">
			<div class="row   trip-card-text mb-3   p-1">
				<div class="col-md-12">
					<h2 title="<?php echo $itenerary_name;?>" class="text-theme text-center text-uppercase"><?php echo $itenerary_name; ?> Itinerary details </h2>
					<hr size=0  class="d-none d-md-block d-lg-block">
				</div>
			</div>
		</div>
		<div class="  d-sm-block d-md-none d-lg-none ">
			<div class="container   ">

				<?php   
						//var_dump($itinerary_cat_label); 
				foreach($itinerary_cat_label as $key => $itinerary_cat_label_info)
				{ 
					$extraArrVal = unserialize($itinerary_cat_label_info['term_extra_value']);
					if(!empty($extraArrVal["icon"]) && $extraArrVal["value_type"] == 1 ){
						$itinerary_cat_value = $managePost->getOptionsByKeyTermExtraVal($itinerary_cat_label_info['id'],$postInfo['post_id']);
						$value = ucwords(strip_tags($itinerary_cat_value['term_value']));
						if(!empty($value)){
						?>      <div class="row mb-2 py-2  border-bottom">
							<div class="col-4"> <h3 title="<?php echo $commonSeoString;?>" class=" text-center">
								<i class="<?php echo $extraArrVal['icon']; ?> fa-1x"></i>
							</h3> </div>

							<div class="col"><h6 title="<?php echo $value;?>" class="text-left  text-capitalize">
								<?php echo $value;?>
							</h6 > 	</div>		
						</div> 
						<?php
					}
				}
			}
			?>

		</div> 
		<hr size=0  class="divider my-5">
	</div> 
	<div class="container-fluid "> 
		<div class="row "> 
			<div class="col-md-3"> 
				<div id="navbar-outer1" class="d-none d-md-block d-lg-block sticky-top pt-5  bg-white ">
					<div id="list-sidebar" class="list-group">
						<?php  
										//var_dump($itinerary_cat_label); 
						foreach($itinerary_cat_label as $key => $itinerary_cat_label_info)
						{
							$extraArrVal = unserialize($itinerary_cat_label_info['term_extra_value']);
							if($extraArrVal["value_type"] == 2 ){
								$itinerary_cat_value = $managePost->getOptionsByKeyTermExtraVal($itinerary_cat_label_info['id'],$postInfo['post_id']);
								$temp = $managePost->getOptionsById($itinerary_cat_value['term_key']);
												//var_dump($temp);
								$key_display = ucwords(strip_tags($temp['term_value']));
								$value = ucwords(strip_tags($itinerary_cat_value['term_value']));
								if(!empty($value)){
									if($key_display !="Map"){
										?>  
										<a id="info<?php echo $temp['id']?>" title="<?php echo $key_display; ?>" alt='<?php echo $key_display; ?>' href="#info<?php echo $temp['id']?>" class="list-group list-group-item list-group-item-action"><i class="fa fa-angle-right"></i> <?php echo $extraArrVal["icon"]; ?><?php echo ucwords(strtolower($key_display));?></a> 
										<?php
									}
								}
							}
						}
						?> 
					</div>
					<button class="pulse-bg cta-btn-sidebar position-relative contactone" href="#"> 
						<svg width="250px" height="60px" viewBox="0 0 250 60" class="  btn-svg-sidebar">
							<polyline points="249,1 249,59 1,59 1,1 249,1" class="bg-line" />
							<polyline points="249,1 249,59 1,59 1,1 249,1" class="hl-line" />
						</svg>
						<span><i class="fa fa-calendar-alt"></i>Book Us Now</span>
					</button>
				</div> 
			</div>

			<div class="col-md-9"  >
				<div class="container-fluid">
					<div class="tour-description row mb-4" data-spy="scroll">
						<?php  
										//var_dump($itinerary_cat_label); 
						foreach($itinerary_cat_label as $key => $itinerary_cat_label_info)
						{
							$extraArrVal = unserialize($itinerary_cat_label_info['term_extra_value']);
							if(empty($extraArrVal["icon"]) && $extraArrVal["value_type"] == 1 ){
								$itinerary_cat_value = $managePost->getOptionsByKeyTermExtraVal($itinerary_cat_label_info['id'],$postInfo['post_id']);
								$temp = $managePost->getOptionsById($itinerary_cat_value['term_key']);
											//var_dump($temp);
								$key_display = ucwords(strip_tags($temp['term_value']));
								$value = ucwords(strip_tags($itinerary_cat_value['term_value']));
								if(!empty($value)){
									if($key_display !="Map"){
										?>  
										<div class="col text-theme text-icons my-3"> 
											<div class="card shadow h-100"> 
												<div class="card-body d-flex"> 
													<div class="align-items-center w-100 ">  
														<div class=" ">  
															<h6 data-target="info" title="<?php echo $commonSeoString;?>" class="text-center  text-capitalize">
																<?php echo $key_display;?><br>
															</h6 > 
															<hr>
															<h3 title="<?php echo $value;?>" class=" text-center text-icons-block">
																<?php echo $value;?><br>
															</h3> 
														</div> 
													</div> 
												</div> 
											</div> 
										</div> 
										<?php
									}
								}
							}else if($extraArrVal["value_type"] == 2){
								$itinerary_cat_value = $managePost->getOptionsByKeyTermExtraVal($itinerary_cat_label_info['id'],$postInfo['post_id']);
								$temp = $managePost->getOptionsById($itinerary_cat_value['term_key']);
											//var_dump($temp['id']);
								$key_display = ucwords(strip_tags($temp['term_value']));
								$value = $itinerary_cat_value['term_value'];
								if(!empty($value)){

									if($temp['id'] =="365"){ 
													////ID=365 (TOUR HIGHLIGHTS)
										?>
										<div class="row " > 
											<div class="col-md-12  itinerary-details "> 
												<div class="row">
													<div class="col-md-12 itinerary-details">
														<h6 data-target="#info<?php echo $temp['id'];?>" title="<?php echo $key_display;?>" id="info<?php echo $temp['id'];?>" class="p-2 itenerary-sub-heading text-center text-capitalize">
															<?php echo $key_display;?><br>
														</h6 >  
													</div>
													<div class="col-md-8">
														<p class=" text-left">
															<?php echo htmlspecialchars_decode($value);?>
														</p> 
													</div>
													<div class="col-md-4"> <?php
													foreach($itinerary_cat_label as $key => $itinerary_cat_label_info)
													{ 
														$itinerary_cat_value = $managePost->getOptionsByKeyTermExtraVal($itinerary_cat_label_info['id'],$postInfo['post_id']);
														$temp = $managePost->getOptionsById($itinerary_cat_value['term_key']);
														$key_display = ucwords(strip_tags($temp['term_value']));
														$value = ucwords(strip_tags($itinerary_cat_value['term_value']));
														if(!empty($value)){
															if($key_display =="Map"){
																?>
																<div class="shadow border border-5 border-white"> 
																	<div class="ratio ratio-16x9">
																		<a href="<?php echo $value; ?>" data-gallery="gallery-home" class="portfolio-lightbox" title="<?php #echo $displayAssocGalleryInfo['post_title']; ?>" alt="<?php echo $displayAssocGalleryInfo['post_title']; ?>">
																			<img title="<?php echo $displayAssocGalleryInfo['post_title']; ?>" alt="<?php echo $displayAssocGalleryInfo['post_title']; ?>" src="<?php echo $value; ?>" class="w-100 h-100 img-fluid">
																		</a>
																	</div>
																</div>
																<?php
															}
														} 
													}
													?>
												</div>
											</div>
										</div>  
									</div> 
									<hr size=0  class="divider my-5">
									<?php 
								}if($key_display !="Map"){
									if($temp['id'] =="367" || $temp['id'] =="368"){
														//ID=367 (TOUR PACKAGE INCLUDES)
														//ID=368 (TOUR PACKAGE DOES NOT INCLUDE)
										?>
										<div class="col-md-6  mb-5"> 
											<div class="row"  > 
												<div class="row"> 
													<div class="col-md-12  itinerary-details ">
														<h6 data-target="#info<?php echo $temp['id'];?>" title="<?php echo $key_display;?>" id="info<?php echo $temp['id'];?>" class="p-2 itenerary-sub-heading text-center text-capitalize">
															<?php echo $key_display;?><br>
														</h6 > 

														<p class=" text-left">
															<?php echo htmlspecialchars_decode($value);?>
														</p> 
													</div> 
												</div> 
											</div>  
										</div> 

										<?php
									}else{
										?>  
										<div class="row  "  > 

											<div class="col-md-12  itinerary-details "> 
												<h6 data-target="#info<?php echo $temp['id'];?>" title="<?php echo $key_display;?>" id="info<?php echo $temp['id'];?>" class="p-2 itenerary-sub-heading text-center text-capitalize">
													<?php echo $key_display;?><br>
												</h6 > 

												<p class=" text-left">
													<?php echo htmlspecialchars_decode($value);?>
												</p> 
											</div>   
										</div> 

										<?php 
										$itinerary_sub_value_array = $managePost->getOptionsByTermExtraValTermCat($postInfo['post_id'], $temp['id']);
														//var_dump($itinerary_sub_value_array);
										if($itinerary_sub_value_array){
											?>


											<?php
											$lettersCount = 'A';
											foreach($itinerary_sub_value_array as $key => $itinerary_sub_value){
												$content = $itinerary_sub_value['term_value'];
												$heading = $itinerary_sub_value['term_key'];

												$html_extract = str_get_html(htmlspecialchars_decode($content));
												foreach($html_extract->find('img') as $card_img){
													$card_src = $card_img->src;
													$card_img->outertext = '';
																	//$html_extract->removeChild($card_img);
												}
												$html_extract->save();

												$content_id = "id".$itinerary_sub_value['id'];
												?>
												<div class="col-md-4 mb-5 wow animate__animated animate__slideInUp">
													<div class="card h-100 shadow">
														<img title="<?php echo $heading;?>" alt="<?php echo $heading;?>" src="<?php echo $card_src;?>" class="card-img-top itenerary-card-image">
														<div class="card-body">
															<h5 title="<?php echo $heading;?>" class="card-title"><?php echo $heading;?></h5> 
															<div class="content">
																<p><?php echo $helperClass->trunc($html_extract, 30);?></p>
																<div class="d-none" id="<?php echo $content_id; ?>" ><?php echo $content;?></div>
															</div>

														</div>
														<div class="card-footer">
															<div class="d-grid gap-2">
																<button  data-bs-toggle="modal" href="#itenerary-knowmore-modal"  data-title="<?php echo $heading; ?>" data-content-id="<?php echo $content_id; ?>" class="stretched-link btn btn-md btn-warning itenerary-card-knowmore"> Know More</button>
															</div>
														</div>

													</div> 
												</div> 
												<?php
												$lettersCount++;
											}
											?> 
											<?php
										}
										?>
										<hr size=0  class="divider">
										<?php
									}

								}
							}
						}

										//lopo
					}
					?>
 
					<div class="col-md-4"> </div>
					<div class="col-md-4 text-center"> 
							<?php
							$getCategoryInfoBySlug = $managePost->getCategoryInfoBySlug($slug);
							?>
							<a href="<?php echo $url.$slug;?>" class="btn btn-outline-danger">MORE <?php echo strtoupper($getCategoryInfoBySlug['category_name']);?></a> 
					</div>
					<div class="col-md-4"> </div>
				</div>
			</div> 
		</div> 
	</div> 
</div>
<!-- Modal -->
<div class="modal fade" id="itenerary-knowmore-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="itenerary-knowmore-modal" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 title="<?php echo $commonSeoString;?>" class="modal-title" id="itenerary-knowmore-modal-title">Modal title</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div id="itenerary-knowmore-modal-content"></div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

			</div>
		</div>
	</div>
</div>
			<!-----<div class="container ">
				<div class="row" id="tour-images">
				<div class="col-md-12 itinerary-details">
				<h6 class="p-2 itenerary-sub-heading text-center text-capitalize">
				Tour Images<br>
				</h6 > 
				</div>
				<?php 
					/*$assocAlbumId = $managePost->getAllAssocAlbumPostId($postInfo['associated_gallery']);
						// var_dump($assocAlbumId);exit;
						if ($assocAlbumId) {
						foreach ($assocAlbumId as $key => $displayAssocAlbumId) {
						$displayAssocGalleryPost = $managePost->getAllAssocGalleryPostId($displayAssocAlbumId['post_id']);
						// var_dump($displayAssocGalleryPost);exit;
					if($displayAssocGalleryPost){*/
				?> 
				<?php
					/*foreach ($displayAssocGalleryPost as $key => $displayAssocGalleryInfo) {
					$postImageUrl = $uploadsImageUrl . $displayAssocGalleryInfo['post_type'] . "/" . $displayAssocGalleryInfo['content_type'] . "/" . $displayAssocGalleryInfo['content_link'];*/
				?>
				<div class="col-md-3 p-2  text-center">
				<a href="<?php #echo $postImageUrl; ?>" data-gallery="gallery-home" class="portfolio-lightbox" title="<?php #echo $displayAssocGalleryInfo['post_title']; ?>">
				<img src="<?php #echo $postImageUrl; ?>" class="w-100 h-100 img-fluid" style="max-width: 250px;max-height:166px;">
				</a>
				</div>
				<?php
					#}
				?> 
				<?php
					/*}
						}
					}*/
				?>
				
				</div>
			</div>------>
			
		</main> 
		<a title="telegram" alt="telegram" href="<?php $term_key = "telegram";
		$settings = $managePost->getOptionsByKey($term_key);
		echo $settings['term_value'];?>" class="floatTelegram" target="_blank"><i class="fab fa-telegram chatfloat  text-white"></i></a>
		<a title="facebook" alt="facebook" href="<?php $term_key = "facebook";
		$settings = $managePost->getOptionsByKey($term_key);
		echo $settings['term_value'];?>" class="floatFacebook" target="_blank"><i class="fab fa-facebook chatfloat  text-white"></i></a>
		<a title="whatsapp" alt="whatsapp" href="<?php $term_key = "whatsapp";
		$settings = $managePost->getOptionsByKey($term_key);
		echo $settings['term_value'];?>" class="floatWhatsapp" target="_blank"><i class="fab fa-whatsapp chatfloat  text-white"></i></a>
		<br><br>
		<!-- ======= Content Filler Start======= -->
		<?php require_once ABS_TEMPLATE_PATH . "/content_filler.php";?>
		<!-- ======= Content Filler End======= -->
		
		<!-- ======= Footer ======= -->
		<?php require_once ABS_TEMPLATE_PATH . "/include/footer.php";?>
		<!-- End Footer -->
		
		<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
		
		<!-- Vendor JS Files -->
		<?php require_once ABS_TEMPLATE_PATH . "/include/common_js.php";?>
		<script type="text/javascript">
			var modalTitle="";
			var modalContent="";
			var modalContentId="";
			var itenerary_knowmore_modal = new bootstrap.Modal(document.getElementById('itenerary-knowmore-modal'), {
				keyboard: false
			})
			
			$(document).ready(function() {
				new WOW().init();
				
				$('.accordion a').click(function(){
					$(this).toggleClass('active');
					$(this).next('.content').slideToggle(400);
				});
				
				$('.itenerary-card-knowmore').click(function(){
					//alert($(this).data("title"));
					modalContentId = $(this).data("content-id");
					$("#itenerary-knowmore-modal-title").html($(this).data("title"));
					$("#itenerary-knowmore-modal-content").html($("#"+modalContentId).html());
					//itenerary_knowmore_modal.modal("show");
				});
			});
			
			$(window).on('scroll', function () {
				if ($(this).scrollTop() > 4000) {
					$('#navigation-menu').addClass("d-md-none");
					$('#navigation-menu').removeClass("d-md-block");
					$('#navigation-menu').removeClass("d-lg-block");
				} else {
					$('#navigation-menu').removeClass("d-md-none");
					$('#navigation-menu').addClass("d-md-block");
					$('#navigation-menu').addClass("d-lg-block");
				}
			}); 
			
			//new WOW().init();
			$(window).scroll(function() {
				console.log($(this).scrollTop()+" "+$('#header').height());
				var distanceFromTop = $(this).scrollTop();
				if (distanceFromTop >= $('#header').height()) {
					$('#navbar-outer').addClass('mt-5 pt-5 sticky-top  ');
				} 
				else {
					$('#navbar-outer').removeClass('sticky-top  mt-5 pt-5');
				}
			});
		</script>
	</body>
	
	</html>																																								