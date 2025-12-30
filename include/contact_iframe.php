<?php	
	include("common.php");
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		 
		<!-- Custom styles for this template-->
		<?php include("common_css.php"); ?>
		<style>
			body{
			background: transparent;
			font-size:12px;
			}
		</style>
	</head>
	<body>
		<div class="container-fluid text-white" style="font-size:12px">
			<center><h2 class="pb-3">Contact Form</h2></center>
			<div class="row"> 
				<div class="col-md-6">
					<table>
						<tbody>
							<tr>
								<td style="color: #fff;">The Foundation School<br>
									Josip Broz Tito Marg,<br>
								New Delhi – 110049, India</td>
							</tr>
							<tr>
								<td style="text-align: left;"></td>
							</tr>
							<tr>
								<td>
									<h6 style="text-align: left;"><b>CONTACT NUMBERS</b></h6>
									<p style="font-weight: bold; text-decoration: underline; text-align: left;">Telephone Nos. :</p>
									<p style="font-weight: bold; text-align: left;">- 26265956 - 57<br>
									- 26257551 – 52</p>
									<p style="text-align: left;">Fax : 26253185</p>
									<p style="text-align: left;">E mail : contactus@thefoundationschool.edu.in or  thefoundationschool.tfs@gmail.com</p>
								<p> </p></td>
								</tr>
								<tr>
									<td></td>
								</tr>
								<tr>
									<td>
										<h6 style="text-align: left;"><b>VISITING HOURS TO MEET THE HEAD TEACHER</b></h6>
										<p> </p>
										<p style="text-align: left;"><span style="color: #fff;">On prior written appointment through the child’s almanac or by email.</span></p>
										<p> </p>
										<h5 style="text-align: left;">NOTE</h5>
										<p> </p>
										<p style="text-align: left;">- The school counselors are available for consultation by prior appointment through the Class Teacher/Head Teacher.</p>
										<p style="text-align: left;">- Our Unilrn Service gives daily update of School news and also photo albums of events.</p>
									</td>
								</tr> 
								</tbody>
							</table>
						</div>
						
						<div class="col-md-6 p-3">
							<form action="source/contact_form.php" method="post">
									<label><b>Name</b></label>
											<td><input type="text" name="username" class="form-control" id="name" placeholder="Your Name"/>
										<label><b>Email</b></label>
											<input type="email" class="form-control" name="email" id="email" placeholder="Your Email"/>
										<label><b>Mobile</b></label>
											<td><input type="number" class="form-control" name="mobile" id="mobile" placeholder="Your mobile no"/>
										<label><b>Subject</b></label>
											<input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" />
										<label><b>Message</b></label>
											<textarea class="form-control" name="message" rows="5"   id="msgArea" placeholder="Message"></textarea></br>
										<center><button class="btn btn-warning btn-sm" name="contact" type="submit" title="Send Message">Send Message</button></center>
							</form> 
							
						</div> 
					</div> 
				</div>
			</body>
		</html>