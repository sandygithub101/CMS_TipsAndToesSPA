<?php
	include("../include/common.php");
	//$inputEmail=$_SESSION["inputEmail"];
	include("include/check_session_dashboard.php");
	
	$title=$adminTitle;
	$keywords= "" ;
	$description= "" ;
	$pageImage= "" ;
?>
<!DOCTYPE html>
<html lang="en">
	<head>
	<title><?php echo $title; ?></title>
		<?php include("include/common_meta.php"); ?>
		<!-- Custom styles for this template-->
		<?php include("include/common_css.php"); ?>
	</head>
	<body id="page-top">
		<?php include("include/nav_bar.php"); ?>
		<div id="wrapper">
			<?php include("include/side_bar.php"); ?>
			
			<div id="content-wrapper">
				<!-- /.container-fluid -->
				<!----Body_card start-------->
				<div class="container">
					
					<div class="spacer20"></div>
					<div class="well bg-white">
						<div class="page-header">View Contacts</div>
						<div class="row">
							<div class="col-md-12">
								<div class="well bg-white">
									<div class="table-responsive">
										<table id="search_table" class="table table-striped " >
											<thead>
												<tr>
													<th> Name</th>
													<th> Contact Details</th> 
													<th>Message</th>
													<th>Status</th>
													<th>Action</th>
												</tr>
											</thead>
											<thead>
												<tr class="searchTable">
													<th> Name</th>
													<th> Contact Details</th> 
													<th>Message</th>
													<th>Status</th>
													<th>Action</th>
												</tr>
											</thead>
											<tfoot>
												<tr>
													<th> Name</th>
													<th> Contact Details</th> 
													<th>Message</th>
													<th>Status</th>
													<th>Action</th>
												</tr>
											</tfoot>
											<tbody>
												<?php
													$sql="select * from contact " ;
													$res = mysqli_query($conn,$sql);
													while($data = mysqli_fetch_assoc($res))
													{ ?>
													<tr> 
														<td style="width:20px"><?php echo $data['first_name']." ".$data['last_name'];?></td> 
														<td><b>Email: </b><?php echo $data['email'];?><br>
															<b>Mobile: </b><?php echo $data['mobile'];?>
														</td> 
														<td>
															<b>Message: </b><?php echo htmlspecialchars_decode($data['message']);?><br>
															<b>Date-Time: </b><?php echo $data['date'];?></td>
														<td>
															<?php 
																if ($data['status']==1){ 
																?>
																<span class="font-weight-bold" id="status<?php echo $data['contact_id'];  ?>">Read</span> 
																<?php
																} 
																else {
																?>
																<span class="font-weight-bold" id="status<?php echo $data['contact_id'];  ?>">Unread</span> 
																<?php
																}
															?>
														</td>
														<td>
															<?php 
																if ($data['status']==1){ 
																?>
																<button id="btnStatus<?php echo $data['contact_id'];  ?>" class="btn  btn-block btn-sm btn-danger btnStatus btn-post" status-type="unread" contact-id="<?php echo $data['contact_id'];  ?>">Mark as Unread 
																</button>
																<?php
																}
																else {
																?> 
																<button id="btnStatus<?php echo $data['contact_id'];  ?>" class="btnStatus btn-block btn btn-sm btn-warning btn-post" status-type="read"contact-id="<?php echo $data['contact_id'];  ?>">Mark as Read </button>
																
																<?php
																}
															?>
														</td> 
													</tr>
													<?php }
												?>
												<!--end--PageSlug--->
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-----------------> 
		</div>
		<a class="scroll-to-top rounded" href="#page-top">
			<i class="fas fa-angle-up"></i>
		</a>
		<!-- Custom scripts for all pages-->
		<?php include("include/common_js.php"); ?>
		<?php include("include/footer.php"); ?>
		<script>
			$(document).ready(function() {
				var table = $('#search_table').DataTable( {
					"dom": '<"text-center"<"btn-group"B>><"clear"><"row"<"col-md-6"l><"col-md-6 pr0"p>r>t<"row"<"col-md-6"i><"col-md-6"p>><"clear">',
					"lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
					"order": [[ 0, "asc" ]],
					"pageLength": 100,
					"searching": true,
					"columnDefs": [
					{ "width": "150px", "targets": [0,1] },       
					{ "width": "40px", "targets": [4] }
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
				$('#myInputTextField').keyup(function(){
					table.search($(this).val()).draw() ;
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
				//table.columns().adjust().draw();
				
				$(document).on('click', '.btnStatus', function(){   
					$(this).attr('disabled','disabled')
					var contactId = $(this).attr('contact-id');
					var statusType = $(this).attr('status-type');
					var thisRefer = this;
					$.ajax({
						url: 'source/update_contact.php',
						data: { contactId: contactId , statusType: statusType},
						type: 'POST',
						success: function(data) {
							if(data == 5){
								//alert("Status Updated Succesfully ");
								toastr['success']("Status Updated Succesfully ");					
								$("#btnStatus"+contactId).after("<b>Status Updated Succesfully</b>");
								$(thisRefer).remove();
								$("#status"+contactId).html("Read");
								$("#status"+contactId).addClass("text-success text-center");
								}else if(data == 6){
								toastr['success']("Status Updated Succesfully ");
								//alert("Status Updated Succesfully ");
								$("#btnStatus"+contactId).after("<b>Status Updated Succesfully</b>");
								
								$(thisRefer).remove();
								$("#status"+contactId).html("Unread");
								$("#status"+contactId).addClass("text-danger text-center");
							}
							else{
								$(this).removeAttr('disabled');
								toastr['success']("Somethiomg Went Wrong ");
								//alert("Somethiomg Went Wrong");
							}
						}
					});
				});
			});
		</script>
	</body>
</html>
