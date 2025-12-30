<?php
	
	include("../include/common.php");
	//$inputEmail=$_SESSION["inputEmail"];
	include("include/check_session_dashboard.php");
	$admin_id=$_SESSION['admin_id'];
	
	$title=$adminTitle;
	$keywords= "" ;
	$description= "" ;
	$pageImage= "" ;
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
				
				<!-- /.container-fluid -->
				<!----Body_card start-------->
				<div class="container">
					<div class="spacer20"></div>
					<div class="well bg-white">
						<div class="page-header">View Last Login</div>
						<div class="row">
							
							<div class="col-md-12">								
								<table  id="search_table" class="table table-striped table-responsive" >
									<thead>
										<tr>
											 
											<th>Date</th>
											<th>Time</th>
											<th>Ip</th>
											<th>Device</th>
											<th>Os</th>
											<th>Browser</th>
												<th>Useragent</th>
										</tr>
									</thead>
									<thead>
										<tr>
											<tr class="searchTable">
												<th>Date</th>
											<th>Time</th>
												<th>Ip</th>
												<th>Device</th>
												<th>Os</th>
												<th>Browser</th>
												<th>Useragent</th>
											</tr>
										</thead>
										<tfoot>
											<tr>
												<th>Date</th>
											<th>Time</th>
												<th>Ip</th>
												<th>Device</th>
												<th>Os</th>
												<th>Browser</th>
												<th>Useragent</th>
											</tr>
										</tfoot>
										<tbody>
											<?php
												$sql="select * from login_history WHERE `admin_id`='$admin_id' order by `id` desc " ;
												$res = mysqli_query($conn,$sql);
												while($data = mysqli_fetch_assoc($res))
												{ 
												?>
												<tr> 
													<td><?php echo $data['date']; ?></td>
													<td><?php echo $data['time']; ?></td>
													<td><?php echo $data['ip']; ?></td>
													<td><?php echo $data['device']; ?></td>
													<td><?php echo $data['os']; ?></td>
													<td><?php echo $data['browser']; ?></td>
													<td><?php echo $data['useragent']; ?></td>
													
												</tr>
											<?php } ?>
										</tbody>
									</table>	
								</div>
								
							</div>
							
						</div>						
					</div>
				</div>
			</div>
			
			<!-----------------> 
		</div>
		</div>
		<a class="scroll-to-top rounded" href="#page-top">
		<i class="fas fa-angle-up"></i>
	</a>
	<!-- Custom scripts for all pages-->
	<?php include("include/common_js.php"); ?>
	<?php include("include/footer.php"); ?>
	<script>
		$(document).ready(function() {
			var table = $('#search_table').removeAttr('width').DataTable( {
				"dom": '<"text-center"<"btn-group"B>><"clear"><"row"<"col-md-6"l><"col-md-6 pr0"p>r>t<"row"<"col-md-6"i><"col-md-6"p>><"clear">',
				"lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
				"order": [[ 0, "asc" ]],
				"pageLength": 100,
				"autoWidth": false,
				"scrollX": false,
				"searching": true,
				
				
				
				"columnDefs": [
				{ "width": "5px", "targets": 0 }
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
			
			
		});
		
	</script>
</body>
</html>
