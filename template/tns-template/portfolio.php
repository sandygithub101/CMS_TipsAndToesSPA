<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
  
    <?php require_once(ABS_TEMPLATE_PATH."/include/common_meta.php");?>
    
    <!-- Vendor CSS Files -->
    <?php require_once ABS_TEMPLATE_PATH . "/include/common_css.php";?>

</head>
<body>
    <?php require_once ABS_TEMPLATE_PATH . "/include/header.php";?>

<main class="w-100 pt-5" style="background-color: #fff;position: relative;z-index: 99;-webkit-transition: all .6s cubic-bezier(.77,0,.175,1);-moz-transition: all .6s cubic-bezier(.77,0,.175,1);transition: all .6s cubic-bezier(.77,0,.175,1);">

    <div class="container">

        <?php

        // $serviceLimit = '7';
        $category_id = 69;
        if($category_id){
            $displayContent = $managePost->getAllAsssocPostByPostId($category_id);

            // echo "<pre>";
            //     print_r($displayContent);
            // echo "</pre>";
            ?>
        <div class="row">
            <?php

                if($displayContent){ 

                $count =  count($displayContent);

                for($i=0; $i < $count; $i++){ 
                $postImageUrl = $uploadsImageUrl.$displayContent[$i]['post_type']."/".$displayContent[$i]['content_type']."/".$displayContent[$i]['content_link'];

                ?>
                    <div class="col-12 col-sm-3 col-md-3 col-lg-3 col-xl-3 col-xxl-3 mb-3 d-flex justify-content-center">
                        <div class="image-inner">
                            <div class="overflow-hidden">
                                <a class="m-0 custom-link" href="#">
                                    <img src="<?php echo $postImageUrl; ?>" alt="" style="height: 250px;width: 350px;">
                                </a>
                                <h5 class="my-3 ps-3"><?php echo $displayContent[$i]['post_name']; ?></h5>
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

</main>

    <section style="margin-bottom: 700px;"></section>

  <!-- ======= Footer ======= -->
  <?php require_once ABS_TEMPLATE_PATH . "/include/footer.php";?>
  <!-- End Footer -->

  <!-- Vendor JS Files -->
  <?php require_once ABS_TEMPLATE_PATH . "/include/common_js.php";?>

</body>
</html>