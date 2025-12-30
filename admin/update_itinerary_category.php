<?php	
	include("../include/common.php");
	include("include/check_session_dashboard.php");
	$title=$adminTitle;
	$keywords= "" ;
	$description= "" ;
	$pageImage= "" ;
?>
<!DOCTYPE html>
<html lang="en">
	<title> <?php echo $title; ?></title>
	<head>
		<?php include("include/common_meta.php"); ?>
		
		<!-- Custom styles for this template-->
		<?php include("include/common_css.php"); ?>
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
		
		<?php include("include/nav_bar.php"); ?>
		
		<div id="wrapper">
			
			<?php include("include/side_bar.php"); ?>
			
			<div id="content-wrapper">
				
				<div class="container">
					<div class="row">
						<div class="col-md-2">
							
						</div>
						<div class="col-md-8">
							<?php
								$cat_id=$_GET['cat_id'];
								$sql="SELECT * FROM `page_category` WHERE `category_id`='".$cat_id."'";
								$result = mysqli_query($conn,$sql);
								$data = mysqli_fetch_assoc($result);
							?>
							<form id="regform" action="source/update_category_itinerary.php" method="post" enctype="multipart/form-data"> 
								<?php 
									if(isset($_GET["status"])){
										$status=$_GET["status"];
										if($status == 1){
										?>
										<div class="alert alert-info alert-dismissible">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<strong></strong>itinerary category succesfully updated.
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
									<div class="page-header">Update Itinerary Category</div>
									
									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label>Itinerary Category Name</label>
												<input type="text" name="category_name" value="<?php echo $data['category_name']?>" class="form-control" required>
											</div>
										</div>
										
										<div class="col-md-6">
											<div class="form-group">
												<label>Slug </label> 
												<input type="text" name="category_slug" value="<?php echo $data['category_slug']?>" class="form-control">
											</div>
										</div>
									</div>
									
									<div class="row">
										<div class="col-md-12">
											<div class="form-group"> 
												<label>Page Description </label> 
												<textarea name="description" class="form-control ckeditor" value="">
													<?php echo htmlspecialchars_decode($data['category_description']); ?>
												</textarea>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label>Priority * (default priority is 0)</label>
												<input type="number" value="<?php echo $data['category_priority']; ?>" name="priority" class="form-control" >
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label>Display Type</label>
												<select type="text" id="menu_display" name="menu_display" class="form-control" required>
													<option>--Select--</option>
													<option value="1" <?php if($data['menu_display']== 1){ echo "selected";}?> name="">In menu</option>
													<option value="0" <?php if($data['menu_display']== 0){ echo "selected";}?> name="">Sub menu</option>
													<option value="2" <?php if($data['menu_display']== 2){ echo "selected"; }?> name="">Other</option>
												</select>
											</div>
										</div>
									</div>
									<!----<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label>Select Language</label> 
												<select name="lang" class="form-control"> 
													<option value="en" selected>English</option>
													<?php
														/*$sqlLang = "SELECT * FROM `cms_options` WHERE `term_category` ='lang'";
														$resultLang = $conn->query($sqlLang);
														
														if ($resultLang->num_rows > 0) {
															// output data of each row
															while($dataLang = $resultLang->fetch_assoc()) {*/
															?>
															<option value="<?php #echo $dataLang['term_key'];?>" <?php #if($dataLang['term_key'] == $data['lang']){ echo "selected"; } ?>><?php #echo $dataLang['term_value'];?></option>
															<?php
															/*}
														}
														else 
														{
															echo "No Language Found";
														}*/
													?>
												</select>
											</div>
										</div>
									</div>------->
									
									
									<?php #if($data['menu_display']== 0){  ?>
										
										<div class="row" id="parent_category">
											<div class="col-md-6">
												<div class="form-group">
													<label>Parent category</label>
													<select type="text" name="parent_category" class="form-control" >
														<option value="0">--Select--</option>
														<?php
															//$sql1="SELECT `parent_category`,`category_id`,`category_name` FROM `page_category` WHERE `menu_display`='1' ";
															$sql1="SELECT `parent_category`,`category_id`,`category_name` FROM `page_category` ";
															$result1=mysqli_query($conn,$sql1);
															while($data1=mysqli_fetch_array($result1)){ ?>
															<option value="<?php echo $data1['category_id'];?>" <?php if($data['parent_category'] == $data1['category_id']){echo "selected";}?> ><?php echo $data1['category_name'];?></option>
														<?php } ?>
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
															var_dump($files);
															foreach($files1 as $fileName){
															?>
															<option value="<?php echo $fileName; ?>" <?php if($fileName == $data['template_type']){ echo "selected"; } ?> ><?php echo ucwords(str_replace(array("_","-",".php")," ",$fileName)); ?></option>
															<?php
																
															}
														?>
													</select>
												</div>
											</div>
										</div>
										<?php #} ?>
										<!----<div class="row">
											<div class="col-md-12">
												<div class="form-group">
													<label>Associated Category</label>
													<select type="text" name="assoc_category" class="form-control" required>
														<option>--Select--</option> 
														<?php
															/*$sql1="SELECT `category_id`,`category_name` FROM `page_category` WHERE `menu_display`='1' AND `lang`='en' ";
															$result1=mysqli_query($conn,$sql1);
															while($dataAssoc=mysqli_fetch_array($result1)){ */?>
															<option value="<?php #echo $dataAssoc['category_id'];?>" <?php #if($dataAssoc['category_id'] == $data['assoc_category']){ echo "selected"; } ?>><?php #echo $dataAssoc['category_name'];?></option>
														<?php #} ?> 
													</select>
												</div>
											</div>
										</div>------->
										
										<div class="row">
											<div class="col-md-6">
												<div class="form-group">
													<label>Category Image</label>
													<input type="file" name="cat_img" class="form-control">
												</div>
											</div>
											<div class="col-md-6">
												<label>Previous Image</label><br>
												<?php if (!empty($data['cat_img'])) { ?>
													<img src="<?php echo $url;?>uploads/cat_img/<?php echo $data['cat_img'];?>" style="height:80px;width:120px;">
													<?php } 
													else{
														echo "No Image ";
													}
												?>
												
											</div>
										</div>
										<div class="form-group mt-3">
											<input type="hidden" name="assoc_category" value="">
										<input type="hidden" name="lang" value="en">
											<input type="hidden" value="<?php echo $data['cat_img']; ?>" name="prev_cat_img" >
											<input type="hidden" value="<?php echo $cat_id; ?>" name="cat_id" >
											<input type="submit" value="Submit" name="submit" class="btn btn-block btn-primary">
										</div>
										
								</div>	
							</form>
						</div>
						<div class="col-md-2"></div>
					</div>
				</div>
				<div class="clearfix"></div>
				
			</div>
		</div>
		<?php include("include/common_js.php"); ?>
		<?php include("include/footer.php"); ?>
		<script type="text/javascript">
			$('#regform').parsley();
		</script>
	</body>
	
</html>																							