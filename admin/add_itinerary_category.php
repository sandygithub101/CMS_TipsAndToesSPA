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
					<?php 
						if(isset($_GET["status"])){
							$status=$_GET["status"];
							if($status == 1){
							?>
							<div class="alert alert-info alert-dismissible">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								<strong></strong>itinerary category succesfully created.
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
							if($status==5){
							?>
							<div class="alert alert-success
							alert-dismissible">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								itinerary category Updated Successfully..
							</div>
							<?php
							}
							if($status==7){
							?>
							<div class="alert alert-warning
							alert-dismissible">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								itinerary category Deleted Successfully..
							</div>
							<?php
							}
						}	
					?>
					<div class="row">
						<div class="col-md-2"></div>
						<div class="col-md-8">
							<form id="regform" action="source/insert_itinerary_category.php" method="post" enctype="multipart/form-data"> 
								
								<div class="spacer20"></div>
								<div class="well bg-white">
									<div class="page-header">Add Itinerary Category</div>
									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label>Itinerary Category Name</label>
												<input type="text" name="category_name" class="form-control" required>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label>Slug</label>
												<input type="text" name="slug" class="form-control">
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label>Description</label>
												<textarea name="description" class="form-control ckeditor"></textarea>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label>Priority * (default priority is 0)</label>
												<input type="number" value="0" name="priority" class="form-control">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label>Display Type</label>
												<select type="text" id="menu_display" name="menu_display" class="form-control" required>
													<option value="">--Select--</option>
													<option value="1">In menu</option>
													<option value="0">Sub menu</option>
													<option value="2">Other</option>
												</select>
											</div>
										</div>
									</div>
									<!------------<div class="row" id="">
										<div class="col-md-12">
											<div class="form-group">
												<label>Select Language</label> 
												<select name="lang" class="form-control"> 
													<option value="en" selected>English</option>
													<?php
														#$sqlLang = "SELECT * FROM `cms_options` WHERE `term_category` ='lang'";
														#$resultLang = $conn->query($sqlLang);
														
														#if ($resultLang->num_rows > 0) {
															// output data of each row
															#while($dataLang = $resultLang->fetch_assoc()) {
															?>
															<option value="<?php #echo $dataLang['term_key'];?>"><?php #echo $dataLang['term_value'];?></option>
															<?php
															#}
														#}
														#else 
														#{
															#echo "No Language Found";
														#}
													?>
												</select>
											</div>
										</div>
									</div>-------------->
									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label>Parent category</label><br>
												<select type="text" name="parent_category" style="width:100%;" class="form-control" required>
													<option value="0">--Select--</option>
													<?php
														/*$sql="SELECT `category_id`,`category_name` FROM `page_category` WHERE `menu_display`='1' ";*/
														$sql="SELECT `category_id`,`category_name` FROM `page_category`";
														$result=mysqli_query($conn,$sql);
														while($data=mysqli_fetch_array($result)){ ?>
														<option value="<?php echo $data['category_id'];?>"><?php echo $data['category_name'];?></option>
													<?php } ?>
												</select>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label>Template Type</label>
												
												<select type="text" name="template_type" class="form-control" required>
													<option>--Select--</option>
													<option value="default" selected>Default</option>
													<?php 
														
														$files1 = dirToArray_admin($template_dir_abs);
														var_dump($files);
														foreach($files1 as $fileName){
														?>
														<option value="<?php echo $fileName; ?>" ><?php echo ucwords(str_replace(array("_","-",".php")," ",$fileName)); ?></option>
														<?php
														}
													?>
												</select>
											</div>
										</div>
									</div>
									<!-------------<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label>Associated Category</label>
												<select type="text" name="assoc_category" class="form-control" required>
													<option value=''>--Select--</option> 
														<?php
														#$sql="SELECT `category_id`,`category_name` FROM `page_category` WHERE `menu_display`='1' AND `lang`='en' ";
														#$result=mysqli_query($conn,$sql);
													#	while($data=mysqli_fetch_array($result)){ ?>
														<option value="<?php #echo $data['category_id'];?>"><?php #echo $data['category_name'];?></option>
													<?php #} ?> 
												</select>
											</div>
										</div>
									</div>--->
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label>Category Image</label>
												<input type="file" name="cat_img" class="form-control">
											</div>
										</div>
									</div>
									<div class="form-group">
										<input type="hidden" name="assoc_category" value="">
										<input type="hidden" name="lang" value="en">
										<center><button type="submit" value="Submit" name="submit" class="btn btn-md btn-primary"><i class='fas fa-sign-in-alt'></i>&nbsp;&nbsp;Submit</button></center>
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
		<?php include("include/common_js.php"); ?>
		<?php include("include/footer.php"); ?>
		<script>
			$(document).ready(function() {
				$('select').select2();
			});
			$("#parent_category").hide();
			$('#menu_display').on('change', function() {
				if (this.value == "0") {
					$("#parent_category").show();
				}
				else {
					$("#parent_category").hide();
				}
			});
		</script>
		<script type="text/javascript">
			$('#regform').parsley();
		</script>
	</body>
</html>																																						