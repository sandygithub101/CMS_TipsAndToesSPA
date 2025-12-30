<?php	
	include("../include/common.php");
	$title=$adminTitle;
	$keywords= "";
	$description= "";
	$pageImage= "";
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
										<strong></strong>widgets succesfully added.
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
								}	
							?>
							<div class="spacer20"></div> 
							<div class="container">
								<div class="row">
									<div class="col-md-12">
										<div class="page-header">Widgets</div> 
										<div class="row bg-white p-2 m-2" id="wraperWidgets">
											<div style="min-height:100px" class="col-12 border border-info"><center><h4>Header</h4>
											<button term-category="header" id="headerAdd" class="btn btn-info btn-sm mt-2">+ Add Widgets</button></center>
											<?php
												$sql ="SELECT * FROM `cms_options` WHERE `term_category` = 'header'";
												$result = $conn->query($sql); 
												if ($result->num_rows > 0) { 
													while($row = $result->fetch_assoc()){
													?>
													<div class="col border border-danger mt-2 mb-2 p-2 ">
														<center><?php echo $row['term_key'];?><br>
															<button class="btn btn-sm btn-warning editWidget" widgetId="<?php echo $row['id'];?>">Edit</button>
														<button class="btn btn-sm btn-danger deleteWidget" widgetId="<?php echo $row['id'];?>">Delete</button></center>
													</div>
													<?php
													}
												}
											?>
											</div>
											<div style="min-height:250px" class="col-3 border border-info"><center><h4>Side-Bar Left</h4>
											<button term-category="sidebar-left" id="sideBarLeftAdd" class="btn btn-info btn-sm mt-2">+ Add Widgets</button></center>
											<?php
												$sql ="SELECT * FROM `cms_options` WHERE `term_category` = 'sidebar-left'";
												$result = $conn->query($sql); 
												if ($result->num_rows > 0) { 
													while($row = $result->fetch_assoc()) {
													?>
													<div class="col border border-danger mt-2 mb-2 p-2 ">
														<center><?php echo $row['term_key'];?><br>
															<button class="btn btn-sm btn-warning editWidget" widgetId="<?php echo $row['id'];?>">Edit</button>
														<button class="btn btn-sm btn-danger deleteWidget" widgetId="<?php echo $row['id'];?>">Delete</button></center>
													</div>
													<?php
													}
												}
											?>
											</div>
											<div style="min-height:250px" class="col-6 border border-info"><center><h4>Main Body</h4>
											<button term-category="main-body" id="mainBodyAdd" class="btn btn-info btn-sm mt-2">+ Add Widgets</button></center>
											<?php
												$sql ="SELECT * FROM `cms_options` WHERE `term_category` = 'main-body'";
												$result = $conn->query($sql); 
												if ($result->num_rows > 0) { 
													while($row = $result->fetch_assoc()) {
													?>
													<div class="col border border-danger mt-2 mb-2 p-2 ">
														<center><?php echo $row['term_key'];?><br>
														<button class="btn btn-sm btn-warning editWidget" widgetId="<?php echo $row['id'];?>">Edit</button>
													<button class="btn btn-sm btn-danger deleteWidget" widgetId="<?php echo $row['id'];?>">Delete</button></center>
												</div>
												<?php
												}
												}
											?>
											</div>
											<div style="min-height:250px" class="col-3 border border-info"><center><h4>Side-Bar Right</h4>
											<button term-category="sidebar-right" id="sideBarRightAdd" class="btn btn-info btn-sm mt-2">+ Add Widgets</button></center>
											<?php
												$sql ="SELECT * FROM `cms_options` WHERE `term_category` = 'sidebar-right'";
												$result = $conn->query($sql); 
												if ($result->num_rows > 0) { 
													while($row = $result->fetch_assoc()) {
													?>
													<div class="col border border-danger mt-2 mb-2 p-2 ">
														<center><?php echo $row['term_key'];?><br>
															<button class="btn btn-sm btn-warning editWidget" widgetId="<?php echo $row['id'];?>">Edit</button>
														<button class="btn btn-sm btn-danger deleteWidget" widgetId="<?php echo $row['id'];?>">Delete</button></center>
													</div>
													<?php
													}
												}
											?>
											</div>
											<div style="min-height:100px" class="col-12 border border-info"><center><h4>Footer</h4>
												<button term-category="footer" id="footerAdd" class="btn btn-info btn-sm mt-2">+ Add Widgets</button>
											</center>
											<?php
												$sql ="SELECT * FROM `cms_options` WHERE `term_category` = 'footer'";
												$result = $conn->query($sql); 
												if ($result->num_rows > 0) { 
													while($row = $result->fetch_assoc()) {
													?>
													<div class="col border border-danger mt-2 mb-2 p-2 ">
														<center><?php echo $row['term_key'];?><br>
															<button class="btn btn-sm btn-warning editWidget" widgetId="<?php echo $row['id'];?>">Edit</button>
														<button class="btn btn-sm btn-danger deleteWidget" widgetId="<?php echo $row['id'];?>">Delete</button></center>
													</div>
													<?php
													}
												}
											?>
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
		
		<!-- The Modal -->
		<div class="modal fade" id="widgetsModal">
			<div class="modal-dialog">
				<div class="modal-content">
					
					<!-- Modal Header -->
					<div class="modal-header">
						<h4 class="modal-title">Add Widgets</h4>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>
					
					<!-- Modal body -->
					<div class="modal-body"> 
						<form method="post" action="source/insert_widgets.php" enctype="multipart/form-data">
							<div class="form-group">
								<label>Title</label>
								<input class="form-control" type="text" value="" name="title">
							</div>
							<div class="form-group">
								<label>Add (Html/Css/javascript)</label>
								<textarea class="form-control" type="text" row="10" name="term_value"></textarea>
							</div> 
							<input type="hidden" value="" name="widget_id">
							<input type="hidden" id="insertTermCategory" value="" name="term_category">
							<input type="submit" name="submit" class="btn-primary btn-sm btn float-right ml-2" value="Submit">
							<button type="button" class="btn btn-danger btn-sm float-right" data-dismiss="modal">Close</button>
						</form>
					</div>
					
				</div>
			</div>
		</div>
		
		<div class="modal fade" id="widgetsModalEdit">
			<div class="modal-dialog">
				<div class="modal-content">
					
					<!-- Modal Header -->
					<div class="modal-header">
						<h4 class="modal-title">Edit Widgets</h4>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>
					
					<!-- Modal body -->
					<div class="modal-body"> 
						<div id="widgitEditResponse"></div> 
					</div>
					
				</div>
			</div>
		</div>
		<!-- Custom scripts for all pages-->
		<?php include("include/common_js.php"); ?>
		<script>
			toastr.options = {
				"closeButton": true,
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
			var wrapper = $("#wraperWidgets");
			var widget_edit_Id = '';
			var tempVal = '';
			$(document).ready( function () {
				$('#search_table').DataTable(); 
			});
			
			$(".deleteWidget").click(function(e){
				e.preventDefault();
				widget_edit_Id = $(this).attr('widgetId');
				$.ajax({
					type:"POST", 
					url:"ajax/delete_widgit.php",
					data:{widget_edit_Id :widget_edit_Id},    
					success: function (response) {   
						if(response == 1)
						{
							setTimeout(function(){// wait for 5 secs(2)
								location.reload(); // then reload the page.(3)
							}, 1000);
							toastr["success"]("Widget delete succesfully.") 
							}else{
							toastr["error"]("something went wrong.") 
						}
					}
				});
			});
			
			$(".editWidget").click(function(e){
				e.preventDefault();
				widget_edit_Id = $(this).attr('widgetId');
				$("#widget_id").val(widget_edit_Id);
				$.ajax({
					type:"POST", 
					url:"ajax/edit_widgit.php",
					data:{widget_edit_Id :widget_edit_Id},    
					success: function (response) {  
						$('#widgitEditResponse').html(response);
						$("#widgetsModalEdit").modal('show');
					}
				});
			}); 
			
			$("#sideBarRightAdd").click(function(e){
				tempVal = $(this).attr('term-category');
				$("#insertTermCategory").val(tempVal); 
				$("#widgetsModal").modal('show');
			}); 
			$("#footerAdd").on('click', function(e){
				tempVal = $(this).attr('term-category');
				$("#insertTermCategory").val(tempVal); 
				$("#widgetsModal").modal('show');
			}); 
			$("#mainBodyAdd").on('click', function(e){
				tempVal = $(this).attr('term-category');
				$("#insertTermCategory").val(tempVal); 
				$("#widgetsModal").modal('show');
			}); 
			$("#sideBarLeftAdd").on('click', function(e){
				tempVal = $(this).attr('term-category');
				$("#insertTermCategory").val(tempVal); 
				$("#widgetsModal").modal('show');
			}); 
			$("#headerAdd").on('click', function(e){
				tempVal = $(this).attr('term-category');
				$("#insertTermCategory").val(tempVal); 
				$("#widgetsModal").modal('show');
			}); 
		</script>
		<?php include("include/footer.php"); ?> 
	</body> 
</html>																																																													