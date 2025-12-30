<?php	

include("../include/common.php");
if(!isset($_POST['post_id'])){
	header("location:manage_page.php");
}else{
	$_SESSION['temp_post_id'] = $_POST['post_id'];
}
include("include/check_session_dashboard.php");
$title=$adminTitle;
$keywords= "" ;
$description= "" ;
$pageImage= "" ;
$emptyVideoHtml = '<div class="row" id="video">
<div class="col-md-12">
<div class="form-group"> 
<label>Post Video</label> 
<input type="file" name="post_video" class="form-control">
</div>
</div>
</div>';

$emptyDescriptiveHtml = '<div class="row" id="descriptive">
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

$emptyAudioHtml = '<div class="row" id="audio">
<div class="col-md-12">
<div class="form-group"> 
<label>Post Audio</label> 
<input type="file" name="post_audio" class="form-control">
</div>
</div>
</div>';

$emptyImageHtml = '<div class="row" id="image">
<div class="col-md-12">
<div class="form-group"> 
<label>Post Image</label> 
<input type="file" name="post_image" class="form-control">
</div>
</div>
</div>';

$emptyDocumentHtml = '<div class="row" id="document">
<div class="col-md-12">
<div class="form-group"> 
<label>Post Document</label> 
<input type="file" name="post_document" class="form-control">
</div>
</div>
</div>';
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<?php include("include/common_meta.php"); ?>

	<!-- Custom styles for this template-->
	<?php include("include/common_css.php"); ?>

</head>

