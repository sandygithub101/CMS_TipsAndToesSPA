<?php	
	include("../include/common.php");
	include("include/check_session_dashboard.php");
	$title=$adminTitle;
	$keywords= "" ;
	$description= "" ;
	$pageImage= "" ;
	$post_type = "page";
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
				
				
				
				<!-- /.container-fluid -->
				<!----Body_card start-------->
				<div class="container-fluid">
					<?php if(isset($_GET["status"])){
						$data=$_GET["status"];
						if($data ==1){
						?>
						<div class="alert alert-success alert-dismissible">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							<strong>Events Updated successfully.</strong> 
						</div> 
						<?php
						}
						if($data ==4){
						?>
						<div class="alert alert-success alert-dismissible">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							<strong>Events Deleted successfully.</strong> 
						</div> 
						<?php
						}
					} ?>
					
					<div class="spacer20"></div>
					
					<div class="well bg-white">
						<div class="page-header">Manage Events</div>
						
						<div class="row">
							
							<div class="col-md-12">
								<div class="well bg-white">
									<div class="  mt-1 mb-5 p-3 border-bottom border-secondary">
										<div class="h5 p-1 mb-2 text-dark"><b>Apply Filter</b></div>
										<form id="applyFilter">
											<div class="row">
												<div class="col-md-6">
													<div class="form-group">
														<label>By Event Name</label>
														<input type="text" class="form-control form-control-sm" name="byName" id="byName"> 
													</div>
												</div>
												<div class="col-md-6">
													<div class="form-group">
														<label>By Date</label>
														<input type="date" class="form-control form-control-sm" name="byDate" id="byDate">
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
									<div class="table-responsive">
										<table id="search_table" class="table table-striped " >
											<thead>
												<tr>
													<th style="width: 10%">Event Id</th>
													<th style="width: 30%">Event Name</th>
													<th style="width: 10%">Event Date</th> 
													<th style="width: 20%">Action</th>
												</tr>
											</thead>
											<thead>
												<tr class="searchTable">
													<th>Event Id</th>
													<th>Event Name</th>
													<th>Event Date</th> 
													<th>Action</th>
												</tr>
											</thead>
											<tfoot>
												<tr>
													<th>Event Id</th>
													<th>Event Name</th>
													<th>Event Date</th> 
													<th>Action</th>
												</tr>
											</tfoot>
											
										</table>
									</div>
								</div>
								
							</div>
						</div>
						
					</div>
					
				</div>
			</div>
			<form id="postID" method="post" action="update_events.php">
				<input type="hidden" value="" id="event_id" name="event_id">
			</form>
			<!-----------------> 
		</div>		<div class="clearfix"></div>
		
		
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
						"url": "ajax/manageEvents.php",
						"method": "POST",
						"data": function ( d ) {
							if(filterFlag == 1){
								d.applyFilters = "applyFilters";
								//alert($('#searchByCategory').val());
								if($('#byName').val() != ''){
									d.byName = $('#byName').val(); 
								}
								if($('#byDate').val() != ''){
									d.byDate = $('#byDate').val(); 
								} 
							}
						}
					},
					"dom": '<"text-center"<"btn-group"B>><"clear"><"row"<"col-md-6"l><"col-md-6 pr0"p>r>t<"row"<"col-md-6"i><"col-md-6"p>><"clear">',
					"lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
					"order": [[ 0, "asc" ]],
					"pageLength": 10,
					
					
					"searching": true,
					
					
					
					"columnDefs": [
					{ "width": "15px", "targets": [0,1] },       
					{ "width": "40px", "targets": [3] },
					{
						"targets": -1,
						"data": null,
						"defaultContent": "<input type='checkbox' id='checkId' class='multipleDelete' name='checkDelete' value=''>"+"<a id='click' href='#' class='btn btn-block btn-sm btn-warning'><i class='fas fa-edit'></i>&nbsp;&nbsp;Update!</a>"+
						"<a id='delete' href='javascript:;' data-confirm='Are you sure you want to delete' class='btn btn-sm btn-block btn-danger'><i class='fas fa-trash-alt'></i>&nbsp;&nbsp;Delete</a>"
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
				} );
				
				
				
				$('#applyFilter').on("submit",function(e){ 
					e.preventDefault();
					filterFlag = 1;
					table.draw() ;
				});
				
				
				
				table.columns().every(function () {
					var self = this;
					filterFlag = 0;
					$( 'input', this.footer() ).on( 'keyup change', function (e) {
						var code = (e.keyCode ? e.keyCode : e.which);
						if (((code == 13 && self.search() !== this.value) || (self.search() !== '' && this.value === ''))) {
							self.search( this.value ).draw();
						}
					});  
				});
				
				$("#search_table thead input").on( 'keyup change', function () {
					filterFlag = 0;
					table
					.column( $(this).parent().index()+':visible' )
					.search( this.value )
					.draw();
				} );
				
				
				
				$('#search_table tbody').on( 'click', '#click', function () {
					var data = table.row( $(this).parents('tr') ).data();
					$('#event_id').attr('value', data[0]);
					//alert( data[0] );
					$('#postID').trigger('submit');
				});
				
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
							url: "source/multiple_delete_event.php",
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
									toastr["success"]("Please Select Event to delete.")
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
					$('#event_id').attr('value', data[0]);
					//alert( data[0] );
					$.ajax({
						type: "POST",
						url: "source/delete_events.php",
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
							toastr["warning"]("something went wrong")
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
							</script>
							</body>
							</html>																																													