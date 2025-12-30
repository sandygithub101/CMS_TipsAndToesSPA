<?php 
//echo $url;
$category_slug = $slug_one;
$postInfo = $managePost->getAllPostByCategorySlugDetails($category_slug);
if($postInfo)
{
	$cat_name = $postInfo['post_title'];
	$catDescription = htmlspecialchars_decode($category_info['post_content']);
	$tempUrl = $uploadsImageUrl.$postInfo['post_type']."/".$postInfo['content_type']."/".$postInfo['post_image'];
}
else
{
	$cat_name = "";
	$tempUrl = $template_url."assets/img/Banner5.jpg";
} 
$title=$cat_name;
$keywords= $catDescription;
$description= $catDescription;
$pageImage= $tempUrl;
	$album =0; //if album is active
	?>

	<!DOCTYPE html>
	<!--[if gt IE 8]><!--> <html class="no-js"> <!--<![endif]-->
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
				<h1 title="<?php echo $cat_name;?> <?php echo $commonSeoString;?>"><?php echo $cat_name; ?></h1><br>
				<!---------<a title=" <?php #echo $commonSeoString;?>" alt='Contact' class="cta-btn contactone" href="#">Contact us Now</a>------------>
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
							<li><a title="Home" alt='Home' href="<?php echo $url;?>">Home</a></li>
							<li><a title="<?php echo $slug;?>" alt='<?php echo $slug;?>' href="<?php echo $url.$slug;?>"><?php echo $slug;?></a></li>
							<li><?php echo $title; ?></li>
						</ol>
					</div>

				</div>
			</section><!-- End Breadcrumbs Section -->

			<section class="inner-page">
				<div class="container">
					<div class="row"> 
						<div class="col-md-12"> 
							<div class="card"> 
								<div class="card-body"> 

									<?php 
									if($album){
										?>
										<div class="swiper-container">
											<div class="swiper-wrapper">
												<div class="swiper-slide" style="background-image:url(https://www.tzisolutions.com/demos/plustech/7/img/Banner4.jpg)"></div>
												<div class="swiper-slide" style="background-image:url(https://www.tzisolutions.com/demos/plustech/7/img/Banner3.jpg)"></div>
												<div class="swiper-slide" style="background-image:url(https://www.tzisolutions.com/demos/plustech/7/img/Banner2.jpg)"></div>
												<div class="swiper-slide" style="background-image:url(https://www.tzisolutions.com/demos/plustech/7/img/Banner1.jpg)"></div>
											</div> 

											<div class="swiper-pagination"></div> 
											<div class="swiper-button-next"></div>
											<div class="swiper-button-prev"></div>
										</div>
										<?php 
									}
									else if(!empty($tempUrl)){
										?>
										<div class="mb-3 d-none" > 
											<center><img title="<?php echo $commonSeoString;?>" alt="image" src="<?php echo $tempUrl;?>" class="mx-auto postImage shadow"></center>
										</div>
									<?php } ?> 
									<div class="pb-3 d-none ">
										<div class=" a2a_kit a2a_kit_size_32 a2a_default_style" id="my_centered_buttons" data-a2a-title="<?php echo $cat_name; ?>">

											<a class="a2a_button_email" alt="" title="share with Email"></a>
											<a class="a2a_button_facebook" alt="" title="share with facebook"></a>
											<a class="a2a_button_linkedin" alt="" title="share with linkeidn"></a>
											<a class="a2a_button_whatsapp" alt="" title="share with whatssapp"></a> 
											<a class="a2a_button_tumblr" alt="" title="share with tumblr"></a>
											<a class="a2a_dd" alt="" title="" href="https://www.addtoany.com/share"></a>
										</div>
									</div>
									<div class="card border-0 text-justify px-md-4 px-sm-1" id="postDescription">
										<?php echo $postInfo['post_content']; ?>

									</div>  
								</div> 
							</div> 
						</div>  
					</div>
				</div>
			</section>
		</main>
		<!-- ======= Content Filler Start======= -->
	<?php require_once ABS_TEMPLATE_PATH . "/content_filler.php";?>
	<!-- ======= Content Filler End======= -->
	
		<?php require_once(ABS_TEMPLATE_PATH."/include/footer.php"); ?> 
		<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
		<?php require_once(ABS_TEMPLATE_PATH."/include/common_js.php"); ?> 
		<script src="<?php echo $jsUrl; ?>common.js?ver=<?php echo (rand(1,6544));?>"></script>
	</body>
	</html>