
<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Coming Soon...</title>
		<?php require_once(ABS_TEMPLATE_PATH."/include/common_meta.php"); ?> 
		<meta content='text/html; charset=UTF-8' http-equiv='Content-Type'/>
		<!-- Bootstrap -->
		<?php require_once(ABS_TEMPLATE_PATH."/include/common_css.php"); ?>
		<style>
  .text-quote{
   line-height: 1.6;
 }
 .text-quote > u {
  border-bottom: 5px solid #fff;
  padding: 0 0 0px;
}

.whyBox{
  color:#333;
  font-size:16px;
  padding:10px;
  border:2px dotted <?php echo $black; ?>;
}
.pitchLine{
  color:#fff;
  text-shadow: 0px 0px 10px <?php echo $mainColor; ?>;
}
.bg-dark{
  background-color:<?php echo $mainColor; ?>!important;
  padding: 20px;
  font-size:14px;
  color: #fff;
  z-index:1;
}

.block-why{
  background-color:<?php echo $black; ?>;
  color:#fff;
}

.blackBg{
  background-color:<?php echo $black; ?>;
  opacity:0.9;
  color:#fff;
  height:auto;
  overflow:hidden ;
  padding:20px;
  -webkit-box-shadow: 2px 2px 36px 17px rgba(0,0,0,0.75);
  -moz-box-shadow: 2px 2px 36px 17px rgba(0,0,0,0.75);
  box-shadow: 2px 2px 36px 17px rgba(0,0,0,0.75);
}
.navbar-inverse {
  background-color: <?php echo $black; ?>;
  border-color: <?php echo $black; ?>;
  color: #fff;
}
section.pricing { 
  background: <?php echo $black; ?>;
  background-size: cover;
  background-attachment: fixed;
  margin-top:48px;
  margin-bottom:48px;
}
.navbar-inverse .navbar-brand , .navbar-nav > li > a , .navbar-inverse .navbar-nav > li > a{
  color: <?php echo $textColor; ?>;
}
.footer-fixed-bottom {
  display:block;
  width:100%;
  position: fixed;
  bottom: 0%; 
  background-color: <?php echo $mainColor; ?>;//#343a40;
  opacity: 1;
  font-size:16px;
  color: <?php echo $textColor; ?>;
  padding:5px;
  text-align:center;
  height:50px;
  border-top: 1px dotted #2b2d6e;
}
.footer-center-text > a{
  color: <?php echo $textColor; ?>;
}
.footer-center-text{
  top: 50%;
  position: absolute;
  left: 50%;
  color: <?php echo $textColor; ?>;
  cursor:pointer;
  transform: translate(-50%,-50%);
}
</style>
	</head>
	<body>
		<?php require_once(ABS_TEMPLATE_PATH."/include/header.php"); ?>  
		<div  class="spacer50"></div>
			<?php 
				//var_dump($slug);
				if(!empty($slug)){
				$category_info = $managePost->getCategoryInfoBySlug($slug);
				}
				else{
				$category_info = false;
				}
				if($category_info)
				{
					$cat_name = $category_info['category_name'];
					$tempUrl = $url."uploads/cat_img/".$category_info['cat_img'];
				}
				else{
					$cat_name = "Coming Soon";
					$tempUrl = $template_url."assets/img/Banner5.jpg";
				} 
			?>
			<div  class="p-5" style="background-image:url('<?php echo $tempUrl; ?>');"  id="backgroundHlf">
				<div class="layer circulatFix"></div>
				<div class="transbox">
					<h1 class="ml-5 mt-5" ><?php echo $cat_name;?></h1>
				</div>
				 <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"   viewBox="0 0 1920 176" enable-background="new 0 0 1920 176" xml:space="preserve">  <image id="image0" width="1920" height="176" x="0" y="0"
    href="data:image/png;base64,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
    QmCC" />
    </svg>
			</div>
			<div class="container-fluid">
			<div class="row">
				<div class="col-md-12 height" id="target">
						<img style="height: 100%; width: 100%;" src="/template/template-three/assets/img/team/2.png"> 
				</div>
				<div class="col-md-3">
					<?php require_once(ABS_TEMPLATE_PATH."/include/side_bar.php"); ?>
				</div>
			</div> 
		</div>  
		<?php require_once(ABS_TEMPLATE_PATH."/include/footer.php"); ?> 
		<?php require_once(ABS_TEMPLATE_PATH."/include/common_js.php"); ?>
			<script>
				$(document).ready(function(){
					AOS.init();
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

		</body>
</html>									