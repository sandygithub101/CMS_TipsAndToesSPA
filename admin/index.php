<?php
	include ("../include/common.php");
	if( isset($_SESSION['admin_id']) || !empty($_SESSION['admin_id']) ){
		header("location:dashboard.php");
		exit();
	}
	$title="Admin panel Login";
	$keywords= "";
	$description= "";
	$pageImage= "";
?>
<!DOCTYPE html> 
<html>
	<head>
		<title><?php echo $title;?></title>
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta http-equiv="Content-Type" content="text/html;charset=UTF-8"> 
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
		<link rel="stylesheet" type="text/css" href="//xyz.fillandfind.com/css/jquery.fadeshow.css">	
		<style type="text/css">
			/* On screens that are 600px wide or less, the background color is olive */
			@media screen and (max-width: 600px) {
			.g-recaptcha{
			transform:scale(0.77);-webkit-transform:scale(0.77);transform-origin:0 0;-webkit-transform-origin:0 0;
			}
			}
		</style>
		<style>	
			.layer {
			background-color: rgba(0, 0,0, 0.3);
			position: absolute;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			z-index: -1;
			}
			.background{
			background: linear-gradient(
			rgba(20,20,20, .5), 
			rgba(20,20,20, .5)),
			url('../7/img/Banner1.jpg') no-repeat center fixed; 
			-webkit-background-size: 100% 100%;
			-moz-background-size: 100% 100%;
			-o-background-size: 100% 100%;
			background-size: 100% 100%;
			background-color: beige;
			color: rgba(255,255,255,1);
			font-family:'Myriad Pro', Arial, sans-serif;
			font-size: 15px;
			position: fixed;
        	width: 100%;
        	height: 100%;
        	top: 0;
        	left: 0;
        	z-index: -2;
			}
			
			footer{
			color:#fff;
			}
			
			.bg{
			margin-top:10%;
			background-color:#000;
			border-radius:5px;
			opacity:0.8;
			text-align:center;
			-webkit-box-shadow: 0px 0px 14px 2px rgba(0,0,0,0.75);
			-moz-box-shadow: 0px 0px 14px 2px rgba(0,0,0,0.75);
			box-shadow: 0px 0px 14px 2px rgba(0,0,0,0.75);
			}
			
			.fixed {
			padding: 10px;
			font-size: 10px;
			position: fixed;
			text-align: center;
			z-index: 1;
			bottom: 0px;
			width: 100%;
			background: #fff;
			background-color: rgb(255, 255, 255);
			}
			
		</style>
		<!------ Include the above in your HEAD tag ---------->
		<body>
			<div id="login">
				<div class="container">
					<div id="login-row" class="row justify-content-center align-items-center">
						<div id="login-column" class="  col-md-6">
							<div id="login-box" class="col-md-12 shadow-lg border border-primary bg-white" style="height:auto;">
								<div class="row">
									<div class="col-md-3"></div>
									<div class="col-md-6">
										<center><img src="assets/img/tzi_logo.png" style="height: 100px;width: 100px;" class="mt-3 mb-3 img-fluid" style=""></center> 
									</div>
									<div class="col-md-3"></div>
								</div>
								<?php 
									if(isset($_GET["status"])){
										$status=$_GET["status"];
										if($status == 1){
											
											echo "login sucess";
										} 
										if($status == 2){
										?>
										<div class="alert alert-warning alert-dismissible">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<strong>Note!</strong> Please fill captcha and login again.
										</div>
										<?php
										}
										if($status == 3)
										{  
										echo"";	?>
										<div class="alert alert-info alert-dismissible">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<strong>Logout successful.!</strong> 
										</div>	
										<?php	}
										if($status ==4){
										?>
										<div class="alert alert-danger alert-dismissible">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<strong>Note!</strong> Email or Password is incorrect. 
										</div>	
										<?php										}
										if($status ==5){
										?>
										<div class="alert alert-danger alert-dismissible">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<strong>Note!</strong> Email or Password is incorrect.
										</div>	
										<?php										}
									}
									
								?>
								
								<form id="regform" class="form" action="source/admin_login.php" method="POST">
									<h3 class="text-center text-info1">Admin Login</h3>
									<div class="form-group">
										<label for="username" class="text-info1">Username:</label><br>
										<input type="text" name="inputEmail" id="inputEmail" class="form-control" required="required">
									</div>
									<div class="form-group">
										<label for="password" class="text-info1">Password:</label><br>
										<input type="password" name="inputPassword" id="inputPassword" class="form-control" required="required">
									</div>
									<div class="form-group">
										<center><div id="captchaField" name="g-recaptcha-response" class="g-recaptcha" data-rule="required" data-msg="Please Captcha"required></div></center>
									</div>
									
									
									<div class="form-group">
										<br><center>
											<input type="submit"  name="submit" class="btn  btn-warning btn-lg" style="width:50%;"  value="Submit"><br><br>
										</center>
										<a class="d-none" href="forgot_password.php">Forget password</a>
									</div> 
									<p style="font-size:12px;" >
										<b>Kindly Note:</b>
										<ul style="font-size:12px;">
											<li>The admin login and password shared on email.</li>
											<li>The admin panel shall be merged with the panel and for now any changes made shall not be reflected on the website for now.</li>
										</ul>
									</p>
								</form>
							</div>
						</div>
						</div>
					</div>
			</div>
			<div class="fixed shadow" style="background-color:#000;">
				
				
				
				<div class="row">
					<div class="col-md-12 text-center  text-white">
						<div class="copyright text-center my-auto">
							<span style="font-size:17px;"><b>Copyright © <?php echo date('Y');?>
							<br>Powered by</b> <a href="https://www.tzisolutions.com/"target="_blank">TZi Solutions Pvt Ltd</a></br></span>
						</div>
					</div>
				</div>
			</div>
			<div class="clearfix"></div>
			<div class="layer"></div>
			<div class="background"></div>
			<div class="spacer100"></div>
			<div class="spacer100"></div>
			<script src="https://xyz.fillandfind.com/js/jquery.fadeshow.js" type="text/javascript"></script>
			<script type="text/javascript">
				$(function(){
					var fadeShow = $(".background").fadeShow({
						correctRatio: true,
						shuffle: false,
						speed: 2500,
						images: [ 'assets/img/16.jpg?ver=3']
					});
				});
				/*	var onloadCallback = function() {
					grecaptcha.render('captchaField', {
					'sitekey' : '6LcCX7EUAAAAAMfG04IB7EUgy4vskmv7mz58ASbv',
					'callback' : function(response) {
					$("#submitBtn").removeAttr("disabled");
					}
					});
				};*/
			</script>
			<script type="text/javascript">
				var response;
				$(document).ready(function() {
					
				});
			</script>
			<script type="text/javascript">
				$('#regform').parsley();
			</script>
		</body>
	</html>
	
	
	
