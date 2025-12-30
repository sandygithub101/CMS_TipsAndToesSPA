<?php 
$category_slug = $slug_one;
// echo $category_slug;exit;
$postInfo = $managePost->getPageDetailBySlug($category_slug);
// var_dump($postInfo);
if($postInfo)
{ 
	$cat_name = $postInfo[0]['post_title'];
	$catDescription = htmlspecialchars_decode($postInfo[0]['post_content']);
	$tempUrl = $uploadsImageUrl.$postInfo[0]['post_type']."/".$postInfo[0]['content_type']."/".$postInfo[0]['post_image'];
}
else
{
	$cat_name = "";
	$tempUrl = $template_url."assets/img/Banner5.jpg";
	$catDescription = "";
} 
$title=$cat_name;
$keywords= $cat_name;
$description= $cat_name;
$pageImage= $tempUrl;
?>
<!DOCTYPE html>
<html lang="en" class="no-js">
<head>

	<title><?php echo $title; ?></title>

	<?php require_once(ABS_TEMPLATE_PATH."/include/common_meta.php");?>

  	<!-- Vendor CSS Files -->
  	<?php require_once ABS_TEMPLATE_PATH . "/include/common_css.php";?> 

  </head>
  <body>
  	<div class="wrapper">
  		<div class="cover"></div>
  		<?php require_once ABS_TEMPLATE_PATH . "/include/header.php";?>
  		<main class="w-100" style="z-index:99;background-color: #fff;position: relative;
  		-webkit-transition: all .6s cubic-bezier(.77,0,.175,1);
  		-moz-transition: all .6s cubic-bezier(.77,0,.175,1);transition: all .6s cubic-bezier(.77,0,.175,1);">
  		<section class="container-fluid p-0">

  			<div class="title-holder centered-type title-va-header-bottom has-bg-image bg-parallax" style="height: 510px; background-image: url(<?php echo $tempUrl; ?>); background-position: center -145.656px;background-size: cover;" data-height="510">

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
        </section>
        <!-- ======= Breadcrumbs ======= -->
        <section id="breadcrumbs" class="breadcrumbs">
        	<div class="container">
        		<ol>
        			<li><a title="<?php echo $commonSeoString;?>" alt='Home' href="<?php echo $url; ?>">Home</a></li>
        			<li><?php echo $slug; ?></li>
        			<li><?php echo $title; ?></li>
        		</ol>
        		<h2 style="margin-top:5px!important;"><?php echo $title; ?></h2>
        	</div>
        </section><!-- End Breadcrumbs -->
        <section class="inner-page">
        	<div class="container">
        		<div class="row">
        			<div class="col-md-12">
        				<?php
        				if (!empty(trim($catDescription))){
        					echo $catDescription;
        				}
        				?>
        			</div>
        		</div> 
        	</div>
        </section>
    </main> 
</div>

<section style="margin-bottom: 638px;">

</section>

<!-- ======= Footer ======= -->
<?php require_once ABS_TEMPLATE_PATH . "/include/footer.php";?>
<!-- End Footer -->

<!-- Vendor JS Files -->
<?php require_once ABS_TEMPLATE_PATH . "/include/common_js.php";?>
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
