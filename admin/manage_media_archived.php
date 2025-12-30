<?php	
	include("../include/common.php");
	
	$title=$adminTitle;
	$keywords= "" ;
	$description= "" ;
	$pageImage= "" ;
	$post_type = "post";
?>
<!DOCTYPE html>
<html lang="en">
	
	<head>
		<?php include("include/common_meta.php"); ?>
		
		<!-- Custom styles for this template-->
		<?php include("include/common_css.php"); ?>
		<style>
			table.dataTable thead tr th {
			word-wrap: break-word;
			word-break: break-all;
			}
		</style>
	</head>
	
	<body id="page-top">
		
		<?php include("include/nav_bar.php"); ?>
		
		<div id="wrapper">
			
			<?php include("include/side_bar.php"); ?>
			
			<div id="content-wrapper">
				
				<div class="container-fluid">
					
					<div class="row">
						
						<div class="col-md-12">
							<div class="page-header">All Archived Media</div>
							
							<div class="alert alert-warning my-3 alert-dismissible">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								<strong>Note</strong>
								This page holds the links to the previously uploaded data on WordPress System. Here You can Access the link,
								copy the link.to the archived document. The date of upload of the files and media is not available hence 
								the filter by date option will not be appropriate option to use. <br>
								<div class="text-center"><b>The files once deleted cannot be retrieved hence kindly be careful with the option. </b></div>
							</div>
							
							<?php 
								if(isset($_GET["status"])){
									$status=$_GET["status"];
									if($status == 1){
									?>
									<div class="alert alert-info alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<strong></strong>Archived Media succesfully updated.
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
										Archived Media succesfully deleted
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
							
							<div class="p-2 bg-white">
								<div class="  mt-1 mb-5 p-3 border-bottom border-secondary">
									<div class="h5 p-1 mb-2 text-dark"><b>Apply Filter</b></div>
									<form id="applyFilter">
										<div class="row">
											
											<div class="col-md-3">
												<div class="form-group">
													<label>By Category</label>
													<select name="searchByCategory" id="searchByCategory" class="form-control">
														<option value="">Select Category</option>
														<?php
															$sqlcategory = "SELECT `category_id`,`category_name` FROM `page_category` ORDER BY `category_name` ASC";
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
											</div>
											<div class="col-md-3"><div class="form-group">
												<label>By Media Type</label>
												<select class="form-control" name="mediaType" id="mediaType">
													<option value="">Select Media Type</option>
													<?php
														$sqlType = "SELECT DISTINCT(`media_type`) FROM `media_library` ORDER BY `media_type` ASC";
														$typeResult = $conn->query($sqlType);
														
														if ($typeResult->num_rows > 0) {
															// output data of each row
															while($type = $typeResult->fetch_assoc()) {
															?>
															<option value="<?php echo $type['media_type'];?>"><?php echo $type['media_type'];?></option>
															<?php
															}
														}
														else 
														{
															echo "No Media Type Found";
														}
													?>
												</select>
											</div>
											</div>
											<div class="col-md-3"><div class="form-group">
												<label>By Date</label>
												<input type="date" class="form-control form-control-sm" name="byDate" id="byDate">
											</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<!--<form id="" method="post" action="update_media.php">-->
													<label>Search</label>
													<input type="text" value="" class="form-control form-control-sm" id="searchAll" name="searchAll">
													<!--</form> -->
												</div>
											</div>
											<div class="col-md-6">
												<input name="checkbox[]" class="checkbox" id="checkboxAll" type="checkbox" value=""> Check All&nbsp;&nbsp;&nbsp;
												<button type="button" class="btn btn-sm btn-info bulkDelete"
												data-confirm='Are you sure you want to delete? Once deleted action action cannot be undone ?'
												id="bulkDelete"><i class="fas fa-trash-alt"></i>&nbsp;&nbsp;Delete All</button>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<button type="submit" name="applyFilters" class="btn btn-warning btn-sm float-right" id="submit" value="Apply Filters"><i class='fas fa-sign-in-alt'></i>&nbsp;&nbsp;Apply Filters</button>
												</div>
											</div>
										</div>
									</form>
								</div>
								<div class="table-responsive copy">
									<table id="search_table" class="table" style="width:100%">
										<thead>
											<tr>
												<th style="width: 10%">Archived Media Id</th>
												<th style="width: 20%">Archived Media Title</th> 
												<th style="width: 10%">Archived Media Type</th>
												<th style="width: 30%">Archived Media Link</th>
												<th style="width: 20%">Action</th>
											</tr>
										</thead>
										<thead>
											<tr class="searchTable">
												<th>Archived Media Id</th>
												<th>Archived Media Title</th> 
												<th>Archived Media Type</th>
												<th>Archived Media Link</th>
												<th>Action</th>
											</tr>
										</thead>
										<tfoot>
											<tr>
												<th>Archived Media Id</th>
												<th>Archived Media Title</th> 
												<th>Archived Media Type</th>
												<th>Archived Media Link</th>
												<th>Action</th>
											</tr>
										</tfoot>
									</table>	
								</div>
							</div>
							
						</div>
					</div>
					<form id="postID" method="post" action="update_media.php">
						<input type="hidden" value="" id="media_id" name="media_id">
					</form>
					
				</div>
				<div class="clearfix"></div>
				
			</div>
			<!-- /.container-fluid -->
			
		</div>
		<!-- /.content-wrapper -->
		
		<!-- /#wrapper -->
		
		<!-- Custom scripts for all pages-->
		
		<?php include("include/common_js.php"); ?>
		<script src="//cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.0/clipboard.min.js"></script>
		
		<?php include("include/footer.php"); ?>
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
			var toBeDeletedVals = '';
			$(document).ready(function() {
				$('select').select2();
			});
			$(document).ready(function() { 
				var filterFlag = 0;
				var table = $('#search_table').DataTable( {
					"processing": true,
					"serverSide": true,
					"autoWidth": false,
					language: {
						processing: "<img src='//loading.io/spinners/rolling/lg.curve-bars-loading-indicator.gif'> Loading...",
					},
					"ajax": {
						"url": "ajax/manageMediaArchived.php",
						"method": "POST",
						"data": function ( d ) {
							if(filterFlag == 1){
								d.applyFilters = "applyFilters";
								//alert($('#searchByCategory').val());
								if($('#searchAll').val() != ''){
									d.searchAll = $('#searchAll').val(); 
								}
								if($('#mediaType').val() != ''){
									d.mediaType = $('#mediaType').val(); 
								}
								if($('#byDate').val() != ''){
									d.byDate = $('#byDate').val(); 
								}
								if($('#searchByCategory').val() != ''){
									d.searchByCategory = $('#searchByCategory').val(); 
								}
							}
						}
					},
					"dom": '<"text-center"<"btn-group"B>><"clear"><"row"<"col-md-6"l><"col-md-6 pr0"p>r>t<"row"<"col-md-6"i><"col-md-6"p>><"clear">',
					"lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
					"order": [[ 0, "asc" ]],
					"pageLength": 20,
					
					
					"searching": true,
					
					
					
					"columnDefs": [
					{ "width": "15px", "targets": [0,1] },       
					{ "width": "40px", "targets": [4] },
					{
						"targets": -1,
						"data": null,
						"defaultContent":"<input type='checkbox' id='checkId' class='multipleDelete' name='checkDelete' value=''>"+"<a id='delete' disabled href='javascript:;' data-confirm='Are you sure you want to delete? Once deleted action action cannot be undone ?' class='btn btn-sm btn-block btn-danger'><i class='fas fa-trash-alt'></i>&nbsp;&nbsp;Delete</a>"
					}
					],
					"buttons": [
					'copyHtml5', 'excelHtml5', 'csvHtml5', 'pdfHtml5','colvis'
					] , 
					
				});
				
				$('#search_table tfoot th:not(:last-child)').each(function () {
					var title = $(this).text();
					$(this).html( '<input type="text"  placeholder="'+title+'" />' );
				});
				
				$('#search_table thead tr.searchTable th:not(:last-child)').each( function () {
					var title = $('#search_table thead th').eq( $(this).index() ).text();
					$(this).html( '<input type="text"  placeholder="'+title+'" />' );
				});
				
				$('#searchAll').keyup(function(){ 
					table.search($(this).val()).draw() ;
				});
				
				$('#applyFilter').on("submit",function(e){ 
					e.preventDefault();
					filterFlag = 1;
					table.draw() ;
				});
				
				table.columns().every(function () {
					var self = this;
					$( 'input', this.footer() ).on( 'keyup change', function (e) {
						var code = (e.keyCode ? e.keyCode : e.which);
						if (((code == 13 && self.search() !== this.value) || (self.search() !== '' && this.value === ''))) {
							self.search( this.value ).draw();
						}
					});  
				});
				
				$("#search_table thead input").on( 'keyup change', function () {
					table
					.column( $(this).parent().index()+':visible' )
					.search( this.value )
					.draw();
				} );
				
				
				
				$('#search_table tbody').on( 'click', '#click', function () {
					var data = table.row( $(this).parents('tr') ).data();
					$('#media_id').attr('value', data[0]);
					//alert( data[0] );
					$('#postID').trigger('submit');
				} );
				
				$("#checkboxAll").change(function() {
					if(this.checked == true) {
						//alert();
						$('.multipleDelete').not(this).prop('checked', true);
					}
					else if (this.checked == false){
						$('.multipleDelete').not(this).prop('checked', false);
					}
					$(".multipleDelete").trigger("change");
				});
				$(document).ready(function(){ 
					$('#search_table').on( 'change', '.multipleDelete', function (){
						var data = table.row( $(this).parents('tr') ).data();
						$(this).attr('value', data[0]);
						toBeDeletedVals  = $(".multipleDelete:checked").serializeArray();
					});
					$("#bulkDelete").click(function(){
						//alert("bulk button");
						if(!confirm($(this).data('confirm'))){
							e.stopImmediatePropagation();
							e.preventDefault();
							jqXHR.abort();
						}
						$.ajax({
							type: "POST",
							url: "source/multiple_delete_media.php",
							data: { 
								id: toBeDeletedVals,
							},
							success: function(result) {
								if(result == 1){
									//alert('ok');
									toastr["success"]("succesfull deleted");
									setTimeout(function(){// wait for 5 secs(2)
										window.location = window.location; // then reload the page.(3)
									}, 1000);
									}else if(result == 1){
									//alert('error');
									toastr["success"]("something went wrong")
								}
								else{
									//alert('error');
									toastr["success"]("Please Select gallery to delete.")
								}
							},
						});
					});
				});
				
				
				$('#search_table tbody').on( 'click', '#delete', function () {
					if(!confirm($(this).data('confirm'))){
						e.stopImmediatePropagation();
						e.preventDefault();
						jqXHR.abort();
					}
					var data = table.row( $(this).parents('tr') ).data();
					$('#media_id').attr('value', data[0]);
					//alert( data[0] );
					$.ajax({
						type: "POST",
						url: "source/delete_media.php",
					data: { 
					id: data[0],
					},
					success: function(result) {
					if(result == 1){
					//alert('ok');
					toastr["success"]("succesfull deleted");
					setTimeout(function(){// wait for 5 secs(2)
					window.location = window.location; // then reload the page.(3)
					}, 1000);
					}else{
					//alert('error');
					toastr["success"]("something went wrong")
					}
					},
					});
					});
					//table.columns().adjust().draw();
					
					} );
					var clipboard = new ClipboardJS('.btn', {
					container: document.getElementById('search_table')
					});
					
					clipboard.on('success', function(e) { 
					toastr.success(e.text+ ' successfully copied'); 
					e.clearSelection();
					});
					clipboard.on('error', function(e) {
					toastr.info().info('Couldn\'t successfully copy. Pelase retry.'); 
					});
					$('#searchByCategory').attr('disabled', true);
					$('#byDate').attr('disabled', true);
					</script>
					</body>
					</html>																			