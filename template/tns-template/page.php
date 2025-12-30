<?php 
	$title="Cosmic Spa";
	$keywords= "";
	$description= "";
	$pageImage= "";
	//require_once("include/cache.php");
?>
<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js"> <!--<![endif]-->
	<html lang="en" class="no-js">
		<head>
		
			
			<title>Plustech</title>
			<?php require_once(getcwd().'/'.$template_dir.'/'.$activeTemplate."/include/common_meta.php"); ?> 
			<!-- Bootstrap -->
			<?php require_once(getcwd().'/'.$template_dir.'/'.$activeTemplate."/include/common_css.php"); ?>
			
			
			<!-- form -->
			
			
			<link rel="stylesheet" href="<?php echo $cssUrl;?>styles.css?ver=<?php echo (rand(1,7646));?>">
			
			<!-- Facebook and Twitter integration -->
			<meta property="og:title" content=""/>
			<meta property="og:image" content=""/>
			<meta property="og:url" content=""/>
			<meta property="og:site_name" content=""/>
			<meta property="og:description" content=""/>
			<meta name="twitter:title" content="" />
			<meta name="twitter:image" content="" />
			<meta name="twitter:url" content="" />
			<meta name="twitter:card" content="" />
			
		</head>
		<body>
			
			<?php include ('include/header.php');?> 
			<div  class="spacer50"></div>
			<div  class="p-5" style="background-image:url('<?php echo $template_url;?>assets/img/Banner5.jpg');"  id="backgroundHlf">
				<div class="layer"></div>
				<div class="transbox">
					<center>
						<h1 class="text-white">
							Content Heading
						</h1>
					</center>
				</div>
			</div>
			<div class="container-fluid mt-5 mb-5"  >
				<div class="row">
				<div class="col-md-1"></div>
					<div class="col-md-8">
					<div class="a2a_kit a2a_kit_size_32 a2a_default_style" id="my_centered_buttons">
							<a class="a2a_dd" href="https://www.addtoany.com/share"></a>
							<a class="a2a_button_facebook"></a>
							<a class="a2a_button_twitter"></a>
							<a class="a2a_button_email"></a>
						</div>
						<div class="card text-justify p-4 mb-4">
							<h1>Why do we use it?</h1>
							<p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).</p>
							<h1>Where does it come from?</h1>
							<p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).</p>
							<h1>Where does it come from?</h1>
							<p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).</p>
							<h1>Where does it come from?</h1>
							<p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).</p>
							<!-- AddToAny BEGIN -->
							<div class="a2a_kit a2a_kit_size_32 a2a_default_style">
								<a class="a2a_dd" href="https://www.addtoany.com/share"></a>
								<a class="a2a_button_facebook"></a>
								<a class="a2a_button_twitter"></a>
								<a class="a2a_button_email"></a>
							</div>
							<!-- AddToAny END -->
						</div>
						<div class="swiper-container">
							<div class="swiper-wrapper">
								<div class="swiper-slide" style="background-image:url(<?php echo $template_url;?>assets/img/Banner4.jpg)"></div>
								<div class="swiper-slide" style="background-image:url(<?php echo $template_url;?>assets/img/Banner3.jpg)"></div>
								<div class="swiper-slide" style="background-image:url(<?php echo $template_url;?>assets/img/Banner2.jpg)"></div>
								<div class="swiper-slide" style="background-image:url(<?php echo $template_url;?>assets/img/Banner1.jpg)"></div>
							</div>
							<!-- Add Pagination -->
							<div class="swiper-pagination"></div>
							<!-- Add Arrows -->
							<div class="swiper-button-next"></div>
							<div class="swiper-button-prev"></div>
						</div>
					</div>
					
					<div class="col-md-3">
					<?php include('include/side_bar.php');?>
					</div>
					
				</div>
			</div>
			<?php include('include/footer.php');?>
			
			<?php require_once(getcwd().'/'.$template_dir.'/'.$activeTemplate."/include/footer.php"); ?> 
			<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
			<?php require_once(getcwd().'/'.$template_dir.'/'.$activeTemplate."/include/common_js.php"); ?>
			<!--<script src="//code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>-->
						
			<script>
				$(document).ready(function(){
					$(".owl-carousel").owlCarousel({loop:!0,margin:10,nav:!1,dots:!0,responsiveClass:!0,responsive:{0:{items:1},600:{items:3},1000:{items:4}}});
				});
				var swiper = new Swiper('.swiper-container', {
					effect: 'coverflow',
					grabCursor: true,
					centeredSlides: true,
					loop: true,
					slidesPerView: 'auto',
					coverflowEffect: {
						rotate: 50,
						stretch: 0,
						depth: 100,
						modifier: 1,
						slideShadows : true,
					},
					pagination: {
						el: '.swiper-pagination',
						clickable: true,
					},
					navigation: {
						nextEl: '.swiper-button-next',
						prevEl: '.swiper-button-prev',
					},
				});
			</script>
			<script>
				window.onscroll = function() {myFunction()};
				
				var header = document.getElementById("myHeader");
				var sticky = header.offsetTop;
				
				function myFunction() {
					if (window.pageYOffset > sticky) {
						header.classList.add("sticky-top");
						} else {
						header.classList.remove("sticky-top");
					}
				}
			</script>
		</body>
	</html>
