<?php  
if (!empty($slug_one)) {
	$slug = $slug_one;
}
$category_info = $managePost->getCategoryInfoBySlug($slug);
//var_dump($category_info);
if($category_info)
{
	$cat_name = $category_info['category_name'];
	$tempUrl = $url."uploads/cat_img/".$category_info['cat_img'];
	$catDescription = htmlspecialchars_decode($category_info['category_description']);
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
<!--[if gt IE 8]><!--> <html class="no-js"> <!--<![endif]-->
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
		.text-quote{
			line-height: 1.6;
		}
		.text-quote > u {
			border-bottom: 5px solid #fff;
			padding: 0 0 0px;
		}
	</style>
	<style> 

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

  </style>
</head>

<body>

	<!-- ======= Header ======= -->
	<?php require_once ABS_TEMPLATE_PATH . "/include/header.php";?>
	<!-- End Header -->
	<div  class="p-5 shadow-sm" style="background-image:url('<?php echo $tempUrl; ?>');"  id="backgroundHlf">
		<div class="layer"></div>
		<div class="  transbox ">
			<h1 title="<?php echo $cat_name; ?> <?php echo $commonSeoString;?>"><?php echo $cat_name; ?></h1><br>
			<!----<a title="<?php #echo $commonSeoString;?>" alt="Contact us Now" class="cta-btn contactone" href="#">Contact us Now</a>----->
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
					<h2 title=" <?php echo $commonSeoString;?>"><?php #echo $title;?></h2>
					<ol>
						<li><a title="<?php echo $commonSeoString;?>" alt="Home" href="<?php echo $url;?>">Home</a></li>
						<li><?php echo $title; ?></li>
					</ol>
				</div>

			</div>
		</section><!-- End Breadcrumbs Section -->

		<section class="inner-page">
			<div class="container">
				<div class="row"> 
					<div class="col-md-12">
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
						$category_id = $managePost->getCategoryId($slug);   
						if($category_id){
							$totalBlogData = $managePost->getAllPostByCategoryId($category_id); 
							$totalBlogDataDisplay = sizeof($totalBlogData);
							$lastPage = ceil($totalBlogDataDisplay/$showRecordPerPage);
							$displayContent = $managePost->getAllPostByCategoryId($category_id, $blogLimit);
							if($displayContent){   
								foreach($displayContent as $key => $displayInfo ){
									$postImageUrl = $uploadsImageUrl.$displayInfo['post_type']."/".$displayInfo['content_type']."/".$displayInfo['post_image'];
									$postTitle =  $displayInfo['post_name'];
									$postUrl = $url.$slug.'/'.$displayInfo['slug'];
									?>
									<div class="card mb-4 p-0 card-border shadow"> 
										<div class="card-body"> 
											<div class="row">
												<div class="col-md-4">  
													<div class="d-flex align-items-center h-100">
														<!--<img src="https://www.tzisolutions.com/demos/plustech/7/img/Banner3.jpg" style="min-height:200px;" class=" img-fluid" alt="">-->
														<img src="<?php echo $postImageUrl;?>" style="min-height:200px; width:100%;" class="img-fluid" title="<?php echo $postTitle;?>" alt="<?php echo $postTitle; ?>">
													</div>
												</div>
												<div class="col-md-8 text-justify">
													
													<h1 class="text-purple card-heading mb-2" title="<?php echo $postTitle; ?>"><?php echo $postTitle; ?></h1>
													
													<span class="text-secondary">
														<?php 
														if( !empty($displayInfo['post_content'])){ 
															echo $helperClass->trunc(strip_tags($displayInfo['post_content']),60); 
														} 
														?>
													</span>
												</div>
											</div>
											<a alt="<?php echo $postTitle; ?>" class='stretched-link' title="<?php echo $postTitle; ?>" href="<?php echo $postUrl; ?>">&nbsp;</a>
										</div>
										<div class="card-footer border-purple-bottom"> 
											<div class="row">
												<div class=" d-none d-xl-block d-md-block d-lg-block col-md-4 col-lg-4 col-sm-4 col-xs-4 ">  
													<?php 
														//$authorImage = $template_url."tzi_logo.png";
														//$authorName = "Jaison A.P.";
													?> 
													<span class="  font-weight-bolder">
														<?php echo $authorName;  ?>
													</span><br>
													<span class="font-weight-lighter text-secondary ">
														<?php  
															//$time=strtotime(date('Y-m-d h:i:s'));
															//echo date("jS \of F, Y ",$time);  	
														echo $displayInfo['post_date'];  	
														?>
													</span> 
													<span class="text-secondary d-none"> - <span class="eta"></span>  <span>Read</span></span>
												</div> 
												<div class=" d-none d-xl-block d-md-block d-lg-block col-md-4 col-lg-4 col-sm-4 col-xs-4 "> 
													<div class="a2a_kit a2a_kit_size_32 a2a_default_style   mx-auto " data-a2a-title="<?php echo $postTitle; ?>"> 
														
														<a class="a2a_button_twitter" alt="twitter" title="share with twitter"></a>
														<a class="a2a_button_email" alt="email" title="share with Email"></a>
														<a class="a2a_button_facebook" alt="facebook" title="share with facebook"></a>
														<a class="a2a_button_linkedin" alt="linkeidn" title="share with linkeidn"></a>
														<a class="a2a_button_whatsapp" alt="whatsapp" title="share with whatssapp"></a> 
														<a class="a2a_button_tumblr" alt="tumblr" title="share with tumblr"></a>
														<a class="a2a_dd" alt="share" href="https://www.addtoany.com/share"></a>
														
													</div>  
												</div>
												<div class="col-md-4 col-lg-4 col-sm-4 col-xs-4 ">   
													<center><a class='btn btn-primary  text-uppercase stretched-link' title="<?php echo $postTitle; ?>" alt="<?php echo $postTitle;?>" href="<?php echo $url.$slug.'/'.$displayInfo['slug']; ?>">Continue Reading <i class="fas fa-angle-double-right"></i></a></center>
												</div>
											</div>
										</div>
									</div>
									<?php 
								}
								?>
								<div class="clearfix spacer20"></div>
								<div class="col-lg-12">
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
							else{?>
								
								<div class="col-md-12">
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
	<!-- ======= Content Filler Start======= -->
	<?php require_once ABS_TEMPLATE_PATH . "/content_filler.php";?>
	<!-- ======= Content Filler End======= -->
	
	<?php require_once(ABS_TEMPLATE_PATH."/include/footer.php"); ?> 
	<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
	<?php require_once(ABS_TEMPLATE_PATH."/include/common_js.php"); ?>
	<script src="<?php echo $jsUrl; ?>common.js?ver=<?php echo (rand(1,6544));?>"></script>
	<!--<script src="//code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>--> 
</body>
</html>