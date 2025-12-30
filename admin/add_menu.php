<?php	
	include("../include/common.php");
	$title=$adminTitle;
	$error = "";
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
		$menue_id = $row['id'];
		$menu_activation = $row['term_extra_value'];
		$term_sub_category = $row['term_sub_category'];
	}
?>
<!DOCTYPE html>
<html lang="en">

	
	<head>
		<?php include("include/common_meta.php"); ?>
		
		<!-- Custom styles for this template-->
		<?php include("include/common_css.php"); ?>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

 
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
										<strong></strong>post succesfully created.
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
									<div class="alert alert-danger alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										Please upload only image file.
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

									if($status == 9){
									?>
									<div class="alert alert-info alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<strong></strong>Menu Deleted Successfully .
									</div>
									<?php
									}
									else if($status == 10){
									?>
									<div class="alert alert-danger alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										No one record is Deleted,Please try again.
									</div>
									<?php
									}

								}	
							?>
							<div class="spacer20"></div>
							<div class="well bg-white"> 
								<div class="container">
									<div class="row">
										<div class="col-md-4 border border-secondary">
											<div class=" "><h3 class="text-black">Create Blocks</h3><span class="text-secondary"><p>Block For Menu(items)</p></span><hr></div>
											<form method="post" action="source/insert_menu_for_type.php" class="form-horizontal" enctype="multipart/form-data">
												<div class="form-group">
													<label for="text">Block Name</label> 
													<input type="text" class="form-control" value="<?php if(isset($term_key)){ echo $term_key;}?>" required name="nav_menu" placeholder="Write Block Name (nav bar/side bar)" 
													 > 

													<input type="hidden" value="<?php if(isset($menue_id)){ echo $menue_id;}?>" name="menue_id"> 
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
 
												<div class="py-2 ">
													<label>Associated Category</label>
												 	<select name="block_term_category" required class="form-control font-weight-bold">
      											<option value="">Choose</option>
      											<option value="navbar_main" <?php if(isset($term_sub_category)){ if($term_sub_category == "navbar_main"){ echo "selected";}}?> >For Main Header Navbar/Menubar</option>

      											<option name="block_term_category" value="navbar_other"  <?php if(isset($term_sub_category)){ if($term_sub_category == "navbar_other"){ echo "selected";}}?> >For Other Navbar/Menubar</option>
      												<?php 

      												$sql = "SELECT * FROM `page_category` WHERE `menu_display`=1  ORDER BY category_name DESC";
      												$res = mysqli_query($conn,$sql);
      												while ($data = mysqli_fetch_assoc($res)) 
      												{
      												?>
      										<option  <?php if(isset($term_sub_category)){ if($term_sub_category == $data['id']){ echo "selected";}}?> value="
      											<?php echo $data['category_name'];?>" >
      											<?php echo $data['category_name'];?></option>
      											
    												<?php }
      											?>
     											</select>
     											</div>

												<button type="submit" id="save_block" class="btn btn-md btn-info">Save</button><br>
											</form>
											<br>
												 	
										</div>

										<div class="col-md-8 margBottom border border-secondary">
											<div class="well well-lg">
												<div class="table-responsive">
													<table class="table table-stripped table-hovered" id="search_table">
														<thead class="font-weight-bold">
															<tr class="searchTable  ">
																<td >Blocks<i class="fas fa-arrow-down mx-2"></i></td>
																<td>Associated Category<i class="fas fa-arrow-down mx-2"></i></td>
																<td >Manage<i class="fas fa-arrow-down mx-2"></i></td> 
															</tr>
														</thead>
														<tfoot class="font-weight-bold">
															<tr >
																<td>Blocks<i class="fas fa-arrow-up mx-2"></i></td>
																<td>Associated Category<i class="fas fa-arrow-up mx-2"></i></td>
																<td>Manage<i class="fas fa-arrow-up mx-2"></i></td> 
															</tr>
														</tfoot>
														<?php 
															
															$sql = "SELECT * FROM `cms_options`  WHERE `term_category`='block'";
															$result = $conn->query($sql); 
															if ($result->num_rows > 0) { 
																while($row = $result->fetch_assoc())
																{
																?>
																<tr> 
																	<td><?php echo $row['term_key'];?></td> 
																	<td><?php echo $row['term_sub_category'];?></td> 
																	<td>
																			<div class="btn-group">

  																					<button type="button" class="btn btn-outline-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" >Manage</button>
  																				<div class="dropdown-menu">


  																						<a class="dropdown-item btn btn-info my-1"  href="menu_builder.php?id=<?php echo base64_encode($row['id']);?>" style="width:100px;" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i>Create Items</a>
    																					<a class="dropdown-item btn btn-info my-1"  href="?id=<?php echo base64_encode($row['id']);?>" style="width:100px;" class="btn btn-sm btn-info mt-2"><i class="fas fa-wrench "></i>Update Block</a>
    																					
    																					<a class="dropdown-item btn btn-info my-1" id="Delete_Block" href="source/delete_menu.php?id=<?php echo base64_encode($row['id']);?>" style="width:100px;"  class="btn btn-sm btn-danger mt-2"><i class="fas fa-trash-alt "></i>Delete Block</a>
    																					 
    	 
  																				</div>
																			</div>
																		
																	</td>

																	<td>
																		
																	</td>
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
					});

						toastr.options = {
				"closeButton": true,
				"debug": false,
				"newestOnTop": false,
				"progressBar": false,
				"positionClass": "toast-top-right",
				"preventDuplicates": false,
				"onclick": null,
				"showDuration": "600",
				"hideDuration": "1000",
				"timeOut": "5000",
				"extendedTimeOut": "1000",
				"showEasing": "swing",
				"hideEasing": "linear",
				"showMethod": "fadeIn",
				"hideMethod": "fadeOut"
			} 	

					 


    				$('#save_block').click(function() {
       				
       				toastr.success('Block Added Successfully');


     $('#Delete_Block').click(function() {
       				
      toastr.success('Delete Block Successfully');

});
		

					</script>
					</body> 
					</html>																																																													