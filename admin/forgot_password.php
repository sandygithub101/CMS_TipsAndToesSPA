<?php
	include ("../include/common.php");
	if( isset($_SESSION['admin_id']) || !empty($_SESSION['admin_id']) ){
		header("location:dashboard.php");
		exit();
	}
?>
<!DOCTYPE html>
<html>
	<head>
		<title>Forgot Password</title>
		<?php include("include/common_css.php"); ?>
		<!------ Include the above in your HEAD tag ---------->
		
	</head>
	<body>
		<hr>
		
		<div class="container">
		<div class="spacer100"></div>
			<div class="row">
		
			<div class="col-md-4"></div>
				<div class="col-md-4 col-md-offset-4">
					<div class="panel panel-default">
						<div class="panel-body">
							<div class="text-center">
								<h3><i class="fa fa-lock fa-4x"></i></h3>
								<h2 class="text-center">Forgot Password?</h2>
								<p>You can reset your password here.</p>
								<div class="panel-body">
									
									<form class="form" action="source/forgot_pass.php" method="POST">
										<fieldset>
											<div class="form-group">
												<div class="input-group">
													<span class="input-group-addon"><i class="glyphicon glyphicon-envelope color-blue"></i></span>
													
													<input id="emailInput" name="emailInput" placeholder="email address" class="form-control" type="text" oninvalid="setCustomValidity('Please enter a valid email address!')" onchange="try{setCustomValidity('')}catch(e){}" required="">
												</div>
											</div>
											<div class="form-group">
												<input class="btn btn-lg btn-primary btn-block" value="Send My Password" type="submit">
											</div>
										</fieldset>
									</form>
									
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-4"></div>
			</div>
		</div>
		<script src="assets/vendor/jquery/jquery.min.js"></script>
		<?php include("include/common_js.php"); ?>
	</body>
</html>



