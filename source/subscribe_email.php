<?php

require_once "../include/common.php";
require_once "../libs/helperClass.php";
$helperClass = new HelperClass();

// $adminEmail = "pandeykuldeep.59@gmail.com"; //;"contact@thefoundationschool.edu.in"; //
if (isset($_POST['email'])) {

	$email = $_POST['email'];			

	$sql = "INSERT INTO subscribe (`email`) VALUES ('$email')";
		$result = mysqli_query($conn, $sql);

		if ($result == true) {
			$to = $email;
			$subjectLine = "Thank You for contacting us |Cosmic Beauty";
			$message = "
			<html>
			<head>
			<title>Thank You for contacting us</title>
			</head>
			<body>
			<p>Thank you for contacting us. One of our representatives will be in contact with you shortly regarding your inquiry.</p>
			<p>Following Information is saved with us.</p>
			<table border=0>

			<tr><td><b>email</b></td><td>" . $email . "</td></tr>
			<tr><td><b>Contact Date and Time</b></td><td>" . date('l jS \of F Y h:i:s A') . "</td></tr>

			</table>
			<br>
			<br>
			<p> Looking forward to serve you. </p>
			<p> Thank you and best regard. </p>
			<p>
			Team  || Cosmic Beauty<br>
			Office Number 500 Notre Dame Dr #416, Kamloops, BC V2C 6T6, Canada<br>
			Telephone:+1 236-425-3100 | Email: bookatcosmicbeauty@gmail.com<br>
			</p>
			</body>
			</html>
			";

			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

			$headers .= 'From: <no-reply@bookatcosmicbeauty>' . "\r\n";

			$mail = mail($to, $subject, $message, $headers);

			echo 200; // "Thank You for contacting us";
		} else {
			echo 300; // "something went wrong";
		}

	}else{
		echo 400; // "Email is Empty";
	}
?>