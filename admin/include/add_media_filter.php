<!--The Modal-->
<style>
	.select2-container{
	width: 100% !important;
	}
	.modal-attr{ 
	position:absolute;
	display:none;
	top:0;
	left:0; 
	width:100vw;
	height:100vh;
	z-index:99999;
	}
	
	div.modal-attr-body {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%,-50%); 
    text-align: center;
	}
	.attr-layer {
    background-color: 
    rgba(0, 0,0, 0.8);
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
	z-index:-1;
	}
</style>
<div class="modal fade" id="mediaModal"  tabindex="-1" role="dialog">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			
			<!-- Modal Header -->
			<div class="modal-header">
				<h4 class="modal-title">Select Media</h4>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>
			
			<!-- Modal body -->
			<div class="modal-body"> 
				<div class="container-fluid">
					<form id="applyFilter">
						<div class="row">
							<div class="col-md-3">
								<div class="form-group p-1 border-bottom border-primary">
									<label>By Category</label><br>
									<select name="searchByCategory" id="searchByCategory" class="form-control w-100">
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
							
							<div class="col-md-3 ">
								<div class="form-group p-1 border-bottom border-primary">
									<label>By Media Type</label><br>
									<select class="form-control" name="mediaType" id="mediaType">
										<option value="">Select Media Type</option>
										<option value="image">Image</option>
										<option value="audio">Audio</option>
										<option value="video">Video</option>
										<option value="document">Document</option>
										<option value="descriptive">Descriptive</option>
									</select>
								</div>
							</div> 
							<div class="col-md-3">
								<div class="form-group  p-1 border-bottom border-primary">
									<label>By Date</label>
									<input type="date" class="form-control form-control-sm" name="byDate" id="byDate">
								</div>
							</div> 
							<div class="col-md-3">
								<div class="form-group  p-1 border-bottom border-primary">
									<!--<form id="" method="post" action="update_media.php">-->
									<label>Search</label>
									<input type="text" value="" class=" form-control form-control-sm" id="searchAll" name="searchAll">
									<!--</form> -->
								</div>
							</div>
							<div class="col-md-10"><b class="float-right">(If you use this filter it may crash the browser. Due to heavy load of data.)</b></div>
							<div class="col-md-2">
								<div class="form-group">
									<input type="checkbox" class="form-check-input float-right" name="showAllMedia" id="showAllMedia" value="">Show All Media
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<input type="button" name="applyFilters" class="btn btn-warning btn-sm float-right" id="filterAjaxCall" value="Apply Filters">
								</div>
							</div>
							
						</div>
						
					</form>
					<div class="my-2" id ="searchDiv">
						<!-- Nav tabs -->
						<ul class="nav nav-tabs">
							<li class="nav-item mr-1">
								<a class="nav-link active  btn-primary" data-toggle="tab" href="#media">Media Content</a>
							</li>
							<li class="nav-item  mr-1">
								<a class="nav-link  btn-primary" data-toggle="tab" href="#postMedia">Uploaded Media In Post</a>
							</li>
							<li class="nav-item  mr-1">
								<a class="nav-link  btn-primary" data-toggle="tab" href="#pageMedia">Uploaded Media In Page</a>
							</li>
							<li class="nav-item  mr-1">
								<a class="nav-link  btn-primary" data-toggle="tab" href="#attachMedia">Uploaded Media In Associated Post</a>
							</li>
						</ul>
						
						<!-- Tab panes -->
						<div class="tab-content">
							<div class="tab-pane container active" id="media">
								<div class="row my-2" >
									<?php 
										$sqlMedia = "SELECT * FROM `media_library` WHERE `media` !='' AND `is_archive`='0' ORDER BY `id` DESC LIMIT 0,10"; 
										$mediaResult = $conn->query($sqlMedia); 
										
										if($mediaResult->num_rows > 0 ) {
										?>
										<?php 
											while($mediaData = $mediaResult->fetch_assoc()){
											?>
											
											<div class="col-md-3  my-2"> 
												<div class="card " >
													<div class="card-header" style="font-size:12px;"><?php echo $mediaData['media_title'];?></div>
													
													<?php
														$mediaUrl = $url."uploads/".$mediaData['media_type']."/".$mediaData['media'];
														if($mediaData['media_type'] == 'image'){
															$mediaUrl = $url."uploads/other/".$mediaData['media'];
															?>
														<img style="height:100px;" class="card-img-top" src="<?php echo $mediaUrl;?>" >
														<?php } 
														else if($mediaData['media_type'] == 'documents'){ ?>
														<center><a href="<?php echo $mediaUrl;?>" style="color:#13818a;" target="_blank"><i class="fas fa-file-pdf fa-4x"></i></a></center>
														<?php }else if($mediaData['media_type'] == 'audio'){?>
														<center><a href="<?php echo $mediaUrl;?>" style="color:#13818a;" target="_blank"><i class="fas fa-file-audio fa-4x"></i></a></center>
														<?php
														}else if($mediaData['media_type'] == 'video'){?>
														<center><a href="<?php echo $mediaUrl;?>" style="color:#13818a;" target="_blank"><i class="fas fa-file-video fa-4x"></i></a></center>
														<?php
														}else if($mediaData['media_type'] == 'descriptive'){?>
														<?php
														}
													?>
													<?php
														if($mediaData['content_type'] != 'image'){
															echo "<center><b>";
															$fileName = explode('.',$mediaData['media']);
															$withoutExt = str_replace('-', ' ',$fileName[0]);
															
															echo $withoutExt."</b></center>";
														}
													?>
													<div class="card-footer ">
														<div class="row">
															<div class="col-md-12 wrap">
																<?php
																	if($mediaData['media_type'] == 'image'){?>
																	<button type="button" class="btn btn-sm  btn-warning btn-block  mediaLinkCopy" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">Copy Link</button>
																	<button  type="button" class="btn btn-sm  btn-warning btn-block addToFeatured" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">Add Featured Image</button>
																	<button  type="button" class="btn btn-sm  btn-warning btn-block addToEditor" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">+Add To Editor</button>
																	<?php } 
																	else if($mediaData['media_type'] == 'documents'){ ?>
																	<button type="button" class="btn btn-sm  btn-warning btn-block  mediaLinkCopy" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">Copy Link</button>
																	<button  type="button" class="btn btn-sm  btn-warning btn-block addToEditor" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">+Add To Editor</button>
																	
																	<?php }else if($mediaData['media_type'] == 'audio'){?>
																	<button type="button" class="btn btn-sm  btn-warning btn-block  mediaLinkCopy" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">Copy Link</button>
																	<?php
																	}else if($mediaData['media_type'] == 'video'){?>
																	<button type="button" class="btn btn-sm  btn-warning btn-block  mediaLinkCopy" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">Copy Link</button>
																	
																	<?php
																	}else if($mediaData['media_type'] == 'descriptive')
																	{?>
																	<button type="button" class="btn btn-sm  btn-warning btn-block  mediaLinkCopy" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">Copy Link</button>
																	<button  type="button" class="btn btn-sm  btn-warning btn-block addToFeatured" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">Add Featured Image</button>
																	<button  type="button" class="btn btn-sm  btn-warning btn-block addToEditor" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">+Add To Editor</button>
																	<?php
																	}
																?>
																
															</div>
														</div>
													</div>
												</div> 
											</div>
											<?php
											}
										}
										else{ ?>
										<div class="col-md-12 text-white my-3" > 
											<div class="alert alert-warning">
												<center> No Related Media Found.</center>
											</div>
										</div>
										<?php 
										}
									?> 
								</div>	
							</div>
							<?php 
								$tabsPane = array(
								"postMedia" => "post",
								"pageMedia" => "page",
								"attachMedia" => "attachment",
								);
								
								foreach($tabsPane as $key => $value){
								?>
								<div class="tab-pane container fade" id="<?php echo $key ?>">
									<div class="row my-2" >
										<?php 
											
											$attachMediasql = "SELECT * FROM `manage_post` WHERE `post_type` = '".$value."' AND ( content_link != '' OR post_image != '' )"; 
											
											if(!empty($_POST['searchAll'])){
												$keyword = $_POST['searchAll']; 
												$attachMediasql .= " AND ( `media_type` LIKE '%".$keyword."%'  OR `category_id` LIKE '%".$keyword."%'  OR `post_name` LIKE '%".$keyword."%'   OR `post_title` LIKE '%".$keyword."%'  )  ";
											}
											
											if(!empty($_POST['mediaType'])){
												$keyword = $_POST['mediaType']; 
												$attachMediasql .= " AND `content_type` LIKE '%".$_POST['mediaType']."%' ";
											} 
											
											if(!empty($_POST['byDate'])){
												$keyword = $_POST['byDate']; 
												$input_date=$_POST['byDate'];
												$date=date("Y-m-d",strtotime($input_date));
												$attachMediasql .= " AND DATE(`post_date`) = '".$date."' ";
												//echo $sql;
											}
											
											if(!empty($_POST['searchByCategory'])){
												$keyword = $_POST['searchByCategory']; 
												$attachMediasql .= " AND `category_id` = '".$_POST['searchByCategory']."' ";
											}
											if(empty($_POST['showAllMedia'])){
												$attachMediasql .= "ORDER BY `post_id` DESC LIMIT 0,10"; 
											}
											//echo $attachMediasql;
											$attachMediaResult = $conn->query($attachMediasql); 
											if ( $attachMediaResult->num_rows > 0 ) {
											?>
											<?php 
												while($attachMedia = $attachMediaResult->fetch_assoc()){
													$tempUrlMedia = '';
												?>
												
												<div class="col-md-3  my-2"> 
													<div class="card " >
														<div class="card-header" style="font-size:12px;"><?php echo $attachMedia['post_name'];?></div>
														
														<?php
															if($attachMedia['content_type'] == 'image'){
																$tempUrlMedia = $url."uploads/".$attachMedia['post_type']."/".$attachMedia['content_type']."/".$attachMedia['content_link'];
															?>
															<img style="height:100px;" class="card-img-top" src="<?php echo $tempUrlMedia; ?>" >
															<?php } 
															else if($attachMedia['content_type'] == 'document'){ 
																$tempUrlMedia = $url."uploads/".$attachMedia['post_type']."/".$attachMedia['content_type']."/".$attachMedia['content_link'];
															?>
															<center><a href="<?php echo $tempUrlMedia; ?>" style="color:#13818a;" target="_blank"><i class="fas fa-file-pdf fa-4x"></i></a></center>
															<?php }
															else if($attachMedia['content_type'] == 'audio'){
																$tempUrlMedia = $url."uploads/".$attachMedia['post_type']."/".$attachMedia['content_type']."/".$attachMedia['content_link'];
															?>
															<center><a href="<?php echo $tempUrlMedia; ?>" style="color:#13818a;" target="_blank"><i class="fas fa-file-audio fa-4x"></i></a></center>
															<?php
																}else if($attachMedia['content_type'] == 'video'){
																$tempUrlMedia  = $url."uploads/".$attachMedia['post_type']."/".$attachMedia['content_type']."/".$attachMedia['content_link'];
															?>
															<center><a href="<?php echo $tempUrlMedia; ?>" style="color:#13818a;" target="_blank"><i class="fas fa-file-video fa-4x"></i></a></center>
															<?php
															}
															else if($attachMedia['content_type'] == 'descriptive'){
																if(!empty($attachMedia['post_image'])){
																	$tempUrlMedia = $url."uploads/".$attachMedia['post_type']."/".$attachMedia['content_type']."/".$attachMedia['post_image'];
																?> 
																<img style="height:150px;" class="card-img-top" src="<?php echo $tempUrlMedia; ?>" >
																
																<?php
																}
															}  
														?>
														<?php
															if($attachMedia['content_type'] != 'image'){
																echo "<center><b>";
																$fileName = explode('.',$attachMedia['content_link']);
																$withoutExt = str_replace('-', ' ',$fileName[0]);
																
																echo $withoutExt."</b></center>";
															}
														?>
														<div class="card-footer ">
															<div class="row">
																<div class="col-md-12 wrap">
																	<?php
																		if(!empty($tempUrlMedia)){ 
																		?>
																		<button type="button" class="btn btn-sm btn-warning btn-block mediaLinkCopy" data-clipboard-text="<?php echo $tempUrlMedia; ?>" data-clipboard-action="copy">Copy Link</button>
																		<button type="button"  class="btn btn-sm  btn-warning btn-block  addToFeatured" data-clipboard-text="<?php echo $tempUrlMedia; ?>" data-clipboard-action="copy">+Featured Image</button>
																		<button  type="button" class="btn btn-sm  btn-warning btn-block addToEditor" data-clipboard-text="<?php echo $tempUrlMedia;?>" data-clipboard-action="copy">+Add To Editor</button>
																	<?php } ?>  
																</div>
															</div>
														</div>
													</div> 
												</div>
												<?php
												}
											}
											else{ ?>
											<div class="col-md-12 text-white my-3" > 
												<div class="alert alert-warning">
													<center> No Related Media Found For <?php echo $value; ?>.</center>
												</div>
											</div>
											<?php 
											}
										?> 
									</div>
								</div>
							<?php }?>
						</div>
					</div>
				</div>
			</div>
			
			<!-- Modal footer -->
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
			</div>
			
		</div>
	</div>
