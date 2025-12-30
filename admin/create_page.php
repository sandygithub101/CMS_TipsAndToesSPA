<?php	
include("../include/common.php");

$title=$adminTitle;
$keywords= "" ;
$description= "" ;
$pageImage= "" ;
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
					<div class="col-md-2">
						
					</div>
					<div class="col-md-8">
						
						<form action="source/insert_create_page.php" method="post" enctype="multipart/form-data"> 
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
								else if($status == 2){
									?>
									<div class="alert alert-danger alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										something went wrong...
									</div>
									<?php
								}
								else if($status == 3){
									?>
									<div class="alert alert-danger alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										Please upload only image file.
									</div>
									<?php
								}
								else if($status == 7){
									?>
									<div class="alert alert-danger alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										File not moved in appropriate folder.
									</div>
									<?php
								}
								if($status == 6){
									?>
									<div class="alert alert-danger alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										Please upload file only valid format.
									</div>
									<?php
									
								}
							}	
							?>
							<div class="well bg-white">
								<div class="page-header">Add Pages</div>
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
											<input type="text" name="name" class="form-control" required>
										</div>
									</div>
									
									<div class="col-md-6">
										<div class="form-group">
											<label>Page Title </label> 
											<input type="text" name="post_title" class="form-control">
										</div>
									</div>
								</div>
								
								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label>Content Type</label> 
											<select name="content_type" id="content_type" class="form-control" required>
												<option value="">Select Content Type</option>
												<option value="descriptive">Descriptive</option>
												<option value="audio">Audio</option>
												<option value="video">Video</option>
												<option value="image">Image</option>
												<option value="document">Document</option>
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
														<option value="<?php echo $row['category_id'];?>"><?php echo $row['category_name'];?></option>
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
									<input type="hidden" value="page" name="post_type">
								</div>
								
								<div class="row" id="descriptive">
									<div class="col-md-12">
										<div class="form-group"> 
											<label>Page Description </label> 
											<textarea name="description" id="description" class="ckeditor" value="">
												<?php echo htmlspecialchars_decode($description);  ?>
											</textarea>
										</div>
									</div>
									
									<div class="col-md-12">
										<div class="form-group">
											<label>Page Image</label> 
											<input type="file" name="post_content_image" class="form-control">
										</div>
									</div>
								</div>
								
								<div class="row" id="audio">
									<div class="col-md-12">
										<div class="form-group"> 
											<label>Page Audio</label> 
											<input type="file" name="post_audio" class="form-control">
										</div>
									</div>
								</div>
								
								<div class="row" id="video">
									<div class="col-md-12">
										<div class="form-group"> 
											<label>Page Video</label> 
											<input type="file" name="post_video" class="form-control">
										</div>
									</div>
								</div>
								
								<div class="row" id="image">
									<div class="col-md-12">
										<div class="form-group"> 
											<label>Page Image</label> 
											<input type="file" name="post_image" class="form-control">
										</div>
									</div>
								</div>
								
								<div class="row" id="document">
									<div class="col-md-12">
										<div class="form-group"> 
											<label>Page Document</label> 
											<input type="file" name="post_documnet" class="form-control">
										</div>
									</div>
								</div>
								
								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label>Priority</label> 
											<input type="number" name="priority" class="form-control">
										</div> 
									</div> 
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
														<option value="<?php echo $dataLang['term_key'];?>"><?php echo $dataLang['term_value'];?></option>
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
								</div>
								
								<div class="row">
									<div class="col-md-4">
										<div class="form-group">
											<label>Page Status</label> <br>
											<input type="radio" name="status" value="1" required>&nbspVisible&nbsp;&nbsp;
											&nbsp;&nbsp;<input type="radio" name="status" value="0" required>&nbspUnvisible
										</div>
									</div>
									<div class="col-md-2">
										<div class="form-group">
											<label>In Menu</label> <br>
											<div class="form-check">
												<label class="form-check-label">
													<input type="checkbox" name="in_menu" class="form-check-input" value="1">Yes
												</label>
											</div>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<div class="form-group">
												<label>Featured Image Link</label><br>
												<input type="text" value="" id="featuredImage" name="featuredImage" class="form-control">
											</div>
											<button type="button" value="Select Featured Image" data-toggle="modal" data-target="#mediaModal" id="addFeatured" name="addFeatured" class="btn btn-sm btn-warning float-right"><i class="fas fa-plus-square"></i>&nbsp;&nbsp;Select Featured Image</button>
											
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label>Template Type</label>
											
											<select type="text" name="template_type" class="form-control" required>
												<option>--Select--</option>
												<option value="default" selected>Default</option>
												<?php 
												
												$files1 = dirToArray_admin($template_dir_abs);
														//var_dump($files);
												foreach($files1 as $fileName){
													?>
													<option value="<?php echo $fileName; ?>" ><?php echo ucwords(str_replace(array("_","-",".php")," ",$fileName)); ?></option>
													<?php
													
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
												$sqlAssocMedia = "SELECT * FROM `manage_post` where category_id='5' AND parent_post='0' AND post_image='' AND content_link=''";
												$resultMedia = $conn->query($sqlAssocMedia);

												if ($resultMedia->num_rows > 0) {
													while ($assocMedia = $resultMedia->fetch_assoc()) {
														?>
														<option value="<?php echo $assocMedia['post_id']; ?>"><?php echo $assocMedia['post_title']; ?></option>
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
								<div class="row">
									<div class="col-md-12">
										<div class="form-group">
											<center><button type="submit" value="Submit" name="submit" class="btn btn-md btn-primary"><i class='fas fa-sign-in-alt'></i>&nbsp;&nbsp;Submit</button></center>
										</div>
									</div>
								</div>
								
							</div>	
						</form>
					</div>
					<div class="col-md-2"></div>
				</div>
			</div>
			<div class="clearfix"></div>
			
		</div>
		<!-- /.container-fluid -->	
		
	</div>
	<!-- /.content-wrapper -->
	
	<!-- /#wrapper -->
	
	
	<!-- Custom scripts for all pages-->
	<!--------------------------------------------------------modal start----------------------------------->
	
	
	<?php include("include/add_media_filter.php"); ?>
	<?php include("include/common_js.php"); ?>
	<script src="//cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.0/clipboard.min.js"></script>
	<?php include("include/footer.php"); ?>
	<script>
		var imageUrl = '';
		var imageTag = '';
		var imageBorder = '';
		var imageHeight = '';
		var imageWidth = '';
		var wrapper = $("#mediaModal");
		$("#descriptive").hide();
		$("#audio").hide();
		$("#video").hide();
		$("#image").hide();
		$("#document").hide();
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
		var imageUrl = '';
		var imageTag = '';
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
	</script>
</body>

</html>																																													