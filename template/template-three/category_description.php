<?php
$category_info = $managePost->getCategoryInfoBySlug($slug);
// var_dump($category_info);exit;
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
  <!-- <link rel="icon" type="image/png" href="https://www.tzisolutions.com/assets/images/favicon-32x32.png" sizes="32x32" />
  <link rel="icon" type="image/png" href="https://www.tzisolutions.com/assets/images/favicon-16x16.png" sizes="16x16" /> -->
   <link rel="icon" href="https://www.bpni.org/wp-content/uploads/2017/07/2017-07-09.png" sizes="32x32" />
<link rel="icon" href="https://www.bpni.org/wp-content/uploads/2017/07/2017-07-09.png" sizes="192x192" />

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


.accordion a {
  position: relative;
  display: -webkit-box;
  display: -webkit-flex;
  display: flex;
  -webkit-box-orient: vertical;
  -webkit-box-direction: normal;
  -webkit-flex-direction: column;
  flex-direction: column;
  width: 100%;
  padding: 1rem 3rem 1rem 1rem;
  color: #0068a7 !important;
  font-size: 1.15rem;
  font-weight: 400;
  border-bottom: 1px solid #e5e5e5;
}

.accordion a:hover,
.accordion a:hover::after {
  cursor: pointer;
  color: #1656bb;
}

.accordion a:hover::after {
  border: 1px solid #1656bb;
}

.accordion a.active {
  color: #1656bb;
  border-bottom: 1px solid #1656bb;
}

.accordion a::after {
  font-family: 'Ionicons';
  content: '\f218';
  position: absolute;
  float: right;
  right: 1rem;
  font-size: 1rem;
  color: #7288a2;
  padding: 5px;
  width: 30px;
  height: 30px;
  -webkit-border-radius: 50%;
  -moz-border-radius: 50%;
  border-radius: 50%;
  border: 1px solid #7288a2;
  text-align: center;
  line-height: 20px;
}