</div>
<!--------------------------------------------------------modal end----------------------------------->


<!--------------------------------------------------------addtoeditor modal----------------------------------->

<div class="modal-attr" id="addToEditorModal">
	<div class="attr-layer"></div>
	<div class=" h-100 w-100 d-flex align-items-center" >
		<div class=" modal-attr-body  "> 
			<div class="p-1 row bg-white">
				<div class="col-md-12">
					<h4 class=" text-center">Image Properties</h4>
				</div>
			</div>
			<div class="p-5 row bg-white">
				<div class="col-md-12">
					<div class="form-group">
						<label>Image URL</label>
						<input type="url" name="image_url" id="imageUrl" class="form-control">
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						<label>Border</label>
						<input type="text" name="border" id="imageBorder"  value="" class="form-control">
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						<label>Image Height</label>
						<input type="text" name="image_height"  value=""  id="imageHeight" class="form-control">
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						<label>Image Width</label>
						<input type="text" name="image_width" value="" id="imageWidth" class="form-control">
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						<label>Link</label>
						<input type="text" name="image_link" value="" id="imageLink" class="form-control">
					</div>
				</div>
			</div>
			<div class="p-1 row bg-white">
				<div class="col-md-12">  
					<button type="button" class="btn btn-info" id="addImageAttr">Insert Image</button> 
					<button type="button" class="btn btn-danger" id="closeAttr"  >Close</button> 
				</div>
			</div> 
			
		</div> 
	</div>
</div>
