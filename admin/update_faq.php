<?php
include "../include/common.php";
/**
if(isset($_SESSION['temp_post_id']) && !empty($_SESSION['temp_post_id'])){
$_POST['post_id'] = $_SESSION['temp_post_id'];
}
 **/
if (!isset($_POST['post_id'])) {
	header("location:manage_post.php");
} else {
	$_SESSION['temp_post_id'] = $_POST['post_id'];
}

include "include/check_session_dashboard.php";
$title = $adminTitle;
$keywords = "";
$description = "";
$pageImage = "";

$emptyDescriptiveHtml = '
<div class="row p-3" id="descriptive">

<div class="col-md-12">
<div class="form-group">
<label>Post Description </label>
<textarea name="description" id="description" class="ckeditor" value="">
</textarea>
</div>
</div>

<div class="col-md-12">
<div class="form-group">
<label>Post Image</label>
<input type="file" name="post_content_image" class="form-control">

</div>
</div>

</div>';

$emptyVideoHtml = ' 
<div class="col-md-6 video">
<div class="form-group">
<label>Post Video</label>
<input type="file" name="post_video" class="form-control">
</div>
</div>
<div class="col-md-6 video">
<div class="form-group">
<label>Post Video Link</label>
<input type="text" name="post_video_link" class="form-control">
</div>
</div>';

$emptyAudioHtml = ' 
<div class="col-md-12" id="audio">
<div class="form-group">
<label>Post Audio</label>
<input type="file" name="post_audio" class="form-control">
</div> 
</div>';

$emptyImageHtml = '
<div class="col-md-12" id="image">
<div class="form-group">
<label>Post Image</label>
<input type="file" name="post_image" class="form-control">
</div>
</div>';

