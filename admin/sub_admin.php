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
								<strong></strong>Sub admin created succesfully.
							</div>
							<?php
							}
							if($status == 3){
							?>
							<div class="alert alert-danger alert-dismissible">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								<strong></strong>Sub admin deleted succesfully.
							</div>
							<?php
							}
							if($status==2){
							?>
							<div class="alert alert-danger
							alert-dismissible">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								something went wrong...please try again
							</div>
							<?php
							}
						}	
					?>
					<div class="row">
						<div class="col-md-6">
							<form id="regform" action="source/insert.php" method="post" enctype="multipart/form-data"> 
								<div class="spacer20"></div>
								<div class="well bg-white">
									<div class="page-header">Create Sub Admin</div>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label> <b>Name</b></label>
												<input type="text" name="name" class="form-control" required>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label><b> Username</b></label>
												<input type="text" name="username" class="form-control" required>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label><b>Password</b></label>
												<input type="password" name="password" class="form-control" required>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label><b> Phone No</b></label>
												<input type="number" name="phone" class="form-control" required>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label><b> Privileges</b></label><br>
												<input type="radio" name="privileges" value="0" required />&nbsp;<b>Super Admin</b>&nbsp;&nbsp;
												<input type="radio" name="privileges" value="1" required /><b>&nbsp;Administrator</b>
											</div>
										</div>
									</div>
									<div class="form-group">
										<button type="submit" value="Submit" name="submit" class="btn btn-md btn-primary"><i class='fas fa-sign-in-alt'></i>&nbsp;&nbsp;Submit</button>
									</div>
								</div>
							</form>
						</div>
						<div class="col-md-6">
							<div class="spacer10"></div>
							<div class="well bg-white">
								<div class="page-header">List of Sub Admin</div>
								<div class="table-responsive">
									<table id="search_table" class="table table-striped " >
										
										<thead>
											<tr>
												<th>Name</th>
												<th>Username</th>
												<th>Mobile No</th>
												<th>Action</th>
											</tr>
										</thead>
										<tbody>
											<?php 
												$sql="SELECT * FROM `admin_login_info` WHERE `Privileges`='1'";
												$result=mysqli_query($conn,$sql);
												while($data=mysqli_fetch_array($result)){
												?>
												<tr>
													<td><?php echo $data['name']; ?></td>
													<td><?php echo $data['admin_username']; ?></td>
													<td><?php echo $data['phone']; ?></td>
													<td><a href="source/delete_subadmin.php?id=<?php echo $data['admin_id'];?>" class="btn btn-warning btn-sm">Delete</a></td>
												</tr> 
											<?php }  ?>
										</tbody>
										<tfoot>
											<tr>
												<th>Name</th>
												<th>Username</th>
												<th>Mobile No</th>
												<th>Action</th>
											</tr>
										</tfoot>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="clearfix"></div>
				<div class="spacer20"></div>
			</div>				
		</div>
		<?php include("include/common_js.php"); ?>
		<?php include("include/footer.php"); ?>
		<script type="text/javascript">
			$('#regform').parsley();
			</script>
		</body>
	</html>																																																							