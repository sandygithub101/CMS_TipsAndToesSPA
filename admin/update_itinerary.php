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
		<label>itinerary Description </label>
		<textarea name="description" id="description" class="ckeditor" value="">
		</textarea>
		</div>
		</div>

		<div class="col-md-12">
		<div class="form-group">
		<label>itinerary Image</label>
		<input type="file" name="post_content_image" class="form-control">

		</div>
		</div>

		</div>';

		$emptyVideoHtml = ' 
		<div class="col-md-6 video">
		<div class="form-group">
		<label>itinerary Video</label>
		<input type="file" name="post_video" class="form-control">
		</div>
		</div>
		<div class="col-md-6 video">
		<div class="form-group">
		<label>itinerary Video Link</label>
		<input type="text" name="post_video_link" class="form-control">
		</div>
		</div>';

		$emptyAudioHtml = ' 
		<div class="col-md-12" id="audio">
		<div class="form-group">
		<label>itinerary Audio</label>
		<input type="file" name="post_audio" class="form-control">
		</div> 
		</div>';

		$emptyImageHtml = '
		<div class="col-md-12" id="image">
		<div class="form-group">
		<label>itinerary Image</label>
		<input type="file" name="post_image" class="form-control">
		</div>
		</div>';

		$emptyDocumentHtml = '
		<div class="col-md-12" id="document">
		<div class="form-group">
		<label>itinerary Document</label>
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
								if ($data['parent_post'] == 0 || $data['post_type'] != 'attachment') {
									$displayAssoc = 1;
								} else {
									$displayAssoc = 0;
								}
								?>
								<form action="source/update_itinerary.php" method="post" enctype="multipart/form-data">
									<input type="hidden" name="post_id" value="<?php echo $data['post_id']; ?>">
									<?php
									if (isset($_GET["status"])) {
										$status = $_GET["status"];
										if ($status == 1) {
											?>
											<div class="alert alert-info alert-dismissible">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<strong></strong>Itinerary successfully created.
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
								<div class="page-header">Update Itinerary</div>

								<div class="row">
									<div class="col-md-8">

										<div class="card bg-white p-3">
											<div class="row">
												<div class="col-md-6">
													<div class="form-group">
														<label>Itinerary Name</label>
														<input type="text" name="name" value="<?php echo $data['post_name']; ?>" class="form-control" required>
													</div>
												</div>

												<div class="col-md-6">
													<div class="form-group">
														<label>Itinerary Title </label>
														<input type="text" name="post_title" value="<?php echo $data['post_title']; ?>" class="form-control">
													</div>
												</div>

												<div class="col-md-12">
													<div class="form-group">
														<label>Short Discription</label>
														<textarea class="form-control" name="short_discription" rows="3"><?php echo $data['short_discription']; ?></textarea>
													</div>
												</div>

													<!------------<div class="col-md-6">
														<div class="form-group">
														<label>Content Type</label>
														<select name="content_type" id="content_type" class="form-control" required>
														<option value="">Select Content Type</option>
														<option <?php #if ($data['content_type'] == 'descriptive') {echo "selected";}?> value="descriptive">Descriptive</option>
															<option <?php #if ($data['content_type'] == 'audio') {echo "selected";}?> value="audio">Audio</option>
																<option <?php #if ($data['content_type'] == 'video') {echo "selected";}?> value="video">Video</option>
																	<option <?php #if ($data['content_type'] == 'image') {echo "selected";}?> value="image">Image</option>
																		<option <?php #if ($data['content_type'] == 'document') {echo "selected";}?> value="document">Document</option>
																			</select>
																			</div>
																		</div>------------------>
																		<input type="hidden" name="content_type" value="">
																		<?php
																		if ($data['content_type'] == 'descriptive') {
																			echo $emptyAudioHtml;
																			echo $emptyVideoHtml;
																			echo $emptyImageHtml;
																			echo $emptyDocumentHtml;
																			?>
																			
																			<div class="row p-3" id="descriptive">
																				<div class="col-md-12">
																					<div class="form-group">
																						<label>Itinerary Description </label>
																						<textarea name="description" id="description" class="ckeditor" value="">
																							<?php echo htmlspecialchars_decode($data['post_content']); ?>
																						</textarea>
																					</div>
																				</div>
																				
																				<div class="col-md-6">
																					<div class="form-group">
																						<label>Itinerary Image</label>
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
																					<label>itinerary Audio</label>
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
																						<label>Itinerary Video</label>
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
																								<label>Itinerary Video Link</label>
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
																								<label>Itinerary Image</label>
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
																								<label>Itinerary Document</label>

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
																			<div class="card bg-white p-3 mt-4">

																	<!-----------------------------<div class="row"> 
																		<div class="col-md-12">
																		<button class="btn btn-sm btn-primary addFieldButton pull-right">Add New &nbsp; <span style="font-size:16px; font-weight:bold;">+ </span></button>
																		</div>
																	</div>--------------------->
																	<?php
																	$sqlKeyVal = "SELECT id, term_key, term_value, term_extra_value, term_category, date_time FROM cms_options where term_key = 'itinerary_cat' ORDER BY `term_extra_value` asc";
																	$resultKeyVal = $conn->query($sqlKeyVal);;
																		//echo $sqlKeyVal;
																	if ($resultKeyVal->num_rows > 0) {

																			//$rowKeyVals[$masterKey['id']] = $rowKeyVals[$masterKey['term_value']];


																		?>
																		<table class="table">
																			<?php
																			while($masterKey = $resultKeyVal->fetch_assoc()){
																					//foreach($rowKeyVals as $master_key => $master_key_value) {
																				$sqlLable = "SELECT id, term_key, term_value, term_extra_value, term_category, date_time FROM cms_options where term_key = '".$masterKey['id']."' AND term_extra_value='".$data['post_id']."'";
																					 //echo $sqlLable;
																				$resultLable = $conn->query($sqlLable);
																				if ($resultLable->num_rows > 0) {
																					$rowLable = $resultLable->fetch_assoc();
																				}

																					//var_dump($rowLable);
																				$extraArrVal = unserialize($masterKey['term_extra_value']);
																				if($extraArrVal['value_type'] == 1){
																					?>
																					<tr>
																						<td>
																							<i class="<?php echo $extraArrVal['icon']; ?>"></i> <?php echo $masterKey['term_value'];?>
																							
																						</td><input type="hidden" name="key[]" value="<?php echo $masterKey['id'];?>" class="form-control" id="key[]">
																						<td><input type="hidden" name="key_val_id[]" value="<?php echo $rowLable['id'];?>" class="form-control" id="key_val_id[]">
																							<input type="text" name="value[]" value="<?php echo $rowLable['term_value'];?>" class="form-control" id="value" ></td>
																						<!---<td>
																							<div class="col-md-12"><button data-value='<?php #echo $rowKeyVal['id']?>' data-confirm='Are you sure you want to delete. Once delete is permanent deleted.' class="btn btn-sm float-right btn-danger deleteEdu"><i class="fas fa-times-circle"></i></button></div>
																						</td>--->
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
																										<label ><i class="<?php echo $extraArrVal['icon']; ?>"></i> <?php echo $masterKey['term_value'];?></label>
																									</div>
																								</div>
																								<!---<div class="col-md-6"><button data-value='<?php #echo $rowKeyVal['id']?>' data-confirm='Are you sure you want to delete. Once delete is permanent deleted.' class="btn btn-sm float-right btn-danger deleteEdu"><i class="fas fa-times-circle"></i></button></div>--->
																								<div class="col-md-12">
																									<div class="form-group">

																										<input type="hidden" name="key[]" value="<?php echo $masterKey['id'];?>" class="form-control" id="key[]">

																										<input type="hidden" name="key_val_id[]" value="<?php echo $rowLable['id'];?>" class="form-control" id="key[]">

																										<textarea name="value[]" id="value[]" class="ckeditor" value=""><?php echo $rowLable['term_value']?></textarea>
																									</div>
																								</div> 
																								<?php
																								$sqlExtraKeyVal = "SELECT id, term_key, term_value, term_extra_value, term_category, date_time FROM cms_options where term_category = '".$masterKey['id']."' AND term_extra_value='".$data['post_id']."'";
																								$resultExtraKeyVal = $conn->query($sqlExtraKeyVal);
																								if ($resultExtraKeyVal->num_rows > 0) {
																									while($rowExtraKeyVal = $resultExtraKeyVal->fetch_assoc()){
																										?>
																										<div class="row subEdu">
																											<div class="col-md-12">
																												<div class="form-group">
																													<label>Key</label>
																													<input type="text" name="htmlKey[]" value="<?php echo $rowExtraKeyVal['term_key'];?>" class="form-control" id="htmlKey">
																												</div>
																											</div>
																											<div class="col-md-12">
																												<div class="form-group">
																													<label>Value</label>
																													<textarea name="htmlValue[]" class="form-control ckeditor" id="htmlValue"><?php echo $rowExtraKeyVal['term_value'];?></textarea>
																												</div>
																											</div>
																											<input type="hidden" value="<?php echo $rowExtraKeyVal['id'];?>" name="htmlId[]">
																											<div class="col-md-12"><button data-value='<?php echo $rowExtraKeyVal['id']?>' data-confirm='Are you sure you want to delete. Once delete is permanent deleted.' class="btn btn-sm float-right btn-danger deleteEduSub"><i class="fas fa-times-circle"></i></button></div>
																										</div>
																										<?php
																									}
																								}
																								?>
																								<div class="col-md-12">
																									<hr>
																								</div>
																							</div>
																							<div id="formBoxArea<?php echo $noExtrs;?>">
																							</div>
																						</div>
																					</td>
																				</tr>
																				<?php
																				$noExtrs++;
																			}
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
																				<?php
																				$sqlcategory = "SELECT `category_id`,`category_name` FROM `page_category` ORDER BY `category_name` ASC";
																				$result = $conn->query($sqlcategory);

																				if ($result->num_rows > 0) { 
																					while ($row = $result->fetch_assoc()) {
																						?>
																						<option <?php if ($data['category_id'] == $row['category_id']) {echo "selected";}?> value="<?php echo $row['category_id']; ?>"><?php echo $row['category_name']; ?></option>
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
																				<?php

																				$files1 = dirToArray_admin($template_dir_abs);

																				foreach ($files1 as $fileName) {
																					var_dump($fileName);
																					?>
																					<option value="<?php echo $fileName; ?>" <?php if ($fileName == $data['template_type']) {echo "selected";}?> ><?php echo ucwords(str_replace(array("_", "-", ".php"), " ", $fileName)); ?></option>
																					<?php

																				}
																				?>
																			</select>
																		</div>
																	</div>
																	
																	<div class="col-md-12 d-none">
																		<div class="form-group">
																			<label>itinerary Parent </label>
																			<select name="parent_post" class="form-control parentPost" id="parent_post">
																				<option value="">Select Parent</option>
																				<?php
																				$sqlParent = "SELECT `post_id`,`post_name` FROM `manage_post` WHERE `post_name`!='' ORDER BY `post_id` DESC ";
																				$resultParent = $conn->query($sqlParent);
																				if ($resultParent->num_rows > 0) {
																					while ($parentitinerary = $resultParent->fetch_assoc()) {
																						?>
																						<option <?php if ($data['parent_post'] == $parentPost['post_id']) {echo "selected";
																						$temparantId = $parentPost['post_id'];}?> value="<?php echo $parentPost['post_id']; ?>"><?php echo $parentPost['post_name']; ?></option>
																						<?php
																					}
																				} else {
																					echo "No itinerary Available For Be a Parent";
																				}
																				?>
																			</select>
																		</div>
																		<?php
																		if (!empty($temparantId)) {
																			?>
																			<input class=" btn  btn-sm  float-right btn-warning " type="button" value="Click to Access Parent Post" id="temparantIdBtn" name="submit">
																		<?php }?>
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
																						<option value="<?php echo $assocMedia['post_id']; ?>" <?php if ($assocMedia['post_id'] == $data['associated_gallery']) {echo "selected";}?>><?php echo $assocMedia['post_title']; ?></option>
																						<?php
																					}
																				} else {
																					echo "No itinerary Found";
																				}
																				?>
																			</select>
																		</div>
																	</div>
																	<div class="col-md-12"><hr></div>
																	
																	<div class="col-md-12">
																		<div class="form-group">
																			<label>itinerary Keyword(seprated by(,))</label>
																			<input type="text" placeholder="Like Keyword1, Keyword2" name="post_keyword" value="<?php echo $data['post_keyword']; ?>" class="form-control" >
																		</div>
																	</div>
																	
																	<div class="col-md-12">
																		<div class="form-group">
																			<label>Priority</label>
																			<input type="number" name="priority" value="<?php echo $data['post_priority']; ?>" class="form-control">
																		</div>
																	</div>
																	<div class="col-md-12"><hr></div>
																	
																	<div class="col-md-8">
																		<div class="form-group">
																			<label>itinerary Status</label> <br>
																			<input type="radio" required name="status" <?php if ($data['post_status'] == 1) {echo "checked";}?> value="1">&nbsp;&nbsp;Visible
																			&nbsp;&nbsp;<input required type="radio" name="status" <?php if ($data['post_status'] == 0) {echo "checked";}?> value="0">&nbsp;Unvisible
																		</div>
																	</div>
																	<div class="col-md-12 my-2">
																		<div class="form-group">
																			<div class="form-group">
																				<label>Featured Image Link</label><br>
																				<input type="text" value="<?php echo $data['featured_image']; ?>" id="featuredImage" name="featuredImage" class="form-control">
																			</div>
																			<button type="button" value="Select Featured Image" data-toggle="modal" data-target="#mediaModal" id="addFeatured" name="addFeatured" class="btn btn-sm btn-warning float-right"><i class="fas fa-plus-square"></i>&nbsp;&nbsp;Select Featured Image</button>
																			<br>
																		</div>
																	</div>
																	<div class="col-md-12"><hr></div>
																	<div class="col-md-12 ">
																		<div class="form-group float-right">
																			<input type="hidden" name="lang" value="en">
																			<input type="hidden" name="in_menu" value="">
																			<input type="hidden" name="post_type" value="post">
																			<input type="hidden" name="prev_filename" value="<?php echo $data['post_image'] ?>">
																			<input type="hidden" name="slug" value="<?php echo $data['slug']; ?>">
																			<input type="hidden" name="prev_content_link" value="<?php echo $data['content_link'] ?>">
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
												toastr["success"]("Please Select itinerary to delete.")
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
								htmlId = $(this).data('value');
								noExtrs= $(this).attr('noExtrs');
								step= 'htmlValue'+inputs; 
								add = $('<div class="row subEdu"><div class="col-md-12"> <div class="form-group"><label>Key</label><input type="text" name="htmlKey'+htmlId+'[]" value=" " class="form-control" id="htmlKey"></div></div><div class="col-md-12"> <div class="form-group"><label>Value</label><textarea name="htmlValue'+htmlId+'[]" value="" class="form-control ckeditor" id="htmlValue'+inputs+'"></textarea></div></div><input type="hidden" value="'+htmlId+'" name="htmlId'+htmlId+'[]"> <div class="col-md-12"><button class="btn btn-sm float-right btn-danger deleteEdu"><i class="fas fa-times-circle"></i></button></div><div class="col-md-12"> <hr> </div></div><div class="clearfix"></div>');

								if(inputs < max_fields){
									inputs++;
									$("#"+noExtrs).append(add);//add input box
									 CKEDITOR.replace(step)
								}
								else
								{
									alert('You Reached the limits')
								}

							});
							$(document).on("click",".deleteEdu", function(e){
								e.preventDefault();$(this).closest(".subEdu").remove(); /*$(this).parent('div').remove(); */inputs--;
							});	
							$(document).on("click",".deleteEduSub", function(e){
								e.preventDefault();
								//alert();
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