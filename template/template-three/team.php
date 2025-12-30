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
			<h1 title="<?php echo $cat_name;?>"><?php echo $cat_name; ?></h1><br>
			<!----<a title="<?php #echo $commonSeoString;?>" alt='Contact Us Now' class="cta-btn contactone" href="#">Contact us Now</a>--------->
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
						<li><a title="<?php echo $commonSeoString;?>" alt='Home' href="<?php echo $url; ?>">Home</a></li>
						<li><?php echo $title; ?></li>
					</ol>
				</div>

			</div>
		</section><!-- End Breadcrumbs Section -->

		<!-- ======= Team Section ======= -->
		<section id="team" class="team">
			<div class="container">

				<div class="section-title" data-aos="fade-in" data-aos-delay="50">
					<p><?php
					if (!empty(trim($catDescription))) {
						?>
						<?php echo html_entity_decode($catDescription); ?>
						<?php
					}
				?></p>
			</div>

			<div class="row">
				<?php
				$category_id = $managePost->getCategoryId($slug);
				if ($category_id) {
					$displayContentSubCat = $managePost->getSubCategoryInfoBycCatId($category_id);
					//var_dump($displayContentSubCat);exit;
					if ($displayContentSubCat) {
						foreach ($displayContentSubCat as $key => $displaySubCatInfo) {
							if($displaySubCatInfo['category_priority'] == 1){
								?>
								<div class="row">
									<?php
									$displayContent = $managePost->getAllPostByCategoryId($displaySubCatInfo['category_id']);
									if($displayContent)
									{ 
										foreach ($displayContent as $key => $displayInfo) {

											$postImageUrl = $uploadsImageUrl . $displayInfo['post_type'] . "/" . $displayInfo['content_type'] . "/" . $displayInfo['post_image'];
											$displayUrl = URL . $displayInfo['slug'];
											?>
											<div class="mx-auto  mb-5 col-4 stretched-link  ">
												<div class="member shadow" data-aos="fade-up">
													<div class="pic"><img src="<?php echo $postImageUrl; ?>" class="img-fluid" title="<?php echo $displayInfo['post_name'];?>" alt="<?php echo $displayInfo['post_name'];?>"></div>
													<div class="member-info">
														<h4 title="<?php echo $displayInfo['post_name'];?>"><a title="<?php echo $displayInfo['post_name'];?>" alt='<?php echo $displayInfo['post_name'];?>' data-value="<?php echo $displayInfo['post_id']; ?>" class="team_post_id" href="javascript:;"><?php echo $displayInfo['post_name']; ?></a></h4>
														<span><?php echo $displayInfo['short_discription']; ?></span>
														<!----<div class="social d-none">
															<a href=""><i class="bi bi-twitter"></i></a>
															<a href=""><i class="bi bi-facebook"></i></a>
															<a href=""><i class="bi bi-instagram"></i></a>
															<a href=""><i class="bi bi-linkedin"></i></a>
														</div>----->
													</div>
												</div>
											</div>
											<?php
										}
									}
									?>
								</div>
								<?php
							}else if($displaySubCatInfo['category_priority'] == 2){
								?>
								<div class="row">
									<?php
									$displayContent = $managePost->getAllPostByCategoryId($displaySubCatInfo['category_id']);
									if($displayContent)
									{ 
										foreach ($displayContent as $key => $displayInfo) {

											$postImageUrl = $uploadsImageUrl . $displayInfo['post_type'] . "/" . $displayInfo['content_type'] . "/" . $displayInfo['post_image'];
											$displayUrl = URL . $displayInfo['slug'];
											?>
											<div class="mx-auto  mb-5 col-4 stretched-link  ">
												<div class="member shadow" data-aos="fade-up">
													<div class="pic"><img title="<?php echo $displayInfo['post_name'];?>" alt="<?php echo $displayInfo['post_name'];?>" src="<?php echo $postImageUrl; ?>" class="img-fluid"></div>
													<div class="member-info">
														<h4 title="<?php echo $displayInfo['post_name'];?>"><a data-value="<?php echo $displayInfo['post_id']; ?>" title="<?php echo $displayInfo['post_name'];?>" alt='<?php echo $displayInfo['post_name'];?>' class="team_post_id" href="javascript:;"><?php echo $displayInfo['post_name']; ?></a></h4>
														<span><?php echo $displayInfo['short_discription']; ?></span>
														<div class="social d-none">
															<a title="" alt="" href=""><i class="bi bi-twitter"></i></a>
															<a title="" alt="" href=""><i class="bi bi-facebook"></i></a>
															<a title="" alt="" href=""><i class="bi bi-instagram"></i></a>
															<a title="" alt="" href=""><i class="bi bi-linkedin"></i></a>
														</div>
													</div>
												</div>
											</div>
											<?php
										}
									}
									?>
								</div>
								<?php
							}
						}
						}
						}
					?>
				</div>

			</div>
		</section><!-- End Team Section -->


	</main><!-- End #main -->
	
	<!-- ======= Content Filler Start======= -->
	<?php require_once ABS_TEMPLATE_PATH . "/content_filler.php";?>
	<!-- ======= Content Filler End======= -->


	<!-- Button trigger modal 
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
  Launch demo modal
</button>-->

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 title="<?php echo $commonSeoString;?>" class="modal-title" id="exampleModalLabel">Team Member Discription</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body" id="full_desc"> 
			</div>
      <!---<div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>----->
    </div>
  </div>
</div>
<!-- ======= Footer ======= -->
<?php require_once ABS_TEMPLATE_PATH . "/include/footer.php";?>
<!-- End Footer --> 
<a title="<?php echo $commonSeoString;?>" alt='' href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a> 
<!-- Vendor JS Files -->
<?php require_once ABS_TEMPLATE_PATH . "/include/common_js.php";?> 
<script type="text/javascript">
	var team_post_id;
	$(document).on("click",".team_post_id",function(e) {
		e.preventDefault();
		post_id = $(this).attr('data-value');

		$.ajax({
			type: "POST",
					url: "<?php echo $url;?>ajax/ajax_details.php", //action 
					headers: {
						'Access-Control-Allow-Origin': '*'
					},
					data: { 
						post_id: post_id//params
					},
					success: function(result) { 
					// console.log(result); 
					$("#full_desc").html(result); 
					$('#exampleModal').modal('show');
				},
			});
	});
</script>
</body> 
</html>