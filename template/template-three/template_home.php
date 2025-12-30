
<?php $term_key = "page_title";
$settings = $managePost->getOptionsByKey($term_key);
$title = htmlspecialchars_decode($settings['term_value']);

$term_key = "description";
$settings = $managePost->getOptionsByKey($term_key);
$description = htmlspecialchars_decode($settings['term_value']);
?>
<!DOCTYPE html>
<html lang="en">

<head> 
    <?php require_once(ABS_TEMPLATE_PATH."/include/common_meta.php");?>

    <!-- Favicons -->
   <!--  <link rel="icon" type="image/png" href="https://www.tzisolutions.com/assets/images/favicon-32x32.png" sizes="32x32" />
    <link rel="icon" type="image/png" href="https://www.tzisolutions.com/assets/images/favicon-16x16.png" sizes="16x16" /> -->
        <!---<link href="<?php #echo $imageUrl2;?>favicon.png" rel="icon">
            <link href="<?php #echo $imageUrl2;?>apple-touch-icon.png" rel="apple-touch-icon">--->
            <link rel="icon" href="https://www.bpni.org/wp-content/uploads/2017/07/2017-07-09.png" sizes="32x32" />
<link rel="icon" href="https://www.bpni.org/wp-content/uploads/2017/07/2017-07-09.png" sizes="192x192" />

            <!-- Vendor CSS Files -->
            <?php require_once(ABS_TEMPLATE_PATH."/include/common_css.php");?>
            <style type="text/css">
                .justifyText {
                    text-align: justify;
                }
                .content-ytbg {
                    display: table;
                    width: 100%;
                    min-height: 100vh;
                    z-index: 1;
                    position: relative;
                }
                
                .content-ytbg .inner-ytbg {
                    display: table-cell;
                    vertical-align: middle;
                    text-align: center;
                    padding-left: 16px;
                    padding-right: 16px;
                }
                
                .content-ytbg .inner-ytbg h1 {
                    font-size: 62px;
                    color: white;
                    text-shadow: 0px 1px 3px rgba(0,0,0,0.5);
                }
                
                .slick-vertical .slick-slide {
                    display: block;
                    height: auto;
                    border: 1px solid transparent;
                }
                .slick-arrow.slick-hidden {
                    display: none;
                }
                .slick-arrow {
                    background: transparent;
                    padding: 0;
                    border: none;
                }
                .slick-arrow img {
                    opacity: 0.4;
                }
                slick-arrow img:hover {
                    opacity: 1.0;
                }
                
                .slick-next:focus::before, .showcaseSlider > .slick-next:hover::before, .showcaseSlider > .slick-prev:focus::before, .showcaseSlider > .slick-prev:hover::before, .showcaseSlider >  .slick-arrow:hover{
                    background-color:transparent;
                    color:#fff;
                }
                .slick-next:focus::before, .slick-next:hover::before, .slick-prev:focus::before, .slick-prev:hover::before, .slick-arrow:hover{
                    background:transparent;
                }
                .slick-next, .slick-prev {
                    font-size: 0;
                    line-height: 0;
                    position: absolute;
                    top: 50%;
                    display: block;
                    width: 55px;
                    height: 20px;
                    padding: 0;
                    -webkit-transform: translate(0,-50%);
                    -ms-transform: translate(0,-50%);
                    transform: translate(0,-50%);
                    cursor: pointer;
                    color: transparent;
                    border: none;
                    outline: 0;
                    background: 0 0;
                    z-index: 1;
                }
                .slick-dots {
                    margin-top:10px;
                }
                .slick-dots li button {
                    background-color: #32325C;
                    text-indent: -9999px;
                    border-radius:50%;
                    overflow:hidden;
                    /* more CSS */

                }
                .slick-dots li.slick-active button {
                    background-color: #5457FF;
                    text-indent: -9999px;
                    border-radius:50%;
                    overflow:hidden;
                    /* more CSS */
                }
                
                
                .slick-next::before, .slick-prev::before {
                    color: #0068a7!important;
                    background: transparent!important;
                    font-size: 30px!important;
                }
                
                #trip-category .container .trip-cat-btn {
                    display: inline-block;
                    background: #3eabdd;
                    padding: 8px 25px 8px 25px;
                    color: #fff;
                    border-radius: 50px;
                    transition: .3s;
                    position: relative;
                }
                
                .carousel-indicators {
                    top: auto;
                }
                .sliderImage{
                    height:100vh !important;
                }
                
                @media only screen and (max-width: 768px) {
                    .sliderImage{
                        height:70vh !important;
                    }

                }
                div.transbox-footer {
                    position: absolute;
                    bottom: 0%;
                    left: 50%;
                    opacity: 1;
                    font-size: 14px;
                    width: auto;
                    color: #32325c;
                    transform: translate(-50%,-75%);
                    text-align: center !important;
                    z-index:3;
                }

                .about-btn-two{
                    display: inline-block;
                    background: #0068a7;
                    padding: 6px 25px 8px 23px;
                    color: #fff;
                    border-radius: 50px;
                    transition: 0.3s;
                    position: relative;
                }
            </style>
        </head>

        <body>

            <!-- ======= Header ======= -->
            <?php   require_once(ABS_TEMPLATE_PATH."/include/header.php");?>
            <!-- End Header -->        
            <section id="ytbg" class="p-0">
                <div class="layer-header"></div>
                <?php
                $homepageWelcomeMsgString = "";
                $term_key = "welcome_msg"; 
                $settings = $managePost->getOptionsByKey($term_key);
                $welcomeMainMsg = $settings['term_value'];

                $term_key = "welcome_sub_msg"; 
                $settings = $managePost->getOptionsByKey($term_key);
                $welcomeSubMsg = $settings['term_value'];

                $homepageWelcomeMsgString .=  '<h1 title=";'.$commonSeoString.'" class="fs-1 fst-italic">'.$welcomeMainMsg.'';
                $homepageWelcomeMsgString .=  '<br><small title=";'.$commonSeoString.'" class="fw-lighter fst-normal fs-4 m-0">'.$welcomeSubMsg.'</small></h1>';
                //$homepageWelcomeMsgString .=  '';

                $term_key = "main_video_link"; 
                $settings = $managePost->getOptionsByKey($term_key); 
                if($settings['term_value'] != ''){
                    ?>
                    <div class="ytbg-container" data-ytbg-fade-in="true" data-youtube="<?php echo $settings['term_value'];?>">
                    </div>    
                    <div class="content-ytbg">
                        <div class="inner-ytbg" data-aos="fade-up">
                            <?php 
                            echo $homepageWelcomeMsgString;
                            ?>
                        </div>
                    </div>
                    <?php
                }else{
                    $displaySubPost = $managePost->getAllAsssocPostByPostId(1);
                    if($displaySubPost){
                        ?>
                        <div class="transbox">
                            <?php 
                            echo $homepageWelcomeMsgString;
                            ?>
                        </div>
                        <div class="transbox-footer "><a title="'.$welcomeMainMsg.'" alt="'.$welcomeMainMsg.'" href="#trip-category" class="btn-get-started scrollto"><i class="bx bx-chevrons-down animate__animated  animate__fadeInDown animate__infinite"></i></a></div>
                        <div id="changpaSliders" class="carousel slide carousel-fade" data-bs-interval="2500" data-bs-ride="carousel">            
                            <div class="carousel-inner">
                                <?php
                                $count = 0;
                                foreach ($displaySubPost as $key => $displayAttachment) {
                                    $attachImageUrl = $uploadsImageUrl . $displayAttachment['post_type'] . "/" . $displayAttachment['content_type'] . "/" . $displayAttachment['content_link'] . "";
                                    if($count == 0){
                                        $active= 'active';
                                    }
                                    else{
                                        $active = '';
                                    }
                                    $count++;
                                    ?> 
                                    <div class="carousel-item <?php echo $active;?>">
                                        <img src="<?php echo $attachImageUrl;?>" title="<?php echo $displayInfo['post_content']; ?>" class="d-block w-100 sliderImage img-fluid" alt="slider image">
                                    </div>
                                    <?php
                                } 
                                ?>

                            </div>
                            <?php
                            if(isset($count) && $count > 0){
                                ?>
                                <div class="carousel-indicators">
                                    <?php 
                                    $temp = 0;
                                    while($temp < $count){
                                        if($temp == 0){
                                            $active= 'active';
                                        }
                                        else{
                                            $active = '';
                                        }
                                        ?> 
                                        <button type="button" data-bs-target="#changpaSliders" data-bs-slide-to="<?php echo   $temp;?>" class="<?php echo $active ?>" aria-current="true" aria-label="Slide <?php echo   $temp;?>"></button>
                                        <?php
                                        $temp++;
                                    } 
                                    ?> 
                                </div>
                            <?php } ?> 
                            <button class="carousel-control-prev carousel-controls" type="button" data-bs-target="#changpaSliders" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next carousel-controls" type="button" data-bs-target="#changpaSliders" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                        <?php
                    }
                }
                ?>  
            </section>


            <main id="main">
                <!-- ======= Category Section ======= -->
                <section id="trip-category" class="testimonials section-bg">
                    <div class="container">
                        <div class="row">
                            <?php
                            $subCatAdvantureAndToureId = array();
                            $catSlug = $managePost->getCategoryInfoById(12);
                            $categoryInfo = $managePost->getCategoryInfoBySlug($catSlug['category_slug']); 
                            if($categoryInfo)
                            {        
                                ?>
                                <div class="section-title" data-aos="fade-in" data-aos-delay="100">
                                    <h2 title="<?php echo $categoryInfo['category_name'];?> <?php echo $commonSeoString;?>"><?php echo $categoryInfo['category_name'];?></h2>
                                    <p><?php echo htmlspecialchars_decode($categoryInfo['category_description']);?></p>
                                </div>
                                <?php
                                $displayContent = $managePost->getSubCategoryInfoBycCatId($categoryInfo['category_id']);
                           // var_dump($displayContent);
                                if($displayContent)
                                {   
                                    ?>
                                    <!---<div class="autoplay">---->
                                        <?php
                                        foreach($displayContent as $key => $displayInfo)
                                        { 
                                        //var_dump($displayInfo);
                                            array_push($subCatAdvantureAndToureId,$displayInfo['category_id']);
                                            $subCatAdvantureAndToureDetails[] = array(
                                                "category_name" => $displayInfo['category_name'],
                                                "category_slug" => $displayInfo['category_slug']
                                            );
                                            $catImageUrl = $uploadsImageUrl."cat_img/".$displayInfo['cat_img'];
                                            ?> 
                                    <!-----<div class="p-2  mb-3 mt-md-3 h-100"> 
                                        <div class="card ">
                                        <center>
                                        <a title="<?php #echo $displayInfo['category_name']; ?> <?php echo $commonSeoString;?>" alt='<?php #echo $displayInfo['category_name']; ?>' href="<?php #echo $url.$displayInfo['category_slug'];?>"><img class="card-img-top" style="height:150px;max-width:250px" src="<?php #echo $catImageUrl; ?>"> 
                                        <div class="h4 p-2 card-title card-heading text-center" style="font-weight: bold;color: #2f4d5a;"><?php #echo $displayInfo['category_name']; ?></div>
                                        </a>
                                        </center>
                                        </div> 
                                    </div>------>
                                    
                                    <div class="col-md-4 mx-auto p-2"> <div class="card shadow"><a title="<?php echo $displayInfo['category_name']; ?> <?php echo $commonSeoString;?>" alt='<?php echo $displayInfo['category_name']; ?>' href="<?php echo $url.$displayInfo['category_slug'];?>" class="stretched-link"><img title="<?php echo $displayInfo['category_name'];?> <?php echo $commonSeoString;?>" alt="<?php echo $displayInfo['category_name'];?>" src="<?php echo $catImageUrl; ?>" style="height:250px;width:100%"></a> <div class="card-body tamplate-orange-color h3 text-center">
                                        <?php echo $displayInfo['category_name']; ?>
                                    </div></div></div>
                                    
                                    <?php
                                }
                                ?>
                                <!-------</div>-------->
                                <?php
                            }
                        }
                        ?>
                    </div><br>
                    <div class="row d-none">
                        <div class="col-md-12 text-center">
                            <a title="trip-category <?php echo $commonSeoString;?>" alt='trip-category' href="<?php echo $url; ?>trip-category" class="trip-cat-btn text-center">Know more <i class="bx bx-chevron-right"></i></a>
                        </div>
                    </div>
                    
                </div>
            </section><!-- End Category Section -->
            <!-- ======= Album One Section ======= -->
            <section id="albun_one" class="albun_one">
                <div class="container-fluid">

                    <div class="row no-gutters">
                        <div class="col-xl-1"></div>
                        <div class="col-xl-5 d-flex align-items-stretch">
                            <div class="icon-boxes d-flex flex-column justify-content-center">
                                <div class="row">
                                    <div class="col-md-12 icon-box" style="text-align: justify;" data-aos="fade-up" data-aos-delay="100">
                                        <?php
                                        $term_key = "display_content_one";
                                        $settings = $managePost->getOptionsByKey($term_key);
                                        echo htmlspecialchars_decode($settings['term_value']);
                                        ?>  
                                        <a title="<?php echo $commonSeoString;?>" alt='about us' href="<?php echo $url; ?>about-us" class="about-btn-two">About Us <i class="fas fa-chevron-circle-right"></i></a>
                                    </div>
                                </div>
                            </div><!-- End .content-->
                        </div>
                        <div class="col-xl-1"></div>
                        <div class="col-xl-5" data-aos="fade-up">

                            <div class="row no-gutters">
                                <?php   
                                /*$displayAssocGalleryPost = $managePost->getAllAssocGalleryPostId('156');
                                    // var_dump($displayAssocGalleryPost);exit;
                                if($displayAssocGalleryPost){ 
                                    foreach ($displayAssocGalleryPost as $key => $displayAssocGalleryInfo) {
                                        $postImageUrl = $uploadsImageUrl . $displayAssocGalleryInfo['post_type'] . "/" . $displayAssocGalleryInfo['content_type'] . "/" . $displayAssocGalleryInfo['content_link'];*/
                                        ?>
                                        <!-------<div class="col-6 p-3  text-center">
                                            <a title=" <?php #echo $commonSeoString;?>" alt='' href="<?php #echo $postImageUrl; ?>" data-gallery="gallery-home" class="portfolio-lightbox">
                                                <img title="<?php #echo $commonSeoString;?>" alt="" src="<?php #echo $postImageUrl; ?>" class="w-100 img-fluid" style="height:166px;">
                                            </a>
                                        </div>
                                        -------------------->
                                        <?php
                                    /*} 
                                } */
                                ?>

                                <?php
                                //var_dump($subCatAdvantureAndToureDetails);
                                foreach ($subCatAdvantureAndToureId as $key => $idSubCat) {
                                    //var_dump($idSubCat);
                                    $displayContent = $managePost->getSubCategoryInfoBycCatId($idSubCat);
                                    if($displayContent)
                                    {   
                                        foreach($displayContent as $key => $displayInfo)
                                        { 
                                         $catImageUrl = $uploadsImageUrl."cat_img/".$displayInfo['cat_img'];
                                         ?>
                                         <div class="col-6 p-2 text-center">

                                             <div class="card card-border p-0 shadow-lg h-100"> 
                                                <div class="position-relative img-card-top"> 
                                                  
                                                    <img title="<?php echo $commonSeoString;?>" alt="" src="<?php echo $catImageUrl; ?>" class="w-100 img-fluid" style="height:166px;">
                                                    
                                                </div>
                                                <div class="card-body p-0 mt-1 border-blue-bottom">
                                                  <div class="d-flex align-items-center h-100 "> 
                                                    <div class="p-2 w-100"> 
                                                        <a alt='<?php echo $displayInfo['category_name'];?>' href="<?php echo $url.$displayInfo['category_slug']; ?>" class="stretched-link" title="<?php echo $displayInfo['category_name']; ?>" ></a>
                                                        <h3 style="font-size: 15px !important;color:#0068a7;" class="card-heading text-center"><?php echo $displayInfo['category_name'];?> 
                                                        
                                                    </h3>  
                                                </div>
                                            </div>
                                        </div>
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
</section><!-- End Album One Section -->


<!-- ======= About Section ======= -->
<section id="about" class="about d-none">
    <div class="container">

        <div class="row no-gutters">
            <div class="content col-xl-5 d-flex align-items-stretch" data-aos="fade-up">
                <div class="content">
                    <?php
                    $term_key = "about_section";
                    $settings = $managePost->getOptionsByKey($term_key);
                    $mainCounts = json_decode($settings['term_value'], true); 
                    for ($x = 0; $x < 1; $x++) { 
                        ?>
                        <p><?php echo urldecode($mainCounts[$x]['title']);?></p>
                        <!-----<a title="<?php #echo $mainCounts[$x]['text']?> <?php echo $commonSeoString;?>" alt='<?php #echo $mainCounts[$x]['text']?>' href="<?php #echo $url; ?>about-us" class="about-btn"><?php #echo $mainCounts[$x]['text']?> <i class="<?php #echo $mainCounts[$x]['icon'];?>"></i></a>---->
                        <?php
                    }
                    foreach ($subCatAdvantureAndToureDetails as $key => $valueAdvantureAndToureDetails) {
                     ?>
                     <a title="<?php echo $valueAdvantureAndToureDetails['category_name']?>" alt='<?php echo $valueAdvantureAndToureDetails['category_name']?>' href="<?php echo $url; ?><?php echo $valueAdvantureAndToureDetails['category_slug']?>" class="about-btn"><?php echo $valueAdvantureAndToureDetails['category_name']?> <i class="fas fa-chevron-circle-right"></i></a>
                     <?php
                 }
                 ?>    
             </div>
         </div>
         <div class="col-xl-7 d-flex align-items-stretch">
            <div class="icon-boxes d-flex flex-column justify-content-center">
                <div class="row">
                    <?php
                    for ($x = 1; $x < sizeof($mainCounts); $x++) { 
                        ?>
                        <div class="col-md-6 icon-box" data-aos="fade-up" data-aos-delay="100">
                            <i class="<?php echo $mainCounts[$x]['icon'];?>"></i>
                            <h4 title="<?php echo $mainCounts[$x]['text'];?> <?php echo $commonSeoString;?>"><?php echo $mainCounts[$x]['text']?></h4>
                            <p><?php echo urldecode($mainCounts[$x]['title']);?></p>
                        </div> 
                        <?php
                    }
                    ?>    
                </div>
            </div><!-- End .content-->
        </div>
    </div>

</div>
</section><!-- End About Section -->

<!-- ======= Album Two Section ======= -->
<section id="albun_two" class="albun_two">
    <div class="container-fluid">

       <!----- <div class="row no-gutters">
            <div class="col-xl-1"></div>
            <div class="col-xl-5 d-flex align-items-stretch">
                <div class="icon-boxes d-flex flex-column justify-content-center">
                    <div class="row">
                        <div class="col-md-12 icon-box" style="text-align:justify;" data-aos="fade-up" data-aos-delay="100">
                            <?php
                           /* $term_key = "display_content_two";
                            $settings = $managePost->getOptionsByKey($term_key);
                            echo htmlspecialchars_decode($settings['term_value']);*/
                            ?>  
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-1"></div>
            <div class="col-xl-5" data-aos="fade-up">

                <div class="row no-gutters">
                    <?php   
                   /* $displayAssocGalleryPost = $managePost->getAllAssocGalleryPostId('163');
                                    // var_dump($displayAssocGalleryPost);exit;
                    if($displayAssocGalleryPost){ 
                        foreach ($displayAssocGalleryPost as $key => $displayAssocGalleryInfo) {
                            $postImageUrl = $uploadsImageUrl . $displayAssocGalleryInfo['post_type'] . "/" . $displayAssocGalleryInfo['content_type'] . "/" . $displayAssocGalleryInfo['content_link'];*/
                            ?>

                            <div class="col-6 p-3  text-center">
                                <a title="<?php #echo $commonSeoString;?>" alt="" href="<?php #echo $postImageUrl; ?>" data-gallery="gallery-home" class="portfolio-lightbox">
                                    <img title=" <?php #echo $commonSeoString;?>" alt="" src="<?php #echo $postImageUrl; ?>" class="w-100 img-fluid" style="height:166px;">
                                </a>
                            </div>

                            <?php
                        /*} 
                    } */
                    ?>
                </div>

            </div>
        </div>--------->
        <?php
        $displayContent = $managePost->getAllPostByCategoryId(16);
        if($displayContent)
        {   
            ?>
            <div class="row p-4">
                <div class="section-title" data-aos="fade-in" data-aos-delay="100">
                    <h2 title="<?php echo $commonSeoString;?>">LATEST BLOG</h2>
                </div>
                <div class="blog-slider">
                    <?php
                    foreach($displayContent as $key => $displayInfo)
                    {
                        $postImageUrl = $uploadsImageUrl.$displayInfo['post_type']."/".$displayInfo['content_type']."/".$displayInfo['post_image'];
                        $postTitle =  $displayInfo['post_name'];
                        $category_slug =  $displayContent['category_slug'];
                        $postUrl = $url.'blog/'.$displayInfo['slug'];
                        ?> 
                        <div class="col-md-3 p-2"> 
                            <div class="card" style="min-height: 230px;"> 
                                <div class="img-card-top"> 
                                  <a alt='<?php echo $postTitle;?>' href="<?php echo $postUrl; ?>" class="stretched-link" title="<?php echo $postTitle; ?>" >
                                    <img title="<?php echo $commonSeoString;?>" alt="" src="<?php echo $postImageUrl; ?>" class="w-100 img-fluid" style="height:166px;"/>
                                </a>
                            </div>
                            <div class="card-body h-100 p-0 mt-1 border-blue-bottom">
                              <div class="d-flex align-items-center "> 
                                <div class="p-2 w-100"> 
                                  <h3 style="font-size: 15px !important;color:#f39d33;" class="card-heading text-center"><?php echo $postTitle;?> <i class="fa fa-angle-double-right"></i>
                                  </h3>  
                              </div>
                          </div> 
                      </div> 
                  </div>
              </div>
              <?php
          }
          ?> 
      </div>
      <div class="col-md-12 text-center mt-3">
        <a title="<?php echo $commonSeoString;?>" alt='blog' href="<?php echo $url; ?>blog" class="about-btn-two">View All Blogs <i class="fas fa-chevron-circle-right"></i></a>
    </div>
</div>
<?php
}
?>
</div>
</section>
<!-- End Album Two Section -->


<!-- ======= Services Section ======= -->
            <!----<section id="services" class="services d-none">
                <div class="container">
                
                <div class="section-title" data-aos="fade-in" data-aos-delay="100">
                <h2>Services</h2>
                <p>We are committed to putting people and their wellbeing first. Travellers should familiarize themselves with the basic prevention practices that apply.</p>
                </div>
                
                <div class="row">
                <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0">
                <div class="icon-box" data-aos="fade-up">
                <div class="icon"><i class="bx bxl-dribbble"></i></div>
                <h4 class="title"><a href="">Treks</a></h4>
                <p class="description">More than a third of the Himalayas lie in India, spanning the entire north</p>
                </div>
                </div>
                
                <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0">
                <div class="icon-box" data-aos="fade-up" data-aos-delay="100">
                <div class="icon"><i class="bx bx-file"></i></div>
                <h4 class="title"><a href="">River Rafting</a></h4>
                <p class="description">Our “special” feature drives through most of western Ladakh, monasteries.</p>
                </div>
                </div>
                
                <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0">
                <div class="icon-box" data-aos="fade-up" data-aos-delay="200">
                <div class="icon"><i class="bx bx-tachometer"></i></div>
                <h4 class="title"><a href="">Experienced Team</a></h4>
                <p class="description">Our team of guides has years of experience of travel throughout the Indian Himalaya.</p>
                </div>
                </div>
                
                <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0">
                <div class="icon-box" data-aos="fade-up" data-aos-delay="300">
                <div class="icon"><i class="bx bx-world"></i></div>
                <h4 class="title"><a href="">Safety Conscious</a></h4>
                <p class="description">Equipment on all our adventure travel trips matches worldwide standards.</p>
                </div>
                </div>
                
                </div>
                
                </div>
            </section>----><!-- End Services Section -->
            
            
            <!-- ======= Counts Section ======= -->
            <section id="counts" class="counts  section-bg d-none">
                <div class="container">

                    <div class="row no-gutters">
                        <?php
                        $term_key = "counter";
                        $settings = $managePost->getOptionsByKey($term_key);
                        $mainCounts = json_decode($settings['term_value'], true); 
                        for ($x = 0; $x < sizeof($mainCounts); $x++) { 
                            ?>
                            <div class="col-lg-3 col-md-6 d-md-flex align-items-md-stretch">
                                <div class="count-box">
                                    <i class="<?php echo $mainCounts[$x]['icon'];?>"></i><span data-purecounter-start="0" data-purecounter-end="<?php echo $mainCounts[$x]['text']?>" data-purecounter-duration="1" class="purecounter"></span><?php echo urldecode($mainCounts[$x]['title']);?>
                                </div>
                            </div> 
                            <?php
                        }
                        ?>    
                    </div>
                    
                </div>
            </section><!-- End Counts Section -->
            
            <!-- ======= Cta Section ======= -->
            <section id="cta" class="cta">
                <div class="container" data-aos="zoom-in">

                    <div class="text-center text-white">
                        <?php
                        $term_key = "display_content_three";
                        $settings = $managePost->getOptionsByKey($term_key);
                        echo htmlspecialchars_decode($settings['term_value']);
                        ?>  
                        <a title="Contact us Now <?php echo $commonSeoString;?>" alt="Contact us Now" class="cta-btn contactone" href="javascript:;" id="contactone">Contact us Now</a>
                    </div>
                    
                </div>
            </section><!-- End Cta Section -->
            
            
            <!-- ======= Testimonials Section ======= -->
            <section id="testimonials" class="testimonials section-bg d-none">
                <div class="container">
                    <?php 
                    $testimonialSlug = $managePost->getCategoryInfoById(34);
                    $category_info = $managePost->getCategoryInfoBySlug($testimonialSlug['category_slug']);
                    if($category_info)
                    {
                        $cat_name = $category_info['category_name'];
                        $tempUrl = $url."uploads/cat_img/".$category_info['cat_img'];
                        $catDescription = htmlspecialchars_decode($category_info['category_description']);
                        ?>
                        <div class="section-title" data-aos="fade-in" data-aos-delay="100">
                            <h2 title="<?php echo $cat_name;?> <?php echo $commonSeoString;?>"><?php echo $cat_name;?></h2>
                            <?php echo $catDescription?>
                        </div>
                        <?php
                    }
                    ?>
                    <div class="testimonials-slider swiper-container" data-aos="fade-up" data-aos-delay="100">
                        <div class="swiper-wrapper">
                            <?php
                            $displayContent = $managePost->getAllPostByCategoryId(34);
                            if($displayContent)
                            {   
                                foreach($displayContent as $key => $displayInfo)
                                { 
                                    $postImageUrl = $uploadsImageUrl.$displayInfo['post_type']."/".$displayInfo['content_type']."/".$displayInfo['post_image'];
                                    if($displayInfo['post_content'] != '' && $displayInfo['post_image'] !=''){
                                        ?>
                                        <div class="swiper-slide">
                                            <div class="testimonial-item">
                                                <a style="color: #000;" href="<?php echo $url.$testimonialSlug['category_slug']; ?>">
                                                    <p>
                                                        <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                                                        <?php echo $helperClass->trunc(strip_tags($helperClass->displayContent(($displayInfo['post_content']),'','')),20);?>
                                                        <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                                                    </p>
                                                </a>
                                                <img title="<?php echo $displayInfo['post_name'];?> <?php echo $commonSeoString;?>" alt="<?php echo $displayInfo['post_name'];?>" src="<?php echo $postImageUrl;?>" class="testimonial-img">
                                                <h3 title="<?php echo $displayInfo['post_name'];?> <?php echo $commonSeoString;?>"><?php echo $displayInfo['post_name'];?></h3>
                                                <h4 title="<?php echo $displayInfo['post_title'];?> <?php echo $commonSeoString;?>"><?php echo $displayInfo['post_title'];?></h4>
                                            </div>
                                        </div> 
                                        <?php
                                    }
                                }
                            }
                            ?>
                            
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                    <div class="col-md-12 text-center my-4">
                        <a title="<?php echo $commonSeoString;?>" alt='blog' href="<?php echo $url.$testimonialSlug['category_slug']; ?>" class="about-btn-two">View All Reviews <i class="fas fa-chevron-circle-right"></i></a>
                    </div>
                </div>
            </section><!-- End Testimonials Section -->
            
            <!-- ======= Team Section ======= -->
            <?php
            $teamSlug = $managePost->getCategoryInfoById(3);
            $category_info = $managePost->getCategoryInfoBySlug($teamSlug['category_slug']); 
            if ($category_info) {
                $cat_name = $category_info['category_name'];
                $catDescription = $category_info['category_description'];
                ?>
                <section id="team" class="team d-none">
                    <div class="container">

                        <div class="section-title" data-aos="fade-in" data-aos-delay="100">
                            <h2 title="<?php echo $cat_name;?> <?php echo $commonSeoString;?>"><?php echo $cat_name;?></h2>
                            <p><?php echo htmlspecialchars_decode($catDescription);?></p>
                        </div>
                        
                        <div class="row">
                            <?php
                            $category_id = $managePost->getCategoryId($teamSlug);
                            if ($category_id) {
                                $displayContentSubCat = $managePost->getSubCategoryInfoBycCatId($category_id);
                                    //var_dump($displayContentSubCat);exit;
                                if ($displayContentSubCat) {
                                    foreach ($displayContentSubCat as $key => $displaySubCatInfo) {
                                        if($displaySubCatInfo['category_priority'] == 1){
                                            ?>
                                            <div class="row">
                                                <?php
                                                $displayContent = $managePost->getAllPostByCategoryId($displaySubCatInfo['category_id']);
                                                if($displayContent)
                                                { 
                                                    foreach ($displayContent as $key => $displayInfo) {

                                                        $postImageUrl = $uploadsImageUrl . $displayInfo['post_type'] . "/" . $displayInfo['content_type'] . "/" . $displayInfo['post_image'];
                                                        $displayUrl = URL . $displayInfo['slug'];
                                                        ?>
                                                        <div class="mx-auto  col-lg-4 col-md-6 stretched-link  ">
                                                            <div class="member shadow" data-aos="fade-up">
                                                                <div class="pic"><img src="<?php echo $postImageUrl; ?>" class="img-fluid" title="<?php echo $displayInfo['post_name'];?> <?php echo $commonSeoString;?>" alt="<?php echo $displayInfo['post_name'];?>"></div>
                                                                <div class="member-info">
                                                                    <h4 title="<?php echo $displayInfo['post_name'];?> <?php echo $commonSeoString;?>"><a data-value="<?php echo $displayInfo['post_id']; ?>" title="<?php echo $displayInfo['post_name']; ?> <?php echo $commonSeoString;?>" alt="<?php echo $displayInfo['post_name']; ?>" class="team_post_id" href="javascript:;"><?php echo $displayInfo['post_name']; ?></a></h4>
                                                                    <span><?php echo $displayInfo['short_discription']; ?></span>
                                                                    <!----<div class="social d-none">
                                                                        <a href=""><i class="bi bi-twitter"></i></a>
                                                                        <a href=""><i class="bi bi-facebook"></i></a>
                                                                        <a href=""><i class="bi bi-instagram"></i></a>
                                                                        <a href=""><i class="bi bi-linkedin"></i></a>
                                                                    </div>----->
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                }
                                                ?>
                                            </div>
                                            <?php
                                        }else if($displaySubCatInfo['category_priority'] == 2){
                                            ?>
                                            <div class="row">
                                                <?php
                                                $displayContent = $managePost->getAllPostByCategoryId($displaySubCatInfo['category_id']);
                                                if($displayContent)
                                                { 
                                                    foreach ($displayContent as $key => $displayInfo) {

                                                        $postImageUrl = $uploadsImageUrl . $displayInfo['post_type'] . "/" . $displayInfo['content_type'] . "/" . $displayInfo['post_image'];
                                                        $displayUrl = URL . $displayInfo['slug'];
                                                        ?>
                                                        <div class="mx-auto col-lg-4 col-md-6 stretched-link  ">
                                                            <div class="member shadow" data-aos="fade-up">
                                                                <div class="pic"><img src="<?php echo $postImageUrl; ?>" class="img-fluid" title="<?php echo $displayInfo['post_name'];?> <?php echo $commonSeoString;?>" alt="<?php echo $displayInfo['post_name'];?>"></div>
                                                                <div class="member-info">
                                                                    <h4 title="<?php echo $displayInfo['post_name'];?> <?php echo $commonSeoString;?>"><a data-value="<?php echo $displayInfo['post_id']; ?>" title="<?php echo $displayInfo['post_name']; ?> <?php echo $commonSeoString;?>" alt="<?php echo $displayInfo['post_name']; ?>" class="team_post_id" href="javascript:;"><?php echo $displayInfo['post_name']; ?></a></h4>
                                                                    <span><?php echo $displayInfo['short_discription']; ?></span>
                                                                    <div class="social d-none">
                                                                        <!---- <a href=""><i class="bi bi-twitter"></i></a>
                                                                            <a href=""><i class="bi bi-facebook"></i></a>
                                                                            <a href=""><i class="bi bi-instagram"></i></a>
                                                                            <a href=""><i class="bi bi-linkedin"></i></a>---->
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <?php
                                                        }
                                                    }
                                                    ?>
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
                    <?php
                } 
                ?>
                <!-- End Team Section -->

                <!-- ======= Contact Section ======= -->
                <section id="contact" class="contact section-bg">
                    <div class="container" data-aos="fade-up"> 
                        <div class="section-title">
                            <h2 title="Contact <?php echo $commonSeoString;?>">Contact</h2>
                            <p><strong>He is a pediatrician with more than 30 years of experience, having done his MD (Ped.) in 1976 and committed to building up issues around supporting women to succeed in optimal breastfeeding practices.</strong></p>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="info-box mb-4">
                                    <i class="bx bx-map"></i>
                                    <h3 title="Our Address <?php echo $commonSeoString;?>">Our Address</h3>
                                    <p><?php if (isset($lang)) {echo $lang['lang']['address'];} else {echo "";}?><?php $term_key = "address";
          $settings = $managePost->getOptionsByKey($term_key);
          echo htmlspecialchars_decode($settings['term_value']);?></p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="info-box  mb-4">
                                    <i class="bx bx-envelope"></i>
                                    <h3 title="Email Us <?php echo $commonSeoString;?>">Email Us</h3>
                                    <p><?php
          $term_key = "email";
          $settings = $managePost->getOptionsByKey($term_key);
          $email = explode(",", $settings['term_value']);
          foreach ($email as $key => $mail) {
            echo '<a title="'.$commonSeoString.'" alt="mail" class="text-secondary" href="mailto:' . $mail . '"><b>' . $mail . '</b></a><br>';
          }?></p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="info-box  mb-4">
                                    <i class="bx bx-phone-call"></i>
                                    <h3 title="Call Us <?php echo $commonSeoString;?>">Call Us</h3>
                                    <p> <?php
        $term_key = "phone";
        $settings = $managePost->getOptionsByKey($term_key);
        $phone_no = explode(",", $settings['term_value']);
        foreach ($phone_no as $key => $phone) {
          echo '<a title="'.$commonSeoString.'" alt="phone" class="text-secondary" href="tel:' . str_replace(" ", "", $phone) . '"><b>' . $phone . '</b></a><br>';
        }?></p>
                                </div>
                            </div>

                        </div>

                        <div class="row">

                            <div class="col-lg-6 ">
                              <?php
                              $term_key = "map";
                              $settings = $managePost->getOptionsByKey($term_key);
                              $map = $settings['term_value'];
                              ?>
                              <iframe class="mb-4 mb-lg-0" src="<?php echo $map; ?>" frameborder="0" style="border:0; width: 100%; height: 384px;" allowfullscreen></iframe>
                          </div>

                          <div class="col-lg-6">
                            <form action="forms/contact.php" method="post" role="form" class="php-email-form">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" required>
                                    </div>
                                    <div class="col-md-6 form-group mt-3 mt-md-0">
                                        <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required>
                                    </div>
                                </div>
                                <div class="form-group mt-3">
                                    <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required>
                                </div>
                                <div class="form-group mt-3">
                                    <textarea class="form-control" name="message" rows="5" placeholder="Message" required></textarea>
                                </div>
                                <div class="my-3">
                                    <div class="loading">Loading</div>
                                    <div class="error-message"></div>
                                    <div class="sent-message">Your message has been sent. Thank you!</div>
                                </div>
                                <div class="text-center"><button type="submit">Send Message</button></div>
                            </form>
                        </div>

                    </div>

                </div>
            </section><!-- End Contact Section -->

        </main><!-- End #main -->
        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 title="Team Member Discription <?php echo $commonSeoString;?>" class="modal-title" id="exampleModalLabel">Team Member Discription</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="full_desc"> 
                    </div>
                    <!---<div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div>----->
                </div>
            </div>
        </div>
        <!-- ======= Footer ======= -->
        <?php  require_once(ABS_TEMPLATE_PATH."/include/footer.php"); ?>
        <!-- End Footer -->
        
        <a title=" <?php echo $commonSeoString;?>" alt="" href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
        
        <!-- Vendor JS Files -->
        <?php require_once(ABS_TEMPLATE_PATH."/include/common_js.php"); ?>
        <script src="<?php echo $jsUrl; ?>jquery.youtube-background.min.js"></script>
        <script type="text/javascript">
            jQuery(document).ready(function() {
                jQuery('[data-youtube]').youtube_background();
            });
        </script>
        <script type="text/javascript">
            $(document).ready(function(){

              
                
            }); 
        </script> 
        <script type="text/javascript">
            var team_post_id;
            $(document).on("click",".team_post_id",function(e) {
                e.preventDefault();
                post_id = $(this).attr('data-value');
                
                $.ajax({
                    type: "POST",
                    url: "<?php echo $url;?>ajax/ajax_details.php", //action 
                    headers: {
                        'Access-Control-Allow-Origin': '*'
                    },
                    data: { 
                        post_id: post_id//params
                    },
                    success: function(result) { 
                        // console.log(result); 
                        $("#full_desc").html(result); 
                        $('#exampleModal').modal('show');
                    },
                });
            });
        </script>
    </body>

    </html>                                                    