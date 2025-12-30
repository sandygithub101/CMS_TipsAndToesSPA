<?php

define('SITE_KEY', "6LcexVMlAAAAAM-DnWXzDNwmB_0Z3lnYmjegNDTF");
define('SECRET_KEY', "6LcexVMlAAAAAIZdTdmpVzU5hRw6i6IPgs2aDc3Z");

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

  <div class="wrapper">
    <div class="cover"></div>
    <!-- ======= Header ======= -->
    <?php require_once ABS_TEMPLATE_PATH . "/include/header.php";?>
    <!-- End Header -->
    <main class="w-100 pb-5" style="background-color: #fff;position: relative;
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
    <!-- ======= Breadcrumbs Section ======= -->
      <section class="breadcrumbs">
          <div class="container">
              <ol>
                <li><a title="<?php echo $commonSeoString;?>" alt="Home" href="<?php echo $url;?>">Home</a></li>
                <li><?php echo $title; ?></li>
              </ol>
              <h2 style="margin-top:5px!important;"><?php echo $title; ?></h2>  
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
  <section id="contact" class="contact">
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

    <div class="row px-2">

      <div class="col-lg-6 ">
        <?php
        $term_key = "map";
        $settings = $managePost->getOptionsByKey($term_key);
        $map = $settings['term_value'];
        ?>
        <iframe class="mb-4 mb-lg-0" src="<?php echo $map; ?>" frameborder="0" style="border:0; width: 100%; height: 384px;" allowfullscreen></iframe>
      </div>

      <div class="col-lg-6">
        <form id="contact-form" action="<?php echo $url; ?>source/contact_form.php" method="post" >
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
              <input type="text" class="form-control" name="mobile" id="mobile" placeholder="Mobile No" required>
            </div>
          </div>
          <div class="form-group mt-3">
            <textarea class="form-control rounded-0" name="message" rows="5" placeholder="Message" required></textarea>
          </div>
          <div class="my-3">
            <center>
              <div class="form-group">
               <div id="captchaField"   name="g-recaptcha-response" class="g-recaptcha" data-rule="required" data-msg="Please Captcha" required  ></div>
             </div>
             <br>
             <!-- <input type="hidden" name="type" value="1"> -->
             <input type="submit" type="submit" class="g-recaptcha" 
                    data-sitekey="6LcexVMlAAAAAM-DnWXzDNwmB_0Z3lnYmjegNDTF" 
                    data-callback='onSubmit' 
                    data-action='submit'  name="submit" class="btn btn-sm btn-primary" disabled id="submitBtn" value="Contact us">
                   
             <!-- <div class="eh-item-inner">
              <div class="eh-item-content eh-custom-2261" style="padding: 6% 0 0 5.5%">

                <button type="submit" class="g-recaptcha" 
                    data-sitekey="6LcexVMlAAAAAM-DnWXzDNwmB_0Z3lnYmjegNDTF" 
                    data-callback='onSubmit' 
                    data-action='submit' 
                    id="submitBtn" 
                    href="<?php #echo $postUrl; 
                    ?>" 
                    style="color: #c67a47;font-size: 11px;font-weight: 400" 
                    class="btn-1 btn-1-medium btn-1-discontinuous btn-1-">

									<span class="btn-1-text"> Submit </span>
									<span class="disc-btn-1 disc-btn-1-top-left"></span>
									<span class="disc-btn-1 disc-btn-1-top-right"></span>
									<span class="disc-btn-1 disc-btn-1-right"></span>
									<span class="disc-btn-1 disc-btn-1-bottom-right"></span>
									<span class="disc-btn-1 disc-btn-1-bottom-left"></span>
									<span class="disc-btn-1 blob-btn-1-left"></span>

                </button> -->

              </div>
            </div>
          </center>
        </div>
      </form>
    </div>

  </div>

</div>
</section><!-- End Contact Section --> 
</main>
</div>

<section style="margin-bottom:638px;"> </section>
<!-- ======= Footer ======= -->
<a title="<?php echo $commonSeoString;?>" alt="" href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>


<?php require_once ABS_TEMPLATE_PATH . "/include/footer.php";?>
<!-- End Footer -->

<!-- Vendor JS Files -->
<?php require_once ABS_TEMPLATE_PATH . "/include/common_js.php";?>

<script src="//www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit"></script>


<script type="text/javascript">
  $(function () {
   $('#contact-form').parsley().on('field:validated', function() {
    var ok = $('.parsley-error').length === 0;
    $('.bs-callout-info').toggleClass('hidden', !ok);
    $('.bs-callout-warning').toggleClass('hidden', ok);
  });
 });
</script>

<script type="text/javascript">


  function onSubmit(token) {
      document.getElementById("contact-form").submit();
    }

  var onloadCallback = function() {

		grecaptcha.render('captchaField', {
			'sitekey' : '<?php echo SITE_KEY;?>',
			'callback' : function(response) {
				$("#submitBtn").removeAttr("disabled");
			}
		});

	};  

</script>
</body>

</html>
<!-- 

https://www.google.com/maps/embed?pb=!1m23!1m12!1m3!1d55994.007880973615!2d77.10626229051977!3d28.700847491925057!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m8!3e6!4m5!1s0x390d03d13f7aa12d%3A0xe8f6573910a4d292!2sDR.%20Arun%20Gupta%2C%20BP-33%2C%20Pitampura%2C%20New%20Delhi%2C%20Delhi%20110034!3m2!1d28.7008537!2d77.1412829!4m0!5e0!3m2!1sen!2sin!4v1657086064021!5m2!1sen!2sin -->