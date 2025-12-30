<?php	
	include("../include/common.php");
	include("include/check_session_dashboard.php");
	$title=$adminTitle;
	$keywords= "" ;
	$description= "" ;
	$pageImage= "" ; 
	
	//var_dump($data);
	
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
						<div class="col-md-3"></div>
						<div class="col-md-6">
							<?php
								$cat_id=$_GET['cat_id'];
								$sql="SELECT * FROM `cms_options` WHERE `id`='".$cat_id."'";
								$result = mysqli_query($conn,$sql);
								$data = mysqli_fetch_assoc($result);
								$data_extra = unserialize($data['term_extra_value']);
								//var_dump($data_extra);
							?>
							<form id="regform" action="source/update_itinerary_master.php" method="post" enctype="multipart/form-data"> 
								<?php 
									if(isset($_GET["status"])){
										$status=$_GET["status"];
										if($status == 1){
										?>
										<div class="alert alert-info alert-dismissible">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<strong></strong>itinerary succesfully updated.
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
									<div class="page-header">Update itinerary master</div>
									
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label>Itinerary Category</label>
												<div class="input-group mb-3">  
													<input type="text" name="value" class="form-control" value="<?php echo $data['term_value'];?>" placeholder="enter value">
													<input type="hidden" name="key" class="form-control" value="itinerary_cat" placeholder="enter value">
													<input type="hidden" name="icon" class="form-control" id="iconSetVal1" value="" placeholder="enter value">
													<div class="input-group-append">
														<button type="button" <?php if(!empty($data_extra["icon"])){ echo "data-icon='".$data_extra["icon"]."'";}?> class="btn btn-secondary iconSet" data-search="true"  id="iconSet1" data-icon-id="iconSetVal1" data-search-text="Search..." role="iconpicker"></button>
													</div>
												</div>
												
											</div>
											<div class="form-check form-check-inline">
												
												<input <?php if($data_extra["value_type"] == '2'){ echo "checked";}?> class="form-check-input" name="value_type" type="checkbox" id="inlineCheckbox1" value="html">
												<label class="form-check-label" for="inlineCheckbox1">Check this if value is in html.</label>
											</div>
										</div>
									</div>
									<div class="form-group mt-3">
										<input type="hidden" value="<?php echo $cat_id; ?>" name="cat_id" >
										<input type="submit" value="Submit" name="submit" class="btn btn-block btn-primary">
									</div>
									
								</div>	
							</form>
						</div>
						<div class="col-md-3"></div>
						</div>
									</div>
									<div class="clearfix"></div>
									
			</div>
		</div>
		<?php include("include/common_js.php"); ?>
		<?php include("include/footer.php"); ?>
		<script type="text/javascript">
		$('#regform').parsley();
		var temp = "";
		$('.iconSet').on('change', function(e) {
			console.log(e.icon);
			temp = $(this).data("icon-id");
			$("#"+temp).val(e.icon);
			temp = "";
		});
		</script>
		</body>
		
		</html>																																					