<!DOCTYPE html>
<html lang="en">
<head>
    <?php require_once(ABS_TEMPLATE_PATH."/include/common_meta.php");?>
    <?php require_once(ABS_TEMPLATE_PATH."/include/common_css.php");?>

</head>
<body class="">

    <div class="wrapper">
        <div class="cover"></div>
        <!-- ======= Header ======= -->
        <?php require_once(ABS_TEMPLATE_PATH."/include/header.php"); ?>
        <!-- End Header -->   
        <!-- /* ============================ SLIDER SECTION ===================================== */ -->

        <section class="container-fluid p-0" style="background-color: #fff;position: relative;z-index: 1; -webkit-transition: all .6s cubic-bezier(.77,0,.175,1);-moz-transition: all .6s cubic-bezier(.77,0,.175,1);transition: all .6s cubic-bezier(.77,0,.175,1);">
            <div class="row">
                <?php
                $displaySubPost = $managePost->getAllAsssocPostByPostId(39);

                // echo "<pre>";
                //     print_r($displaySubPost);
                // echo "</pre>";

                if($displaySubPost){                                                                                                                                      
                    ?>
                    <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
                        
                        <div class="carousel-inner">
                        <!-- <div class="has-overlay-slider"></div> -->
                         <?php
                         $count = 0;
                         foreach ($displaySubPost as $key => $displayAttachment) {
                            $attachImageUrl = $uploadsImageUrl . $displayAttachment['post_type'] . "/" . $displayAttachment['content_type'] . "/" . $displayAttachment['content_link'] . "";

                            // echo "<pre>";
                            //     print_r( $attachImageUrl);
                            // echo "</pre>";

                            if($count == 0){
                                $active= 'active';
                            }
                            else{
                                $active = '';
                            }
                            $count++;
                            ?> 
                            <div class="carousel-item <?php echo $active;?>">
                                <div class="has-overlay-slider"></div>
                                <img src="<?php echo $attachImageUrl;?>" style="max-height:100%;min-height:auto;" class="d-block w-100" alt="..." title="<?php echo $displayInfo['post_content']; ?>">
                                
                                    <div class="parallax_wrap z-index-9999 ">
                                        <div class="parallax_wrap_inner ">
                                            <div class="inner text-center">
                                                <h4 class="slider-title animate__animated animate__fadeInRight">
                                                    <?php echo substr($displayAttachment['post_title'], 0, 30); ?>...
                                                 </h4>
                                                <!-- Sleep Into The Flower Water -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="btn-1_parallax_wrap z-index-9999 ">
                                        <div class="btn-1_parallax_wrap_inner">
                                            <div class="btn-1_inner">
                                                <div class="btn-1_innerest animate__animated animate__fadeInRight">
                                                    <a href="https://gift-cards.phorest.com/salons/tipsandtoesstudiospa" style="color: #fff;font-size: 12px;font-weight: 400" class="btn-2 btn-2-medium btn-2-discontinuous btn-2- ">
                                                        <span class="btn-2-text">Gift Card</span>
                                                        <span class="disc-btn-2 disc-btn-2-top-left"></span>
                                                        <span class="disc-btn-2 disc-btn-2-top-right"></span>
                                                        <span class="disc-btn-2 disc-btn-2-right"></span>
                                                        <span class="disc-btn-2 disc-btn-2-bottom-right"></span>
                                                        <span class="disc-btn-2 disc-btn-2-bottom-left"></span>
                                                        <span class="disc-btn-2 blob-btn-2-left"></span>
                                                    </a>
                                                    <a href="https://phorest.com/book/salons/tipsandtoesstudiospa" class=" ms-3 btn-1_spa_default btn-1_light btn-1_solid btn-1_discontinuous text-decoration-none" style="color: rgb(198, 122, 71);
                                                        background-color: rgb(255, 255, 255);
                                                        border-color: rgb(255, 255, 255);
                                                        text-transform: uppercase;">
                                                        <span class="btn-1_text">Book Now</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                             
                                <!-- <div class="" style="position: absolute;display: block;pointer-events: auto;left: 679px;top: 303px;
                                    z-index: 7;
                                    visibility: visible;
                                    perspective: 601px;">
                                    <div class="" style="position: absolute;display: block;">
                                        <div class="" style="position: absolute;
                                            display: block;
                                            overflow: visible;">
                                            <div class="" style="z-index: 7;
                                                font-family: Montserrat;
                                                height: auto;
                                                width: auto;
                                                color: rgb(255, 255, 255);
                                                text-decoration: none;
                                                white-space: nowrap;
                                                min-height: 0px;
                                                min-width: 0px;
                                                max-height: none;
                                                max-width: none;
                                                text-align: inherit;
                                                line-height: 22px;
                                                letter-spacing: 0px;
                                                font-weight: 300;
                                                font-size: 20px;
                                                transform-origin: 50% 50%;
                                                opacity: 1;
                                                transform: translate(0px, 0px);
                                                visibility: visible;">

                                                <a class="btn-1_spa_default btn-1_light btn-1_solid btn-1_discontinuous text-decoration-none animate__animated animate__slideInRight" href="#" style="color: rgb(198, 122, 71);
                                                background-color: rgb(255, 255, 255);
                                                border-color: rgb(255, 255, 255);
                                                text-transform: uppercase;">
                                                <span class="btn-1_text">read more</span>
                                                </a>
                                            </div>
                                        </div>
                                </div> -->
                            </div>

                           

                            <?php
                                } 
                            ?>
                        </div>   

                        <div class="d-flex justify-content-center ">
                            <a href="#my_element" id="scrollBottom" class="scroll text-white">
                                <div class="chevron"></div>
                                <div class="chevron"></div>
                                <div class="chevron"></div>
                                <span class="text">Click to Scroll down</span>
                            </a>
                        </div>

                    </div>

                    <button class="z-index-9999 carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="z-index-9999 carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>

                <?php
                    }
                ?>
            </div>   
            <div id="my_element"></div>
        </section>
    </div>


