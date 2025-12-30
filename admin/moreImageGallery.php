<?php	
	include("../include/common.php");
	//include("include/check_session_dashboard.php");
	$title="Gallery";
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
										<strong></strong>gallery succesfully Added.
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
							<form id="regform" class="form-horizontal" action="source/insert_more_image_gallery.php" method="post" enctype="multipart/form-data"> 
								<div class="spacer20"></div>
								<div class="well bg-white">
								<?php 
										$post_id = $_POST['post_id'];
										$sql ="SELECT * FROM `manage_post` WHERE `post_id`='".$post_id."'";
										$result = $conn->query($sql);
										
										if ($result->num_rows > 0) {
											// output data of each row
											$row = $result->fetch_assoc();
										?>
									<div class="page-header">Add More Images In Post</div> 
									
										<div class="row">
											<div class="col-md-12">
												<div class="form-group">
													<label><b>Photo gallery title</b></label> 										
													<input type="text" readonly name="post_title" class="form-control" value="<?php echo $row['post_title'];?>" required> 
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-md-12">
												<div class="form-group">
													<label><b>Upload Photo</b></label>
													<input type="file" name="media[]" multiple class="form-control" required>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-md-12">
												<div class="form-group">
												<input type="hidden" name="category_id" value="<?php echo $row['category_id'];?>">
												<input type="hidden" name="parent_post" value="<?php echo $row['post_id'];?>">
												<input type="hidden" name="post_name" value="<?php echo $row['post_name'];?>">
												<input type="hidden" name="post_content" value="">
												<input type="hidden" name="post_image" value="">
												<input type="hidden" name="featured_image" value="">
												<input type="hidden" name="post_status" value="<?php echo $row['post_status'];?>">
												<input type="hidden" name="post_priority" value="<?php echo $row['post_priority'];?>">
												<input type="hidden" name="content_type" value="image">
												<input type="hidden" name="post_type" value="attachment">
												<input type="hidden" name="slug" value="<?php echo $row['slug'];?>">
													<center><button type="submit" value="Submit" name="submit" class="btn btn-md btn-primary"><i class='fas fa-sign-in-alt'></i>&nbsp;&nbsp;Submit</button></center>
												</div>
											</div>
										</div>
										<?php
											} else {
										?>
										<div class="alert alert-danger">
											<strong>Post Not Found Please Refine Your Search.</strong>
										</div>
										<?php
										}
									?>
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
								</body>
								</html>																																																