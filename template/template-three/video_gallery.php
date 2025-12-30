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
.btn-outline-primary{
  color: #fff;
  background-color: #444;
  border-color: #444;
}
.lg-toolbar .lg-icon {font-family: 'lg'!important;}
.lg-outer .lg-toogle-thumb {font-family: 'lg'!important;}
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
    <!----------<a title="<?php #echo $commonSeoString;?>" alt='Contact Us Now' class="cta-btn" href="#">Contact us Now</a>------------>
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
         <li><a title="<?php echo $commonSeoString;?>" alt='Home' href="<?php echo $url?>">Home</a></li>
            <li><?php echo $title; ?></li>
        </ol>
      </div>

    </div>
  </section><!-- End Breadcrumbs Section -->

</main><!-- End #main -->
<br>
<!-- ======= video gallery Section start======= -->
<div class="container-fluid mt-2 mb-5"  >
  <div class="row">
    
    <div class="col-md-12 p-4"> 
      <?php 
      if(!empty(trim($catDescription))){
        ?>
        <center><p><?php #echo $catDescription;?></p></center> 
        <?php 
      }
      ?>
      <div class="row mx-auto video-container"> 
        <?php  
        $category_id = $managePost->getCategoryId($slug);
        if($category_id){
          $displayContent = $managePost->getAllPostByCategoryId($category_id);
          if($displayContent){ 
            foreach($displayContent as $key => $displayInfo ){
              $postImageUrl = $uploadsImageUrl.$displayInfo['post_type']."/".$displayInfo['content_type']."/".$displayInfo['post_image'];
              
              $parentPostId = $displayInfo['post_id'];  
              $assocPostByParentPost = $managePost->getAllAsssocPostByPostId($parentPostId);
              if($assocPostByParentPost){ 
                ?>
                <div class="col-md-3 mx-auto mb-4 " data-src="<?php echo $displayInfo['video_gallery_link'];?>"> 
                  <div class="card-flip h-100 cardFlipFront">
                    <div class="card card-border p-0 shadow-lg">
                      <div class="position-relative img-card-top"> 
                        <div class="transbox"><span style="color:#444;" class="display-4"><i class="fa fa-play-circle"></i></span>
                        </div>
                        <div class="layer1"></div>
                        <img title="<?php echo $displayInfo['post_name'];?>" alt="<?php echo $displayInfo['post_name'];?>" src="<?php echo $postImageUrl;?>" style="width:100%;height:250px;"/> 
                      </div>
                      <div class="card-body p-0 mt-1">
                        <div class="d-flex align-items-center h-100 "> 
                          <div class="p-2 w-100"> 
                            <h3 title="<?php echo $displayInfo['post_name'];?>" style="font-size: 15px !important;" class="card-heading text-center"><?php echo $displayInfo['post_name'];?></h3> 
                            <div id="description" style="font-size: 12px !important;line-height: inherit!important;"><?php echo $displayInfo['post_content'];?></div> 
                          </div>
                        </div>
                      </div>
                      <div class="card-footer border-purple-bottom video-gallery"> 
                       <center><a title="<?php echo $displayInfo['post_name'];?>" alt='<?php echo $displayInfo['post_name'];?>' href="<?php echo $displayInfo['video_gallery_link'];?>" target="_blank" class="btn btn-outline-secondary btn-block stretched-link" style="font-size: 14px!important;"><i class="fa fa-play-circle-o"></i>  Watch on YouTube <i class="fas fa-angle-double-right"></i></a></center> 
                       <?php
                       foreach($assocPostByParentPost as $key => $displayAttachment )
                       { 
                        if(!empty($displayAttachment['content_link']))
                        {
                          $tempVideo = $uploadsImageUrl.$displayAttachment['post_type']."/".$displayAttachment['content_type']."/".$displayAttachment['content_link'];
                        } 
                        else
                        {
                          $tempVideo = $displayAttachment['video_gallery_link'];
                        } 
                        ?> 
                        <a title="<?php echo $displayInfo['post_name'];?>" alt='<?php echo $displayInfo['post_name'];?>' href="<?php echo $tempVideo;?>" class="d-none">
                          &nbsp;
                        </a>  
                        <?php
                      }
                      ?>
                    </div> 
                  </div> 
                </div>
              </div>
              <?php
            }
            else
            {
              ?>  
              <div class="col-md-3 mb-4 mx-auto" data-src="<?php echo $displayInfo['video_gallery_link'];?>"> 
                <div class="card-flip h-100 cardFlipFront">
                  <div class="card card-border p-0 shadow-lg">
                    <div class="card-header d-none bg-plustech text-white"><?php echo $displayInfo['post_name'];?></div>
                    <div class="position-relative img-card-top"> 
                      <div class="transbox"><span style="color:#444;" class="display-4"><i class="fa fa-play-circle"></i></span>
                      </div>
                      <div class="layer1"></div>
                      <img title="<?php echo $displayInfo['post_name'];?>" alt="<?php echo $displayInfo['post_name'];?>" src="<?php echo $postImageUrl;?>" style="width:100%;height:250px;"/> 
                    </div>
                    <div class="card-body p-0 mt-1">
                      
                      <?php
                      if(empty($displayInfo['post_content'])){
                        ?> 
                        <div class="d-flex align-items-center h-100 w-100"> 
                          <div class="p-2 w-100">
                            <h3 title="<?php echo $displayInfo['post_name'];?>" style="font-size: 15px !important;" class="card-heading text-center">
                              <?php echo $displayInfo['post_name'];?>
                            </h3>
                          </div>
                        </div>
                        <?php
                      }
                      else
                      {
                        ?>
                        <div class="d-flex align-items-center h-100 "> 
                          <div class="p-2 w-100"> 
                            <h3 title="<?php echo $displayInfo['post_name'];?>" style="font-size: 15px !important;" class="card-heading text-center"><?php echo $displayInfo['post_name'];?>
                            
                          </h3> 
                          <center>
                            <div id="description"  style="font-size: 12px !important;line-height: inherit!important;"><?php echo $displayInfo['post_content'];?> 
                          </div>
                        </center>
                      </div>
                    </div>
                    <?php
                  }
                  ?>
                  
                </div>
                <div class="card-footer border-purple-bottom video-gallery"> 
                  <center><a title="<?php echo $displayInfo['post_name'];?>" alt='<?php echo $displayInfo['post_name'];?>' href="<?php echo $displayInfo['video_gallery_link'];?>" target="_blank" class="btn btn-outline-secondary btn-block stretched-link" style="font-size: 14px!important;"><i class="fa fa-play-circle-o"></i>  Watch on YouTube <i class="fas fa-angle-double-right"></i></a></center>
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
      ?>
      <div class="alert alert-warning">
        <center> <strong>Sorry </strong> No related post found. Please refine your search . </center>
      </div>
      
      <?php
    } 
    ?> 
    <?php
  }
  else
  { 
    ?>
    <div class="alert alert-warning">
      <center><strong>Sorry </strong> No Such Category Found. Please refine your search .</center>
    </div>
    <?php   
  }
  ?>  
</div>

</div>

</div>
</div>
<!-- ======= video gallery Section end ======= -->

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
  $('.video-container').lightGallery({
    loadYoutubeThumbnail: true,
    youtubeThumbSize: 'default',
    loadVimeoThumbnail: true,
    vimeoThumbSize: 'thumbnail_medium',
  });
</script>
</body>
</html>