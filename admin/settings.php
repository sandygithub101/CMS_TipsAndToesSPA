<?php
include "../include/common.php";
include "include/check_session_dashboard.php"; 
include "../libs/ManagePost.php"; 
$managePost =  new ManagePost($conn,$clean,$helperClass);

$title = "Config Page";
$keywords = "";
$description = "";
$pageImage = "";
?>
<!DOCTYPE html>
<html lang="en">
<title><?php echo $title; ?></title>
<head>
	<?php include "include/common_meta.php";?>

	<!-- Custom styles for this template-->
	<?php include "include/common_css.php";?>
	<style>
	.box
	{
		width:100%;
		max-width:600px;
		background-color:#f9f9f9;
		border:1px solid #ccc;
		border-radius:5px;
		padding:16px;
		margin:0 auto;
	}
	input.parsley-success,
	select.parsley-success,
	textarea.parsley-success {
		color: #468847;
		background-color: #DFF0D8;
		border: 1px solid #D6E9C6;
	}

	input.parsley-error,
	select.parsley-error,
	textarea.parsley-error {
		color: #B94A48;
		background-color: #F2DEDE;
		border: 1px solid #EED3D7;
	}

	.parsley-errors-list {
		margin: 2px 0 3px;
		padding: 0;
		list-style-type: none;
		font-size: 0.9em;
		line-height: 0.9em;
		opacity: 0;

		transition: all .3s ease-in;
		-o-transition: all .3s ease-in;
		-moz-transition: all .3s ease-in;
		-webkit-transition: all .3s ease-in;
	}

	.parsley-errors-list.filled {
		opacity: 1;
	}

	.parsley-type, .parsley-required, .parsley-equalto{
		color:#ff0000;
	}

</style>
</head>

<body id="page-top">

	<?php include "include/nav_bar.php";?>

	<div id="wrapper">

		<?php include "include/side_bar.php";?>

		<div id="content-wrapper">

			<div class="container">

				<div class="row">
					<div class="col-md-2">

					</div>
					<div class="col-md-8">
						<?php 
						$term_key_address = "address"; $address = $managePost->getOptionsByKey($term_key_address);
						$term_key_welcome_msg = "welcome_msg"; $welcome_msg = $managePost->getOptionsByKey($term_key_welcome_msg);
						$term_key_welcome_sub_msg = "welcome_sub_msg"; $welcome_sub_msg = $managePost->getOptionsByKey($term_key_welcome_sub_msg);

						$term_key_description = "description"; $description = $managePost->getOptionsByKey($term_key_description);
						$term_key_phone = "phone"; $phone = $managePost->getOptionsByKey($term_key_phone);
						$term_key_email = "email"; $email = $managePost->getOptionsByKey($term_key_email);
						$term_key_twitter = "twitter"; $twitter = $managePost->getOptionsByKey($term_key_twitter);
						$term_key_facebook = "facebook"; $facebook = $managePost->getOptionsByKey($term_key_facebook);
						$term_key_whatsapp = "whatsapp"; $whatsapp = $managePost->getOptionsByKey($term_key_whatsapp);
						$term_key_telegram = "telegram"; $telegram = $managePost->getOptionsByKey($term_key_telegram);
						$term_key_linkedin = "linkedin"; $linkedin = $managePost->getOptionsByKey($term_key_linkedin);
						$term_key_instagram = "instagram"; $instagram = $managePost->getOptionsByKey($term_key_instagram);
						$term_key_google = "google"; $google = $managePost->getOptionsByKey($term_key_google);
						$term_key_main_video_link = "main_video_link"; $main_video_link = $managePost->getOptionsByKey($term_key_main_video_link);
						$term_key_page_title = "page_title"; $page_title = $managePost->getOptionsByKey($term_key_page_title);
						
						$term_key_main_tag_line = "main_tag_line"; $main_tag_line = $managePost->getOptionsByKey($term_key_main_tag_line);

						$term_key_keyword = "keyword"; $keyword = $managePost->getOptionsByKey($term_key_keyword);
						$term_key_logo = "logo"; $logo = $managePost->getOptionsByKey($term_key_logo);
						$term_key_map = "map"; $map = $managePost->getOptionsByKey($term_key_map);
						$term_key_marquee = "marquee"; $marquee = $managePost->getOptionsByKey($term_key_marquee);
						$term_key_display_content_one = "display_content_one"; $display_content_one = $managePost->getOptionsByKey($term_key_display_content_one);
						$term_key_display_content_two = "display_content_two"; $display_content_two = $managePost->getOptionsByKey($term_key_display_content_two);
						$term_key_display_content_three = "display_content_three"; $display_content_three = $managePost->getOptionsByKey($term_key_display_content_three);
						$term_key_inner_page_content_fill_first = "inner_page_content_fill_first"; $inner_page_content_fill_first = $managePost->getOptionsByKey($term_key_inner_page_content_fill_first);
						$term_key_inner_page_content_fill_two = "inner_page_content_fill_two"; $inner_page_content_fill_two = $managePost->getOptionsByKey($term_key_inner_page_content_fill_two);
						$term_key_block_two_image = "block_two_image"; $block_two_image = $managePost->getOptionsByKey($term_key_block_two_image);
						include (ACTIVE_TEMPLATE_DIR."admin/template_settings.php"); ?>
					</div>
					<div class="col-md-2"></div>
				</div>

				<div class="spacer100"></div>
				<div class="clearfix"></div>

			</div>
			<div class="clearfix"></div>
			<?php include "include/footer.php";?>
		</div>
		<!-- /.container-fluid -->

	</div>
	<!-- /.content-wrapper -->

</div>
<!-- /#wrapper -->

<!-- Custom scripts for all pages-->

<?php include "include/common_js.php";?>
<script src="//cdnjs.cloudflare.com/ajax/libs/parsley.js/2.9.0/parsley.min.js"></script>
<script type="text/javascript">
	$('#regform').parsley();

</script>

</body>
</html>