<?php 
//echo $url;
$category_slug = $slug_one;
$postInfo = $managePost->getAllPostByCategorySlugDetails($category_slug);

	// echo "<pre>";
	// 	print_r($postInfo);
	// echo "</pre>";

	if($postInfo)
	{
		$cat_name = $postInfo['post_title'];
		$catDescription = htmlspecialchars_decode($category_info['post_content']);
		$tempUrl = $uploadsImageUrl.$postInfo['post_type']."/".$postInfo['content_type']."/".$postInfo['post_image'];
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
	$album =0; //if album is active

	$post_date = $postInfo['post_date'];

	// echo $post_date;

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

            <main class="w-100" style="margin-bottom:542px;background-color: #fff;position: relative;
            z-index: 99;-webkit-transition: all .6s cubic-bezier(.77,0,.175,1);
            -moz-transition: all .6s cubic-bezier(.77,0,.175,1);transition: all .6s cubic-bezier(.77,0,.175,1);">
		<!-- <section class="container-fluid p-0">

                <div class="title-holder centered-type title-va-header-bottom has-bg-image bg-parallax" style="height: 510px; background-image: url(<?php #echo $tempUrl; ?>); background-position: center -145.656px;" data-height="510">

                <div class="title-wrapper" style="height: 510px">
					<div class="has-overlay-banner"></div>
                    <div class="title-inner">
                        <div class="grid">
                            <h1 class="page-title entry-title" style="color: #ffffff"><?php #echo $cat_name; ?></h1>
                            <p class="page-subtitle" style="color: #ffffff;padding: 0 28%">Lorem ipsum dolor sit amet, in per falli percipit argumentum, mucius volumus appetere in eos.</p>
                        </div>
                    </div>
                </div>

            </div>
        </section> -->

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

			<section class="inner-page">
				<div class="container">
					<div class="row"> 
						<div class="col-md-8"> 
							<h3 class="text-center my-3 fs-7"><?php echo $postInfo['post_title']; ?></h3>
							<div class="card rounded-0 border-0"> 
								<div class="card-body"> 

									<?php 
									if($album){
										// print_r($album);
										?>
										<div class="swiper-container">
											<div class="swiper-wrapper">
												<div class="swiper-slide" style="background-image:url(https://www.tzisolutions.com/demos/plustech/7/img/Banner4.jpg)"></div>
												<div class="swiper-slide" style="background-image:url(https://www.tzisolutions.com/demos/plustech/7/img/Banner3.jpg)"></div>
												<div class="swiper-slide" style="background-image:url(https://www.tzisolutions.com/demos/plustech/7/img/Banner2.jpg)"></div>
												<div class="swiper-slide" style="background-image:url(https://www.tzisolutions.com/demos/plustech/7/img/Banner1.jpg)"></div>
											</div> 

											<div class="swiper-pagination"></div> 
											<div class="swiper-button-next"></div>
											<div class="swiper-button-prev"></div>
										</div>
										<?php 
									}
									else if(!empty($tempUrl)){
										// echo "<pre>";
										// print_r($displayContent);
										// echo "</pre>";
									
										$dateTemp = date('jS M', strtotime($post_date));
										$dateTempTwo = explode(' ',$dateTemp);
										$date = $dateTempTwo[0];
										$day = $dateTempTwo[1];
										?>
										<div class="bli-inner">
											<div class="post-image">
												<img title="<?php echo $commonSeoString;?>" alt="image" src="<?php echo $tempUrl;?>" class="mx-auto postImage shadow">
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
									<?php } ?> 
									<!-- <div class="pb-3 ">
										<div class="a2a_kit a2a_kit_size_32 a2a_default_style" id="my_centered_buttons" data-a2a-title="<?php #echo $cat_name; ?>">
											<a class="a2a_button_email" alt="" title="share with Email"></a>
											<a class="a2a_button_facebook" alt="" title="share with facebook"></a>
											<a class="a2a_button_linkedin" alt="" title="share with linkeidn"></a>
											<a class="a2a_button_whatsapp" alt="" title="share with whatssapp"></a> 
											<a class="a2a_button_tumblr" alt="" title="share with tumblr"></a>
											<a class="a2a_dd" alt="" title="" href="https://www.addtoany.com/share"></a>
										</div>
									</div> -->
									<div class="card border-0 text-justify px-md-4 px-sm-1" id="postDescription">
										<?php echo $postInfo['post_content']; ?>
									</div>  
								</div> 
							</div> 
						</div>  
						<div class="col-md-1 p-0" style="width: 4rem;"></div>
						<div class="col-md-3">
							<div class="sidebar-wrap">
								<?php 
								// $displayContent = $managePost->getAllPostByCategorySlug($slug, 3,$postId);
								// 			// var_dump($displayContent);
								// if($displayContent){   
								// 	foreach($displayContent as $key => $displayInfo ){
								// 		$postImageUrl = $uploadsImageUrl.$displayInfo['post_type']."/".$displayInfo['content_type']."/".$displayInfo['post_image'];
								// 		$postTitle =  $displayInfo['post_name'];
								// 		$postUrl = $url.$slug.'/'.$displayInfo['slug'];
									?>

									<div id="" class="widget widget_search">
										<form role="search" method="get" class="searchform" id="searchform">
											<label class="screen-reader-text">Search for:</label>
											<div class="input-holder clearfix">
												<input type="search" class="search-field" placeholder="Search..." value="" name="s" title="Search for:">
												<button type="submit" class="search-submit">
													<span aria-hidden="true" class="lnr lnr-magnifier" style="font-size: 20px;margin: 5px 0px;color: #d0936a;"></span>
													
												</button>
											</div>
										</form>
									</div>


									<div class="d-flex mb-3">
										<a class="social-icon-widget-holder icon-has-hover" href="<?php $term_key = "facebook";
											$settings = $managePost->getOptionsByKey($term_key);
											echo $settings['term_value'];?>" style="color: rgb(208, 147, 106); font-size: 50px; margin: 0px 25px 0px 10px;">
											<span class="icon-has-text-over"> facebook </span>
											<span class="social-icon-widget fab fa-facebook-f"></span>
										</a>
										<a class="social-icon-widget-holder icon-has-hover" href="<?php $term_key = "instagram";
											$settings = $managePost->getOptionsByKey($term_key);
											echo $settings['term_value'];?>" style="color: rgb(208, 147, 106); font-size: 50px; margin: 0px 25px 0px 10px;">
											<span class="icon-has-text-over"> instagram </span>
											<span class="social-icon-widget fab fa-instagram"></span>
										</a>
										<a class="social-icon-widget-holder icon-has-hover" href="<?php $term_key = "twitter";
											$settings = $managePost->getOptionsByKey($term_key);
											echo $settings['term_value'];?>" style="color: rgb(208, 147, 106); font-size: 50px; margin: 0px 25px 0px 10px;">
											<span class="icon-has-text-over">  twitter </span>
											<span class="social-icon-widget fab fa-twitter"></span>
										</a>
									</div>



									<div id="" class="widget widget_categories">
										<div class="widget-title-holder">
											<h4 class="widget-title">Categories</h4>
										</div>
											<ul>
												<li class="cat-item">
													<a href="#">Beauty</a> (1)
												</li>
												<li class="cat-item">
													<a href="#/">Comfort</a> (9)
												</li>
												<li class="cat-item">
													<a href="#">Guests</a> (7)
												</li>
												<li class="cat-item">
													<a href="#">Health</a> (6)
												</li>
												<li class="cat-item">
													<a href="#">Lifestyle</a> (6)
												</li>
												<li class="cat-item">
													<a href="#">Post</a> (6)
												</li>
												<li class="cat-item">
													<a href="#">Vegan</a> (3)
												</li>
												<li class="cat-item">
													<a href="#">Wedding</a> (3)
												</li>
											</ul>
									
									</div>

									<!-- <div class="widget blog-list-widget mt-3">
										<div class="widget-title-holder">
											<h4 class="widget-title">Categories</h4>
										</div>
										<div class="blog-list-holder grid-list disable-bottom-space bl-simple one-columns normal-space bl-pag-no-pagination">
											<div class="bl-wrapper outer-space">
												<ul class="blog-list">
													<li class="bl-item item-space clearfix">
														<a href="#" title="">

														</a>
													</li>
												</ul>
											</div>
										</div>
									</div> -->

									<div class="widget blog-list-widget mt-3">
										<div class="widget-title-holder">
											<h4 class="widget-title">Latest Posts</h4>
										</div>
										<div class="blog-list-holder grid-list disable-bottom-space bl-simple one-columns normal-space bl-pag-no-pagination">
											<div class="bl-wrapper outer-space">
												<ul class="blog-list">
													<li class="bl-item item-space clearfix">
														<div class="bli-inner">
															<div class="post-image">
																<a itemprop="url" href="" title="Be Smart-Eat Wise">
																	<img src="https://yohohindi.com/wp-content/uploads/2022/02/29_Girl-DP-Yohohindi.com_-1024x1024.jpeg" class="attachment-thumbnail size-thumbnail wp-post-image" alt="k" />
																</a>
															</div>
															<div class="bli-content">
																<h5 itemprop="name" class="entry-title post-title">
																	<a itemprop="url" href="" title="Be Smart-Eat Wise">
																		Be Smart-Eat Wise 
																	</a>
																</h5> 
																<div itemprop="dateCreated" class="post-info-date-unique-enabled entry-date published updated">
																	<a itemprop="url" href="">
																		<span class="post-info-date-day">13th</span>
																		<span class="post-info-date-month">Jun</span>
																	</a>
																	<meta itemprop="interactionCount" content="UserComments: 0">
																</div>
															</div>
														</div>
													</li>
													<li class="bl-item item-space clearfix">
														<div class="bli-inner">
															<div class="post-image">
																<a itemprop="url" href="" title="Daily Detox Frappé">
																	<img src="https://img.shpy.in/198583/1677067335370_SKU-0057_0.jpg?width=600" class="attachment-thumbnail size-thumbnail wp-post-image" alt="x"  width="150" height="150"> 
																</a>
															</div>
															<div class="bli-content">
																<h5 itemprop="name" class="entry-title post-title">
																	<a itemprop="url" href="" title="Daily Detox Frappé">
																		Daily Detox Frappé 
																	</a>
																</h5> 
																<div itemprop="dateCreated" class="post-info-date-unique-enabled entry-date published updated">
																	<a itemprop="url" href="">
																		<span class="post-info-date-day">13th</span>
																		<span class="post-info-date-month">Jun</span>
																	</a>
																	<meta itemprop="interactionCount" content="UserComments: 0">
																</div>
															</div>
														</div>
													</li>
													<li class="bl-item item-space clearfix">
														<div class="bli-inner">
															<div class="post-image">
																<a itemprop="url" href="" title="Clean Beauty">
																	<img src="https://yohohindi.com/wp-content/uploads/2022/02/29_Girl-DP-Yohohindi.com_-1024x1024.jpeg" class="attachment-thumbnail size-thumbnail wp-post-image" alt="r" width="150" height="150"> 
																</a>
															</div>
															<div class="bli-content">
																<h5 itemprop="name" class="entry-title post-title">
																	<a itemprop="url" href="" title="Clean Beauty">
																		Clean Beauty 
																	</a>
																</h5> 
																<div itemprop="dateCreated" class="post-info-date-unique-enabled entry-date published updated">
																	<a itemprop="url" href="">
																		<span class="post-info-date-day">13th</span>
																		<span class="post-info-date-month">Jun</span>
																	</a>
																	<meta itemprop="interactionCount" content="UserComments: 0">
																</div>
															</div>
														</div>
													</li> 
												</ul>
											</div>
										</div>
									</div>

									<div id="#" class="widget widget_tag_cloud">
										<div class="widget-title-holder">
											<h4 class="widget-title">Tags</h4>
										</div>
										<div class="tagcloud">
												<a href="#" class="tag-cloud-link" style="font-size: 12.516129032258pt;" aria-label="BREAKFAST (7 items)">
													BREAKFAST
												</a>
												<a href="3" class="tag-cloud-link" style="font-size: 18.161290322581pt;" aria-label="BUSINESS (13 items)">
													BUSINESS
												</a>
												<a href="#" class="tag-cloud-link" style="font-size: 20.645161290323pt;" aria-label="CITY BREAK (17 items)">
													CITY BREAK
												</a>
												<a href="#" class="tag-cloud-link" style="font-size: 13.645161290323pt;" aria-label="HOLIDAYS (8 items)">
													HOLIDAYS
												</a>
												<a href="#" class="tag-cloud-link" style="font-size: 15.677419354839pt;" aria-label="HOTELS (10 items)">
													HOTELS
												</a>
												<a href="#" class="tag-cloud-link" style="font-size: 8pt;" aria-label="RESORTS (4 items)">
													RESORTS
												</a>
												<a href="#" class="tag-cloud-link" style="font-size: 13.645161290323pt;" aria-label="TRAVEL (8 items)">
													TRAVEL
												</a>
												<a href="#" class="tag-cloud-link" style="font-size: 22pt;" aria-label="VACATIONS (20 items)">
													VACATIONS
												</a>
												<a href="#" class="tag-cloud-link" style="font-size: 20.645161290323pt;" aria-label="VILLAGE (17 items)">
													VILLAGE
												</a>
										</div>
									</div>

									<!-- <div class="sidebar-widget card border-0 mb-3">
										<img class="card-img-top" src="<?php #echo $postImageUrl;?>" alt="Card image cap">
										<div class="card-body">
											<p style="font-size: 15px;font-weight: bold!important;line-height: inherit;margin-bottom: 4px;"><?php #echo $postTitle;?></p>
											<p style="font-size: 13px;"><?php #echo  $helperClass->trunc(strip_tags(htmlspecialchars_decode($displayInfo['post_content'])),8);?></p>
											<a href="<?php #echo URL."blog/".$displayInfo['slug'];?>" class="recentBlogKnowMore btn btn-small btn-main btn-round-full">Read More <i class="fas fa-chevron-circle-right"></i></a>
										</div>
										
									</div> -->


									<?php
								// 	}
								// }
								?>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-12">
							<div class="related-posts-title">
								<h3>Related Posts</h3>
							</div>
						</div>
						<div id="related-blog" class="owl-carousel mx-auto owl-loaded owl-drag w-100">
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
										
											<div class="item">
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
						</div>
						<?php
							}
						}
						?>
              			<div class="clearfix"></div>
				</div>
			</section>
		</main>
	</div>
	
<!-- ======= Footer ======= -->
<?php require_once ABS_TEMPLATE_PATH . "/include/footer.php";?>
<!-- End Footer -->
<!-- Vendor JS Files -->
<?php require_once ABS_TEMPLATE_PATH . "/include/common_js.php";?>
</body>
</html>