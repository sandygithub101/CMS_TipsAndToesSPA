<?php  
if (!empty($slug_one)) {
	$slug = $slug_one;
}
$category_info = $managePost->getCategoryInfoBySlug($slug);
//var_dump($category_info);
if($category_info)
{
	$cat_name = $category_info['category_name'];
	$tempUrl = $url."uploads/cat_img/".$category_info['cat_img'];
	$catDescription = htmlspecialchars_decode($category_info['category_description']);
}
else{
	$cat_name = "";
	$tempUrl = $template_url."assets/img/Banner5.jpg";
}
$title=$cat_name;
$keywords= $catDescription;
$description= $catDescription;
$pageImage= $tempUrl;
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
		.heading-testimonial{
			color: #f19b36;
			font-size: 20px;
		}
		.border-testimonial{
			border: solid 2px #f19b36 !important;
		}
		.card-header {
			border-bottom: 1px solid rgb(243, 157, 51) !important;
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


	h2 {
    text-align: center;
    position: relative;
    top: 30px;
    color: chocolate
}

.user {
    border-radius: 10px;
    background-color: white;
    display: inline-block;
    margin-left: 15px;
    box-shadow: 5px 5px 5px gray;
    top: 40px;
    left: 11%;
    padding: 10px;
text-align: justify;
border-left: 5px solid #0769ab;
}


.user:hover {
    background-color: #f19b36;
}


.user_img {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    position: relative;
    top: 10px;
    left: 33%
}

.name {
    font-size: 20px;
    font-weight: bold;
    color: #0769ab;
    text-align: center;
    position: relative;
    top: 15px
}

.location {
    font-size: 15px;
    font-weight: bold;
    color: #f19b36;
    text-align: center;
    position: relative;
    top: -5px
}

.cursor {
    font-size: 50px;
    color: #0769aa;
    margin-left: 10px;
    position: relative;
    top: -45px
}

.text {
    font-size: 18px;
    color: darkslategrey;
    margin-left: 25px;
    margin-right: 7px;
    position: relative;
    top: -115px
}
.user:hover .text{
    color: #fff;
}

.user:hover .name {
 color: #0769ab;
}

.user:hover .location{
    color: #0769ab;
}
@media only screen and (max-width: 1200px) {

  
}

@media only screen and (max-width: 880px) {

   .user3_img {
        height: 70px;
        width: 70px
    }

    .name,
    .location {
        font-size: 15px;
        position: relative;
        top: 10px
    }
}

@media only screen and (max-width: 653px) {

    
    h2 {
        font-size: 20px
    }
}

@media only screen and (max-width: 610px) {
    

    .user{
        display: block;
        margin-bottom: 20px
    }

    .user_img {
        position: relative;
        left: 42%;
        top: 10px
    }

    .name {
        position: relative;
        top: -7px
    }

    .location {
        position: relative;
        top: -20px
    }

    .cursor {
        position: relative;
        top: -75px
    }

    .text {
        position: relative;
        top: -155px
    }
}


@media only screen and (max-width: 300px) {

    .user_img {
        position: relative;
        left: 35%;
        height: 40px;
        width: 40px
    }
}

@media only screen and (max-width: 262px) {

   
}

@media only screen and (max-width: 213px) {

     #container {
        height: 3200px
    }
}

@media only screen and (max-width: 192px) {



    .cursor {
        margin-left: 2px
    }

    .text {
        margin-left: 10px
    }

    .user_img {
        position: relative;
        left: 22%
    }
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
			<!----<a title="<?php #echo $commonSeoString;?>" alt="Contact us Now" class="cta-btn contactone" href="#">Contact us Now</a>----->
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
					<h2 title=" <?php echo $commonSeoString;?>"><?php #echo $title;?></h2>
					<ol>
						<li><a title="<?php echo $commonSeoString;?>" alt="Home" href="<?php echo $url;?>">Home</a></li>
						<li><?php echo $title; ?></li>
					</ol>
				</div>

			</div>
		</section><!-- End Breadcrumbs Section -->

		<section class="inner-page">
			<div class="container">
				<div class="row loadContent">
					<?php
					$category_id = $managePost->getCategoryId($slug); 
					if($category_id)
					{        
						$displayContent = $managePost->getAllPostByCategoryId($category_id); 
						$categoryInfo = $managePost->getCategoryInfoBySlug($slug); 
						if($displayContent)
						{   
							foreach($displayContent as $key => $displayInfo)
							{ 
								$postImageUrl = $uploadsImageUrl.$displayInfo['post_type']."/".$displayInfo['content_type']."/".$displayInfo['post_image'];
								?>  
								<!---<div class="col-md-4 mb-4"> 
									<div class="card  shadow border border-testimonial"> 
										<?php #if(!empty($displayInfo['post_title'])){ ?>
											<div class="card-header">
												<div class="heading-testimonial text-center"><?php #echo $displayInfo['post_title']; ?></div>
											</div>
										<?php #} ?>
										<div class="card-body">  
											<?php 
											/*if(!empty($displayInfo['video_gallery_link'])){
												echo $helperClass->getEmbedLink($displayInfo['video_gallery_link']);
											}*/
											?>

											<p><?php #echo htmlspecialchars_decode($displayInfo['post_content']); ?></p> 
										</div>
										<?php #if(!empty($displayInfo['video_gallery_link'])){ ?>
											<div class="card-footer d-grid"> 
												<a href="<?php #echo $displayInfo['video_gallery_link']?>" target="_blank" class="btn btn-warning btn-block">Watch more</a>  
											</div>
										<?php #} ?>
									</div>
								</div> ---->
								<div class="col-md-4 mb-4 loadCard"> 
								<div class="user"> 
									<img class="user_img" src="<?php echo $postImageUrl;?>">
									<p class="name"><b><?php echo $displayInfo['post_name']; ?></b></p>
									<p class="location"><?php echo $displayInfo['post_title']; ?></p>

									<?php 
											if(empty($displayInfo['video_gallery_link'])){
												?>
												<div class="spacer10"></div>
												<div class="spacer10"></div>
												<p class="cursor">''</p>
												<?php
											}else{
												?>
												<div class="spacer50"></div>
												<div class="spacer50"></div>
												<?php
											}
											?>
									<div class="text">
										<?php 
											if(!empty($displayInfo['video_gallery_link'])){
												echo $helperClass->getEmbedLink($displayInfo['video_gallery_link']);
												?>
												<center class="my-4"><a href="<?php echo $displayInfo['video_gallery_link']?>" target="_blank" class="btn btn-warning btn-block">Watch more</a></center>
												<?php
											}else{
												echo htmlspecialchars_decode($displayInfo['post_content']);
											}
											?>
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
	</main>
	<!-- ======= Content Filler Start======= -->
	<?php require_once ABS_TEMPLATE_PATH . "/content_filler.php";?>
	<!-- ======= Content Filler End======= -->
	
	<?php require_once(ABS_TEMPLATE_PATH."/include/footer.php"); ?> 
	<?php require_once(ABS_TEMPLATE_PATH."/include/common_js.php"); ?>
	<script src="https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.min.js"></script>
	<script>
		$(document).ready(function(){
			var $grid = $('.loadContent').masonry({
				// options
				itemSelector: '.loadCard',
			}); 
		});
	</script>
	<script src="<?php echo $jsUrl; ?>common.js?ver=<?php echo (rand(1,6544));?>"></script>
	
</body>
</html>