.accordion a.active::after {
  font-family: 'Ionicons';
  content: '\f209';
  color: #1656bb;
  border: 1px solid #1656bb;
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

div#postDescription.card-text > div.row > div.col-md-6 > h3{
  color: #0068a7!important;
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
    <!----<a title="Contact Us Now <?php #echo $commonSeoString;?>" alt='Contact us Now' class="cta-btn contactone" href="#">Contact us Now</a>---->
  </div>
  <div class="transbox_footer d-none">  
      <button class="pulse-bg cta-btn position-relative contactone" href="#"> 
        <svg width="250px" height="60px" viewBox="0 0 250 60" class="  btn-svg">
          <polyline points="249,1 249,59 1,59 1,1 249,1" class="bg-line" />
          <polyline points="249,1 249,59 1,59 1,1 249,1" class="hl-line" />
        </svg>
        <span><i class="fa fa-calendar-alt"></i>Contact Us</span>
      </button>
    </div>
</div>
<main id="main-page">

  <!-- ======= Breadcrumbs Section ======= -->
  <section class="breadcrumbs">
    <div class="container">

      <div class="d-flex justify-content-between align-items-center">
        <h2 title="<?php echo $title; ?> <?php echo $commonSeoString;?>"><?php #echo $title;?></h2>
        <ol>
          <li><a title="Home <?php echo $commonSeoString;?>" alt='Home' href="<?php echo $url; ?>">Home</a></li>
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
          if($slug == 'faq'){ 
            $lettersCount = 'a';
            $category_id = $managePost->getCategoryId($slug);
            if ($category_id) {
              ?>
              <div class="bg-white shadow p-4  ">
                <h2 title="Frequently Asked Questions <?php echo $commonSeoString;?>"><center>Frequently Asked Questions</center></h2><br>
                <?php
                $displayContent = $managePost->getAllPostByCategoryId($category_id);
                if ($displayContent) {
                  ?>
                  <div class="p-2">
                    <div class="accordion">
                      <?php
                      foreach ($displayContent as $key => $displayInfo) {
                        ?>
                        <div class="accordion-item">
                          <a title="<?php echo $displayInfo['post_name'];?> <?php echo $commonSeoString;?>" alt='<?php echo $displayInfo['post_name'];?>'><?php echo $lettersCount;?>) <?php echo $displayInfo['post_name'];?></a>
                          <div class="content">
                            <p><?php echo $helperClass->displayContent($displayInfo['post_content']);?></p>
                          </div>
                        </div>
                        <?php
                        $lettersCount++;
                      }
                      ?>
                    </div>
                  </div>
                  <?php
                }
                ?>
              </div> 
              <?php
            } 
          }else{
            ?>
            <div  class="card border-0 text-justify px-4 mb-4">
              <?php
              $category_id = $managePost->getCategoryId($slug);
//vapost_contentr_dump($category_id);
              if ($category_id) {
                $displayContent = $managePost->getAllPageByCategoryId($category_id);
    //var_dump($displayContent);exit;

                if ($displayContent) {
                  foreach ($displayContent as $key => $displayInfo) {
                    $postImageUrl = $uploadsImageUrl . $displayInfo['post_type'] . "/" . $displayInfo['content_type'] . "/" . $displayInfo['post_image'];
                    if (!empty($displayInfo['featured_image'])) {
                      ?>
                      <div class="row">
                        <div class="col-md-4 mb-3" id="fetaured-image">
                          <div class="d-flex align-items-top h-100">
                            <div >
                              <?php
                              $imageFeatured = explode(",", $displayInfo['featured_image']);

                              $percentDiv = ceil(100 / sizeof($imageFeatured));
                              foreach ($imageFeatured as $featuredImage) {
                                $featuredImage = updateUrl($featuredImage);
                                ?>
                                <img title=" <?php echo $commonSeoString;?>" alt="" src="<?php echo $featuredImage; ?>" class="h-<?php echo $percentDiv; ?> mb-3" style="width: 100%;">
                                <?php
                              }
                              ?>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-8">
                          <div  id="postDescription" class="card-text text-justify">
                            <?php
                            if (!empty($displayInfo['post_content'])) {?>
                              <?php 
                              echo $helperClass->displayContent(($displayInfo['post_content']), "", 0)
                              ?>
                              <?php
                            }
                            ?>
                          </div>
                        </div>
                      </div>
                      <?php
                    } else {
                      ?>
                      <div class="row">
                        <div class="col-md-12">
                          <div  id="postDescription" class="card-text">
                            <?php
                            if (!empty($displayInfo['post_content'])) {
                           // var_dump($displayInfo);?>
                           <?php
                           echo $helperClass->displayContent(( ($displayInfo['post_content'])), "", 0);
                           ?>
                           <?php
                         }
                         ?>
                       </div>
                     </div>
                     <?php
                     $displayContent = $managePost->getAllPostByCategoryId($category_id);
                     if($displayContent)
                     {   
                      foreach($displayContent as $key => $displayInfo)
                      { 
                        $postImageUrl = $uploadsImageUrl.$displayInfo['post_type']."/".$displayInfo['content_type']."/".$displayInfo['post_image'];

                        ?>
                        <div class="col-md-4 mb-5 wow animate__animated animate__slideInUp">
                          <div class="card h-100 shadow">
                            <?php
                            if(!empty($displayInfo['post_image'])){
                              ?>
                              <img title="<?php echo $displayInfo['post_name'];?>" alt="<?php echo $displayInfo['post_name'];?>" src="<?php echo $postImageUrl;?>" class="card-img-top itenerary-card-image">
                              <?php
                            }
                            ?>
                            <div class="card-body">
                              <h5 title="<?php echo $displayInfo['post_name'];?>" class="card-title"><?php echo $displayInfo['post_name'];?></h5> 
                              <div class="content">
                                <p><?php echo $helperClass->trunc($displayInfo['post_content'], 30);?></p>
                                <div class="d-none" id="<?php echo $displayInfo['post_id']; ?>" ><?php echo $helperClass->displayContent($displayInfo['post_content']);?>
                                  <center><?php
                            if(!empty($displayInfo['post_image'])){
                              ?>
                              <img title="<?php echo $displayInfo['post_name'];?>" alt="<?php echo $displayInfo['post_name'];?>" src="<?php echo $postImageUrl;?>" class="card-img-top itenerary-card-image" style="max-height: 200px;width: 50%;">
                              <?php
                            }
                            ?></center>
                                </div>
                              </div>

                            </div>
                            <div class="card-footer">
                              <div class="d-grid gap-2">
                                <button  data-bs-toggle="modal" href="#about-knowmore-modal"  data-title="<?php echo $displayInfo['post_name']; ?>" data-content-id="<?php echo $displayInfo['post_id']; ?>" class="stretched-link btn btn-md btn-warning itenerary-card-knowmore"> Know More</button>
                              </div>
                            </div>

                          </div> 
                        </div> 
                        <?php
                      }
                    }
                    ?>
                    <?php 
                    $assocAlbumId = $managePost->getAllAssocAlbumPostId($displayInfo['associated_gallery']);
                     // var_dump($assocAlbumId);exit;
                    if ($assocAlbumId) {
                      foreach ($assocAlbumId as $key => $displayAssocAlbumId) {
                       $displayAssocGalleryPost = $managePost->getAllAssocGalleryPostId($displayAssocAlbumId['post_id']);
                      // var_dump($displayAssocGalleryPost);exit;
                       if($displayAssocGalleryPost){
                        ?>
                        <div class="col-md-12">
                          <div class="row no-gutters">
                            <?php
                            foreach ($displayAssocGalleryPost as $key => $displayAssocGalleryInfo) {
                              $postImageUrl = $uploadsImageUrl . $displayAssocGalleryInfo['post_type'] . "/" . $displayAssocGalleryInfo['content_type'] . "/" . $displayAssocGalleryInfo['content_link'];
                              ?>
                              <div class="col-md-2 col-lg-2 col-4 p-1  pt-0 text-center">
                                <a  alt='<?php echo $displayAssocGalleryInfo['post_title']; ?>' href="<?php echo $postImageUrl; ?>" data-gallery="gallery-home" class="portfolio-lightbox" >
                                  <img title=" <?php echo $commonSeoString;?>" alt="" src="<?php echo $postImageUrl; ?>" class="w-100 h-100 img-fluid" style="max-width: 250px;max-height:166px;">
                                </a>
                              </div>
                              <?php
                            }
                            ?>
                          </div>
                        </div>
                        <?php
                      }
                    }
                  }
                  ?>

                </div>
                <?php
              }
             }////foreach end////
           } else if (!empty(trim($catDescription))) {
            echo $helperClass->displayContent($catDescription, "", 0);
          } else {?>
            <div class="col-md-12">
              <center>
                <img title=" <?php echo $commonSeoString;?>" alt="" src="https://i.giphy.com/media/EIiJp9cQ3GeEU/giphy.webp" style="height:100px;width:100px;"/><br>
                <strong><h3 title="Content is being developed. It will be updated soon. Kindly re-visit this section later. <?php echo $commonSeoString;?>">Content is being developed. It will be updated soon. Kindly re-visit this section later.</h3></strong>
              </center>
            </div>

            <?php
          }?>
          <?php
        } else {?>
          <div class="col-md-12">
            <center>
              <img title=" <?php echo $commonSeoString;?>" alt="" src="https://i.giphy.com/media/EIiJp9cQ3GeEU/giphy.webp" style="height:100px;width:100px;"/><br>
              <strong><h3 title="Content is being developed. It will be updated soon. Kindly re-visit this section later. <?php echo $commonSeoString;?>">Content is being developed. It will be updated soon. Kindly re-visit this section later.</h3></strong>
            </center>
          </div>
          <?php
        }
        ?>
      </div>
      <?php
    }
    ?>


  </div>
