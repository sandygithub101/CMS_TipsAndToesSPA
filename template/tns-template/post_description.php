<?php 
$category_slug = $slug_one;
$postInfo = $managePost->getAllPostByCategorySlugDetails($category_slug);
if($postInfo)
{ 
	$cat_name = $postInfo['post_title'];
	$catDescription = htmlspecialchars_decode($postInfo['post_content']);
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
  		<main class="w-100" style="z-index:99;margin-bottom:542px;background-color: #fff;position: relative;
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
        		if (!empty(trim($description))){
        			echo $description;
        		}
        		?>
        			</div>
        		</div> 
        	</div>
        </section>

    </main>
</div>

<!-- ======= Footer ======= -->
<?php require_once ABS_TEMPLATE_PATH . "/include/footer.php";?>
<!-- End Footer -->

<!-- Vendor JS Files -->
<?php require_once ABS_TEMPLATE_PATH . "/include/common_js.php";?>

<script>


</script>

</body>

</html>