<?php
require_once "../include/common.php";
require_once "../libs/helperClass.php";
$helperClass = new HelperClass();
//var_dump($_POST); exit;
$adminEmail = "pandeykuldeep.59@gmail.com"; //;"contact@thefoundationschool.edu.in"; //
if (isset($_POST['submit'])) {

	if (isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])) {

		$secret = '6LcexVMlAAAAAIZdTdmpVzU5hRw6i6IPgs2aDc3Z';
		$lines = file("https://www.google.com/recaptcha/api/siteverify?secret=".$secret."&response=".$_POST['g-recaptcha-response']."");
		$result = explode(':', $lines[1]);
		$result2 = explode(',', $result[1]);
        // $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify?secret=' . $secret . '&response=' . $_POST['g-recaptcha-response'];
        // $verify = $helperClass->curl_get_contents($verifyUrl);
        // $response = json_decode($verify);

		if ($result2[0] == ' true') {
// var_dump($_POST);
// exit;
			$first_name = $clean->sanitize($_POST['first_name']);
			$last_name = $clean->sanitize($_POST['last_name']);
			$email = $clean->sanitize($_POST['email']);
			$mobile = $clean->sanitize($_POST['mobile']);
			$messageForm = $clean->sanitize($_POST['message']);
			$type = $clean->sanitize($_POST['type']);
			if ($type == 1) {
				$form_slug = "contact-us";
			} else if ($type == 2) {
				$form_slug = "career";
			} else if ($type == 3) {
				$form_slug = "feedback";
			}
			$sql = "INSERT INTO contact (`first_name`,`last_name`,`email`,`mobile`,`message`,`date`,`time`,`type`) VALUES ('" . $first_name . "','" . $last_name . "','" . $email . "','" . $mobile . "','" . $messageForm . "','" . $date . "','" . $time . "','" . $type . "')";
            // echo $sql; 
            // exit;
				$result = mysqli_query($conn, $sql);
				if ($result == true) {
					$to = $email;
					$subjectLine = "Thank You for contacting us |Changpa Travels";
					$message = "
					<html>
					<head>
					<title>Thank You for contacting us</title>
					</head>
					<body>
					<p>Hello <b>" . $first_name . "</b>,</p>
					<p>Thank you for contacting us. One of our representatives will be in contact with you shortly regarding your inquiry.</p>
					<p>Following Information is saved with us.</p>
					<table border=0>
					<tr>
					<td><b>Name</b></td>
					<td>" . $first_name . "</td>
					</tr>
					<tr>
					<td><b>Email</b></td>
					<td>" . $email . "</td>
					</tr>
					<tr>
					<td><b>Contact number</b></td>
					<td>" . $mobile . "</td>
					</tr>
					<tr>
					<td><b>Your Message/Feedback</b></td>
					<td>" . str_replace("\\r\\n", " ", $messageForm) . "</td>
					</tr>
					<tr>
					<td><b>Contact Date and Time</b></td>
					<td>" . date('l jS \of F Y h:i:s A') . "</td>
					</tr>
					</table>
					<br>
					<br>
					<p> Looking forward to serve you. </p>
					<p> Thank you and best regard. </p>
					<p>
					Team  || Changpa Travels<br>
					Office Number F-17, D-242, D Block, Sector 63, Noida,Uttar Pradesh 201307<br>
					Telephone:+91 9876543210 | Email: support@gmail.com<br>
					</p>
					</body>
					</html>
					";
                //echo $message;exit;
                // Always set content-type when sending HTML email
					$headers = "MIME-Version: 1.0" . "\r\n";
					$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

                // More headers
					$headers .= 'From: <no-reply@info@plustech.co.in>' . "\r\n";
                //$headers .= 'Reply-To: <'.$adminEmail.'>' . "\r\n";
                //$headers .= 'Bcc: <'.$adminEmail.'>' . "\r\n";
                //var_dump(mail($to,$subject,$message,$headers));exit;
					$mail = mail($to, $subject, $message, $headers);
                //    mail($adminEmail,$subjectLine,$message,$headers);

					$contact = 1;
				} else {
					$contact = 2;
				}
			} else {
				$contact = 3;
			}
		} else {
			$contact = 4;
		}
    //echo $contact;
		header("location:" . $url . $form_slug . "?status=" . $contact);
		exit;
	}