$emptyDocumentHtml = '
<div class="col-md-12" id="document">
<div class="form-group">
<label>Post Document</label>
<input type="file" name="post_document" class="form-control">
</div>
</div>';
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
						<?php
						$post_id = $_POST['post_id'];
						$sql = "SELECT * FROM `manage_post` WHERE `post_id`='" . $post_id . "'";

						$result = mysqli_query($conn, $sql);
						if ($result->num_rows <= 0) {
							header("location:" . $adminUrl);
							exit;
						}
						$data = mysqli_fetch_assoc($result);
						//var_dump($data);
						if ($data['parent_post'] == 0 || $data['post_type'] != 'attachment') {
							$displayAssoc = 1;
						} else {
							$displayAssoc = 0;
						}
						?>
						<form action="source/update_create_faq.php" method="post" enctype="multipart/form-data">
							<input type="hidden" name="post_id" value="<?php echo $data['post_id']; ?>">
							<?php
							if (isset($_GET["status"])) {
								$status = $_GET["status"];
								if ($status == 1) {
									?>
									<div class="alert alert-info alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<strong></strong>FAQ successfully created.
									</div>
									<?php
								}
								if ($status == 2) {
									?>
									<div class="alert alert-danger
									alert-dismissible">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									something went wrong...
								</div>
								<?php
							}
							if ($status == 3) {
								?>
								<div class="alert alert-danger
								alert-dismissible">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								Error Occured...
							</div>
							<?php

						}
					}
					?>
					<div class="spacer20"></div>
					<div class="well">
						<div class="page-header">Update FAQ</div>
						<!----<div class="container">
							<div class="row">
								<div class="float-right">
									<button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#mediaModal">
										<i class="fas fa-plus-square"></i>&nbsp;&nbsp;Select Media
									</button>
								</div>
							</div>
						</div>---->
						<div class="row">
							<div class="col-md-8">
								<div class="card bg-white p-3">
									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label>Faq Name</label>
												<input type="text" name="name" value="<?php echo $data['post_name']; ?>" class="form-control" required>
											</div>
										</div>

										<div class="col-md-6">
											<div class="form-group">
												<label>Faq Title </label>
												<input type="text" name="post_title" value="<?php echo $data['post_title']; ?>" class="form-control">
											</div>
										</div>

										<div class="col-md-12">
											<div class="form-group">
												<label>Short Discription</label>
												<textarea class="form-control" name="short_discription" rows="3"><?php echo $data['short_discription']; ?></textarea>
											</div>
										</div> 
										<div class="col-md-12">
													<div class="form-group">
														<label>Post Description </label>
														<textarea name="description" id="description" class="ckeditor" value="">
															<?php echo htmlspecialchars_decode($data['post_content']); ?>
														</textarea>
													</div>
												</div>
										<?php
										if ($data['content_type'] == 'descriptive') {
											echo $emptyAudioHtml;
											echo $emptyVideoHtml;
											echo $emptyImageHtml;
											echo $emptyDocumentHtml;
											?>

											<div class="row p-3" id="descriptive">
												<div class="col-md-6">
													<div class="form-group">
														<label>Post Image</label>
														<input type="file" name="post_content_image" class="form-control">
														<?php if ($data['post_image'] != '') {
															?>
															<img src="<?php echo $url . "uploads/" . $data['post_type'] . "/" . $data['content_type'] . "/" . $data['post_image']; ?>" class='img-fluid' style='width:100px;' >
														<?php } else {?>
															<b>No Image Uploaded</b>
														<?php }?>
													</div>
												</div>
												<div class="col-md-6">
													<div class="form-group">
														<label>YouTube Video Link(optional)</label>
														<input type="url" value="<?php echo $data['video_gallery_link']; ?>" name="media_link" class="form-control">
													</div>
												</div>
											</div>
										<?php } else if ($data['content_type'] == 'audio') {
											echo $emptyDescriptiveHtml;
											echo $emptyVideoHtml;
											echo $emptyImageHtml;
											echo $emptyDocumentHtml;
											?> 
											<div class="col-md-12" id="audio">
												<div class="form-group">
													<label>Post Audio</label>
													<input type="file" name="post_audio" class="form-control">
													<?php if ($data['content_link'] != '') {
														?>
														<audio controls>
															<source src="<?php echo $url . "uploads/" . $data['post_type'] . "/" . $data['content_type'] . "/" . $data['content_link']; ?>" type="audio/mpeg">
																Your browser does not support the audio element.
															</audio>
														<?php } else {?>
															<b>No Audio Uploaded</b>
														<?php }?>
													</div>
												</div> 
											<?php } else if ($data['content_type'] == 'video') {
												echo $emptyDescriptiveHtml;
												echo $emptyAudioHtml;
												echo $emptyImageHtml;
												echo $emptyDocumentHtml;
												?> 
												<div class="col-md-6 video">
													<div class="form-group">
														<label>Post Video</label>
														<input type="file" name="post_video" class="form-control">
														<?php if ($data['content_link'] != '') {
															?>
															<video width="320" height="240" controls>
																<source src="<?php echo $url . "uploads/" . $data['post_type'] . "/" . $data['content_type'] . "/" . $data['content_link']; ?>" type="video/mp4">
																	<source src="movie.ogg" type="video/ogg">
																		Your browser does not support the video tag.
																	</video>
																<?php } else {?>
																	<b>No video Uploaded</b>
																<?php }?>
															</div>
														</div>
														<div class="col-md-6 video">
															<div class="form-group">
																<label>Post Video Link</label>
																<input type="text" value="<?php echo $data['video_gallery_link']; ?>" name="post_video_link" class="form-control">
															</div>
														</div> 
													<?php } else if ($data['content_type'] == 'image') {
														echo $emptyDescriptiveHtml;
														echo $emptyAudioHtml;
														echo $emptyVideoHtml;
														echo $emptyDocumentHtml;
														?> 
														<div class="col-md-12" id="image">
															<div class="form-group">
																<label>Post Image</label>
																<input type="file" name="post_image" class="form-control">
																<?php if ($data['content_link'] != '') {
																	?>
																	<img src="<?php echo $url . "uploads/" . $data['post_type'] . "/" . $data['content_type'] . "/" . $data['content_link']; ?>" class='img-fluid' style='width:100px;' >
																	<?php
																} else {
																	?>
																	<b>No image Uploaded</b>
																<?php }?>
															</div> 
														</div>
													<?php } else if ($data['content_type'] == 'document') {
														echo $emptyDescriptiveHtml;
														echo $emptyAudioHtml;
														echo $emptyVideoHtml;
														echo $emptyImageHtml;
														?> 
														<div class="col-md-12" id="document">
															<div class="form-group">
																<label>Post Document</label>

																<input type="file" name="post_document" class="form-control">
																<?php if ($data['content_link'] != '') {
																	?>
																	<a href="<?php echo $url . "uploads/" . $data['post_type'] . "/" . $data['content_type'] . "/" . $data['content_link']; ?>">Previous uploaded document</a>
																<?php } else {?>
																	<b>No document Uploaded</b>
																<?php }?>
															</div>
														</div> 
													<?php }?>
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
												<?php
												/*$sqlKeyVal = "SELECT id, term_key, term_value, term_extra_value, term_category, date_time FROM cms_options where term_extra_value = '".$_POST['post_id']."'";
												$resultKeyVal = $conn->query($sqlKeyVal);
												if ($resultKeyVal->num_rows > 0) {
													while($rowKeyVal = $resultKeyVal->fetch_assoc()) {*/
														?>
														<div class="row subEdu">
															<div class="col-md-6">
																<div class="form-group">
																	<label>Key</label>
																	<input type="text" name="key[]" value="<?php #echo $rowKeyVal['term_key']?>" class="form-control" id="key" required>
																</div>
															</div> 
															<div class="col-md-6">
																<div class="form-group">
																	<label>Value</label>
																	<input type="text" name="value[]" value="<?php #echo $rowKeyVal['term_value']?>" class="form-control" id="value" required>
																</div>
															</div> 
															<input type="hidden" name="key_val_id[]" value="<?php #echo $rowKeyVal['id']?>">
															<div class="col-md-12"><button data-value='<?php #echo $rowKeyVal['id']?>' data-confirm='Are you sure you want to delete. Once delete is permanent deleted.' class="btn btn-sm float-right btn-danger deleteEdu"><i class="fas fa-times-circle"></i></button></div>
															<div class="col-md-12"><hr></div>
														</div>
														<?php
													/*}
												}*/
												?> 
												<div class="formBoxArea">
												</div>
											</div>------>
											<!--------------------------third card end------------------------->
											<!--------------------------third card end------------------------->
										</div>
										<!------------------------second card---------------------->
										<!------------------------second card---------------------->
										<div class="col-md-4">
											<div class="card bg-white p-3">
												<div class="row">
													<div class="col-md-12"><hr></div>

													<div class="col-md-12">
														<div class="form-group">
															<label>Priority</label>
															<input type="number" name="priority" value="<?php echo $data['post_priority']; ?>" class="form-control">
														</div>
													</div>
													<div class="col-md-12"><hr></div>

													<div class="col-md-8">
														<div class="form-group">
															<label>Post Status</label> <br>
															<input type="radio" required name="status" <?php if ($data['post_status'] == 1) {echo "checked";}?> value="1">&nbsp;&nbsp;Visible
															&nbsp;&nbsp;<input required type="radio" name="status" <?php if ($data['post_status'] == 0) {echo "checked";}?> value="0">&nbsp;Unvisible
														</div>
													</div>
													<div class="col-md-12"><hr></div>
													<div class="col-md-12 ">
														<div class="form-group float-right">
															<input type="hidden" name="prev_filename" value="<?php echo $data['post_image'] ?>">
															<input type="hidden" name="slug" value="<?php echo $data['slug']; ?>">
															<input type="hidden" name="prev_content_link" value="<?php echo $data['content_link'] ?>">
															<input type="hidden" name="post_type" value="<?php echo $data['post_type'];?>"> 
															<input type="hidden" name="content_type" value="<?php echo $data['content_type'];?>"> 
															<input type="hidden" name="in_category" value="<?php echo $data['category_id'];?>"> 
															<input type="hidden" name="template_type" value="category_description.php"> 
															<input type="hidden" name="parent_post" value=""> 
															<input type="hidden" name="associated_gallery" value="default"> 
															<input type="hidden" name="post_keyword" value=""> 
															<input type="hidden" name="lang" value="en"> 
															<input type="hidden" name="in_menu" value="0"> 
															<input type="hidden" name="featuredImage" value=""> 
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
					<?php
					if ($displayAssoc == 1111) {
						?>
						<div class="row my-5">
							<div class="col-md-12 h3  text-center">
								All	Associated Post
								<center><a href="create_post.php" class="btn btn-warning">Add Associated Post</a></center>
							</div>

						</div>
						<div class="container">
							<div class="row">
								<div class="col-md-3"></div>
								<div class="col-md-6">
									<div class="well bg-white">
										<label><b>Search Associated Post</b></label>
										<input class="form-control" id="searchInput" type="text" placeholder="Search.."><hr>
										<input name="checkbox[]"   class="checkbox" id="checkboxAll" type="checkbox" value=""> Check All
										<button class="btn btn-sm btn-info bulkDelete float-right" data-confirm='Are you sure you want to delete? Once deleted action action cannot be undone ?' id="bulkDelete"><i class='fas fa-trash-alt'></i>&nbsp;&nbsp;Delete All</button>
									</div>
								</div>
								<div class="col-md-3"></div>
							</div>
						</div>
						<div class="row my-5" id ="searchDivAssoc">
							<?php

							$sql = "SELECT * FROM `manage_post` WHERE `parent_post` = '" . $post_id . "' AND `post_type` = 'attachment' ORDER BY `post_id` desc";
    //echo $sql;
    //    $sql .= " LIMIT ".$start.",".$limit ;
							$subMenuResult = $conn->query($sql);

							if ($subMenuResult->num_rows > 0) {
								?>
								<?php
								while ($postInfo = $subMenuResult->fetch_assoc()) {
									?>

									<div class="col-md-3 my-3">
										<div class="card shadow" >
											<div class="card-header multi"><input name="checkbox[]"   class="multipleDelete checkbox" type="checkbox" value="<?php echo $postInfo['post_id']; ?>"> <?php echo $postInfo['post_title'] ?></div>
											<img style="height:150px;" class="card-img-top" src="<?php echo $url . "uploads/" . $postInfo['post_type'] . "/" . $postInfo['content_type'] . "/" . $postInfo['content_link']; ?>" >
											<div class="card-footer border border-warning">
												<div class="row">
													<div class="col-md-6">
														<form id="postID" method="post" action="<?php echo $adminUrl; ?>update_post.php">
															<input type="hidden" value="<?php echo $postInfo['post_id'] ?>" class="mediaId" id="post_id" name="post_id">
															<button class="btn btn-sm btn-block btn-primary" type="submit" value="Update" id="" name="submit"><i class='fas fa-edit'></i>&nbsp;&nbsp;Update</button>
														</form>
													</div>
													<div class="col-md-6 wrap">
														<button class="btn btn-danger btn-sm btn-block  deleteAttachPost" type="button" data-confirm='Are you sure you want to delete? Once deleted action action cannot be undone ?' attachemntId="<?php echo $postInfo['post_id'] ?>" ><i class='fas fa-trash-alt'></i>&nbsp;&nbsp;Delete</button>
													</div>
												</div>
											</div>
										</div>
									</div>
									<?php
								}
							} else {?>
								<div class="col-md-12 text-white my-3">
									<div class="alert alert-warning">
										<center>No Associated Post.</center>
									</div>
								</div>
								<?php
							}
							?>
						</div>
					<?php }?>
				</div>
			</div>
			<div class="clearfix"></div>

		</div>
		<!-- /.container-fluid --> 
		<!-- /.content-wrapper -->

		<!-- /#wrapper -->


		<!-- Custom scripts for all pages-->

		<?php
		if (!empty($temparantId)) {
			?>
			<form id="temparantIdForm" method="post" action="<?php echo $adminUrl; ?>update_post.php">
				<input type="hidden" value="<?php echo $temparantId; ?>" id="temparantId" name="post_id">
			</form>
			<?php

		}
		?>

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


			$(document).ready(function() {
				if($('#content_type').val() == 'image'){
					$("#image").show();
				}
				else if($('#content_type').val() == 'descriptive'){
					$("#descriptive").show();
				}
				else if($('#content_type').val() == 'video'){
					$(".video").show();
				}
				else if($('#content_type').val() == 'audio'){
					$("#audio").show();
				}
				else if($('#content_type').val() == 'document'){
					$("#document").show();
				}
			});

			$('#content_type').on('change', function(){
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
			$(document).ready(function() {
				$('.parentPost').select2();
			});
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

			var wrapper = $("#mediaModal");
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
								</script>
								<script>
									var toBeDeletedVals ="";
									$(document).ready(function(){
										$("#temparantIdBtn").on("click", function() {
											$("#temparantIdForm").submit();
										});
										$("#searchInput").on("keyup", function() {
											var value = $(this).val().toLowerCase();
											$("#searchDivAssoc div.col-md-3").filter(function() {
												$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
											});
										});
									});

									var wrapper = $(".wrap");
									var wrapper1 = $(".multi");
									var toBeDeletedVals ='';
									var postIdTemp;

									$("#checkboxAll").change(function() {
										if(this.checked == true) {
										//alert();
										$('.multipleDelete').not(this).prop('checked', true);
									}
									else if (this.checked == false){
										$('.multipleDelete').not(this).prop('checked', false);
									}
									$(".multipleDelete").trigger("change");
								});

									$(document).ready(function(){
										$('.multipleDelete').change(function(){ //".checkbox" change
											toBeDeletedVals  = $(".multipleDelete:checked").serializeArray();
										///alert(toBeDeletedVals);
									});
										$("#bulkDelete").click(function(){
											if(!confirm($(this).data('confirm'))){
												e.stopImmediatePropagation();
												e.preventDefault();
												jqXHR.abort();
											}
											$.ajax({
												type: "POST",
												url: "source/multiple_delete_associated_post.php",
												data: {
													post_id: toBeDeletedVals,
												},
												success: function(result) {
													if(result == 1){
										//alert('ok');
										toastr["success"]("succesfull deleted");
										setTimeout(function(){// wait for 5 secs(2)
										window.location = window.location; // then reload the page.(3)
									}, 1000);
									}else if(result == 1){
										//alert('error');
										toastr["success"]("something went wrong")
									}
									else{
										//alert('error');
										toastr["success"]("Please Select Post to delete.")
									}
								},
							});
										});

									});

									$(wrapper).on("click",".deleteAttachPost", function(){
										if(!confirm($(this).data('confirm'))){
											e.stopImmediatePropagation();
											e.preventDefault();
											jqXHR.abort();
										}
										var data = $(this).attr('attachemntId');
										$.ajax({
											type: "POST",
											url: "source/post_delete.php",
											data: {
												id: data,
											},
											success: function(result) {
												if(result == 1){
										//alert('ok');
										toastr["success"]("succesfull deleted");
										setTimeout(function(){// wait for 5 secs(2)
										window.location = window.location; // then reload the page.(3)
									}, 1000);
									}else{
										//alert('error');
										toastr["success"]("something went wrong")
									}
								},
							});
									});
									$(document).on("click",".addFieldButton", function(e){ 
										e.preventDefault();
										var add;
										add = $('<div class="row subEdu"><div class="col-md-6"><div class="form-group"><label>Key</label><input type="text" name="key[]" value=" " class="form-control" id="key" required></div></div><div class="col-md-6"><div class="form-group"><label>Value</label><input type="text" name="value[]" value=" " class="form-control" id="value" required><input type="hidden" name="key_val_id[]" value=""></div></div><div class="col-md-12"><button class="btn btn-sm float-right btn-danger deleteEdu" data-value=""><i class="fas fa-times-circle"></i></button></div><div class="col-md-12"><hr></div></div><div class="clearfix"></div>');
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
										e.preventDefault();
										tobedel = $(this);
										postIdTemp = $(this).data("value");
										if(postIdTemp != ''){
											Swal.fire({
												title: "Are you sure?",
												text: "You will not be able to recover. If this deleted once.",
												type: "warning",
												showCancelButton: true,
												confirmButtonColor: '#DD6B55',
												confirmButtonText: 'Yes, I am sure!',
												cancelButtonText: "No, cancel it!",
												closeOnConfirm: false,
												closeOnCancel: false
											}).then((result) => {
												if (result['isConfirmed']){ 
													$.ajax({
														type: "POST",
														url: "source/key_val_delete.php",
														data: {
															postIdTemp: postIdTemp,
														},
														success: function(result) {
															if(result == 1){
																tobedel.closest(".subEdu").remove();
																inputs--;
																toastr["success"]("succesfull deleted");
															}else{
																toastr["success"]("something went wrong")
															}
														},
													});
												}
											});
										}else{
											$(this).closest(".subEdu").remove();
											inputs--;
										}
									});
									
								</script>
							</body>

							</html>