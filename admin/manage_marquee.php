	<?php	
	include("../include/common.php");
	$title=$adminTitle;
	$keywords= "";
	$description= "";
	$pageImage= "";
	$sqlMarquee ="SELECT `id`, `name` FROM `marquee`";
	$resultMarquee = $conn->query($sqlMarquee); 
	$marquee = $resultMarquee->fetch_assoc(); 
	$name=$marquee['name'];
	$id = $marquee["id"];
	?>
	<!DOCTYPE html>
	<html lang="en">
	<head>
		<?php include("include/common_meta.php"); ?>
		<?php include("include/common_css.php"); ?>
	</head>
	<body id="page-top">
		<?php include("include/nav_bar.php"); ?>
		<div id="wrapper">
			<?php include("include/side_bar.php"); ?>
			<div id="content-wrapper">
				<div class="container">
					<div class="row">
						<div class="col-md-2"></div>
						<div class="col-md-8">
							<form action="source/update_marquee.php" method="post" enctype="multipart/form-data"> 
								<?php 
								if(isset($_GET["status"])){
									$status=$_GET["status"];
									if($status == 1){
										?>
										<div class="alert alert-info alert-dismissible">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<strong></strong>marquee succesfully updated.
										</div>
										<?php
									}
									else if($status == 2){
										?>
										<div class="alert alert-danger alert-dismissible">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											something went wrong...
										</div>
										<?php
									}
								}	
								?>
								<div class="spacer20"></div>
								<div class="well bg-white">
									<div class="page-header">Update Marquee Heading</div>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label>Marquee Heading Name</label>
												<textarea name="name" id="name" class="ckeditor" value="">
													<?php echo htmlspecialchars_decode($name);  ?>
												</textarea>
												<input type="hidden" name="id" value='<?php echo $marquee["id"];?>'>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<center><button type="submit" value="Submit" name="submit" class="btn btn-md btn-primary"><i class='fas fa-sign-in-alt'></i>&nbsp;&nbsp;Submit</button></center>
												<center><button type="button" value="Submit" name="submit" id="btn" class="d-none btn btn-md btn-primary"> insert Image</button></center>
											</div>
										</div>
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
		<script>
			$("#btn").click(function(){
				var image_tag="<img src='https://www.tzisolutions.com/assets/images/tzi.png' width='25px'>";
				var imgHtml = CKEDITOR.dom.element.createFromHtml(image_tag);
	 //CKEDITOR.instance.editable.appendHtml(image_tag);
	 //CKEDITOR.instances['name'].editor.insertHtml( '<p>This is a new paragraph.</p>' );
	 CKEDITOR.instances.name.insertElement(imgHtml);
	}); 
			


	</script>
	</body>
	</html>																				