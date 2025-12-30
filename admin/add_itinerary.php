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
							<form action="source/insert_itinerary.php" method="post" enctype="multipart/form-data">
								<?php
									if (isset($_GET["status"])) {
										$status = $_GET["status"];
										if ($status == 1) {
										?>
										<div class="alert alert-info alert-dismissible">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<strong></strong>itinerary succesfully created.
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
									<div class="page-header">Add Itinerary</div>
									
									<div class="row">
										<div class="col-md-8">
											
											<div class="card bg-white p-3">
												<div class="row">
													<div class="col-md-6">
														<div class="form-group">
															<label>Itinerary Name</label>
															<input type="text" name="name" class="form-control" required>
														</div>
													</div>
													
													<div class="col-md-6">
														<div class="form-group">
															<label>Itinerary Title </label>
															<input type="text" name="post_title" class="form-control">
														</div>
													</div>
													
													<div class="col-md-12">
														<div class="form-group">
															<label>Short Discription</label>
															<textarea class="form-control" name="short_discription" rows="2"></textarea>
														</div>
													</div>
													
													<!----<div class="col-md-6">
														<div class="form-group">
														<label>Content Type</label>
														<select name="content_type" id="content_type" class="form-control">
														<option value="">Select Content Type</option>
														<option value="descriptive">Descriptive</option>
														<option value="audio">Audio</option>
														<option value="video">Video</option>
														<option value="image">Image</option>
														<option value="document">Document</option>
														</select>
														</div>
													</div>--->
													<input type="hidden" name="content_type" value="">
													<div class="row p-3" id="descriptive">
														<div class="col-md-12">
															<div class="form-group">
																<label>Itinerary Description </label>
																<textarea name="description" id="description" class="ckeditor" value="">
																	<?php echo htmlspecialchars_decode($description); ?>
																</textarea>
															</div>
														</div>
														
														<div class="col-md-12">
															<div class="form-group">
																<label>Itinerary Image</label>
																<input type="file" name="post_content_image" class="form-control">
															</div>
														</div>
														<div class="col-md-12">
															<div class="form-group">
																<label>YouTube Video Link(optional)</label>
																<input type="url" name="media_link" class="form-control">
															</div>
														</div>
													</div>
													
													<div class="col-md-12" id="audio">
														<div class="form-group">
															<label>Itinerary Audio</label>
															<input type="file" name="post_audio[]" multiple class="form-control">
														</div>
													</div> 
													
													<div class="col-md-6 video">
														<div class="form-group">
															<label>Itinerary Video</label>
															<input type="file" name="post_video[]" multiple class="form-control">
														</div>
													</div>
													<div class="col-md-6 video">
														<div class="form-group">
															<label>Itinerary Video Link</label>
															<input type="text" name="post_video_link" class="form-control">
														</div>
													</div> 
													
													<div class="col-md-12" id="image">
														<div class="form-group">
															<label>Itinerary Image</label>
															<input type="file" name="post_image[]" multiple class="form-control">
														</div>
													</div> 
													
													<div class="col-md-12" id="document">
														<div class="form-group">
															<label>Itinerary Document</label>
															<input type="file" name="post_documnet[]" multiple class="form-control">
														</div>
													</div> 
												</div>
											</div>
											<!--------------------------third card------------------------->
											<!--------------------------third card------------------------->
											<div class="card bg-white p-3 mt-4">
												<div class="row"> 
													
												</div> 
												<?php
													$sqlKeyVal = "SELECT id, term_key, term_value, term_extra_value, term_category, date_time FROM cms_options where term_key = 'itinerary_cat' ORDER BY `term_extra_value` asc";
													$resultKeyVal = $conn->query($sqlKeyVal);;
													//echo $sqlKeyVal;
													if ($resultKeyVal->num_rows > 0) { 
													?>
													<table class="table">
														<?php
														$noExtrs = 1;
															while($masterKey = $resultKeyVal->fetch_assoc()){ 
																$sqlLable = "SELECT id, term_key, term_value, term_extra_value, term_category, date_time FROM cms_options where term_key = '".$masterKey['id']."' AND term_extra_value='".$data['post_id']."'";
																//echo $sqlLable;
																$resultLable = $conn->query($sqlLable);
																if ($resultLable->num_rows > 0) {
																	$rowLable = $resultLable->fetch_assoc();
																}
																
																$extraArrVal = unserialize($masterKey['term_extra_value']);
																if($extraArrVal['value_type'] == 1){
																?>
																<tr>
																	<td>
																		<i class="<?php echo $extraArrVal['icon']; ?>"></i> <?php echo $masterKey['term_value'];?>
																	</td>
																	<td><input type="hidden" name="key[]" value="<?php echo $masterKey['id'];?>" class="form-control" id="key[]">
																	<input type="text" name="value[]" value="" class="form-control" id="value" ></td>
																</tr>
																<?php
																} 
																else if($extraArrVal['value_type']==2){
																?>
																<tr>
																	<td colspan =2> 
																		<div class="row subEdu">
																			<div class="col-md-12">
																				<button noExtrs="formBoxArea<?php echo $noExtrs;?>" data-value="<?php echo $masterKey['id'];?>" class="btn btn-sm btn-primary addFieldButton pull-right">Add New &nbsp; <span style="font-size:16px; font-weight:bold;">+ </span></button>
																			</div>
																			<div class="col-md-6">
																				<div class="form-group">
																					<input type="hidden" value="<?php echo $masterKey['id'];?>" name="superKeyValue[]">
																					<label ><i class="<?php echo $extraArrVal['icon']; ?>"></i>  <?php echo $masterKey['term_value'];?></label>
																				</div>
																			</div>
																			
																			<div class="col-md-12">
																				<div class="form-group">
																					<input type="hidden" name="key[]" value="<?php echo $masterKey['id'];?>" class="form-control" id="key[]">
																					<textarea name="value[]" id="value[]" class="ckeditor" value=""></textarea>
																				</div>
																			</div> 
																		</div>
																		<div id="formBoxArea<?php echo $noExtrs;?>">
																		</div>
																	</td>
																</tr>
																<?php
																}
															?> 
															<?php
															$noExtrs++;
															}
														}
													?>
												</table> 
											</div>
											<!--------------------------third card end------------------------->
											<!--------------------------third card end------------------------->
										</div>
										<!------------------------second card---------------------->
										<!------------------------second card---------------------->
										
										<div class="col-md-4">
											<div class="card bg-white p-3">
												<div class="container"> 
													<div class="row"> 
														<button type="button" class="btn btn-warning btn-sm ml-auto" data-toggle="modal" data-target="#mediaModal">
															<i class="fas fa-plus-square"></i>&nbsp;&nbsp;Select Media
														</button> 
													</div>
												</div>
												<div class="row">
													<div class="col-md-12">
														<div class="form-group">
															<label>In Category</label>
															<select name="in_category" class="form-control" required>
																<option value="">Select Category</option>
																<option value="Uncategorised">Uncategorised</option>
																<?php
																	$sqlcategory = "SELECT `category_id`,`category_name` FROM `page_category` WHERE `extra_info`='itinerary_cat' ORDER BY `category_id` DESC";
																	$result = $conn->query($sqlcategory);
																	
																	if ($result->num_rows > 0) {
																		while ($row = $result->fetch_assoc()) {
																		?>
																		<option value="<?php echo $row['category_id']; ?>"><?php echo $row['category_name']; ?></option>
																		<?php
																		}
																		} else {
																		echo "No Category Found";
																	}
																?>
															</select>
														</div>
													</div>
													<div class="col-md-12">
														<div class="form-group">
															<label>Template Type</label>
															<select type="text" name="template_type" class="form-control" required>
																<option>--Select--</option>
																<option value="default" selected>Default</option>
																<?php
																	$files1 = dirToArray_admin($template_dir_abs);
																	foreach ($files1 as $fileName) {
																	?>
																	<option value="<?php echo $fileName; ?>" ><?php echo ucwords(str_replace(array("_", "-", ".php"), " ", $fileName)); ?></option>
																	<?php
																	}
																?>
															</select>
														</div>
													</div>
													<div class="col-md-12 d-none">
														<div class="form-group">
															<label>Itinerary Parent </label>
															<select name="parent_post" class="form-control parentPost" id="parent_post">
																<option value="">Select Parent</option>
																<?php
																	$sqlParent = "SELECT `post_id`,`post_name` FROM `manage_post` WHERE `post_name`!='' AND `post_type`='post' ORDER BY `post_id` DESC ";
																	$resultParent = $conn->query($sqlParent);
																	if ($resultParent->num_rows > 0) {
																		while ($parentPost = $resultParent->fetch_assoc()) {
																		?>
																		<option value="<?php echo $parentPost['post_id']; ?>"><?php echo $parentPost['post_name']; ?></option>
																		<?php
																		}
																		} else {
																		echo "No Post Available For Be a Parent";
																	}
																?>
															</select>
														</div>
													</div>
													
													<div class="col-md-12">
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
													<div class="col-md-12"><hr></div>
													<div class="col-md-12">  
														<div class="form-group">
															<label>Post Keyword(seprated by(,))</label>
															<input type="text" placeholder="Like Keyword1, Keyword2" name="post_keyword" class="form-control" >
														</div> 
													</div>
													<div class="col-md-12">
														<div class="form-group">
															<label>Priority</label>
															<input type="number" name="priority" class="form-control">
														</div>
													</div>
													<div class="col-md-12"><hr></div>
													<div class="col-md-8">
														<div class="form-group">
															<label>Itinerary Status</label> <br>
															<input type="radio" name="status" value="1" required>&nbsp;Visible&nbsp;&nbsp;
															&nbsp;<input type="radio" name="status" value="0" required>Unvisible&nbsp;
														</div>
													</div>
													
													<div class="col-md-12 my-2">
														<div class="form-group">
															<div class="form-group">
																<label>Featured Image Link</label><br>
																<input type="text" value="" id="featuredImage" name="featuredImage" class="form-control">
															</div>
															<button type="button" value="Select Featured Image" data-toggle="modal" data-target="#mediaModal" id="addFeatured" name="addFeatured" class="btn btn-sm btn-warning float-right"><i class="fas fa-plus-square"></i>&nbsp;&nbsp;Select Featured Image</button>
															
														</div>
													</div>
													<div class="col-md-12"><hr></div>
													<div class="col-md-12 ">
														<div class="form-group float-right">
															<input type="hidden" name="lang" value="en">
															<input type="hidden" name="in_menu" value="">
															<input type="hidden" name="post_type" value="post">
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
			var add;
			var htmlId;
			var noExtrs;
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
				htmlId = $(this).data('value');
				noExtrs= $(this).attr('noExtrs');
				add = $('<div class="row subEdu"><div class="col-md-12"> <div class="form-group"><label>Key</label><input type="text" name="htmlKey'+htmlId+'[]" value=" " class="form-control" id="htmlKey"></div></div><div class="col-md-12"> <div class="form-group"><label>Value</label><textarea name="htmlValue'+htmlId+'[]" value="" class="form-control ckeditor" id="htmlValue"></textarea></div></div><input type="hidden" value="'+htmlId+'" name="htmlId'+htmlId+'[]"> <div class="col-md-12"><button class="btn btn-sm float-right btn-danger deleteEdu"><i class="fas fa-times-circle"></i></button></div><div class="col-md-12"> <hr> </div></div><div class="clearfix"></div>');
				if(inputs < max_fields){
					inputs++;
					$("#"+noExtrs).append(add);//add input box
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