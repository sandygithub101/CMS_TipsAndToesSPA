<?php  
if (!empty($slug_one)){
	$slug = $slug_one;
}
$category_info = $managePost->getCategoryInfoBySlug($slug);
// var_dump($category_info);
	
	// echo "<pre>";
	// 	print_r($category_info);
	// echo "</pre>";

if($category_info){
	$cat_name = $category_info['category_name'];
	$tempUrl = $url."uploads/cat_img/".$category_info['cat_img'];
	$catDescription = $category_info['category_description'];
}
else{
	$cat_name = "";
	$tempUrl = $template_url."assets/img/Banner5.jpg";
}
$title=$cat_name;
$keywords= $catDescription;
$description= $catDescription;
$pageImage= $tempUrl;
?>
<!DOCTYPE html>

<html lang="en">

<head>

	<title><?php echo $title; ?></title>

	<?php require_once(ABS_TEMPLATE_PATH."/include/common_meta.php");?>

  	<!-- Vendor CSS Files -->
  	<?php require_once ABS_TEMPLATE_PATH . "/include/common_css.php";?> 

</head>

  <body>
  	<div class="wrapper">
  		<div class="cover"></div>
  		<!-- ======= Header ======= -->
  		<?php require_once ABS_TEMPLATE_PATH . "/include/header.php";?>
  		<!-- End Header -->
  		<main class="w-100" style="background-color: #fff;position: relative;
  		z-index: 99;-webkit-transition: all .6s cubic-bezier(.77,0,.175,1);
  		-moz-transition: all .6s cubic-bezier(.77,0,.175,1);transition: all .6s cubic-bezier(.77,0,.175,1);">
  		<section class="container-fluid p-0">

  			<div class="title-holder centered-type title-va-header-bottom has-bg-image bg-parallax" style="height: 510px; background-image: url(<?php echo $tempUrl; ?>); background-position: center -145.656px;" data-height="510">

                  <div class="title-wrapper" style="height: 510px">
				  <div class="has-overlay-banner"></div>
                  	<div class="title-inner">
                  		<div class="grid">
                  			<h1 class="page-title entry-title" style="color: #ffffff"><?php echo $cat_name; ?></h1>
                  			<p class="page-subtitle" style="color: #ffffff;padding: 0 28%">Lorem ipsum dolor sit amet, in per falli percipit argumentum, mucius volumus appetere in eos.</p>
                  		</div>
                  	</div>
                  </div>

                </div>
              </section>
              <!-- ======= Breadcrumbs ======= -->
              <section id="breadcrumbs" class="breadcrumbs">
              	<div class="container">
              		<ol>
              			<li><a title="<?php echo $commonSeoString;?>" alt='Home' href="<?php echo $url; ?>">Home</a></li>
              			<li><?php echo $title; ?></li>
              		</ol>
              		<h2 style="margin-top:5px!important;"><?php echo $title; ?></h2>
              	</div>
              </section><!-- End Breadcrumbs -->


			  <!-- <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3 col-xxl-3">
                <div class="card border-0">
                    <div class="bli-inner">
                        <div class="post-image">
                            <img style="width:768px;height: 260px" src="<?php #echo $postImageUrl;?>" size="(max-width: 1000px) 100vw, 1000px" width="1000" height="1000" alt="">
                        </div>
                    </div>
                    <div class="bli-info-date">
                        <div class="post-info-date-unique-enabled entry-date published updated">
                            <a href="#">
                                <span class="post-info-date-day"><?php #echo $date;?></span>
                                <span class="post-info-date-month"><?php #echo $day;?></span>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="bli-info">
                            <div class="post-info-category">
                                <a  href="#" rel="category tag"><?php #echo $displayInfo['post_name']; ?></a>
                            </div>
                        </div>
                        <h4 class="entry-title post-title">
                            <a href="#" >
                                <?php #echo substr($displayInfo['short_discription'], 0, 30).'...'; ?> 
                            </a>
                        </h4>
                    </div>
                </div>
            </div> -->


            <section class="inner-page">
            	<div class="container">
              		<div class="row"> 
              		<div class="col-12">
						<div class="row px-2">
              				<?php 
              				$showRecordPerPage = 1;
              				if(isset($_GET['page']) && !empty($_GET['page']))
              				{
              					$currentPage = $_GET['page'];
              				}
              				else
              				{
              					$currentPage = 1;
              				}
              				$startFrom = ($currentPage * $showRecordPerPage) - $showRecordPerPage;
              				$firstPage = 1;
              				$nextPage = $currentPage + 1;
              				$previousPage = $currentPage - 1;
              				$blogLimit = $startFrom.",".$showRecordPerPage;
							// echo "<pre>";
							// 	print_r($blogLimit);
							// echo "</pre>";
              				$category_id = $managePost->getCategoryId($slug);   
              				if($category_id){
              					$totalBlogData = $managePost->getAllPostByCategoryId($category_id); 
              					$totalBlogDataDisplay = sizeof($totalBlogData);
              					$lastPage = ceil($totalBlogDataDisplay/$showRecordPerPage);
              					$displayContent = $managePost->getAllPostByCategoryId($category_id, $blogLimit);
								// echo "<pre>";
								// print_r($displayContent);
								// echo "</pre>";
              					if($displayContent){   
              						foreach($displayContent as $key => $displayInfo ){
              							$postImageUrl = $uploadsImageUrl.$displayInfo['post_type']."/".$displayInfo['content_type']."/".$displayInfo['post_image'];
              							$postTitle =  $displayInfo['post_name'];
              							$postUrl = $url.$slug.'/'.$displayInfo['slug'];

										$dateTemp = date('jS M', strtotime($displayInfo['post_date']));
										$dateTempTwo = explode(' ',$dateTemp);
										$date = $dateTempTwo[0];
										$day = $dateTempTwo[1];

              							?>
										
											<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
												<div class="card border-0"> 
													<div class="bli-inner">
													<div class="post-image">
														<img src="<?php echo $postImageUrl;?>" style="height:240px; width:100%;" class="card-img-top rounded-0" title="<?php echo $postTitle;?>" alt="<?php echo $postTitle; ?>">
													</div>
                    								</div>
													<div class="bli-info-date">
														<div class="post-info-date-unique-enabled entry-date published updated">
															<a href="#">
																<span class="post-info-date-day"><?php echo $date;?></span>
																<span class="post-info-date-month"><?php echo $day;?></span>
															</a>
														</div>
													</div>
													<div class="card-body"> 
														<div class="bli-info">
                            								<div class="post-info-category">
																
																<a  href="<?php echo $postUrl; ?>" rel="category tag"><?php echo $postTitle; ?></a>
															</div>
                        								</div>
																<!-- <span class="text-secondary">
																	<?php 
																	#if( !empty($displayInfo['short_discription'])){ 
																		#echo substr($helperClass->trunc(strip_tags($displayInfo['short_discription']),60), 0, 36)."..."; 
																	#} 
																	?>
																</span> -->

																<h4 class="entry-title post-title">
																	<?php 
																	if( !empty($displayInfo['short_discription'])){ 
																		echo substr($helperClass->trunc(strip_tags($displayInfo['short_discription']),60), 0, 36)."..."; 
																	} 
																	?>
																</h4>
																
																<p class="text-center font-weight-lighter text-secondary">
																	<?php  
																	//$time=strtotime(date('Y-m-d h:i:s'));
																	//echo date("jS \of F, Y ",$time);  	
																	#echo $displayInfo['post_date'];  	
																	?>
																</p>

																<div class="mt-2 mb-2"> 
																	<div class="bg-white border-top-0">
																		<div class="text-center mb-3">
																			<div class="eh-item">
																				<div class="eh-item-inner">
																					<div class="eh-item-content eh-custom-4295" style="padding: 4% 0 0 0">
																						<!-- <a itemprop="url" href="<?php echo $postUrl; ?>" style="color: #c67a47;font-size: 11px;font-weight: 400" class="btn-1 btn-1-medium btn-1-discontinuous btn-1-">
																							<span class="btn-1-text">Know more</span>
																							<span class="disc-btn-1 disc-btn-1-top-left"></span>
																							<span class="disc-btn-1 disc-btn-1-top-right"></span>
																							<span class="disc-btn-1 disc-btn-1-right"></span>
																							<span class="disc-btn-1 disc-btn-1-bottom-right"></span>
																							<span class="disc-btn-1 disc-btn-1-bottom-left"></span>
																							<span class="disc-btn-1 blob-btn-1-left"></span>
																						</a>  -->

																						<a itemprop="url" href="<?php echo $postUrl; ?>" class="know-btn btn-medium btn-simple btn-">
																							<span class="btn-text">view more</span>
																						</a>

																					</div>
																				</div>
																			</div>
																		</div>
																	</div>
																</div>

													</div>
													
												</div>
										  	</div>
										
              							<?php 
              						}
              						?>
							</div>
						</div>
              			<div class="clearfix"></div>
              			<div class="col-12 mt-4 d-none">
              				<nav class="blog-pagination justify-content-center d-flex">
              					<ul class="pagination">
											<!--<li class="page-item">
												<a href="#" class="page-link" aria-label="Previous">
												<span aria-hidden="true">
												<span class="lnr lnr-arrow-left"></span>
												</span>
												</a>
											</li>-->
									<ul class="pagination text-white justify-content-center mb-4">
										<?php if($currentPage != $firstPage) { ?>
											<li class="page-item">
												<a title="<?php echo $commonSeoString;?>" alt="<?php echo $firstPage;?>" class="page-link" href="?page=<?php echo $firstPage ?>">&larr; Older</a>
											</li>
										<?php } ?>
										<?php if($currentPage >= 2) { ?>
											<li class="page-item"><a class="page-link" title="<?php echo $commonSeoString;?>" alt="<?php echo $previousPage;?>" href="?page=<?php echo $previousPage ?>"><?php echo $previousPage ?></a></li>
										<?php } ?>
										<li class="page-item active"><a title="<?php echo $commonSeoString;?>" alt="<?php echo $currentPage;?>" class="page-link" href="?page=<?php echo $currentPage ?>"><?php echo $currentPage ?></a></li>
										<?php if($currentPage != $lastPage) { ?>
											<li class="page-item"><a title="<?php echo $commonSeoString;?>" alt="<?php echo $nextPage;?>" class="page-link" href="?page=<?php echo $nextPage ?>"><?php echo $nextPage ?></a></li>
													<!--<li class="page-item disabled">
														<a class="page-link" href="?page=<?php #echo $lastPage ?>">Newer &rarr;</a>
													</li>-->
										<?php } ?>
									</ul>
								</ul>
							</nav>
						</div>
						<?php
							}
							else{
						?>
								
								<div class="col-12">
									<center>  
										<img title="<?php echo $commonSeoString;?>" alt="image" src="https://i.giphy.com/media/EIiJp9cQ3GeEU/giphy.webp" style="height:100px;width:100px;"/><br>
										<strong><h3 title="Content is being developed. It will be updated soon. Kindly re-visit this section later. <?php echo $commonSeoString;?>">Content is being developed. It will be updated soon. Kindly re-visit this section later.</h3></strong>
									</center>
								</div>
								<?php
							}
						}
						?>
						
					</div> 
				</div>
			</div> 
		</section> 
	</main>
</div>

<section style="margin-bottom:638px;"></section>

<!-- ======= Footer ======= -->
<?php require_once ABS_TEMPLATE_PATH . "/include/footer.php";?>
<!-- End Footer -->

<!-- Vendor JS Files -->
<?php require_once ABS_TEMPLATE_PATH . "/include/common_js.php";?>

<script>
</script>
</body>
</html>