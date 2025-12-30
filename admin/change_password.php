<?php
	
	include("../include/common.php");
	//$inputEmail=$_SESSION["inputEmail"];
	include("include/check_session_dashboard.php");
	
	$title="Change Password";
	$keywords= "" ;
	$description= "" ;
	$pageImage= "" ;
?>
<!DOCTYPE html>
<html lang="en">
	<title><?php echo $title; ?></title>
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
				
				<!-- /.container-fluid -->
				<!----Body_card start-------->
				<div class="container">
					
					<?php if(isset($_GET["status"])){
						$status=$_GET["status"];
						if($status ==1){
						?>
						<div class="alert alert-warning alert-dismissible">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							<strong>Old Password Not Match .Please try again.</strong> 
						</div> 
						<?php
						}
					} ?>
					
					
					<div class="spacer50"></div>
					<div class="row">
					<div class="col-md-3"></div>
					<div class="col-md-6">
					<div class="card">
						
						<div class="card-header"><h4>Change Password</h4></div>						
						<div class="card-body">
							<form id="regform"  name="chngpwd"action="source/change-password.php" method="post" onSubmit="return valid();">
								<div class="form-group">
									<input type="password" name="opwd" id="opwd" class="form-control" placeholder="Current Password">
								</div>
								<div class="form-group">
									<input type="password" name="npwd" id="npwd" class="form-control" placeholder="New Password">
								</div>
								<div class="form-group">
									<input type="password" name="cpwd" id="cpwd" class="form-control" placeholder="Confirm New Password">
								</div>
								<div class="form-group">
									<button type="submit" name="Submit" class="btn btn-primary" value="Change Password"><i class="fas fa-key"></i>&nbsp;&nbsp;Change Password</button>
								</div>
							</form>
						</div>								
					</div>	
					</div>
					<div class="col-md-3"></div>
					</div>
				</div>						
			</div>					
		</div>
		
		<!-----------------> 
		
		<!-- Custom scripts for all pages-->
		<?php include("include/common_js.php"); ?>
		
		<?php include("include/footer.php"); ?>
		
		<script>
			function valid()
			{
				if(document.chngpwd.opwd.value=="")
				{
					//alert("Old Password Filed is Empty !!");
					toastr["error"]("Old Password Filed is Empty !!")					 
					document.chngpwd.opwd.focus();
					return false;
				}
				else if(document.chngpwd.npwd.value=="")
				{
					//alert("New Password Filed is Empty !!");
					toastr["error"]("New Password Filed is Empty !!")
					document.chngpwd.npwd.focus();
					return false;
				}
				else if(document.chngpwd.cpwd.value=="")
				{
					//alert("Confirm Password Filed is Empty !!");
					toastr["error"]("Confirm Password Filed is Empty !!")
					document.chngpwd.cpwd.focus();
					return false;
				}
				else if(document.chngpwd.npwd.value!= document.chngpwd.cpwd.value)
				{
					//alert("Password and Confirm Password Field do not match  !!");
					toastr["error"]("Password and Confirm Password Field do not match !!")
					document.chngpwd.cpwd.focus();
					return false;
				}
				return true;
			}
		</script>
		<script type="text/javascript">
			$('#regform').parsley();
		</script>
	</body>
</html>
