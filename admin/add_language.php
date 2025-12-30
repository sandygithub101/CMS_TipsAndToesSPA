<?php	
	include("../include/common.php");
	$title=$adminTitle;
	$keywords= "";
	$description= "";
	$pageImage= "";
	$id = base64_decode($_REQUEST['id']);
	$sql="SELECT * FROM `cms_options`  WHERE `id`='".$id."'";
	//echo $sql;
	$result = $conn->query($sql); 
	if ($result->num_rows > 0) { 
		$row = $result->fetch_assoc();
		$term_key = $row['term_key'];
		$term_value = $row['term_value'];
		$menue_id = $row['id'];
		$menu_activation = $row['term_extra_value'];
	}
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
						<div class="col-md-12"> 
							<?php 
								if(isset($_GET["status"])){
									$status=$_GET["status"];
									if($status == 1){
									?>
									<div class="alert alert-info alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<strong>Language added successfully.</strong>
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
									else if($status == 3){
									?>
									<div class="alert alert-info alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<strong>Language deleted successfully.</strong>
									</div>
									<?php
									}
									else if($status == 7){
									?>
									<div class="alert alert-danger alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										File not moved in appropriate folder.
									</div>
									<?php
									}
									if($status == 6){
									?>
									<div class="alert alert-danger alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										Please upload file only valid format.
									</div>
									<?php
										
									}
								}	
							?>
							<div class="spacer20"></div>
							<div class="well bg-white"> 
								<div class="container">
									<div class="row">
										<div class="col-md-4">
											<div class="page-header">Add Language</div>
											<form method="post" action="source/insert_lang.php" class="form-horizontal" enctype="multipart/form-data">
												<div class="form-group">
													<label for="text">Short Name</label> 
													<input type="text" class="form-control" value="<?php if(isset($term_key)){ echo $term_key;}?>" name="short_name" placeholder="Language short name"> 
													<input type="hidden" value="<?php if(isset($menue_id)){ echo $menue_id;}?>" name="menue_id"> 
												</div>
												<div class="form-group">
													<label for="text">Full Name</label> 
													<input type="text" class="form-control" value="<?php if(isset($term_value)){ echo $term_value;}?>" name="full_name" placeholder="Language full name">
												</div>
												<div class="form-group">
												<div class="form-check-inline">
													<label class="form-check-label">
														<input type="radio" class="form-check-input" <?php if(isset($menu_activation)){ if($menu_activation == 1){ echo "checked";}}?> value="1" name="menu_activation" >Activate
													</label>
												</div>
												<div class="form-check-inline">
													<label class="form-check-label">
														<input type="radio" class="form-check-input" <?php if(isset($menu_activation)){ if($menu_activation == 0){ echo "checked";}}?> value="0" name="menu_activation" >Deactivate
													</label>
												</div> 
												</div>
												<button type="submit" class="btn btn-md btn-primary">Save</button>
											</form>
										</div>
										<div class="col-md-8 margBottom">
											<div class="well well-lg">
												<div class="table-responsive">
													<table class="table table-stripped table-hovered" id="search_table">
														<thead>
															<tr class="searchTable">
																<td>Language Short Name</td>
																<td>Language Full Name</td>
																<td>Activate/Deactivate</td>
																<td>Action</td> 
															</tr>
														</thead>
														<tfoot>
															<tr>
																<td>Language Short Name</td>
																<td>Language Full Name</td>
																<td>Activate/Deactivate</td>
																<td>Action</td> 
															</tr>
														</tfoot>
														<?php 
															
															$sql = "SELECT * FROM `cms_options`  WHERE `term_category`='lang'";
															$result = $conn->query($sql); 
															if ($result->num_rows > 0) { 
																while($row = $result->fetch_assoc())
																{
																?>
																<tr> 
																	<td><?php echo $row['term_key'];?></td> 
																	<td><?php echo $row['term_value'];?></td> 
																	<td><?php if($row['term_extra_value'] == 1){
																		echo "Activate";
																		}else{
																		echo "Deactivate";
																		};?></td> 
																	<td>
																		<a href="source/lang_delete.php?id=<?php echo base64_encode($row['id']);?>" style="width:100px;" class="btn btn-sm btn-warning">Delete</a><br>
																	<a href="?id=<?php echo base64_encode($row['id']);?>" style="width:100px;" class="btn btn-sm btn-info mt-2">UPDATE</a></td>
																</tr>
																<?php  
																}
															} ?>
													</table>	
												</div>
											</div>
										</div>
									</div>
								</div>
							</div> 
						</div>
					</div>
					</div>
					<div class="clearfix"></div>
					
					</div>
					<!-- /.container-fluid -->	
					
					</div>
					<!-- /.content-wrapper -->
					
					<!-- /#wrapper -->
					
					
					<!-- Custom scripts for all pages-->
					
					
					<?php include("include/add_media_filter.php"); ?>
					<?php include("include/common_js.php"); ?>
					<script src="//cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.0/clipboard.min.js"></script>
					<?php include("include/footer.php"); ?>
					<script>
					$(document).ready( function () {
					$('#search_table').DataTable();
					} );
					</script>
					</body> 
					</html>																																																													