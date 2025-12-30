<?php
include "../include/common.php";
$title = $adminTitle;
$keywords = "";
$description = "";
$pageImage = "";
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<?php include "include/common_meta.php";?>

	<!-- Custom styles for this template-->
	<?php include "include/common_css.php";?>
</head>

<body id="page-top">

	<?php include "include/nav_bar.php";?>

	<div id="wrapper">

		<?php include "include/side_bar.php";?>

		<div id="content-wrapper">

			<div class="container">



				<div class="row"> 
					<div class="col-md-12">
						<form action="source/add_create_faq.php" method="post" enctype="multipart/form-data">
							<?php
							if (isset($_GET["status"])) {
								$status = $_GET["status"];
								if ($status == 1) {
									?>
									<div class="alert alert-info alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<strong></strong>faq succesfully added.
									</div>
									<?php
								} else if ($status == 2) {
									?>
									<div class="alert alert-danger alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										something went wrong...
									</div>
									<?php
								} else if ($status == 3) {
									?>
									<div class="alert alert-danger alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										Please upload only image file.
									</div>
									<?php
								} else if ($status == 7) {
									?>
									<div class="alert alert-danger alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										File not moved in appropriate folder.
									</div>
									<?php
								}
								if ($status == 6) {
									?>
									<div class="alert alert-danger alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										Please upload file only valid format.
									</div>
									<?php
								}
							}
							?>
							<div class="spacer20"></div>
							<div class="well">
								<div class="page-header">Add FAQ</div>
								<!----<div class="container">
									<div class="row">
										<div class="float-right">
											<button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#mediaModal">
												<i class="fas fa-plus-square"></i>&nbsp;&nbsp;Select Media
											</button>
										</div>
									</div>
								</div>----->
								<div class="row">
									<div class="col-md-8">
										<div class="card bg-white p-3">
											<div class="row">
												<div class="col-md-6">
													<div class="form-group">
														<label>Faq Name</label>
														<input type="text" name="name" class="form-control" required>
													</div>
												</div>

												<div class="col-md-6">
													<div class="form-group">
														<label>Faq Title </label>
														<input type="text" name="post_title" class="form-control">
													</div>
												</div>

												<div class="col-md-12">
													<div class="form-group">
														<label>Short Discription</label>
														<textarea class="form-control" name="short_discription" rows="3"></textarea>
													</div>
												</div>
												<div class="col-md-12">
														<div class="form-group">
															<label>Faq Description </label>
															<textarea name="description" style="width:100%;" id="description" class="ckeditor" value="">
																<?php echo htmlspecialchars_decode($description); ?>
															</textarea>
														</div>
													</div>
												<div class="row p-3"> 
													<div class="col-md-12 d-none">
														<div class="form-group">
															<label>Faq Image</label>
															<input type="file" name="post_content_image" class="form-control">
														</div>
													</div>
													<div class="col-md-12 d-none">
														<div class="form-group">
															<label>YouTube Video Link(optional)</label>
															<input type="url" name="media_link" class="form-control">
														</div>
													</div>
												</div>

												<div class="col-md-12" id="audio">
													<div class="form-group">
														<label>Post Audio</label>
														<input type="file" name="post_audio[]" multiple class="form-control">
													</div>
												</div> 
 
													<div class="col-md-6 video">
														<div class="form-group">
															<label>Post Video</label>
															<input type="file" name="post_video[]" multiple class="form-control">
														</div>
													</div>
													<div class="col-md-6 video">
														<div class="form-group">
															<label>Post Video Link</label>
															<input type="text" name="post_video_link" class="form-control">
														</div>
													</div> 
 
													<div class="col-md-12" id="image">
														<div class="form-group">
															<label>Post Image</label>
															<input type="file" name="post_image[]" multiple class="form-control">
														</div>
													</div> 
 
													<div class="col-md-12" id="document">
														<div class="form-group">
															<label>Post Document</label>
															<input type="file" name="post_documnet[]" multiple class="form-control">
														</div>
													</div> 
											</div>
										</div>
										<!--------------------------third card------------------------->
										<!--------------------------third card------------------------->
										<!----<div class="card bg-white p-3 mt-4">
											<div class="row"> 
												<div class="col-md-12">
													<button class="btn btn-sm btn-primary addFieldButton pull-right">Add New &nbsp; <span style="font-size:16px; font-weight:bold;">+ </span></button>
												</div>
											</div>
											<div class="row"> 
												<div class="col-md-6">
													<div class="form-group">
														<label>Key</label>
														<input type="text" name="key[]" value=" " class="form-control" id="key" required>
													</div>
												</div> 
												<div class="col-md-6">
													<div class="form-group">
														<label>Value</label>
														<input type="text" name="value[]" value=" " class="form-control" id="value" required>
													</div>
												</div> 
											</div>  
											<div class="formBoxArea">
												<hr>
											</div>
										</div>----->
										<!--------------------------third card end------------------------->
										<!--------------------------third card end------------------------->
									</div>
									<!------------------------second card---------------------->
									<!------------------------second card---------------------->
									<div class="col-md-4">
										<input type="hidden" name="post_type" value="post"> 
												<input type="hidden" name="content_type" value="descriptive"> 
												<input type="hidden" name="in_category" value="21"> 
												<input type="hidden" name="template_type" value="category_description.php"> 
												<input type="hidden" name="parent_post" value=""> 
												<input type="hidden" name="associated_gallery" value="default"> 
												<input type="hidden" name="post_keyword" value=""> 
												<input type="hidden" name="lang" value="en"> 
												<input type="hidden" name="in_menu" value="0"> 
												<input type="hidden" name="featuredImage" value=""> 
										<div class="card bg-white p-3">
											<div class="row">
												<div class="col-md-12">
													<div class="form-group">
														<label>Priority</label>
														<input type="number" name="priority" class="form-control">
													</div>
												</div>
												<div class="col-md-12"><hr></div>
												<div class="col-md-8">
													<div class="form-group">
														<label>Post Status</label> <br>
														<input type="radio" name="status" value="1" required>&nbsp;Visible&nbsp;&nbsp;
														&nbsp;<input type="radio" name="status" value="0" required>Unvisible&nbsp;
													</div>
												</div>  
												<div class="col-md-12"><hr></div>
												<div class="col-md-12 ">
													<div class="form-group float-right">
														<button type="submit" value="Submit" name="submit" class="btn btn-md btn-primary"><i class='fas fa-sign-in-alt'></i>&nbsp;&nbsp;Submit</button>
													</div>
												</div>
											</div>
										</div>
									</div>
									<!------------------------second card end---------------------->
									<!------------------------second card end---------------------->
								</div>
							</div>
						</form>
					</div> 
				</div>
			</div>
			<div class="clearfix"></div>

		</div>
		<!-- /.container-fluid -->

	</div>
	<!-- /.content-wrapper -->

	<!-- /#wrapper -->


	<!-- Custom scripts for all pages-->


	<?php include "include/add_media_filter.php";?>
	<?php include "include/common_js.php";?>
	<script src="//cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.0/clipboard.min.js"></script>
	<?php include "include/footer.php";?>
	<script>
		var wrapper = $("#mediaModal");
		$("#descriptive").hide();
		$("#audio").hide();
		$(".video").hide();
		$("#image").hide();
		$("#document").hide();
		$('#content_type').on('change', function() {
			if (this.value == "descriptive") {
				$("#descriptive").show();
				$("#audio").hide();
				$(".video").hide();
				$("#image").hide();
				$("#document").hide();
			}
			else if (this.value == "audio") {
				$("#descriptive").hide();
				$("#audio").show();
				$(".video").hide();
				$("#image").hide();
				$("#document").hide();
			}
			else if (this.value == "video") {
				$("#descriptive").hide();
				$("#audio").hide();
				$(".video").show();
				$("#image").hide();
				$("#document").hide();
			}
			else if (this.value == "image") {
				$("#descriptive").hide();
				$("#audio").hide();
				$(".video").hide();
				$("#image").show();
				$("#document").hide();
			}
			else if (this.value == "document") {
				$("#descriptive").hide();
				$("#audio").hide();
				$(".video").hide();
				$("#image").hide();
				$("#document").show();
			}
			else {
				$("#descriptive").hide();
				$("#audio").hide();
				$(".video").hide();
				$("#image").hide();
			}
		});
		$(document).ready(function() {
			$('select').select2();
		});
		$('#attachment').on('change', function() {
			if (this.value == "attachment") {
				$("#parent_post").prop('required',true);
			}else{
				$("#parent_post").prop('required',false);
			}
		});
	</script>
	<script>
		var add_button      = $(".addFieldButton");
		var max_fields      = 10;
		var inputs = 1;
		var imageUrl = '';
		var imageTag = '';
		var imageBorder = '';
		var imageHeight = '';
		var imageWidth = '';
		toastr.options = {
			"closeButton": false,
			"debug": false,
			"newestOnTop": false,
			"progressBar": false,
			"positionClass": "toast-top-right",
			"preventDuplicates": false,
			"onclick": null,
			"showDuration": "300",
			"hideDuration": "1000",
			"timeOut": "5000",
			"extendedTimeOut": "1000",
			"showEasing": "swing",
			"hideEasing": "linear",
			"showMethod": "fadeIn",
			"hideMethod": "fadeOut"
		}

		$('.parentPost').select2();
		$(wrapper).on("click",".addToEditor", function(e){
			e.preventDefault();
			imageUrl = $(this).attr('data-clipboard-text');
			imageBorder = $("#imageBorder").val();
			imageHeight = $("#imageHeight").val();
			imageWidth = $("#imageWidth").val();
			$("#imageUrl").val(imageUrl);
			$('#addToEditorModal').show();
		});

		$("#closeAttr").click(function(e){
			e.preventDefault();
			$('#addToEditorModal').hide();

		});

		$('#mediaModal').on('shown.bs.modal', function() {
			$(document).off('focusin.modal');
		});

		$("#addImageAttr").click(function(e){
			e.preventDefault();
			imageBorder = $("#imageBorder").val();
			imageHeight = $("#imageHeight").val();
			imageWidth = $("#imageWidth").val();
			imageTag = '<img src="'+imageUrl+'" style="height:'+imageHeight+'px; width:'+imageWidth+'px; border:'+imageBorder+'px">';
		//alert(imageTag);
		CKEDITOR.instances['description'].insertHtml(imageTag);
	});

		var clipboard = new ClipboardJS('.mediaLinkCopy', {
			container: document.getElementById('searchDiv')
		});

		clipboard.on('success', function(e) {
			toastr.success('Link Successfully Copied');
			e.clearSelection();

		});
		clipboard.on('error', function(e) {
			toastr.info().info('Couldn\'t successfully copy. Pelase retry.');
		});

		var clipboard = new ClipboardJS('.addToFeatured', {
			container: document.getElementById('searchDiv')
		});

		clipboard.on('success', function(e) {
			toastr.success('Feature Image Link Successfully Copied');
			$('#featuredImage').val(e.text);
			$('#mediaModal').modal('hide');
			e.clearSelection();

		});
		clipboard.on('error', function(e) {
			toastr.info().info('Couldn\'t successfully copy. Pelase retry.');
		});


		//$("#submit").click(function(e) {
			$(wrapper).on("change", "#showAllMedia", function(){
				if($("#showAllMedia").prop('checked')==true) {
					$(this).attr('value', 1);
		//alert($('#showAllMedia').val());
	}else if($("#showAllMedia").prop('checked')==false){
		$(this).attr('value', '');
		//alert($('#showAllMedia').val());
	}
});
			$(wrapper).on("click","#filterAjaxCall", function(e){
		//alert();
		e.preventDefault();
		var searchByCategory = $('#searchByCategory').val();
		var mediaType = $('#mediaType').val();
		var byDate = $('#byDate').val();
		var searchAll = $('#searchAll').val();
		var showAllMedia = $('#showAllMedia').val();
		$.ajax({
			type: "POST",
			url: "ajax/applyFilter.php",
			data: {searchByCategory : searchByCategory, mediaType : mediaType, byDate : byDate, searchAll : searchAll, showAllMedia: showAllMedia},
			success: function(result) {
				$('#searchDiv').html(result);
			}
		});
	});


			$(document).on("click",".addFieldButton", function(e){ 
				e.preventDefault();
				var add;
				add = $('<div class="row subEdu"><div class="col-md-6"><div class="form-group"><label>Key</label><input type="text" name="key[]" value=" " class="form-control" id="key" required></div></div><div class="col-md-6"><div class="form-group"><label>Value</label><input type="text" name="value[]" value=" " class="form-control" id="value" required></div></div><div class="col-md-12"><button class="btn btn-sm float-right btn-danger deleteEdu"><i class="fas fa-times-circle"></i></button></div><div class="col-md-12"><hr></div></div><div class="clearfix"></div>');
				if(inputs < max_fields){
					inputs++;
			$(".formBoxArea").append(add); //add input box
		}
		else
		{
			alert('You Reached the limits')
		}
	});
			$(document).on("click",".deleteEdu", function(e){
				e.preventDefault();$(this).closest(".subEdu").remove(); /*$(this).parent('div').remove(); */inputs--;
			});	
		</script>
	</body>

	</html>