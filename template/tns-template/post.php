<?php
$category_info = $managePost->getCategoryInfoBySlug($slug);

if ($category_info) {
	$cat_name = $category_info['category_name'];
	$tempUrl = $url . "uploads/cat_img/" . $category_info['cat_img']."?var=12aa";
	$catDescription = htmlspecialchars_decode($category_info['category_description']);
} else {
	$cat_name = "";
	$tempUrl = $template_url . "assets/img/Banner5.jpg";
}

	$title = $cat_name;
	$keywords = $catDescription;
	$description = $catDescription;
	$pageImage = $tempUrl;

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
  		<main class="w-100" style="z-index:99;margin-bottom:542px;background-color: #fff;position: relative;
  		-webkit-transition: all .6s cubic-bezier(.77,0,.175,1);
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
        <section class="inner-page">
        	<div class="container">
        		<div class="row px-2">
        			<div class="col-md-12 mb-5">
        				<?php
							if (!empty(trim($description))){
								echo htmlspecialchars_decode($description);
							}
        				?>
        			</div>
        		</div> 
        		<div class="row px-2"> 
        			<?php
        			$category_id = $managePost->getCategoryId($slug);
        				if ($category_id) {
        					$displayContent = $managePost->getAllPostByCategoryId($category_id);
        					if ($displayContent) {
        						// var_dump($displayContent);

        						foreach($displayContent as $key => $displayInfo){
									if($displayInfo['featured_image'] == ''){
									$postImageUrl = $uploadsImageUrl . $displayInfo['post_type'] . "/" . $displayInfo['content_type'] . "/" . $displayInfo['post_image'];
									$displayUrl = URL.$slug."/".$displayInfo['slug'];
					?>
					<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3 mb-2">
						<div class="card h-100 rounded-0" style="border-color: #c67a47!important">
							<img src="<?php echo $postImageUrl;?>" class="card-img-top rounded-0" alt="<?php echo $displayInfo['post_title'];?>">
							<div class="card-body position-relative">
								<h5 class="card-title"><?php echo $displayInfo['post_title'];?></h5>
								<p class="card-text">
									<?php echo substr($helperClass->trunc(strip_tags($displayInfo['post_content']),20), 0, 24).'...';?>
								</p>
  							</div>
							<div class="card-footer bg-white border-top-0">
								<div class="text-center mb-3">
									<!-- <a href="< echo $displayUrl;?>" class="btn btn-outline-warning fs-6 bottom-0">Know more</a> -->

									<div class="eh-item">
										<div class="eh-item-inner">
											<div class="eh-item-content eh-custom-4295" style="padding: 4% 0 0 0">
												<a itemprop="url" href="<?php echo $displayUrl;?>" target="_self" style="color: #c67a47;font-size: 11px;font-weight: 400" class="btn-1 btn-1-medium btn-1-discontinuous btn-1-">
													<span class="btn-1-text">Know more</span>
													<span class="disc-btn-1 disc-btn-1-top-left"></span>
													<span class="disc-btn-1 disc-btn-1-top-right"></span>
													<span class="disc-btn-1 disc-btn-1-right"></span>
													<span class="disc-btn-1 disc-btn-1-bottom-right"></span>
													<span class="disc-btn-1 disc-btn-1-bottom-left"></span>
													<span class="disc-btn-1 blob-btn-1-left"></span>
												</a> 
											</div>
										</div>
									</div>

								</div>
							</div>
						</div>
					</div>
            		<?php
        					}
        				}
					}
        				}
        			?> 
        		</div>
        	</div>
        </section>

    </main>
</div>

<!-- ======= Footer ======= -->
<?php require_once ABS_TEMPLATE_PATH . "/include/footer.php";?>
<!-- End Footer -->

<!-- Vendor JS Files -->
<?php require_once ABS_TEMPLATE_PATH . "/include/common_js.php";?>

<script>


</script>

</body>

</html>