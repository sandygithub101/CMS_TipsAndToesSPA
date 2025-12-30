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
    <!----<a title="<?php #echo $commonSeoString;?>" alt="Contact Us Now" class="cta-btn" href="#">Contact us Now</a>----->
  </div>
  
</div>
<main id="main-page">

  <!-- ======= Breadcrumbs Section ======= -->
  <section class="breadcrumbs">
    <div class="container">

      <div class="d-flex justify-content-between align-items-center">
        <h2 title="<?php echo $commonSeoString;?>"><?php #echo $title;?></h2>
        <ol>
          <li><a title="<?php echo $commonSeoString;?>" alt="Home" href="<?php echo $url;?>">Home</a></li>
          <li><?php echo $title; ?></li>
        </ol>
      </div>

    </div>
  </section><!-- End Breadcrumbs Section -->

  <div class="row mt-2 mb-2">
    <div class="col-md-2"></div>
    <div class="col-md-8">
     <?php
     if (isset($_GET['status']) && !empty($_GET['status'])) {
      $status = $_GET['status'];
      if ($status == 1) {?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
          <strong>Thank you for contacting us!</strong>  We will contact you as soon as possible.
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php } else if ($status == 2) {?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
          <strong>Note!</strong> Something Went Please Try Again.
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php	} else if ($status == 3) {?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
          <strong>Holy guacamole!</strong> You should check in on some of those fields below.
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php	}
    }
    ?>
  </div>
  <div class="col-md-2"></div>
</div>

<!-- ======= Contact Section ======= section-bg -->
<section id="contact" class="contact ">
  <div class="container" data-aos="fade-up">

    <div class="section-title">
      <p>
        <?php
        if (!empty(trim($catDescription))) {
          echo html_entity_decode($catDescription);
        }
      ?></p>
    </div>

    <div class="row mt-5">
      <div class="col-lg-6">
        <div class="info-box mb-4">
          <i class="bx bx-map"></i>
          <h3 title="<?php echo $commonSeoString;?>">Our Address</h3>
          <p><?php if (isset($lang)) {echo $lang['lang']['address'];} else {echo "";}?><?php $term_key = "address";
          $settings = $managePost->getOptionsByKey($term_key);
          echo htmlspecialchars_decode($settings['term_value']);?></p>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="info-box  mb-4">
          <i class="bx bx-envelope"></i>
          <h3 title="<?php echo $commonSeoString;?>">Email Us</h3>
          <p><?php if (isset($lang)) {echo $lang['lang']['email'];} else {echo "";}?>
          <?php
          $term_key = "email";
          $settings = $managePost->getOptionsByKey($term_key);
          $email = explode(",", $settings['term_value']);
          foreach ($email as $key => $mail) {
            echo '<a title="'.$commonSeoString.'" alt="mail" class="text-secondary" href="mailto:' . $mail . '"><b>' . $mail . '</b></a><br>';
          }?>
        </p>
      </div>
    </div>

    <div class="col-lg-3 col-md-6">
      <div class="info-box  mb-4">
        <i class="bx bx-phone-call"></i>
        <h3 title="<?php echo $commonSeoString;?>">Call Us</h3>
        <p><?php if (isset($lang)) {echo $lang['lang']['phone'];} else {echo "";}?>
        <?php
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
      <form action="<?php echo $url; ?>source/contact_form.php" method="post" >
        <div class="row">
          <div class="col-md-6 form-group">
            <input type="text" name="first_name" class="form-control" id="first_name" placeholder="First Name" required>
          </div>
          <div class="col-md-6 form-group mt-3 mt-md-0">
            <input type="text" class="form-control" name="last_name" id="last_name" placeholder="Last Name" required>
          </div>
        </div>
        <div class="row mt-3">
          <div class="col-md-6 form-group">
            <input type="email" name="email" class="form-control" id="email" placeholder="Email" required>
          </div>
          <div class="col-md-6 form-group mt-3 mt-md-0">
            <input type="number" class="form-control" name="mobile" id="mobile" placeholder="Mobile No" required>
          </div>
        </div>
        <div class="form-group mt-3">
          <textarea class="form-control" name="message" rows="5" placeholder="Message" required></textarea>
        </div>
        <div class="my-3">
          <center>
            <div class="form-group">
             <div id="captchaField"   name="g-recaptcha-response" class="g-recaptcha" data-rule="required" data-msg="Please Captcha"required  ></div>
           </div>
           <br>
           <input type="hidden" name="type" value="1">
           <input type="submit" name="submit" class="btn btn-primary" disabled id="submitBtn" value="Contact us">
         </center>
       </div>
     </form>
   </div>

 </div>

</div>
</section><!-- End Contact Section -->

</main><!-- End #main -->
<!-- ======= Content Filler Start======= -->
  <?php require_once ABS_TEMPLATE_PATH . "/content_filler.php";?>
  <!-- ======= Content Filler End======= -->
<!-- ======= Footer ======= -->
<?php require_once ABS_TEMPLATE_PATH . "/include/footer.php";?>
<!-- End Footer -->

<a title="<?php echo $commonSeoString;?>" alt="" href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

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
<script type="text/javascript">
  var onloadCallback = function() {
   grecaptcha.render('captchaField', {
    'sitekey' : '6Lfg0QYcAAAAAAlG2C5lJI2G9O6nRAGdzPFiysCm',
    'callback' : function(response) {
     $("#submitBtn").removeAttr("disabled");
   }
 });
 };
</script>
<script>
  $(document).ready(function(){
   var onloadCallback = function(response) {
    statusCaptcha = 1;
    captchaResponse = response;
						//alert(captchaResponse);
					};
        });
      </script>
    </body>

    </html>