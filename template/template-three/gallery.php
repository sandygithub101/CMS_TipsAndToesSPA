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
.gslide iframe, .gslide video > ifreame.vimo-video.gvideo.node-ready > html > body > img {width:100% !important;height:506px !important;}

.border-blue-bottom {
    border-bottom: 5px solid #0068a7;
}

.card-border {
    border-style: solid;
    border-color: #0068a7;
}

.layer-gallery {
  position: absolute;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
  height: 100%;
  width: 100%;
  opacity: 0;
  transition: .5s ease; 
   background-color:#0068a7;;
}

.card:hover .layer-gallery {
  opacity: 0.9;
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
    <h1 title="<?php echo $cat_name;?>"><?php echo $cat_name; ?></h1><br>
    <!-----<a title="<?php #echo $commonSeoString;?>" alt='Contact Us' class="cta-btn" href="#">Contact us Now</a>------>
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
          <li><a title="<?php echo $commonSeoString;?>" alt='Home' href="<?php echo $url; ?>">Home</a></li>
          <li><?php echo $title; ?></li>
        </ol>
      </div>

    </div>
  </section><!-- End Breadcrumbs Section -->

</main><!-- End #main -->
<br>
<!-- ======= photo gallery Section start======= -->
<div class="container-fluid m-0 p-3 pt-0 ">
 <div class="row no-gutters mt-3" style="margin-bottom: 50px;">

   <?php
   $category_id = $managePost->getCategoryId($slug);
   if ($category_id) {
    $displayContent = $managePost->getAllPostByCategoryId($category_id);
    if ($displayContent) {
      foreach ($displayContent as $key => $displayInfo) {
        $postImageUrl = $uploadsImageUrl . $displayInfo['post_type'] . "/" . $displayInfo['content_type'] . "/" . $displayInfo['post_image'];
        $parentPostId = $displayInfo['post_id'];
        $lightBoxId = "album" . $parentPostId;
            //var_dump($displayInfo['post_id']);
            if($displayInfo['post_id'] != 130){
        ?> 
        <div class="col-md-3 my-4 mx-auto col-lg-3 col-6 p-1  pt-0 text-center" >
          <div class="card card-border p-0 shadow-lg h-100"> 
            <div class="position-relative img-card-top"> 
             
              <div class="layer-gallery"> <div class="transbox"><span style="color:#fff;" class="display-4"><i class="fa fa-search-plus"></i></span>
              </div></div>
              <a alt='<?php echo $displayInfo['post_name'];?>' href="<?php echo $postImageUrl; ?>" data-glightbox="width: 700; height: auto;type:image"  class="p123" title="<?php echo $displayInfo['post_content']; ?>" >
                <img src="<?php echo $postImageUrl;?>" class="" style="max-height: 200px;width: 100%;" title="<?php echo $displayInfo['post_name'];?>" alt="<?php echo $displayInfo['post_name'];?>" >
              </a>
              <?php
              $displaySubPost = $managePost->getAllAsssocPostByPostId($parentPostId);
              if($displaySubPost){
                foreach ($displaySubPost as $key => $displayAttachment) {
                  $attachImageUrl = $uploadsImageUrl . $displayAttachment['post_type'] . "/" . $displayAttachment['content_type'] . "/" . $displayAttachment['content_link'] . "";
                  ?> 
                  <a href="<?php echo $attachImageUrl;?>"  data-glightbox="width: 700; height: auto;type:image" class="p123 stretched-link" data-gallery="<?php echo $lightBoxId; ?>" title="<?php echo $displayInfo['post_content']; ?>" alt="image">

                  </a>

                  <?php
                } 
              }
              ?> 
            </div>
            <div class="card-body p-0 mt-1 border-blue-bottom">
              <div class="d-flex align-items-center h-100 "> 
                <div class="p-2 w-100"> 
                  <h3 style="font-size: 15px !important;color:#0068a7;" class="card-heading text-center"><?php echo $displayInfo['post_name'];?> 
                </h3>  
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php
    }
    }
  } else {
    ?>
    <div class="alert alert-warning">
      <center><strong>Sorry </strong> No related post found. Please refine your search.</center>
    </div>
    <?php
  }
  ?>
  <?php
} else {
  ?>
  <div class="alert alert-warning">
   <center><strong>Sorry </strong> No Such Category Found. Please refine your search .</center>
 </div>
 <?php
}
?>
</div>
</div>
<!-- ======= photo gallery Section end ======= -->

<!-- ======= Content Filler Start======= -->
<?php #require_once ABS_TEMPLATE_PATH . "/content_filler.php";?>
<!-- ======= Content Filler End======= -->

<!-- ======= Footer ======= -->
<?php require_once ABS_TEMPLATE_PATH . "/include/footer.php";?>
<!-- End Footer -->

<a title="<?php echo $commonSeoString;?>" alt='' href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<!-- Vendor JS Files -->
<?php require_once ABS_TEMPLATE_PATH . "/include/common_js.php";?>

<script type="text/javascript">
  $(function () {
   $('#contactForm').parsley().on('field:validated', function() {
    var ok = $('.parsley-error').length === 0;
    $('.bs-callout-info').toggleClass('hidden', !ok);
    $('.bs-callout-warning').toggleClass('hidden', ok);
  });
 });
</script> 
<script>

  const p123 = GLightbox({
    selector: '.p123'
  });
</script>

</body>

</html>