</div>
</div>
</section>
<!--About Know More Modal -->
<div class="modal fade" id="about-knowmore-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="about-knowmore-modal" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 title="<?php echo $commonSeoString;?>" class="modal-title" id="about-knowmore-modal-title">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="about-knowmore-modal-content"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

      </div>
    </div>
  </div>
</div>
</main><!-- End #main -->
<?php
if($slug != 'about-us'){ 
  ?>
  <!-- ======= Content Filler Start======= -->
  <?php require_once ABS_TEMPLATE_PATH . "/content_filler.php";?>
  <!-- ======= Content Filler End======= -->
  <?php
}
?>
<!-- ======= Footer ======= -->
<?php require_once ABS_TEMPLATE_PATH . "/include/footer.php";?>
<!-- End Footer -->

<a title="<?php echo $commonSeoString;?>" alt='' href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<!-- Vendor JS Files -->
<?php require_once ABS_TEMPLATE_PATH . "/include/common_js.php";?>
<script> 
  var modalTitle="";
  var modalContent="";
  var modalContentId="";
  var itenerary_knowmore_modal = new bootstrap.Modal(document.getElementById('about-knowmore-modal'), {
    keyboard: false
  })
  $(document).ready(function() {
    new WOW().init(); 

    $('.itenerary-card-knowmore').click(function(){
          //alert($(this).data("title"));
          modalContentId = $(this).data("content-id");
          $("#about-knowmore-modal-title").html($(this).data("title"));
          $("#about-knowmore-modal-content").html($("#"+modalContentId).html());
          //itenerary_knowmore_modal.modal("show");
        });
  });
  $(document).ready(function() {
    $('.accordion a').click(function(){
      $(this).toggleClass('active');
      $(this).next('.content').slideToggle(400);
    });
  });
</script>
</body>

</html>
