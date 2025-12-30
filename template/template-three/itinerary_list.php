<?php
$category_info = $managePost->getCategoryInfoBySlug($slug);
if($category_info)
{
	$cat_name = $category_info['category_name'];
	$tempUrl = $url."uploads/cat_img/".$category_info['cat_img'];
	$catDescription = htmlspecialchars_decode($category_info['category_description']);
}
else
{
	$cat_name = "";
	$tempUrl = $template_url."assets/img/Banner5.jpg";
}

$title=$cat_name;
$keywords= $catDescription;
$description= $catDescription;
$pageImage= $tempUrl;
if($helperClass->isMobile()){
	$max_words_to_display = 30;
}
else{
	$max_words_to_display = 100;
}

?>
<!DOCTYPE html> 
<!--[if gt IE 8]><!--> <html class="no-js"> <!--<![endif]-->
	<html lang="en" class="no-js">
	<head>

		<title><?php echo $title; ?></title>
		<?php require_once(ABS_TEMPLATE_PATH."/include/common_meta.php");?>

		<!-- Favicons -->
		<link rel="icon" type="image/png" href="https://www.tzisolutions.com/assets/images/favicon-32x32.png" sizes="32x32" />
		<link rel="icon" type="image/png" href="https://www.tzisolutions.com/assets/images/favicon-16x16.png" sizes="16x16" />

		<!-- Vendor CSS Files -->
		<?php require_once ABS_TEMPLATE_PATH . "/include/common_css.php";?>
		<style>
		.text-quote{
			line-height: 1.6;
		}
		.text-quote > u {
			border-bottom: 5px solid #fff;
			padding: 0 0 0px;
		}
		.trip-card-text{
			font-size:15px;
			padding:10px;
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

		.cta-btn:hover {
			transition: 1s ease-in-out;
			background: #4F95DA;
		}

		.cta-btn:hover svg {
			stroke-dashoffset: -480;
		}

		.cta-btn span {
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

		#backgroundHlf{
			min-height: 70vh!important;
		}
	</style>
</head>

<body> 
	<!-- ======= Header ======= -->
	<?php require_once ABS_TEMPLATE_PATH . "/include/header.php";?>
	<!-- End Header -->
	<div  class="p-5 shadow-sm" style="background-image:url('<?php echo $tempUrl; ?>');"  id="backgroundHlf">
		<div class="layer"></div>
		<div class="  transbox ">
			<div class="container"> 
				<div class="row"> 
					<div class="col">
						<h1 title="<?php echo $cat_name; ?> <?php echo $commonSeoString;?>"><?php echo $cat_name; ?></h1><br> 
						<?php 
						if(  !empty($catDescription) ){ ?>
							<div class=" h6 text-white"> 
								<?php echo $helperClass->trunc($helperClass->displayContent(($catDescription),'',''),$max_words_to_display); ?> 
							</div>
							<?php
						} 
						?>
					</div>
					<!-----<div class="col-md-4"> 
						<div class="shadow border border-5 border-white"> 
							<div class="ratio ratio-16x9">
								<iframe   src="https://www.youtube.com/embed/f-s8F8gQyvQ" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
							</div>
						</div>
					</div> ---->
				</div>
			</div>  
		</div>
		<div class="transbox_footer ">  
			<button class="pulse-bg cta-btn position-relative contactone" href="#"> 
				<svg width="250px" height="60px" viewBox="0 0 250 60" class="  btn-svg">
					<polyline points="249,1 249,59 1,59 1,1 249,1" class="bg-line" />
					<polyline points="249,1 249,59 1,59 1,1 249,1" class="hl-line" />
				</svg>
				<span><i class="fa fa-calendar-alt"></i> Book Us Now</span>
			</button>
		</div>
	</div>
	<main id="main-page"> 
		<!-- ======= Breadcrumbs Section ======= -->
		<section class="breadcrumbs">
			<div class="container"> 
				<div class="d-flex justify-content-between align-items-center">
					<h2 title=" <?php echo $commonSeoString;?>"><?php #echo $title;?></h2>
					<ol>
						<li><a title="Home <?php echo $commonSeoString;?>" alt='Home' href="<?php echo $url?>">Home</a></li>
						<li><a title="<?php echo $slug; ?> <?php echo $commonSeoString;?>" alt='<?php echo $slug; ?>' href="<?php echo $url.$slug?>"><?php echo $slug; ?></a></li>
						<li><?php echo $title; ?></li>
					</ol>
				</div> 
			</div>
		</section><!-- End Breadcrumbs Section -->
		<div class="container-fluid mb-5"  > 
			<div class="row">
				<div class="<?php echo $emptySpace1; ?>"></div>
				<div class="<?php echo $dataSpace; ?>">
					<?php 
					if(!empty($catDescription)){
						?>
						<div class=" container d-none">
							<div class=" mt-3  card border-0  ">
								<div class="card-body">
									<div class="catDesc"> 
										<?php
										if(!empty($tempUrl)){
											?>
											<div class="row ">
												<div class="col-md-4 mb-3" id="fetaured-image">
													<div class="d-flex align-items-top h-100">
														<img title="<?php echo $commonSeoString;?>" alt="image" src="<?php echo $tempUrl;?>" class="h-100 mb-3 shadow" style="width: 100%;max-height: 500px;"></div>
													</div>
													<div class="col-md-8">
														<div  id="postDescription" class="card-text text-justify">
															<?php 
															if(  !empty($catDescription) ){ ?>
																<?php
																echo $helperClass->displayContent(($catDescription),'','')
																?>
																<?php
															} 
															?>
														</div>
													</div>
												</div>
												<hr>
												<?php
											}
											else{
												?>
												<div class="row">
													<div class="col-md-12">
														<div  id="postDescription" class="card-text text-justify">
															<?php 
															if(  !empty($catDescription) ){ ?>
																<?php
																echo $helperClass->displayContent(($catDescription),'','')
																?>
																<?php
															} 
															?>
														</div>
													</div>
												</div>
												<hr>
												<?php 
											}

											?>

										</div>
									</div>
								</div>
							</div>
							<?php 
						}
						?> 
						<div class=" container">
							<div class="row mx-auto ">
								<div class="spacer50"></div>
								<?php

								$category_id = $managePost->getCategoryId($slug); 
								if($category_id)
								{        
									$displayContent = $managePost->getAllPostByCategoryId($category_id); 
									$categoryInfo = $managePost->getCategoryInfoBySlug($slug); 
									if($displayContent)
									{   
										foreach($displayContent as $key => $displayInfo)
										{ 
													//var_dump($displayContent);
											$postImageUrl = $uploadsImageUrl.$displayInfo['post_type']."/".$displayInfo['content_type']."/".$displayInfo['post_image'];
											?>
											<div class="col-md-4 <?php echo $cert_padd_marg; ?> mb-5 mx-auto" > 
												<div class="card h-100 shadow p-0 card-border  ">
													<?php
													if($displayInfo['featured_image'] !=''){
														?>
														<img title="<?php echo $commonSeoString;?>" class="card-img-top" style="height:250px;" src="<?php echo $displayInfo['featured_image'];?>" alt="Card image">
														<?php
													}else{
														?>
														<img title="<?php echo $commonSeoString;?>" class="card-img-top" style="height:250px;" src="<?php echo $imageUrl2;?>default-image.jpg" alt="Card image">
														<?php
													}
													?>
													<div class="card-body pb-0 pt-1 mt-1 border-purple-bottom"> 
														<h1 title="<?php echo $displayInfo['post_name'];?> <?php echo $commonSeoString;?>" class="h4 card-title card-heading text-center"><?php echo $displayInfo['post_name'];?></h1>


														<?php 
														$term_key = "itinerary_cat";
														$itinerary_cat_label = $managePost->getItineraryMasterByKey($term_key);
																//var_dump($itinerary_cat_label);

														foreach($itinerary_cat_label as $key => $itinerary_cat_label_info)
														{ 
															$extraArrVal = unserialize($itinerary_cat_label_info['term_extra_value']);
															if(!empty($extraArrVal["icon"]) && $extraArrVal["value_type"] == 1 ){
																$itinerary_cat_value = $managePost->getOptionsByKeyTermExtraVal($itinerary_cat_label_info['id'],$displayInfo['post_id']);
																//echo $itinerary_cat_label_info['id']."<br>".$displayInfo['post_id'];
																$value = ucwords(strip_tags($itinerary_cat_value['term_value']));
																if(!empty($value)){
																	?> 
																	<div class="row text-dark trip-card-text   p-1">
																		<div class="col "><i class="<?php echo $extraArrVal['icon']; ?>"></i>&nbsp; <?php echo ucwords($itinerary_cat_label_info['term_value']);?></div> 
																		<div class="col "><?php echo $value;?></div>
																	</div>
																	<?php;
																}
															}
														}
														?>

														<div class="d-grid gap-2">
															<a title="More Information <?php echo $commonSeoString;?>" alt='More Information' categorySlug="<?php echo $displayInfo['post_id'];?>" postId="<?php echo $displayInfo['post_id'];?>" class="knowMore stretched-link btn btn-block btn-sm btn-outline-primary my-2" href="<?php echo $url.$slug."/".$displayInfo['slug'];?>">
																More Information
															</a>
														</div>
													</div>
												</div>
											</div> 
											<?php
										}
									}else if($categoryInfo)
									{         
										$displayContent = $managePost->getSubCategoryInfoBycCatId($categoryInfo['category_id']);
										if($displayContent)
										{    
											foreach($displayContent as $key => $displayInfo)
											{ 
                                        // var_dump($displayContent);
												$catImageUrl = $uploadsImageUrl."cat_img/".$displayInfo['cat_img'];
												?> 
												<div class="col-md-3 <?php echo $cert_padd_marg; ?> mb-5 mx-auto" > 
													<div class="card h-100 shadow p-0 card-border  ">
														<img title="<?php echo $commonSeoString;?>" class="card-img-top" style="height:250px;" src="<?php echo $catImageUrl;?>" alt="Card image">

														<div class="card-body pb-0 pt-1 mt-1 border-purple-bottom"> 
															<h1 title="<?php echo $displayInfo['category_name'];?> <?php echo $commonSeoString;?>" class="h4 card-title card-heading text-center"><?php echo $displayInfo['category_name'];?></h1> 

															<div class="d-grid gap-2">
																<a title="More Information <?php echo $commonSeoString;?>" alt='More Information' categorySlug="<?php echo $displayInfo['category_id'];?>" postId="<?php echo $displayInfo['category_id'];?>" class="knowMore stretched-link btn btn-block btn-sm btn-outline-primary my-2" href="<?php echo $url.$displayInfo['category_slug'];?>">
																	More Information
																</a>
															</div>
														</div>
													</div>
												</div> 
												<?php
											} 
										}
									} 
									else
									{
										if(empty($catDescription)){
											?>
											<div class="col-md-12">
												<center>  
													<img title="<?php echo $commonSeoString;?>" alt="image" src="https://i.giphy.com/media/EIiJp9cQ3GeEU/giphy.webp" style="height:100px;width:100px;"/><br>
													<strong><h3 title="Content is being developed. It will be updated soon. Kindly re-visit this section later. <?php echo $commonSeoString;?>">Content is being developed. It will be updated soon. Kindly re-visit this section later.</h3></strong> 
												</center>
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
			</div>
		</div>
	</main><!-- End #main -->
	<!-- ======= Content Filler Start======= -->
	<?php require_once ABS_TEMPLATE_PATH . "/content_filler.php";?>
	<!-- ======= Content Filler End======= -->
	
	<!-- ======= Footer ======= -->
	<?php require_once ABS_TEMPLATE_PATH . "/include/footer.php";?>
	<!-- End Footer -->

	<a title="<?php echo $commonSeoString;?>" alt='' href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

	<!-- Vendor JS Files -->
	<?php require_once ABS_TEMPLATE_PATH . "/include/common_js.php";?>
</body>
</html>																																												