<main class="w-100 pt-5" style="background-color: #fff;position: relative;z-index: 99;-webkit-transition: all .6s cubic-bezier(.77,0,.175,1);-moz-transition: all .6s cubic-bezier(.77,0,.175,1);transition: all .6s cubic-bezier(.77,0,.175,1);">

    <section class="container">
        <div class="gift_card">
            <div class="row my-5">
                <div class="col-12 d-flex justify-content-center align-items-center mb-3">
                    <a itemprop="url" href="https://phorest.com/book/salons/tipsandtoesstudiospa" style="color: #c67a47;font-size: 11px;font-weight: 400" class="btn-1 btn-1-medium btn-1-discontinuous btn-1-">
                        <span class="btn-1-text">Book Now</span>
                        <span class="disc-btn-1 disc-btn-1-top-left"></span>
                        <span class="disc-btn-1 disc-btn-1-top-right"></span>
                        <span class="disc-btn-1 disc-btn-1-right"></span>
                        <span class="disc-btn-1 disc-btn-1-bottom-right"></span>
                        <span class="disc-btn-1 disc-btn-1-bottom-left"></span>
                        <span class="disc-btn-1 blob-btn-1-left"></span>
                    </a>
                </div>
                <div class="col-12 d-flex justify-content-center align-items-center mb-3">
                    <a itemprop="url" href="https://gift-cards.phorest.com/salons/tipsandtoesstudiospa" style="color: #c67a47;font-size: 11px;font-weight: 400" class="btn-1 btn-1-medium btn-1-discontinuous btn-1-">
                        <span class="btn-1-text">Gift Card</span>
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
        
        <div class="row my-5" >
            <?php
                $displaySubPost = $managePost->getAllAsssocPostByPostId(120);

                //  echo "<pre>";
                //      print_r($displaySubPost);
                //  echo "</pre>";
            
            ?>

            <div class="col-12 col-sm-12 col-md-12 col-lg-6 col-xl-6">
                
                <div class="image-gallery ig-slider-type three-columns no-space image-behavior-custom-link bullets-right has-border ig-appear bord">
                    <div class="ig-slider owl-slider owl-loaded owl-drag">
                        <div id="carousel" class="owl-carousel mx-auto">
                        <?php
                    
                            $count = 0;
                            foreach ($displaySubPost as $key => $displayAttachment) {
                            $attachImageUrl = $uploadsImageUrl . $displayAttachment['post_type'] . "/" . $displayAttachment['content_type'] . "/" . $displayAttachment['content_link'] . "";

                            // echo "<pre>";
                            //     print_r( $attachImageUrl);
                            // echo "</pre>";

                            if($count == 0){
                                $active= 'active';
                            }
                            else{
                                $active = '';
                            }
                            $count++;
                        ?> 
                            <div class="item <?php echo $active;?>">
                                <img src="<?php echo $attachImageUrl;?>" title="<?php echo $displayInfo['post_content']; ?>" alt="1000X1000">
                            </div>

                        <?php } ?>
                            <!-- <div class="item">
                                <img src="< echo $imageUrl; ?>spa-gallery-2.jpg" alt="">
                            </div>
                            <div class="item">
                                <img src="< echo $imageUrl; ?>spa-gallery-3.jpg" alt="">
                            </div> -->

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-12 col-md-12 col-lg-6 col-xl-6 d-flex flex-column justify-content-center text-center text-lg-start text-xl-start ">

                <div class="st-inner">
                    <span class="ms-lg-4 ms-xxl-4 st-appear st-tagline" style="color: #8f8f8f;">
                        WELLNESS 
                    </span>

                    <?php 
                        $term_key = "display_content_one";
                        $settings = $managePost->getOptionsByKey($term_key);
                        // echo "<pre>";
                        // print_r( $settings);
                        // echo "</pre>";
                        echo htmlspecialchars_decode($settings['term_value']);
                    ?>

                    <div class="ms-lg-4 ms-xxl-4 elements-holder two-columns responsive-mode-768 one-column-alignment-left">
                        <div class="eh-item">
                            <div class="eh-item-inner">
                                <div class="eh-item-content eh-custom-4295" style="padding: 4% 0 0 0">
                                    <a itemprop="url" href="<?php echo $url; ?>blog/head-massage" style="color: #c67a47;font-size: 11px;font-weight: 400" class="btn-1 btn-1-medium btn-1-discontinuous btn-1-">
                                        <span class="btn-1-text">read more</span>
                                        <span class="disc-btn-1 disc-btn-1-top-left"></span>
                                        <span class="disc-btn-1 disc-btn-1-top-right"></span>
                                        <span class="disc-btn-1 disc-btn-1-right"></span>
                                        <span class="disc-btn-1 disc-btn-1-bottom-right"></span>
                                        <span class="disc-btn-1 disc-btn-1-bottom-left"></span>
                                        <span class="disc-btn-1 blob-btn-1-left"></span>
                                    </a> </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-5 mb-4"><!-- Our Service section -->
                <div class="col-12 mb-5 mt-5">
                    <h2 class="st-title text-center">Our Courses</h2>
                    <div class="d-flex justify-content-center">
                        <p class="st-text text-center" style="width: 57%; text-align: justify;">
                            Lorem ipsum dolor sit amet, quod gloriatur inciderint at vel, ei justo dolore virtute duo. Movet quaeque probatus an sit, mel iisque facilisi etdf.
                        </p>
                    </div>
                </div>
                <?php   
                $serviceLimit = '4';
                $category_id = 26;
                if($category_id){
                    
                  $displayContent = $managePost->getAllPostByCategoryIdWithLimit($category_id, $serviceLimit);

                //   echo "<pre>";
                //     print_r($displayContent);
                //   echo "</pre>";

                  if($displayContent){ 
                    // var_dump($displayContent);
                      foreach($displayContent as $key => $displayInfo ){
                        if($displayInfo['featured_image'] != ''){
                         $postImageUrl = $uploadsImageUrl.$displayInfo['post_type']."/".$displayInfo['content_type']."/".$displayInfo['content_link'];
                         ?>
                         <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3 col-xxl-3">
                            <div class="card border-0 h-100">
                                <div class="d-flex justify-content-center align-items-center">
                                    <img class="m-0" src="<?php echo $displayInfo['featured_image'];?>" width="" height="" alt="" style="width: 100px;height: 104px;">
                                </div>
                                <div class="card-body">
                                    <h5 class="card_title text-center"> <?php echo $displayInfo['post_name']; ?> </h5>
                                    <p class="card_text text-center"><?php echo $displayInfo['short_discription']; ?> </p>  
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


            <div class="row mt-5 mb-4"><!-- Course section -->
               
                <!-- <div class="col-12 mb-5 mt-5">
                    <h2 class="st-title text-center">Our Courses</h2>
                    <div class="d-flex justify-content-center">
                        <p class="st-text text-center" style="width: 57%; text-align: justify;">
                            Lorem ipsum dolor sit amet, quod gloriatur inciderint at vel, ei justo dolore virtute duo. Movet quaeque probatus an sit, mel iisque facilisi etdf.
                        </p>
                    </div>
                </div> -->
                <div class="image-gallery ig-slider-type three-columns no-space image-behavior-custom-link bullets-right ig-appear">
                    <div class="owl-slider" style="padding: 0 4%;">
                        <div id="our-course" class="owl_slider_2 owl-carousel mx-auto w-100">
                <?php   
                $serviceLimit = '4';
                $category_id = 26;
                if($category_id){
                    
                  $displayContent = $managePost->getSubCategoryInfoBycCatId($category_id, $serviceLimit);

                //   echo "<pre>";
                //     print_r($displayContent);
                //   echo "</pre>";

                  if($displayContent){ 
                    // var_dump($displayContent);
                      foreach($displayContent as $key => $displayInfo ){ 
                        //  $postImageUrl = $uploadsImageUrl.$displayInfo['post_type']."/".$displayInfo['content_type']."/".$displayInfo['content_link'];
                        $postImageUrl = $uploadsImageUrl."cat_img/".$displayInfo['cat_img'];
                         ?>
                         <div class="item">
                            <div class="card border-0 h-100">
                                <div class="team-inner">
                                    <div class="team-image">
                                        <img style="width: 100%;height: 300px;" class="m-0" src="<?php echo $postImageUrl;?>" width="" height="" alt="">
                                    </div>
                                    <div class="card-body">
                                        <a class="m-0 stretched-link" href="<?php echo $displayInfo['category_slug']; ?>">
                                            <h5 class="text-center"> <?php echo $displayInfo['category_name']; ?> </h5>
                                        </a>
                                        <p class="card_text text-center"><?php echo $displayInfo['category_description']; ?> </p>  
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

    </section>

<section class="container-fluid">
    <div class="row">
        <div class="" style="background-color: #FAF3ED;width: 100%;height: 355px;position: absolute;z-index: -1;"></div>

            <?php 
            $term_key = "inner_page_content_fill_first";
            $settings = $managePost->getOptionsByKey($term_key);

            // echo "<pre>";
            //     print_r($settings);
            // echo "</pre>";

            echo htmlspecialchars_decode($settings['term_value']);
            ?>

            <div class="col-12 mb-4">
                <div class="image-gallery ig-slider-type three-columns no-space image-behavior-custom-link bullets-right ig-appear">

                    <div class="owl-slider" style="padding: 0 4%;">
                        <div id="carousel-enjoy" class="owl_slider_2 owl-carousel mx-auto w-100">
                            <?php  
                                // $serviceLimit = '7';
                                $category_id = 69;
                                if($category_id){

                                    $displayContent = $managePost->getAllAsssocPostByPostId($category_id);
                                    if($displayContent){                
                                        $count = sizeof($displayContent);
                                        for($i=0; $i < $count; $i++){
                                        $postImageUrl = $uploadsImageUrl.$displayContent[$i]['post_type']."/".$displayContent[$i]['content_type']."/".$displayContent[$i]['content_link'];
                                        ?>
                                        <div class="item">
                                            <div class="ig-image">
                                                <a class="ig-custom-link block-drag-link" href="#">
                                                    <img class="attachment-full size-full" src="<?php echo $postImageUrl; ?>" alt="1000X1000" style="height: 260px;">
                                                </a>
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
        </div>
    </div>
</section>

<section class="container-fluid">

    <div class="row" style="width: 1338px; margin: 230px auto; position: relative;">
        <div class="" style="display: table-cell; vertical-align: middle; height: 100%; background-position: center; background-size: cover;margin-left: 133px; margin-top: -186px;position: absolute;z-index: 20;">
            <div class="wellness-img" style="position: relative; display: inline-block; width: 100%; vertical-align: middle;">
                <img src="<?php echo $imageUrl; ?>bowl.png" alt="" height="260">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 col-xxl-4 process-item">
            <div class="card border-0 bg-transparent">
                <h4 class="pi-title">A Team of Certified Health Experts</h4>
                <p class="pi-text">Lorem ipsum dolor sit amet, in virtute invenire cum. Duis laudem eligendi, oporteat sapientem posidonium.</p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 col-xxl-4 process-item">
            <div class="card border-0 bg-transparent">
                <h4 class="pi-title">A Team of Certified Health Experts</h4>
                <p class="pi-text">Lorem ipsum dolor sit amet, in virtute invenire cum. Duis laudem eligendi, oporteat sapientem posidonium.</p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 col-xxl-4 process-item">
            <div class="card border-0 bg-transparent">
                <h4 class="pi-title">A Team of Certified Health Experts</h4>
                <p class="pi-text">Lorem ipsum dolor sit amet, in virtute invenire cum. Duis laudem eligendi, oporteat sapientem posidonium.</p>
            </div>
        </div>

    </div>
    <div class="leaf-right" style="position: absolute; right: 0; margin-top: -410px;z-index:-1;">
        <img src="<?php echo $imageUrl; ?>leaf-1.png" alt="">
    </div>
    <div style="z-index:-1;position: absolute;margin-top: -172px;left: 36%;z-index:-1;">
        <img src="<?php echo $imageUrl; ?>leaf-2.png" alt="">
    </div>
</section>

<!-- ========================== OUR HAPPY TEAM =============================================== -->



        <?php 
            #$term_key = "display_content_three";
            #$settings = $managePost->getOptionsByKey($term_key);
            
            // echo "<pre>";
            // print_r($settings);
            // echo "</pre>";

           #echo htmlspecialchars_decode($settings['term_value']);
        ?>

<section class="w-100 team_background pb-5 d-none">
    <div class="container" style="margin-bottom: 58px;">
        <div class="row mx-3">
            <?php   
            $serviceLimit = '4';
            $category_id = 29;
            if($category_id){
              $displayContent = $managePost->getAllPostByCategoryIdWithLimit($category_id, $serviceLimit);

            //   echo "<pre>";
            //     print_r( $displayContent);
            //   echo "</pre>";

              if($displayContent){ 
                  foreach($displayContent as $key => $displayInfo ){
                     $postImageUrl = $uploadsImageUrl.$displayInfo['post_type']."/".$displayInfo['content_type']."/".$displayInfo['content_link'];
                     ?>
                    <div class="col-12 col-sm-6 col-md-6 col-lg-3 col-xl-3 col-xxl-3 mt-3">
                        <div class="card border-0 rounded-0">
                            <div class="team-inner">
                                <a href="#">
                                    <div class="team-image">
                                        <img style="width: 100%;height: 300px;" src="<?php echo $postImageUrl;?>" alt="">
                                    </div>
                                </a>
                                <div class="card-body">
                                    <span class="team-position"><?php echo $displayInfo['post_title']; ?></span>
                                    <h4 class="team-name"><?php echo $displayInfo['post_name']; ?></h4>
                                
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

</section>

<section class="container-fluid p-0" style="background-color: #FAF3ED;">

    <div class="owl-slider" style="padding: 8% 4%;">
        <div id="logo-carousel" class="container owl-carousel">
            <?php
                $post_id = 137;
                    if($post_id){

                        $displayContent = $managePost->getAllAsssocPostByPostId($post_id);
                        if($displayContent){                
                            $count = sizeof($displayContent);
                            for($i=0; $i < $count; $i++){
                                $postImageUrl = $uploadsImageUrl.$displayContent[$i]['post_type']."/".$displayContent[$i]['content_type']."/".$displayContent[$i]['content_link'];

                                    //   echo "<pre>";
                                    //     print_r( $postImageUrl);
                                    //   echo "</pre>";

                                ?>
                                <div class="item">
                                <a href="#">
                                    <img class="cc-image" src="<?php echo $postImageUrl; ?>" alt="1000X1000">
                                            <!-- <img class="cc-hover-image" src="<?php #echo $imageUrl; ?>client-1a.png" alt=""> -->
                                </a>
                            </div>
                                <?php
                            }
                        }
                    }
            ?> 

        </div>
    </div>

</section>

<!-- ========================== OUR HAPPY TEAM ENDS =============================================== -->

<section class="skincare-bg">
    <div class="container">
        <div class="row mb-5 mt-5 px-4">

            <div class="col-12 col-sm-12 col-md-12 col-lg-6 col-xl-6 col-xxl-6">
                <div class="single-image-holder image-behavior-custom-link has-border has-animation si-appear">
                    <div class="si-inner">
                    </span>
                    <?php $term_key = "block_two_image";
                    $settings = $managePost->getOptionsByKey($term_key);
                    // echo "<pre>";
                    //     print_r($settings);
                    // echo "</pre>";
                    ?>
                        <a href="#">
                            <img class="attachment-full size-full" src="<?php echo  $url."assets/img/".$settings['term_value'];?>" width="800" height="594" alt="">
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-12 col-md-12 col-lg-6 col-xl-6 col-xxl-6 d-flex align-items-center">
                <div class="st-inner text-center text-lg-start text-xl-start text-xxl-start">

                    <span class="st-tagline st-appear">
                        Lorem ipsum 
                    </span>
                    <?php $term_key = "display_content_two";
                    $settings = $managePost->getOptionsByKey($term_key);
                    echo htmlspecialchars_decode($settings['term_value']);

                    // echo "<pre>";
                    // print_r($settings);
                    // echo "</pre>";
                    ?>
                               <!--  <h2 class="st-title"> 
                                    Skin Care and FaceMasks <br>
                                </h2>

                                <p class="st-text">
                                    Vim nihil consul dissentias te, pro tacimates torquatos id, mea eu lorem nonumes principes. 
                                </p> -->

                    <div class="eh-item-inner">
                        <div class="eh-item-content eh-custom-2261 text-center text-lg-start text-xl-start text-xxl-start" style="padding: 6% 0 0 5.5%">
                            <a href="https://tns.tzisolutions.com/blog/face-massage" class="default-btn-1 btn-1-medium btn-1-discontinuous"  style="color: #c67a47;font-size: 11px;font-weight: 400">
                                <span class="btn-1-text">read more</span>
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
</section>

            <section class="container">
                <div class="row">
                    <?php 

                    $sqlMenu = "SELECT * FROM `cms_options` WHERE `term_category` = 'block' AND `term_extra_value`=1 AND `term_sub_category`='navbar_other' ORDER BY `id` DESC LIMIT 0,1";

                    $resultMenu = $conn->query($sqlMenu);

                    if ($resultMenu->num_rows > 0) {
                        $menu = $resultMenu->fetch_assoc();
                        $mainManue = json_decode($menu['term_value'], true);
                        $showMenu = $menu['term_extra_value'];

                        // echo"<pre>";
                        // print_r($mainManue);
                        // echo"</pre>";

                    }
                    for ($x = 0; $x < sizeof($mainManue); $x++){ 
                    ?>
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3 col-xxl-3" style="margin: 80px 0px;">
                        <div class="counter-holder" style="opacity: 1;">
                            <div class="counter-inner">
                                <span class="counter zero-counter" ><?php echo urldecode($mainManue[$x]['title']);?></span>
                                <h4 class="counter-title" style="color: #2d2d2d;font-weight: 500">
                                   <?php echo $mainManue[$x]['text']; ?>
                                </h4>
                            </div>
                        </div>
                    </div>
                    <?php
                    }
                    ?>
                    <!-- <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3 col-xxl-3">
                        <div class="counter-holder" style="opacity: 1;">
                            <div class="counter-inner">
                                <span class="counter zero-counter" >73</span>
                                <h4 class="counter-title" style="color: #2d2d2d;font-weight: 500">
                                    Our projects
                                </h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3 col-xxl-3">
                        <div class="counter-holder" style="opacity: 1;">
                            <div class="counter-inner">
                                <span class="counter zero-counter">7</span>
                                <h4 class="counter-title" style="color: #2d2d2d;font-weight: 500">
                                    Our products  
                                </h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3 col-xxl-3">
                        <div class="counter-holder" style="opacity: 1;">
                            <div class="counter-inner">
                                <span class="counter zero-counter" >58</span>
                                <h4 class="counter-title" style="color: #2d2d2d;font-weight: 500">
                                    Our Team Members  
                                </h4>
                            </div>
                        </div>
                    </div> -->
                </div>
            </section>

<section class="container mt-5 mb-4 d-none">
    <div class="row px-2">
        <div class="col-12  mb-2">
            <div class="st-inner">

            <?php   

                $category_id = 30;
                $category_info = $managePost->getCategoryInfoById($category_id);
                //   echo "<pre>";
                //     print_r( $displayContent);
                //   echo "</pre>";
                echo htmlspecialchars_decode($category_info['category_description']);

            ?>
           
                <!-- <h2 class="st-title">Amazing Blog</h2>
                <p class="st-text" style="color: #8f8f8f;font-size: 17px;font-weight: 300">
                    Lorem ipsum dolor sit amet, animal utamur id nec, clita doming oblique usu cu, utroque omittam ex sea inani eleifend.
                </p> -->

            </div>
        </div>
    </div>
    <div class="row px-2">
     <?php   
     $serviceLimit = '4';
     $category_id = 30;
     if($category_id){
      $displayContent = $managePost->getAllPostByCategoryIdWithLimit($category_id, $serviceLimit);

    //   echo "<pre>";
    //     print_r($displayContent);
    //   echo "</pre>";

      if($displayContent){ 
          foreach($displayContent as $key => $displayInfo ){
             $postImageUrl = $uploadsImageUrl.$displayInfo['post_type']."/".$displayInfo['content_type']."/".$displayInfo['post_image'];
             $dateTemp = date('jS M', strtotime($displayInfo['post_date']));
             $dateTempTwo = explode(' ',$dateTemp);
             $date = $dateTempTwo[0];
             $day = $dateTempTwo[1];
             ?>

            <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3 col-xxl-3">
                <div class="card border-0">
                    <div class="bli-inner">
                        <div class="post-image">
                            <img style="width:768px;height: 260px" src="<?php echo $postImageUrl;?>" size="(max-width: 1000px) 100vw, 1000px" width="1000" height="1000" alt="">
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
                                <a  href="#" rel="category tag"><?php echo $displayInfo['post_name']; ?></a>
                            </div>
                        </div>
                        <h4 class="entry-title post-title">
                            <a href="#" >
                                <?php echo substr($displayInfo['short_discription'], 0, 30).'...'; ?> 
                            </a>
                        </h4>
                    </div>
                </div>
            </div>
            <?php
        }
    }
}
?>
</div>
</section>


<section class="container mt-5 mb-4">
    <div class="row px-2">
        <div class="col-12">
            <div class="image-gallery ig-slider-type three-columns no-space image-behavior-custom-link bullets-right ig-appear">
                <div class="owl-slider" style="padding: 0 4%;">

                    <div id="carousel-testimonials" class="owl-carousel" style="width: 100%;">
                    <?php   
                        $category_id = 43;
                        if($category_id){
                        $displayContent = $managePost->getAllPostByCategoryId($category_id, $serviceLimit);
                        if($displayContent){ 
                            foreach($displayContent as $key => $displayInfo ){
                                $postImageUrl = $uploadsImageUrl.$displayInfo['post_type']."/".$displayInfo['content_type']."/".$displayInfo['post_image'];
                    ?>
                        <div class="item ">
                        <div class="testimonial-content" style="background-color: #ffffff">
                        <div class="testimonial-text-holder">
                        <div class="testimonials-author-holder clearfix">
                        <div class="testimonial-image">
                            <img src="<?php echo $postImageUrl;?>" class="attachment-126x126 size-126x126 wp-post-image" alt="r" decoding="async" loading="lazy"  sizes="(max-width: 126px) 100vw, 126px" width="126" height="126"> 
                        </div>
                        <p class="testimonial-text">
                            <?php echo $displayInfo['post_content'];?>
                        </p>
                        <span class="testimonial-author">
                            <span class="testimonials-author-name"> <?php echo $displayInfo['post_title'];?></span>
                            <span class="testimonials-author-job"> <?php echo $displayInfo['post_name'];?></span>
                        </span>
                        </div>
                        </div>
                        </div>
                        </div>
                    <?php
                            }
                            }
                        }
                    ?>
                       
                        <?php  
                            // $serviceLimit = '7';
                            // $category_id = 69;
                            // if($category_id){

                            //     $displayContent = $managePost->getAllAsssocPostByPostId($category_id);
                            //     if($displayContent){                
                            //         $count = sizeof($displayContent);
                            //         for($i=0; $i < $count; $i++){
                            //         $postImageUrl = $uploadsImageUrl.$displayContent[$i]['post_type']."/".$displayContent[$i]['content_type']."/".$displayContent[$i]['content_link'];
                            //         ?>
                                     <!-- <div class="item">
                                         <div class="ig-image">
                                             <a class="ig-custom-link block-drag-link" href="#">
                                                 <img class="attachment-full size-full" src="<?php #echo $postImageUrl; ?>" alt="1000X1000" style="height: 260px;">
                                             </a>
                                         </div>
                                     </div> -->
                                 <?php
                            //         }
                            //     }
                            // }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="container-fluid p-0 d-none">

    <div class="" style="background-color: #FAF3ED;width: 100%;height: 355px;position: absolute;z-index: -1;"></div>

    <div class="row">
        
            <!-- <div class="st-inner text-center" style="padding:6% 0px">
                <h2 class="st-title" style="color: #d0936a">
                Pricing Tables </h2>
                <p class="st-text" style="color: #8f8f8f;font-size: 17px;font-weight: 300">
                Lorem ipsum dolor sit amet, animal utamur id nec, clita doming oblique usu cu, utroque omittam ex sea inani eleifend. </p>
            </div> -->
            <div class="col-12 mb-5 mt-5">
                <?php 
                    $term_key = "inner_page_content_fill_two";
                    $settings = $managePost->getOptionsByKey($term_key);
                    // echo "<pre>";
                    // print_r($settings);
                    // echo "</pre>";
                    echo htmlspecialchars_decode($settings['term_value']);
                ?>
            </div>
       
    </div>

    <div class="col-12 mx-auto" style="width: 84%;">

        <div class="row">

            <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 col-xxl-4 mb-3">
                <div class="card border-0">
                    <!-- <img class="" src="<?php echo $imageUrl; ?>h1-icon-img-5.png" alt=""> -->
                    <?php
                        $displaySubPost = $managePost->getAllAsssocPostByPostId(126);

                        echo "<pre>";
                            print_r($displaySubPost);
                        echo "</pre>";
                    ?>
                    <div class="pt-inner">
                        <div class="title-image">
                            <img src="<?php echo $imageUrl; ?>h1-icon-img-5.png" alt="Title image">
                        </div>
                        <ul>
                            <li class="pt-title-holder">
                                <span class="pt-title">Relax Basic</span>
                            </li>
                            <li class="pt-prices">
                                <sup class="pt-value">$</sup>
                                <span class="pt-price">29</span>
                                <span class="pt-mark">month</span>
                            </li>
                            <li class="pt-content">
                                <ul>
                                    <li>Lorem ipsum summ</li>
                                    <li>Dolor atmet</li>
                                    <li>Lorem ipsum summ</li>
                                    <li>Dolor atmet</li>
                                    <li>Lorem ipsum summ</li>
                                    <li>Dolor atmet</li>
                                </ul>
                            </li>
                            <li class="pt-button">
                                <a itemprop="url" href="#" target="_self" class="default-btn-1 btn-1-large btn-1-simple"> 
                                    <span class="btn-1-text">
                                        BUY NOW
                                    </span>
                                </a> 
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 col-xxl-4 mb-3">
                <div class="card border-0  pt-active-item">
                    <!-- <img class="" src="<?php echo $imageUrl; ?>h1-icon-img-5.png" alt=""> -->
                    <div class="pt-inner ptb-appear">
                        <div class="title-image">
                            <img src="<?php echo $imageUrl; ?>h1-icon-img-6.png" alt="Title image">
                        </div>
                        <ul>
                            <li class="pt-title-holder">
                                <span class="pt-title">Standard</span>
                            </li>
                            <li class="pt-prices">
                                <sup class="pt-value">$</sup>
                                <span class="pt-price">40</span>
                                <span class="pt-mark">month</span>
                            </li>
                            <li class="pt-content">
                                <ul>
                                    <li>Lorem ipsum summ</li>
                                    <li>Dolor atmet</li>
                                    <li>Lorem ipsum summ</li>
                                    <li>Dolor atmet</li>
                                    <li>Lorem ipsum summ</li>
                                    <li>Dolor atmet</li>
                                </ul>
                            </li>
                            <li class="pt-button">
                                <a itemprop="url" href="#" target="_self" class="default-btn-1 btn-1-large btn-1-simple"> 
                                    <span class="btn-1-text">
                                        BUY NOW
                                    </span>
                                </a> 
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 col-xxl-4 mb-3">
                <div class="card border-0">
                    <!-- <img class="" src="<?php echo $imageUrl; ?>h1-icon-img-5.png" alt=""> -->
                    <div class="pt-inner">
                        <div class="title-image">
                            <img src="<?php echo $imageUrl; ?>h1-icon-img-7.png" alt="Title image">
                        </div>
                        <ul>
                            <li class="pt-title-holder">
                                <span class="pt-title">Exclusive</span>
                            </li>
                            <li class="pt-prices">
                                <sup class="pt-value">$</sup>
                                <span class="pt-price">60</span>
                                <span class="pt-mark">month</span>
                            </li>
                            <li class="pt-content">
                                <ul>
                                    <li>Lorem ipsum summ</li>
                                    <li>Dolor atmet</li>
                                    <li>Lorem ipsum summ</li>
                                    <li>Dolor atmet</li>
                                    <li>Lorem ipsum summ</li>
                                    <li>Dolor atmet</li>
                                </ul>
                            </li>
                            <li class="pt-button">
                                <a itemprop="url" href="#" target="_self" class="default-btn-1 btn-1-large btn-1-simple"> 
                                    <span class="btn-1-text">
                                        BUY NOW
                                    </span>
                                </a> 
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>

    </div>

</section>

<?php
// $ManagePost = new ManagePost;
$display_faq = $managePost->getAllPostByCategoryId(21);

// echo "<pre>";
//     print_r($display_faq);
// echo "<pre>";

?>
    
    <section class="container d-none">
        <div class="row">
            <div class="col-12">
                <div class="eh-item-content eh-custom-7232 w-100" style="padding: 80px 0% 0px 0%">

                        <div class="section-title-holder st-standard st-title-left  mb-3">
                            <div class="st-inner">
                                <h2 class="st-title" style="color: #d0936a">
                                    Frequently Ask Questions
                                </h2>
                            </div>
                        </div>

                        <div class="accordion mt-4" id="myAccordion">
                            <?php 
                                if($display_faq){ 

                                    $count = 1;

                                    foreach($display_faq as $key => $display_faq_info ){ 
                                        // var_dump($display_faq_info);
                                ?>

                            <div class="accordion-item border-start-0 border-end-0 rounded-0">
                                <button type="button" class="accordion-button collapsed px-0 " data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $count; ?>"> 
                                    <h2 class="accordion-header m-0 fs-5" id="headingOne">
                                        <?php echo $display_faq_info['post_title']; ?>
                                    </h2>
                                </button>									
                                <div id="collapse<?php echo $count; ?>" class="accordion-collapse collapse" data-bs-parent="#myAccordion">
                                    <div class="card-body mb-2 mt-2">
                                
                                        <p class="m-0 text-muted my-3" style="font-size: 14px;">
                                            <?php echo $display_faq_info['post_content']; ?>
                                        </p>

                                    </div>
                                </div>
                            </div>
                            <?php 
                                  $count++;
                                    } 
                                } 
                            ?>

                        </div>

                </div>
            </div>
        </div>
    </section>

    <section class="container-fluid p-0 mt-5 pb-4" style="">
        <div class="row pb-4 px-2">

            <?php   
            $my_class=[
                'col-12 col-sm-3 col-md-3 col-lg-3 col-xl-3 col-xxl-3',
                'col-12 col-sm-3 col-md-3 col-lg-3 col-xl-3 col-xxl-3',
                'col-12 col-sm-3 col-md-3 col-lg-3 col-xl-3 col-xxl-3',
                'col-12 col-sm-3 col-md-3 col-lg-3 col-xl-3 col-xxl-3',
                'col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-6',
                'col-12 col-sm-3 col-md-3 col-lg-3 col-xl-3 col-xxl-3',
                'col-12 col-sm-3 col-md-3 col-lg-3 col-xl-3 col-xxl-3'
            ];

            $inner=['h-50','h-50','h-100','h-100','overflow-hidden','overflow-hidden','overflow-hidden'];

            $serviceLimit = '7';
            $category_id = 69;
            if($category_id){
                $displayContent = $managePost->getAllAsssocPostByPostId($category_id);

                // echo "<pre>";
                //     print_r($displayContent);
                // echo "</pre>";

                if($displayContent){ 

                $num=0;

                for($i=0; $i < 4; $i++){ 
                 $postImageUrl = $uploadsImageUrl.$displayContent[$i]['post_type']."/".$displayContent[$i]['content_type']."/".$displayContent[$i]['content_link'];
                 ?>

                 <div class="col-12 col-sm-3 col-md-3 col-lg-3 col-xl-3 col-xxl-3 mb-3 d-flex justify-content-center">
                    <div class="image-inner <?php echo $inner[$i];?>">
                        <div class="overflow-hidden">
                            <a class="m-0 custom-link" href="#">
                                <img src="<?php echo $postImageUrl; ?>" alt="" style="height: 250px;width: 350px;">
                            </a>
                        </div>
                    </div>
                </div>
                <?php
                $num=1;
            }
            
            ?>

        </div>
        <div class="row px-2">
            <?php

            for($i=4; $i < 7; $i++){

             $postImageUrl = $uploadsImageUrl.$displayContent[$i]['post_type']."/".$displayContent[$i]['content_type']."/".$displayContent[$i]['content_link'];
             ?>
             <div class="col-12 col-sm-3 col-md-3 col-lg-3 col-xl-3 col-xxl-3 mb-3 d-flex justify-content-center">
                <div class="image-inner <?php echo $inner[$i];?>">
                    <div class="overflow-hidden">
                        <a class="m-0 custom-link" href="#">
                            <img src="<?php echo $postImageUrl; ?>" alt="" style="height: 250px;width: 450px;">
                        </a>
                    </div>
                </div>
            </div>
            <?php
                }
            ?>
            </div>
            <?php
                }
            }
        ?>

        <div class="row">
            <div class="col-12 text-center mt-5 mb-2">
                <a itemprop="url" href="<?php echo $url; ?>portfolio" style="color: #c67a47;font-size: 11px;font-weight: 400" class="btn-1 btn-1-medium btn-1-discontinuous btn-1-">
                    <span class="btn-1-text d-flex">See more <i class="right-arrow bi bi-arrow-right fs-5 ms-3"></i></span>
                    <span class="disc-btn-1 disc-btn-1-top-left"></span>
                    <span class="disc-btn-1 disc-btn-1-top-right"></span>
                    <span class="disc-btn-1 disc-btn-1-right"></span>
                    <span class="disc-btn-1 disc-btn-1-bottom-right"></span>
                    <span class="disc-btn-1 disc-btn-1-bottom-left"></span>
                    <span class="disc-btn-1 blob-btn-1-left"></span>
                </a>
            </div>
        </div>

</section>


</main>

<section class="container-fluid p-0 mt-5 pb-4" style="margin-bottom: 700px;">
</section>


    <!-- ======= Footer ======= -->
        <?php require_once(ABS_TEMPLATE_PATH."/include/footer.php"); ?>
    <!-- End Footer -->

</div>

<!-- /* ============================ SLIDER SECTION ENDS ===================================== */ -->
<?php require_once(ABS_TEMPLATE_PATH."/include/common_js.php"); ?>


</body>
</html>