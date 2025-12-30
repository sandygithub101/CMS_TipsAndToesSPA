<?php
	include("../include/common.php");
	if(!isset($_POST['media_id'])){
		header("location:manage_media_gallery.php");
		}else{
		$_SESSION['temp_media_id'] = $_POST['media_id'];
	}
	$title="Update Media";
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
						<div class="col-md-1">
							
						</div>
						<div class="col-md-10">
							<?php
								$id=$_POST['media_id'];
								$sql="SELECT * FROM `media_library` WHERE `id`='".$id."'";
								$result = mysqli_query($conn,$sql);
								$data = mysqli_fetch_assoc($result);
							?>
							<form action="source/update_create_media.php" method="post" enctype="multipart/form-data"> 
								<input type="hidden" name="id" value="<?php echo $data['id'];?>">
								<?php 
									if(isset($_GET["status"])){
										$status=$_GET["status"];
										if($status == 1){
										?>
										<div class="alert alert-info alert-dismissible">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<strong></strong>page successfully created.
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
									<div class="page-header"> Media gallery</div> 
									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label>Media title</label> 										
												<input type="text"  name="media_title" class="form-control" value="<?php echo $data['media_title'];?>" required> 
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group"> 
												<label>Media link</label> 
												<input type="url"   name="media_link" value="<?php echo $data['media_link'];?>"  class="form-control"   />
											</div>
										</div>
									</div>
									<div class="form-group">
										<label>Media description</label>
										<textarea name="description"  class="form-control" ><?php echo $data['media_description'];?></textarea>
									</div>
									<div class="row">
										<div class="col-md-6">
											<div class="form-group"> 
												<label>Media type </label> 
												<select name="media_type"class="form-control">
													<option>--Select--</option>
													<option <?php if($data['media_type'] == 'image'){ echo "selected";}?> value="image">Image</option>
													<option <?php if($data['media_type'] == 'video'){ echo "selected";}?> value="video">Video</option>
													<option <?php if($data['media_type'] == 'audio'){ echo "selected";}?> value="audio">Audio</option>
													<option <?php if($data['media_type'] == 'documents'){ echo "selected";}?> value="documents">Documents</option>
												</select>
											</div>
										</div>
										<div class="col-md-6 checkbox">
											<label><b>Is featured</b> </label> <br>
											<div class="form-check-inline">
												<label class="form-check-label">
													<input type="radio" class="form-check-input" name="is_featured" <?php if($data['is_featured'] == 1){ echo "checked";}?> value="1">Yes
												</label>
											</div>
											<div class="form-check-inline">
												<label class="form-check-label">
													<input type="radio" class="form-check-input" name="is_featured" <?php if($data['is_featured'] == 0){ echo "checked";}?> value="0">No
												</label>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-6">
											<div class="form-group"> 
												<label>Category Id </label>
												<select type="text" name="category_id" class="form-control" required>
													<option value="0">--Select--</option>
													<?php
														$sql="SELECT `category_id`,`category_name` FROM `page_category` ";
														$result=mysqli_query($conn,$sql);
														while($data1=mysqli_fetch_array($result)){ ?>
														<option <?php if($data['category_id'] == $data1['category_id']){ echo "selected";}?> value="<?php echo $data1['category_id'];?>">
														<?php echo $data1['category_name'];?></option> <?php } ?>
												</select>
											</div>
										</div>
										<div class="col-md-6 checkbox">
											<div class="form-group align-text-center"> 
												<label><b>Is visible</b> </label> <br>
												<div class="form-check-inline">
													<label class="form-check-label">
														<input type="radio" class="form-check-input" name="is_visible" <?php if($data['is_visible'] == 1){ echo "checked";}?> value="1">Yes
													</label>
												</div>
												<div class="form-check-inline">
													<label class="form-check-label">
														<input type="radio" class="form-check-input" name="is_visible" <?php if($data['is_visible'] == 0){ echo "checked";}?> value="0">No
													</label>
												</div>
											</div>
										</div>
									</div>
									
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label>Upload Media</label>
												<input type="file" name="media" class="form-control">
												<?php if(!empty($data['media']) && $data['media_type'] == 'image'){
												?>
												<img src="<?php echo $url."uploads/other/".$data['media'];?>" class='img-fluid' style='width:100px;' >
												<?php }
												else if(!empty($data['media']) && $data['media_type'] == 'audio'){?>
												<b>Audio File-</b><a href="<?php echo $url."uploads/other/".$data['media'];?>" target="_blank"><?php echo $data['media'];?></a>
												<?php
												}else if(!empty($data['media']) && $data['media_type'] == 'video'){?>
												<b>Video File-</b><a href="<?php echo $url."uploads/other/".$data['media'];?>" target="_blank"><?php echo $data['media'];?></a>
												<?php
												}else if(!empty($data['media']) && $data['media_type'] == 'documents'){?>
												<a href="<?php echo $url."uploads/other/".$data['media'];?>" target="_blank" >Uploaded document</a>
												<?php
												} else{ ?>
												<b>No Media Uploaded</b>
												<?php  } ?>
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
									<div class="form-group">
										<input type="hidden" name="prev_filename" value="<?php echo $data['media']?>">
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
	
	
	
	<?php include("include/common_js.php"); ?>
	<?php include("include/footer.php"); ?>
	</body>
	
	</html>																				