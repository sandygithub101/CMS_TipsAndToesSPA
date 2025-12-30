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
								<strong></strong>Events succesfully created.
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
								Events Updated Successfully..
							</div>
							<?php
							}
							if($status==7){
							?>
							<div class="alert alert-warning
							alert-dismissible">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								Events Deleted Successfully..
							</div>
							<?php
							}
						}	
					?>
					<div class="row">
						<div class="col-md-2"></div>
						<div class="col-md-8">
							<form id="regform" action="source/event_create.php" method="post" enctype="multipart/form-data"> 
								
								<div class="spacer20"></div>
								<div class="well bg-white">
									<div class="page-header">Add Events</div>
									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label><b>Event Name</b></label>
												<input type="text" name="event_name" class="form-control"  required>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label><b>Event Title</b></label>
												<input type="text" name="event_title" class="form-control"  required>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label><b>Event Description</b></label>
												<textarea name="event_description" class="form-control ckeditor"></textarea>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label><b>Event Image</b></label>
												<input type="file" name="img" class="form-control">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label><b>Event date</b></label>
												<input type="date" name="event_date" class="form-control">
											</div>
										</div>
									</div>
									<div class="form-group">
										<center><button type="submit" value="Submit" name="submit" class="btn btn-md btn-primary"><i class='fas fa-sign-in-alt'></i>&nbsp;&nbsp;Submit</button></center>
									</div>
								</div>	
							</form>
						</div>
						
						<div class="col-md-2">
							
						</div>
					</div>
				</div>
				<div class="clearfix"></div>
			</div>
			<!-- /.container-fluid -->	
		</div>
		<?php include("include/common_js.php"); ?>
		<?php include("include/footer.php"); ?>
		<script type="text/javascript">
			$(document).ready(function(){
				$('input[type="checkbox"]').click(function(){
						if($('input.check').filter(':checked').length == 1)
						$('input.check:not(:checked)').attr('disabled', 'disabled');
						else
						$('input.check').removeAttr('disabled');
					var inputValue = $(this).attr("value");
					$("." + inputValue).toggle();
				});
				
			});
		</script>
		<script type="text/javascript">
			$('#regform').parsley();
		</script>
	</body>
</html>																											