<body id="page-top">

	<?php include("include/nav_bar.php"); ?>

	<div id="wrapper">

		<?php include("include/side_bar.php"); ?>

		<div id="content-wrapper">

			<div class="container">



				<div class="row">
					<div class="col-md-1">

					</div>
					<div class="col-md-10">
						<?php
						$post_id=$_POST['post_id'];
						$sql="SELECT * FROM `manage_post` WHERE `post_id`='".$post_id."'";
						$result = mysqli_query($conn,$sql);
						$data = mysqli_fetch_assoc($result); 
						?>
						<form action="source/update_create_page.php" method="post" enctype="multipart/form-data"> 
							<input type="hidden" name="post_id" value="<?php echo $data['post_id'];?>">
							<?php 
							if(isset($_GET["status"])){
								$status=$_GET["status"];
								if($status == 1){
									?>
									<div class="alert alert-info alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<strong></strong>page succesfully created.
									</div>
									<?php
								}
								if($status==2){
									?>
									<div class="alert alert-danger
									alert-dismissible">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									something went wrong...
								</div>
								<?php
							}
							if($status==3){
								?>
								<div class="alert alert-danger
								alert-dismissible">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								Error Occure...
							</div>
							<?php

						}
					}	
					?>
					<div class="spacer20"></div>
					<div class="well bg-white">
						<div class="page-header">Update Page</div>
						<div class="container">
							<div class="row">
								<div class="float-right">
									<button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#mediaModal">
										<i class="fas fa-plus-square"></i>&nbsp;&nbsp;Select Media
									</button>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Page Name</label>
									<input type="text" name="name" value="<?php echo $data['post_name'];?>" class="form-control" required>
								</div>
							</div>

							<div class="col-md-6">
								<div class="form-group">
									<label>Page Title </label> 
									<input type="text" name="post_title" value="<?php echo $data['post_title'];?>" class="form-control">
								</div>
							</div>
						</div>
						<input type="hidden" value="<?php echo $data['post_type'];?>" name="post_type">


						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Content Type</label> 
									<select name="content_type" id="content_type" class="form-control" required>
										<option value="">Select Content Type</option>
										<option <?php if($data['content_type'] == 'descriptive'){ echo "selected";}?> value="descriptive">Descriptive</option>
										<option <?php if($data['content_type'] == 'audio'){ echo "selected";}?> value="audio">Audio</option>
										<option <?php if($data['content_type'] == 'video'){ echo "selected";}?> value="video">Video</option>
										<option <?php if($data['content_type'] == 'image'){ echo "selected";}?> value="image">Image</option>
										<option <?php if($data['content_type'] == 'document'){ echo "selected";}?> value="document">Document</option>
									</select>
								</div> 
							</div> 


							<div class="col-md-6">
								<div class="form-group">
									<label>In Category</label> 
									<select name="in_category" class="form-control" required>
										<option value="">Select Category</option>
										<?php
										$sqlcategory = "SELECT `category_id`,`category_name` FROM `page_category` ORDER BY `category_id` DESC";
										$result = $conn->query($sqlcategory);

										if ($result->num_rows > 0) {
															// output data of each row
											while($row = $result->fetch_assoc()) {
												?>
												<option <?php if($data['category_id'] == $row['category_id']){ echo "selected";}?> value="<?php echo $row['category_id'];?>"><?php echo $row['category_name'];?></option>
												<?php
											}
										}
										else 
										{
											echo "No Category Found";
										}
										?>
									</select>
								</div> 
							</div> 
						</div>

						<?php
						if($data['content_type'] == 'descriptive'){
							echo $emptyAudioHtml;
							echo $emptyVideoHtml;
							echo $emptyImageHtml;
							echo $emptyDocumentHtml;
							?>
							<div class="row" id="descriptive">
								<div class="col-md-12">
									<div class="form-group"> 
										<label>Page Description </label> 
										<textarea name="description" id="description" class="ckeditor" value="">
											<?php echo htmlspecialchars_decode($data['post_content']);?>
										</textarea>
									</div>
									<div class="clearfix"></div>
								</div>

								<div class="col-md-12">
									<div class="form-group">
										<label>Page Image</label> 
										<input type="file" name="post_content_image" class="form-control">
										<?php if($data['post_image'] != ''){
											?>
											<img src="<?php echo $url."uploads/".$data['post_type']."/".$data['content_type']."/".$data['post_image'];?>" class='img-fluid' style='width:100px;' >
										<?php } else{ ?>
											<b>No Image Uploaded</b>
										<?php  } ?>
									</div>
								</div>
							</div>
						<?php }else if($data['content_type'] == 'audio'){ 
							echo $emptyDescriptiveHtml ;
							echo $emptyVideoHtml ;
							echo $emptyImageHtml ;
							echo $emptyDocumentHtml ;
							?>
							<div class="row" id="audio">
								<div class="col-md-12">
									<div class="form-group"> 
										<label>Page Audio</label> 
										<input type="file" name="post_audio" class="form-control">
										<?php if($data['content_link'] != ''){
											?>
											<audio controls>
												<source src="<?php echo $url."uploads/".$data['post_type']."/".$data['content_type']."/".$data['content_link'];?>" type="audio/mpeg">
													Your browser does not support the audio element.
												</audio> 
											<?php } else{ ?>
												<b>No Audio Uploaded</b>
											<?php  } ?>
										</div>
									</div>
								</div>
							<?php }else if($data['content_type'] == 'video'){
								echo $emptyDescriptiveHtml;
								echo $emptyAudioHtml;
								echo $emptyImageHtml;
								echo $emptyDocumentHtml;
								?>
								<div class="row" id="video">
									<div class="col-md-12">
										<div class="form-group"> 
											<label>Page Video</label> 
											<input type="file" name="post_video" class="form-control">
											<?php if($data['content_link'] != ''){
												?>
												<video width="320" height="240" controls>
													<source src="<?php echo $url."uploads/".$data['post_type']."/".$data['content_type']."/".$data['content_link'];?>" type="video/mp4">
														<source src="movie.ogg" type="video/ogg">
															Your browser does not support the video tag.
														</video> 
													<?php } else{ ?>
														<b>No video Uploaded</b>
													<?php  } ?>
												</div>
											</div>
										</div>
									<?php }else if($data['content_type'] == 'image'){
										echo $emptyDescriptiveHtml;
										echo $emptyAudioHtml;
										echo $emptyVideoHtml;
										echo $emptyDocumentHtml;
										?>
										<div class="row" id="image">
											<div class="col-md-12">
												<div class="form-group"> 
													<label>Page Image</label> 
													<input type="file" name="post_image" class="form-control">
													<?php if($data['content_link'] != ''){
														?>
														<img src="<?php echo $url."uploads/".$data['post_type']."/".$data['content_type']."/".$data['content_link'];?>" class='img-fluid' style='width:100px;' >
													<?php } else{ ?>
														<b>No image Uploaded</b>
													<?php  } ?>
												</div>
											</div>
										</div>
									<?php }else if($data['content_type'] == 'document'){
										echo $emptyDescriptiveHtml;
										echo $emptyAudioHtml;
										echo $emptyVideoHtml;
										echo $emptyImageHtml;
										?>
										<div class="row" id="document">
											<div class="col-md-12">
												<div class="form-group"> 
													<label>Page Document</label> 
													
													<input type="file" name="post_document" class="form-control">
													<?php if($data['content_link'] != ''){
														?>
														<a href="<?php echo $url."uploads/".$data['post_type']."/".$data['content_type']."/".$data['content_link'];?>">Previous uploaded document</a>
													<?php } else{ ?>
														<b>No document Uploaded</b>
													<?php  } ?>
												</div>
											</div>
										</div>
									<?php }?>
									
									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label>Priority</label> 
												<input type="number" name="priority" value="<?php echo $data['post_priority'];?>" class="form-control form-control-sm">
											</div> 
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label>Template Type</label> 
												<select type="text" name="template_type" class="form-control" required>
													<option>--Select--</option>
													<?php  
													$files1 = dirToArray_admin($template_dir_abs); 
													foreach($files1 as $fileName){
														var_dump($fileName);
														?>
														<option value="<?php echo $fileName; ?>" <?php if($fileName == $data['template_type']){ echo "selected"; } ?> ><?php echo ucwords(str_replace(array("_","-",".php")," ",$fileName)); ?></option>
														<?php

													}
													?>
												</select>
											</div>
										</div>
									</div>
									
									
									<div class="row">
										<div class="col-md-4">
											<div class="form-group">
												<label>Page Status</label> <br>
												&nbsp;<input required type="radio" name="status" <?php if($data['post_status'] == 1){ echo "checked";}?> value="1">&nbsp;Visible&nbsp;
												&nbsp;&nbsp;<input required type="radio" name="status" <?php if($data['post_status'] == 0){ echo "checked";}?> value="0">&nbsp;Unvisible&nbsp;
											</div>
										</div>
										<div class="col-md-2">
											<div class="form-group">
												<label>In Menu</label> <br>
												<div class="form-check">
													<label class="form-check-label">
														<input type="checkbox" name="in_menu" class="form-check-input" <?php if($data['category_id'] == 1){ echo "checked";}?> value="1">Yes
													</label>
												</div>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<div class="form-group">
													<label>Featured Image Link</label><br>
													<input type="text" value="<?php echo $data['featured_image'];?>" id="featuredImage" name="featuredImage" class="form-control">
												</div>
												<button type="button" value="Select Featured Image" data-toggle="modal" data-target="#mediaModal" id="addFeatured" name="addFeatured" class="btn btn-sm btn-warning float-right"><i class="fas fa-plus-square"></i>&nbsp;&nbsp;Select Featured Image</button>
												<br>
											</div>
										</div>
									</div> 
									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label>Select Language</label> 
												<select name="lang" class="form-control"> 
													<option value="en" selected>English</option>
													<?php
													$sqlLang = "SELECT * FROM `cms_options` WHERE `term_category` ='lang'";
													$resultLang = $conn->query($sqlLang);

													if ($resultLang->num_rows > 0) {
															// output data of each row
														while($dataLang = $resultLang->fetch_assoc()) {
															?>
															<option value="<?php echo $dataLang['term_key'];?>" <?php if($dataLang['term_key'] == $data['lang']){ echo "selected"; } ?>><?php echo $dataLang['term_value'];?></option>
															<?php
														}
													}
													else 
													{
														echo "No Language Found";
													}
													?>
												</select>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label>Associated Gallery</label>

												<select type="text" name="associated_gallery" class="form-control">
													<option>--Select--</option>
													<option value="default" selected>Default</option>
													<?php
													$sqlAssocMedia = "SELECT * FROM `manage_post` where category_id='5' AND parent_post='0' AND content_link=''";
													$resultMedia = $conn->query($sqlAssocMedia);

													if ($resultMedia->num_rows > 0) {
														while ($assocMedia = $resultMedia->fetch_assoc()) {
															?>
															<option value="<?php echo $assocMedia['post_id']; ?>" <?php if ($assocMedia['post_id'] == $data['associated_gallery']) {echo "selected";}?>><?php echo $assocMedia['post_title']; ?></option>
															<?php
														}
													} else {
														echo "No Post Found";
													}
													?>
												</select>
											</div>
										</div>
									</div>
									<div class="form-group">
										<input type="hidden" name="prev_filename" value="<?php echo $data['post_image']?>">
										<input type="hidden" name="prev_content_link" value="<?php echo $data['content_link']?>">
										<center><button type="submit" value="Submit" name="submit" class="btn btn-md btn-primary"><i class='fas fa-sign-in-alt'></i>&nbsp;&nbsp;Submit</button></center>
									</div>
								</div>	
							</form>
						</div>
						<div class="col-md-1"></div>
					</div>
				</div>
				<div class="clearfix"></div>

			</div>
			<!-- /.container-fluid -->	
			
		</div>
		<!-- /.content-wrapper -->

		<!-- /#wrapper -->


		<!-- Custom scripts for all pages-->


		<?php include("include/add_media_filter.php"); ?>
		<?php include("include/common_js.php"); ?>
		<script src="//cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.0/clipboard.min.js"></script>
		<?php include("include/footer.php"); ?>
		<script>
			var wrapper = $("#mediaModal");
			$("#descriptive").hide();
			$("#audio").hide();
			$("#video").hide();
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
					$("#video").show();
				}
				else if($('#content_type').val() == 'audio'){
					$("#audio").show();
				}
				else if($('#content_type').val() == 'document'){
					$("#document").show();
				}
			});
			
			$('#content_type').on('change', function() {
				if (this.value == "descriptive") {
					$("#descriptive").show();
					$("#audio").hide();
					$("#video").hide();
					$("#image").hide();
					$("#document").hide();
				}
				else if (this.value == "audio") {
					$("#descriptive").hide();
					$("#audio").show();
					$("#video").hide();
					$("#image").hide();
					$("#document").hide();
				}
				else if (this.value == "video") {
					$("#descriptive").hide();
					$("#audio").hide();
					$("#video").show();
					$("#image").hide();
					$("#document").hide();
				}
				else if (this.value == "image") {
					$("#descriptive").hide();
					$("#audio").hide();
					$("#video").hide();
					$("#image").show();
					$("#document").hide();
				}
				else if (this.value == "document") {
					$("#descriptive").hide();
					$("#audio").hide();
					$("#video").hide();
					$("#image").hide();
					$("#document").show();
				}
				else {
					$("#descriptive").hide();
					$("#audio").hide();
					$("#video").hide();
					$("#image").hide();
				}
			});
			$(document).ready(function() {
				$('select').select2();
			});
		</script>
		<script>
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
			//	alert();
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
</body>

</html>																						
