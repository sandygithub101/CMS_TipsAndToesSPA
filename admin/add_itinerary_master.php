<?php	
	include("../include/common.php");
	include("include/check_session_dashboard.php");
	$title=$adminTitle;
	$keywords= "" ;
	$description= "" ;
	$pageImage= "" ;
?>
<!DOCTYPE html>
<html lang="en">
	<title> <?php echo $title; ?></title>
	<head>
		<?php include("include/common_meta.php"); ?>
		<!-- Custom styles for this template-->
		<?php include("include/common_css.php"); ?>
		<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-iconpicker/1.10.0/css/bootstrap-iconpicker.min.css" integrity="sha512-0SX0Pen2FCs00cKFFb4q3GLyh3RNiuuLjKJJD56/Lr1WcsEV8sOtMSUftHsR6yC9xHRV7aS0l8ds7GVg6Xod0A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
					<?php 
						if(isset($_GET["status"])){
							$status=$_GET["status"];
							if($status == 1){
							?>
							<div class="alert alert-info alert-dismissible">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								<strong></strong>Itinerary Master succesfully created.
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
							if($status==5){
							?>
							<div class="alert alert-success
							alert-dismissible">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								Itinerary Master Updated Successfully..
							</div>
							<?php
							}
							if($status==7){
							?>
							<div class="alert alert-warning
							alert-dismissible">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								Itinerary Master Deleted Successfully..
							</div>
							<?php
							}
						}	
					?>
					<div class="row">
						<div class="col-md-4">
							<form id="regform" action="source/insert_itinerary_master.php" method="post" enctype="multipart/form-data"> 
								
								<div class="spacer20"></div>
								<div class="well bg-white">
									<div class="page-header">Add Itinerary Master</div>
									<div class="row">
										<div class="col-md-12">
											<button class="btn btn-sm btn-primary addFieldButton pull-right">Add New &nbsp; <span style="font-size:16px; font-weight:bold;">+ </span></button>
										</div>
										<div class="col-md-12"> 
											<label>Itinerary Master</label>
											<div class="input-group mb-3">  
												<input type="text" name="value[]" class="form-control" value="" placeholder="enter value">
												<input type="hidden" name="key[]" class="form-control" value="itinerary_cat" placeholder="enter value">
												<input type="hidden" name="icon[]" class="form-control" id="iconSetVal1" value="" placeholder="enter value">
												<div class="input-group-append">
													<button type="button"  class="btn btn-secondary iconSet" data-search="true"  id="iconSet1" data-icon-id="iconSetVal1" data-search-text="Search..." role="iconpicker"></button>
												</div>
											</div>
											
											<div class="form-check form-check-inline">
												<input class="form-check-input" name="value_type[]" type="checkbox" id="inlineCheckbox1" value="0">
												<label class="form-check-label" for="inlineCheckbox1">Check this if value is in html.</label>
											</div>
											<div class="formBoxArea">
												<hr>
											</div>
										</div>
									</div>
									<div class="form-group">
										<center><button type="submit" value="Submit" name="submit" class="btn btn-md btn-primary"><i class='fas fa-sign-in-alt'></i>&nbsp;&nbsp;Submit</button></center>
									</div>
								</div>	
							</form>
						</div>
						<div class="col-md-8">
							<div class="spacer20"></div>
							<div class="well bg-white">
								<div class="page-header"> Itinerary Masters</div>
								<div class="table-responsive">
									<table  id="search_table" class="table table-striped" >
										<thead>
											<tr>
												<th>Itinerary Master Name</th>
												<th>Value Type</th>
												<th>Action</th>
											</tr>
										</thead>
										<thead>
											<tr class="searchTable">
												<th>Itinerary Master Name</th>
												<th>Value Type</th>
												<th>Action</th>
											</tr>
										</thead>
										<tbody>
											<?php
												$sql="SELECT * FROM `cms_options` WHERE `term_key`='itinerary_cat' ORDER BY `id` DESC ";
												$res = mysqli_query($conn,$sql);
												while($data = mysqli_fetch_assoc($res))
												{ 
												?>
												<tr>
													<td><?php echo $data['term_value']; ?><br>
													</td>
													<td>
														<?php 
														$data_extra = unserialize($data['term_extra_value']);
														if($data_extra['value_type'] =="1" )
															{ echo "Text"; }
															else
															{ echo "Html"; } ;
														?>
													</td>
													<td> <a href="update_itinerary_master.php?cat_id=<?php echo $data['id']; ?>" type="submit" value="Update" class="btn btn-primary btn-sm" name="update"><i class='fas fa-edit'></i>&nbsp;&nbsp;Update</a>
													<a onclick="confirmation(event)" href="source/delete_itinerary_master.php?cat_id=<?php echo $data['id']; ?>" type="submit" value="Delete" class="btn btn-danger btn-sm Delete" name="delete"><i class='fas fa-trash-alt '></i>&nbsp;&nbsp;Delete</a></td>
												</tr>
												<?php }
											?>
											
											<!--end--PostSlug--->
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="clearfix"></div>
			</div>
			<!-- /.container-fluid -->	
		</div>
		<?php include("include/common_js.php"); ?>
		<?php include("include/footer.php"); ?>
		<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-iconpicker/1.10.0/js/bootstrap-iconpicker.min.js" integrity="sha512-46e1Zb1yVg6sNPRLgLJzMw5vFlMlnY1KU11VtsMsIzvv1F6Zcmat8M9tAfV1S7rr3pjgIrx3AhuQlzTVvUtj+w==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
		
		<script>
			var urlToRedirect;
			$(document).ready(function() {
			$('select').select2();
			});
			function confirmation(ev) {
			ev.preventDefault();
			urlToRedirect = ev.currentTarget.getAttribute('href');
			Swal.fire({
			title: "Are you sure?",
			text: "You will not be able to recover. If this deleted once.",
			type: "warning",
			showCancelButton: true,
			confirmButtonColor: '#DD6B55',
			confirmButtonText: 'Yes, I am sure!',
			cancelButtonText: "No, cancel it!",
			closeOnConfirm: false,
			closeOnCancel: false
			}).then((result) => {
			if (result['isConfirmed'] === true){ 
			window.location.href=urlToRedirect;
			} 
			});
			}
			var add_button      = $(".addFieldButton");
			var max_fields      = 10;
			var inputs = 1;
			$(document).ready(function() {
			var table = $('#search_table').removeAttr('width').DataTable( {
			"dom": '<"text-center"<"btn-group"B>><"clear"><"row"<"col-md-6"l><"col-md-6 pr0"p>r>t<"row"<"col-md-6"i><"col-md-6"p>><"clear">',
			"lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
			"order": [[ 0, "asc" ]],
			"pageLength": 10,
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
			});	
			$("#parent_category").hide();
			$('#menu_display').on('change', function() {
			if (this.value == "0") {
			$("#parent_category").show();
			}
			else {
			$("#parent_category").hide();
			}
			});
			
			var add="";
			$(document).on("click",".addFieldButton", function(e){ 
				e.preventDefault();
				
				//add = $('<div class="subEdu"><div class="input-group mb-3"> <input type="text" name="value[]" class="form-control" value="" placeholder="enter value"><input type="hidden" name="key[]" class="form-control" value="itinerary_cat" placeholder="enter value"><input type="hidden" name="icon[]" class="form-control" id="iconSetVal1" value="" placeholder="enter value"><div class="input-group-append"><button class="btn btn-secondary iconSet" type="button" data-search="true" id="iconSet1" data-icon-id="iconSetVal1" data-search-text="Search..." role="iconpicker"></button></div></div><div class="form-check form-check-inline"><input class="form-check-input" name="value_type[]" type="checkbox" id="inlineCheckbox1" value="0"><label class="form-check-label" for="inlineCheckbox1">Check this if value is in html.</label></div><button class="btn btn-sm float-right btn-danger deleteEdu"><i class="fas fa-times-circle"></i></button><hr></div><div class="clearfix"></div>');
				if(inputs < max_fields){
					inputs++;
					add = $('<div class="subEdu"><div class="input-group mb-3"> <input type="text" name="value[]" class="form-control" value="" placeholder="enter value"><input type="hidden" name="key[]" class="form-control" value="itinerary_cat" placeholder="enter value"><input type="hidden" name="icon[]" class="form-control" id="iconSetVal'+inputs+'" value="" placeholder="enter value"><div class="input-group-append"><button class="btn btn-secondary iconSet" type="button" data-search="true" id="iconSet'+inputs+'" data-icon-id="iconSetVal'+inputs+'" data-search-text="Search..." role="iconpicker"></button></div></div><div class="form-check form-check-inline"><input class="form-check-input" name="value_type[]" type="checkbox" id="inlineCheckbox'+inputs+'" value="0"><label class="form-check-label" for="inlineCheckbox'+inputs+'">Check this if value is in html.</label></div><button class="btn btn-sm float-right btn-danger deleteEdu"><i class="fas fa-times-circle"></i></button><hr></div><div class="clearfix"></div>');
					$(".formBoxArea").append(add); //add input box
					
				}
				else
				{
					alert('You Reached the limits')
				}
			});
			$(document).on("click",".deleteEdu", function(e){
				e.preventDefault();$(this).closest(".subEdu").remove(); /*$(this).parent('div').remove(); */inputs--;
			});	
		</script>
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