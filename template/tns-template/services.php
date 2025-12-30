<?php
$category_info = $managePost->getCategoryInfoBySlug($slug);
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
  
  <!-- Vendor CSS Files -->
  <?php require_once ABS_TEMPLATE_PATH . "/include/common_css.php";?>

</head>

<body>
  
<div class="wrapper">
  <div class="cover"></div>
    <!-- ======= Header ======= -->
  <?php require_once ABS_TEMPLATE_PATH . "/include/header.php";?>

  <main class="w-100" style="background-color: #fff;position: relative;
        z-index: 99;-webkit-transition: all .6s cubic-bezier(.77,0,.175,1);
        -moz-transition: all .6s cubic-bezier(.77,0,.175,1);transition: all .6s cubic-bezier(.77,0,.175,1);">

        <section class="container-fluid p-0">
            <div class="row">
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

        <section class="container mt-5 pb-5">

            <div class="row">
                <?php  
                    $parent_category_id = 26;
                    $displayContentSubCat = $managePost->getSubCategoryInfoBycCatId($parent_category_id);
                    $order=0;

                    if($displayContentSubCat){ 
                            // var_dump($displayContentSubCat);
                        foreach($displayContentSubCat as $key => $displayContentSubCatVal ){ 

                        $postImageUrl = $uploadsImageUrl."cat_img/".$displayContentSubCatVal['cat_img'];

                        if($order%2 == 0){ 
                ?>
                <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-6 mt-4" id="<?php echo preg_replace('/\s+/', '-', strtolower($displayContentSubCatVal['category_name']));?>">

                    <div class="eh-item-content eh-custom-7232 w-100" style="padding: 80px 0% 0px 0%">

                        <div class="section-title-holder  st-standard st-title-left  ">
                            <div class="st-inner">
                                <h2 class="st-title" style="color: #d0936a">
                                    <?php echo $displayContentSubCatVal['category_name'];?>
                                </h2>
                            </div>
                        </div>


                        <div class="accordion" id="myAccordion">
                            <?php
                                $sqlAcord = "SELECT * FROM `cms_options` WHERE `term_category` = 'block' AND `term_extra_value`=1 AND `term_sub_category`='Our services' AND `term_key`='acordian_data'";
                                // echo $sqlAcord; 
                                $resultSqlAcord = $conn->query($sqlAcord);
                                if ($resultSqlAcord->num_rows > 0) {
                                    $acordiaData = $resultSqlAcord->fetch_assoc();
                                    $acordianDataShow = json_decode($acordiaData['term_value'], true);
                                    $showAcordiaData = $acordiaData['term_extra_value'];
                                }
                                if ($showAcordiaData == 1) {
                                    for ($x = 0; $x < sizeof($acordianDataShow); $x++) {
                                        if($x == 0){
                                            $showAcord = "show";
                                        }else{
                                            $showAcord = "";
                                        }
                                    }
                                }
                                        $displayContent = $managePost->getAllPostByCategoryId($displayContentSubCatVal['category_id']);
                                        if($displayContent){  
                                            $countRun=0;
                                            // var_dump($displayContent);
                                            foreach($displayContent as $key => $displayContentInfo ){
                                                $extraValTime =  $managePost->getOptionsByKeyTermExtraVal("Time",$displayContentInfo['post_id']);
                                                $extraValPrice =  $managePost->getOptionsByKeyTermExtraVal("Price",$displayContentInfo['post_id']);
                            ?>
                            <div class="accordion-item border-start-0 border-end-0 rounded-0">
                                <button type="button" class="accordion-button collapsed px-0 " data-bs-toggle="collapse" data-bs-target="#collapseOne_<?php echo $countRun.$order;?>"> 
                                    <h2 class="accordion-header m-0 fs-5" id="headingOne">
                                        <?php echo $displayContentInfo['post_name'];?>
                                    </h2>
                                </button>									
                                <div id="collapseOne_<?php echo $countRun.$order;?>" class="accordion-collapse collapse" data-bs-parent="#myAccordion">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <p class="mt-3 title-color">
                                                <?php echo $displayContentInfo['post_title'];?>
                                            </p>
                                            <button class="btn-outline-price"> 
                                            <?php echo $extraValPrice['term_value'];?> <?php echo $extraValTime['term_value'];?> 
                                            </button>
                                        </div>
                                
                                        <p class="m-0"><?php echo htmlspecialchars_decode($displayContentInfo['post_content']);?></p>

                                    </div>
                                </div>
                            </div>
                                    <?php
                                    $countRun++;
                                        }
                                    }
                                    ?>
                        </div>


                    </div>

                </div>

                <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-6 d-flex justify-content-center align-items-center mt-5">


                    <div class="single-image-holder image-behavior-zoom">
                        <div class="si-inner">
                            <!-- <   $attachImageUrl = $uploadsImageUrl . $displayAttachment['post_type'] . "/" . $displayAttachment['content_type'] . "/" . $displayAttachment  ?> -->

                            <img src="<?php echo $postImageUrl; ?>" /> 

                        </div>
                    </div> 

                </div>
                <?php
                    }else{
                ?>
                <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-6 d-flex justify-content-center align-items-center mt-5" id="<?php echo preg_replace('/\s+/', '-', strtolower($displayContentSubCatVal['category_name']));?>">
                                        
                                        
                    <div class="single-image-holder image-behavior-zoom">
                        <div class="si-inner">
                                <!-- <   $attachImageUrl = $uploadsImageUrl . $displayAttachment['post_type'] . "/" . $displayAttachment['content_type'] . "/" . $displayAttachment  ?> -->
                            <img src="<?php echo $postImageUrl; ?>" /> 
                                    
                        </div>
                    </div> 
                                    
                 </div>

                <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-6 mt-4">

                    <div class="eh-item-content eh-custom-7232 w-100" style="padding: 80px 0% 0px 0%">
                                        
                        <div class="section-title-holder st-standard st-title-left">
                            <div class="st-inner">
                                <h2 class="st-title" style="color: #d0936a">
                                    <?php echo $displayContentSubCatVal['category_name'];?>
                                </h2>
                            </div>
                        </div>
                                           
                        <div class="accordion" id="myAccordion">
                            <?php
                                $sqlAcord = "SELECT * FROM `cms_options` WHERE `term_category` = 'block' AND `term_extra_value`=1 AND `term_sub_category`='Our services' AND `term_key`='acordian_data'";
                                                    // echo $sqlAcord; 
                                $resultSqlAcord = $conn->query($sqlAcord);
                                 if ($resultSqlAcord->num_rows > 0) {
                                    $acordiaData = $resultSqlAcord->fetch_assoc();
                                    $acordianDataShow = json_decode($acordiaData['term_value'], true);
                                    $showAcordiaData = $acordiaData['term_extra_value'];
                                }
                                if ($showAcordiaData == 1) {
                                    for ($x = 0; $x < sizeof($acordianDataShow); $x++) {
                                        if($x == 0){
                                            $showAcord = "show";
                                        }else{
                                            $showAcord = "";
                                        }
                                    }
                                }
                                $displayContent = $managePost->getAllPostByCategoryId($displayContentSubCatVal['category_id']);

                                if($displayContent){  
                                    $countRun=0;
                                    // var_dump($displayContent);
                                    foreach($displayContent as $key => $displayContentInfo ){
                                        $extraValTime =  $managePost->getOptionsByKeyTermExtraVal("Time",$displayContentInfo['post_id']);
                                        $extraValPrice =  $managePost->getOptionsByKeyTermExtraVal("Price",$displayContentInfo['post_id']);

                                ?>

                                <div class="accordion-item border-start-0 border-end-0 rounded-0">
                                    <button type="button" class="accordion-button collapsed px-0 " data-bs-toggle="collapse" data-bs-target="#collapseOne_<?php echo $countRun.$order;?>"> 
                                        <h2 class="accordion-header m-0 fs-5" id="headingOne">
                                            <?php echo $displayContentInfo['post_name'];?>
                                        </h2>
                                    </button>									
                                    <div id="collapseOne_<?php echo $countRun.$order;?>" class="accordion-collapse collapse" data-bs-parent="#myAccordion">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <p class="mt-3 title-color">
                                                    <?php echo $displayContentInfo['post_title'];?>
                                                </p>
                                                <button class="btn-outline-price"> 
                                                    <?php echo $extraValPrice['term_value'];?> <?php echo $extraValTime['term_value'];?> 
                                                </button>
                                            </div>
                                    
                                            <p class="m-0"><?php echo htmlspecialchars_decode($displayContentInfo['post_content']);?></p>

                                        </div>
                                    </div>
                                </div>

                                    <?php
                                        $countRun++;
                                            }
                                        }
                                    ?>
                                </div>          
                            </div>
                        </div> 

                    <?php
                        }
                            $order++;
                        }
                    }
                    ?>
               
            </div>

        </section>

        <!-- <section class="container">
            <div class="row mt-5 mb-5">
                <div class="col-12">
                    <div class="st-inner text-center">
                        <h2 class="st-title" style="color: #d0936a">
                            Make An Appointment  
                        </h2>
                        <p class="st-text">
                            Lorem ipsum dolor sit amet, nec ex harum appetere, ei elit sadipscing suscipiantur eam, nec et iudico decore aliquid. 
                        </p>
                    </div>
                </div>
            </div>
            <div class="row mb-5 mt-5">

                <div class="col-12 col-sm-6">
                    <div class="single-image-holder image-behavior-zoom">
                        <div class="si-inner">
                            <img src="https://tns.tzisolutions.com/template/tns-template/assets/our-services/tining.jpg" > 
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 d-flex align-items-center">

                    <form action="#" method="post" class="form" novalidate="novalidate">
                        
                        <div class="custom-form-style">
                            <div class="custom-form-doc">
                                <span class="form-control-wrap first_as_label">
                                    <select name="first_as_label" class="form-control select validates-as-required" aria-required="true" aria-invalid="false">
                                        <option value="Select doctor">Select doctor</option>
                                        <option value="Ivan Marthon">Ivan Marthon</option>
                                        <option value="Ned Obrando">Ned Obrando</option>
                                    </select>
                                </span>
                                -- <span class="icon-font-elegant arrow_carrot-down"></span> --
                            </div>
                            <div class="custom-form-date">

                                <span class="form-control-wrap your-date">
                                    <input type="date" name="your-date" value="" class="form-control date validates-as-required validates-as-date required" min="2018-01-01" max="2025-12-31" aria-required="true" aria-invalid="false">
                                </span>
                                -- <span class="icon-font-elegant icon_table"></span> --
                            </div>
                            <div class="custom-form-time">
                                <span class="form-control-wrap first_as_label">
                                    <select name="first_as_label" class="form-control select validates-as-required" aria-required="true" aria-invalid="false">
                                        <option value="Time">Time</option>
                                        <option value="09:00 - 09:30">09:00 - 09:30</option>
                                        <option value="09:30 - 10:00">09:30 - 10:00</option>
                                        <option value="10:00 - 10:30">10:00 - 10:30</option>
                                        <option value="10:30 - 11:00">10:30 - 11:00</option>
                                        <option value="11:00 - 11:30">11:00 - 11:30</option>
                                        <option value="11:30 - 12:00">11:30 - 12:00</option>
                                        <option value="12:00 - 12:30">12:00 - 12:30</option>
                                        <option value="12:30 - 13:00">12:30 - 13:00</option>
                                        <option value="13:00 - 13:30">13:00 - 13:30</option>
                                        <option value="13:30 - 14:00">13:30 - 14:00</option>
                                        <option value="14:00 - 14:30">14:00 - 14:30</option>
                                        <option value="14:30 - 15:00">14:30 - 15:00</option>
                                        <option value="15:00 - 15:30">15:00 - 15:30</option>
                                        <option value="15:30 - 16:00">15:30 - 16:00</option>
                                        <option value="16:00 - 16:30">16:00 - 16:30</option>
                                        <option value="16:30 - 17:00">16:30 - 17:00</option>
                                    </select>
                                </span>
                                - <span class="icon-font-elegant icon_clock_alt"></span> --
                            </div>
                            <div class="custom-form-name">
                                <span class="form-control-wrap classrequired">
                                    <input type="text" name="class:required" value="" size="40" class="form-control text validates-as-required" aria-required="true" aria-invalid="false" placeholder="Your Full Name">
                                </span>
                            </div>
                            <div class="custom-form-phone">
                                <span class="form-control-wrap classrequired">
                                    <input type="text" name="class:required" value="" size="40" class="form-control text validates-as-required" aria-required="true" aria-invalid="false" placeholder="Phone">
                                </span>
                            </div>
                            <p>
                                <input type="submit" value="Schedule" class="form-control submit">
                                - <span class="ajax-loader"></span> --
                            </p>
                        </div>
                       
                    </form>

                </div>

            </div>
        </section> -->



        <!-- <section class="container">
            <div class="row vc_custom_1529579860023">
              
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3 col-xxl-3">
                        <div class="vc_column-inner">
                            <div class="wpb_wrapper">
                                <div class="elements-holder one-column responsive-mode-768">
                                    <div class="eh-item " data-item-class="eh-custom-9110" data-769-1024="0px 0% 100px" data-681-768="0px 0% 100px" data-680="0px 0% 100px">
                                    <div class="eh-item-inner">
                                    <div class="eh-item-content eh-custom-9110">
                                    <div class="counter-holder " style="opacity: 1;">
                                    <div class="counter-inner">
                                        <span class="counter zero-counter">123</span>
                                        <h4 class="counter-title">
                                            Years of Experience
                                        </h4>
                                    </div>
                                    </div> 
                                    </div>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3 col-xxl-3">
                        <div class="vc_column-inner">
                            <div class="wpb_wrapper">
                                <div class="elements-holder   one-column  responsive-mode-768 ">
                                    <div class="eh-item " data-item-class="eh-custom-9110" data-769-1024="0px 0% 100px" data-681-768="0px 0% 100px" data-680="0px 0% 100px">
                                    <div class="eh-item-inner">
                                    <div class="eh-item-content eh-custom-9110">
                                    <div class="counter-holder " style="opacity: 1;">
                                    <div class="counter-inner">
                                        <span class="counter zero-counter">532</span>
                                        <h4 class="counter-title">
                                            Products Sold  
                                        </h4>
                                    </div>
                                    </div> 
                                    </div>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3 col-xxl-3">
                        <div class="vc_column-inner">
                            <div class="wpb_wrapper">
                                <div class="elements-holder   one-column  responsive-mode-768 ">
                                    <div class="eh-item " data-item-class="eh-custom-9110" data-769-1024="0px 0% 100px" data-681-768="0px 0% 100px" data-680="0px 0% 100px">
                                    <div class="eh-item-inner">
                                    <div class="eh-item-content eh-custom-9110">
                                    <div class="counter-holder " style="opacity: 1;">
                                    <div class="counter-inner"> 
                                        <span class="counter zero-counter">14</span>
                                        <h4 class="counter-title">
                                            Hours of Work 
                                        </h4>
                                    </div>
                                    </div> 
                                    </div>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3 col-xxl-3">
                        <div class="vc_column-inner">
                            <div class="wpb_wrapper">
                                <div class="elements-holder   one-column  responsive-mode-768 ">
                                    <div class="eh-item " data-item-class="eh-custom-9110" data-769-1024="0px 0% 100px" data-681-768="0px 0% 100px" data-680="0px 0% 100px">
                                    <div class="eh-item-inner">
                                    <div class="eh-item-content eh-custom-9110">
                                    <div class="counter-holder " style="opacity: 1;">
                                    <div class="counter-inner">
                                        <span class="counter zero-counter">52</span>
                                        <h4 class="counter-title">
                                            Wellness Spots 
                                        </h4>
                                    </div>
                                    </div> 
                                    </div>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
        </section> -->

    <?php

        // $ManagePost = new ManagePost;
        $display_faq = $managePost->getAllPostByCategoryId(21);

        // echo "<pre>";
        //     print_r($display_faq);
        // echo "<pre>";
    
    ?>
    
    <section class="container pb-5">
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
        
  </main>

  <section style="margin-bottom: 700px;"></section>





  <!-- ======= Footer ======= -->
  <?php require_once ABS_TEMPLATE_PATH . "/include/footer.php";?>
  <!-- End Footer -->

  <!-- Vendor JS Files -->
  <?php require_once ABS_TEMPLATE_PATH . "/include/common_js.php";?>
  
    <script>
        var access = document.getElementById("<?php echo $slug;?>");
        access.scrollIntoView({behavior: 'smooth'}, true);
    </script>
</body>

</html>