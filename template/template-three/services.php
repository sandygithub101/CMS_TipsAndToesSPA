<?php
$category_info = $managePost->getCategoryInfoBySlug($slug);
//var_dump($category_info);
if ($category_info) {
    $cat_name = $category_info['category_name'];
    $catDescription = $category_info['category_description'];
    $tempUrl = $url . "uploads/cat_img/" . $category_info['cat_img'];
} else {
    $cat_name = "";
    $tempUrl = $template_url . "assets/img/Banner5.jpg";
}
$title = $cat_name;
$keywords = $catDescription;
///echo $keywords;
$description = strip_tags($helperClass->displayContent($catDescription, '', ''));
$pageImage = $tempUrl;

?>
<!DOCTYPE html>
<html lang="en">

<head>

  <title><?php echo $title; ?></title>

    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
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
</head>

<body>

 <!-- ======= Header ======= -->
 <?php require_once ABS_TEMPLATE_PATH . "/include/header.php";?>
 <!-- End Header -->
 <div  class="p-5 shadow-sm" style="background-image:url('<?php echo $tempUrl; ?>');"  id="backgroundHlf">
  <div class="layer"></div>
  <div class="  transbox ">
    <h1><?php echo $cat_name; ?></h1><br>
    
  </div>
</div>
<main id="main-page">

  <!-- ======= Breadcrumbs Section ======= -->
  <section class="breadcrumbs">
    <div class="container">

      <div class="d-flex justify-content-between align-items-center">
        <h2><?php #echo $title;?></h2>
        <ol>
          <li><a href="<?php echo $url; ?>">Home</a></li>
          <li><?php echo $title; ?></li>
        </ol>
      </div>

    </div>
  </section><!-- End Breadcrumbs Section -->
 <!-- ======= Services Section ======= -->
 <section id="services" class="services inner-page">
    <div class="container">

      <div class="section-title" data-aos="fade-in" data-aos-delay="100">
        <p><?php
if (!empty(trim($catDescription))) {
    ?>
								 <?php echo html_entity_decode($catDescription); ?>
								<?php
}
?></p>
      </div>
						<div class="row mt-3">
							<?php
$category_id = $managePost->getCategoryId($slug);
if ($category_id) {
    $displayContent = $managePost->getAllPostByCategoryId($category_id);
    if ($displayContent) {
        foreach ($displayContent as $key => $displayInfo) {
            $postImageUrl = $uploadsImageUrl . $displayInfo['post_type'] . "/" . $displayInfo['content_type'] . "/" . $displayInfo['post_image'];
            $displayUrl = URL . $displayInfo['slug'];
            ?>
										<div class="col-md-3 mb-4 text-center " data-aos="fade-up">
											<div class="card p-0 h-100 card-border shadow-lg text-black">
												<img class="card-img-top shadow-sm" style="height:175px;" src="<?php echo $postImageUrl; ?>" alt="Card image">

												<div class="card-body h-100 text-black border-purple-bottom">
													<div class="text-center">
														<h3 style="font-size: 16px;" class="card-title card-heading"><b><?php echo $displayInfo['post_name']; ?></b> <!--<i class="fas fa-angle-double-right"></i>--></h3>
													</div>
													<div class="services-data"><?php
if (!empty($displayInfo['post_content'])) {?>
														<?php
#echo $helperClass->trunc(strip_tags($helperClass->displayContent(($displayInfo['post_content']))),10);
            echo htmlspecialchars_decode($displayInfo['post_content']);
                ?>
														<?php
}
            ?>
													</div>
												</div>
											</div>
										</div>
										<?php
}
    } else {?>
									<div class="alert alert-warning">
										<center> <strong>Sorry </strong> No related post found. Please refine your search . </center>
									</div>

									<?php
}?>
									<?php
} else {?>
							<div class="alert alert-warning">
								<center><strong>Sorry </strong> No Such Category Found. Please refine your search .</center>
							</div>
							<?php
}
?>
					</div>

    </div>
  </section><!-- End Services Section -->


</main><!-- End #main -->
 <div  class="p-5 shadow-sm md-5" style="background-image:url('<?php echo $tempUrl; ?>');"  id="backgroundHlf">
  <div class="layer"></div>
  <div class="transbox2">
    
  </div>
</div>
  <div class="container-fluid ">
    <div class="row no-gutters">
    <div class="col-md-12 bg-theme p-5  text-center">
      <h1 class="text-white text-quote h2">Success is  <b><i><u>Journey</u></i></b> &amp; Not A  <b><i><u>Destination</u></i></b></h1>
    </div>
    </div>
    </div> 
<br> 
<div class="container-fluid m-0 p-3 pt-0 ">
  <div class="row no-gutters"> 
   <?php   
   $displayAssocGalleryPost = $managePost->getAllAssocGalleryPostId('143');
                      // var_dump($displayAssocGalleryPost);exit;
   if($displayAssocGalleryPost){ 
    foreach ($displayAssocGalleryPost as $key => $displayAssocGalleryInfo) {
      $postImageUrl = $uploadsImageUrl . $displayAssocGalleryInfo['post_type'] . "/" . $displayAssocGalleryInfo['content_type'] . "/" . $displayAssocGalleryInfo['content_link'];
      ?>
      <div class="col-md-2 col-lg-2 col-4 p-1  pt-0 text-center">
        <a href="<?php echo $postImageUrl; ?>" data-gallery="gallery-home" class="portfolio-lightbox" title="<?php #echo $displayAssocGalleryInfo['post_title']; ?>">
          <img src="<?php echo $postImageUrl; ?>" class="w-100 h-100 img-fluid" style="max-width: 250px;max-height:166px;">
        </a>
      </div>
      <?php
    } 
  } 
  ?>
</div>
</div>
<?php include "include/footer_photo_gallery.php";?>
<br><br>
<!-- ======= Footer ======= -->
<?php require_once ABS_TEMPLATE_PATH . "/include/footer.php";?>
<!-- End Footer -->

<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<!-- Vendor JS Files -->
<?php require_once ABS_TEMPLATE_PATH . "/include/common_js.php";?>

</body>

</html>