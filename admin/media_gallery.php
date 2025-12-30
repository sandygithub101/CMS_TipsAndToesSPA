<?php	
	include("../include/common.php");
	//include("include/check_session_dashboard.php");
	$title="Media Gallery";
	$keywords= "" ;
	$description= "" ;
	$pageImage= "" ;
?>
<!DOCTYPE html>
<html lang="en">
	<title><?php echo $title;?></title>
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
			.checkbox{
			text-align: center;
			align-items: center;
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
								if(isset($_GET["status"])){
									$status=$_GET["status"];
									if($status == 1){
									?>
									<div class="alert alert-info alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<strong></strong>media succesfully Added.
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
									if($status==6){
									?>
									<div class="alert alert-danger
									alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										please upload valid format media.
									</div>
									<?php
									}
									if($status==4){
									?>
									<div class="alert alert-danger
									alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										something went wrong...
									</div>
									<?php
										
									}
								}	
							?>
							<form id="regform" class="form-horizontal" action="source/insert_media_gallery.php" method="post" enctype="multipart/form-data"> 
								<div class="spacer20"></div>
								<div class="well bg-white">
									<div class="page-header"> Media gallery</div>
									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label><b>Media title</b></label> 										
												<input type="text"  name="media_title" class="form-control" value="" required> 
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group"> 
												<label><b>Media link</b></label> 
												<input type="url"   name="media_link" value=""  class="form-control"   />
											</div>
										</div>
									</div>
									<div class="form-group">
										<label><b>Media description</b></label>
										<textarea name="description"  class="form-control" ></textarea>
									</div>
									<div class="row">
										<div class="col-md-8">
											<div class="form-group"> 
												<label><b>Media type </b></label> 
												<select name="media_type"class="form-control" required>
													<option>--Select--</option>
													<option value="image">Image</option>
													<option value="video">Video</option>
													<option value="audio">Audio</option>
													<option value="documents">Documents</option>
												</select>
											</div>
										</div>
										<div class="col-md-4 checkbox">
											<label><b>Is featured</b> </label> <br>
											<div class="form-check-inline">
												<label class="form-check-label">
													<input type="radio" class="form-check-input" name="is_featured" value="1">Yes
												</label>
											</div>
											<div class="form-check-inline">
												<label class="form-check-label">
													<input type="radio" class="form-check-input" name="is_featured" value="0" checked>No
												</label>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-8">
											<div class="form-group"> 
												<label><b>Category </b></label>
												<select type="text" name="category_id" class="form-control" required>
													<option value="0">--Select--</option>
													<?php
														$sql="SELECT `category_id`,`category_name` FROM `page_category` ";
														$result=mysqli_query($conn,$sql);
														while($data1=mysqli_fetch_array($result)){ ?>
														<option value="<?php echo $data1['category_id'];?>">
														<?php echo $data1['category_name'];?></option> <?php } ?>
												</select>
											</div>
										</div>
										<div class="col-md-4 checkbox">
											<div class="form-group align-text-center"> 
												<label><b>Is visible</b> </label> <br>
												<div class="form-check-inline">
													<label class="form-check-label">
														<input type="radio" class="form-check-input" required name="is_visible" value="1">Yes
													</label>
												</div>
												<div class="form-check-inline">
													<label class="form-check-label">
														<input type="radio" class="form-check-input" required name="is_visible" value="0">No
													</label>
												</div>
											</div>
										</div>
									</div>
									
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label><b>Upload Media</b></label>
												<input type="file" name="media[]" multiple class="form-control" required>
											</div>
										</div>
									</div>
									<div class="row"> 
										<div class="col-md-6">
											<div class="form-group">
												<label><b>Template Type</b></label> 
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
					<div class="spacer100"></div>
					<div class="clearfix"></div>
				</div>
				<div class="clearfix"></div>
				
			</div>
		</div>
		<?php include("include/add_media_filter.php"); ?>
		<?php include("include/footer.php"); ?>
		<?php include("include/common_js.php"); ?>	
		<script src="//cdnjs.cloudflare.com/ajax/libs/parsley.js/2.9.0/parsley.min.js"></script>
		<script src="//cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.0/clipboard.min.js"></script>
		<script type="text/javascript">
		$('#regform').parsley();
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
		$('select').select2();
		});
		var clipboard = new ClipboardJS('.btn', {
		container: document.getElementById('searchDiv')
		});
		
		clipboard.on('success', function(e) { 
		toastr.success(e.text+ ' successfully copied'); 
		e.clearSelection();
		});
		clipboard.on('error', function(e) {
		toastr.info().info('Couldn\'t successfully copy. Pelase retry.'); 
		});
		var wrapper = $("#mediaModal");
		//$("#submit").click(function(e) {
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
		</body>
		</html>																