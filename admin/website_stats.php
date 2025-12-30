<?php
	
	include("../include/common.php");
	//$inputEmail=$_SESSION["inputEmail"];
	include("include/check_session_dashboard.php");
	$colors = array("warning","primary","secondary","info","danger","success","dark");
	$i=0;
	$title=$adminTitle;
	$keywords= "" ;
	$description= "" ;
	$pageImage= "" ;
	//var_dump($_POST);
	if(isset($_POST['category_id']) && !empty($_POST['category_id'])){
	$category_id = $clean->sanitize($_POST['category_id']);
		$categoryCheck= " AND `category_id` = ". $category_id;
	}
	else{
		$categoryCheck = "";
	}
?>
<!DOCTYPE html>
<html lang="en">
	<title><?php echo $title; ?></title>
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
				&nbsp <p class="text-center page-header bg-white well"><?php echo $adminTitle;?> || <i></i>Website Statistics </p>  
				
				<!-- /.container-fluid -->
				<!----Body_card start-------->
				<div class="container">
					<div class="row no-gutters">
						<div class="col-md-3">&nbsp;</div>
						<div class="col-md-6">
							<div class=" card bg-white"> 
								<div class=" card-body"> 
									<a href=""  class="btn btn-sm btn-danger">All Data Stats</a></br></br>
									<form method="post" action = "">
										<div class="form-group">
											<label>Choose Category to Filter result</label>
											<select name="category_id" id="category_id" class="form-control">
												<option value="">Select Category</option>
												<?php
													$sqlcategory = "SELECT category_id,`category_name` FROM `page_category` WHERE `category_id` IN ( SeLECT DISTINCT (`category_id`) FROM `manage_post` ) ";
													//echo $sql;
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
										<div class="form-group">
											<input type="submit" name="applyFilters" class="btn btn-warning btn-sm" id="submit" value="Get Statistics">
										</div>
									</form>
								</div>
							</div>
						</div>
						<div class="col-md-3">&nbsp;</div>
					</div>
					<div class="spacer50">&nbsp;</div>
					<div class="row no-gutters">
						<!----card-->
						
						<div class="col-md-3 pr-3"> 
							<div class=" card bg-white"> 
								<div class="card-header">
									<h5 class="text-<?php echo $colors[($i%7)];?> text-center">Total Pages</h5>
								</div>
								<div class="card-body"> 
									<?php
										$sql=" SELECT count( post_id ) AS 'count' FROM  manage_post WHERE  post_type='page' ".$categoryCheck;
										//echo $sql;
										$result=mysqli_query($conn,$sql);
										$data=mysqli_fetch_assoc($result);
									?>
									<div class="text-center display-4 font-weight-bold text-<?php echo $colors[($i%7)]; ?>"> <?php echo  $data['count']; ?></div>
									
								</div>
								<div class="card-footer">
									<a href="<?php echo $adminUrl;?>manage_page.php" class="card-link btn btn-<?php echo $colors[($i%7)]; ?> btn-block">Manage Page</a>
								</div>
							</div>
						</div>
						
						<div class="col-md-3 <?php $i++; ?>pr-3"> 
							<div class=" card bg-white"> 
								<div class="card-header">
									<h5 class="text-<?php echo $colors[($i%7)];?> text-center">Total Posts</h5>
								</div>
								<div class="card-body"> 
									<?php
										$sql=" SELECT count( post_id ) AS 'count' FROM  manage_post WHERE  post_type='post' ".$categoryCheck;
										$result=mysqli_query($conn,$sql);
										$data=mysqli_fetch_assoc($result);
									?>
									<div class="text-center display-4 font-weight-bold text-<?php echo $colors[($i%7)]; ?>"> <?php echo  $data['count']; ?></div>
									
								</div>
								<div class="card-footer">
									<a href="<?php echo $adminUrl;?>manage_post.php" class="card-link btn btn-<?php echo $colors[($i%7)]; ?> btn-block">Manage Post</a>
								</div>
							</div>
						</div>
						
						<div class="col-md-3 <?php $i++; ?>pr-3"> 
							<div class=" card bg-white"> 
								<div class="card-header">
									<h5 class="text-<?php echo $colors[($i%7)];?> text-center">Total Attached Posts</h5>
								</div>
								<div class="card-body"> 
									<?php
										$sql=" SELECT count( post_id ) AS 'count' FROM  manage_post WHERE post_type='attachment' ".$categoryCheck;
										$result=mysqli_query($conn,$sql);
										$data=mysqli_fetch_assoc($result);
									?>
									<div class="text-center display-4 font-weight-bold text-<?php echo $colors[($i%7)]; ?>"> <?php echo  $data['count']; ?></div>
								</div>
								<div class="card-footer">
									<a href="<?php echo $adminUrl;?>manage_gallery.php" class="card-link btn btn-<?php echo $colors[($i%7)]; ?> btn-block">Manage Gallery</a>
								</div>
							</div>
						</div>
						<div class="col-md-3 <?php $i++; ?>pr-3"> 
							<div class=" card bg-white"> 
								<div class="card-header">
									<h6 class="text-<?php echo $colors[($i%7)];?> text-center">Total Media Uploaded 
									<br><small>(newly uploaded)</small></h6>
								</div>
								<div class="card-body"> 
									<?php
										$sql=" SELECT count( `id` ) AS 'count' FROM  `media_library` WHERE  is_archive = 0 ".$categoryCheck;
										//echo $sql;
										$result=mysqli_query($conn,$sql);
										$data=mysqli_fetch_assoc($result);
									?>
									<div class="text-center display-4 font-weight-bold text-<?php echo $colors[($i%7)]; ?>"> <?php echo  $data['count']; ?></div>
								</div>
								<div class="card-footer">
									<a href="<?php echo $adminUrl;?>manage_gallery.php" class="card-link btn btn-<?php echo $colors[($i%7)]; ?> btn-block">Manage Media</a>
								</div>
							</div>
						</div>
						
						<div class="spacer50"></div>
					</div>
					
				</div>
			</div>
		</div>
		<!-- Custom scripts for all pages-->
		<?php include("include/common_js.php"); ?>
		<?php include("include/footer.php"); ?>
		<script>
		$(document).ready(function() {
				$('select').select2();
			});
		</script>
	</body>
</html>
