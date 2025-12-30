<?php
include "../include/common.php";
include "include/check_session_dashboard.php";
$title = "Config Page";
$keywords = "";
$description = "";
$pageImage = "";
?>
<!DOCTYPE html>
<html lang="en">
<title><?php echo $title; ?></title>
<head>
	<?php include "include/common_meta.php";?>

	<!-- Custom styles for this template-->
	<?php include "include/common_css.php";?>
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

	<?php include "include/nav_bar.php";?>

	<div id="wrapper">

		<?php include "include/side_bar.php";?>

		<div id="content-wrapper">

			<div class="container">

				<div class="row">
					<div class="col-md-2">

					</div>
					<div class="col-md-8">
						<form action="source/template_data.php" method="post" enctype="multipart/form-data">
							<?php

if (isset($_GET["status"])) {
    $status = $_GET["status"];
    if ($status == 1) {?>
									<div class="alert alert-info alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										Inserted Successfully.
									</div>
									<?php
} elseif ($status == 2) {?>
									<div class="alert alert-warning alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										Sorry, only JPG, JPEG, PNG & GIF files are allowed.
									</div>
								<?php	} elseif ($status == 4) {?>
									<div class="alert alert-warning alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										Sorry, there was an error uploading your file.
									</div>
								<?php	}
}
?>
							<div class="spacer20"></div>
							<div class="bg-white p-5">
								<center><h1>Manage Page Content</h1></center>
								<hr>
								<div class="row">
									<?php $sql = "SELECT * FROM `cms_options`";
$result = mysqli_query($conn, $sql);
$formValue = array();
while ($data = $result->fetch_assoc()) {
    array_push($formValue, $data['term_value']);
}
//echo "<pre>";
//var_dump($formValue);
//echo "</pre>";
?>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label>Address</label>
												<textarea name="address"  class="form-control ckeditor"><?php echo $formValue[0]; ?></textarea>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label>Website Description </label>
												<textarea name="description" class="form-control ckeditor"><?php echo $formValue[1]; ?></textarea>
											</div>
										</div>
									</div>

									<div class="col-md-6">
										<div class="form-group">
											<label>Phone No (Seprated by Comma [,] ) </label>
											<input type="text" placeholder="For Ex: Mob1, Mob2" name="phone[]" class="form-control" value="<?php echo $formValue[2]; ?>">
										</div>
									</div>

									<div class="col-md-6">
										<div class="form-group">
											<label>Email (Seprated by Comma [,] )</label>
											<input type="text" placeholder="For Ex: email1, email2"  name="email[]" value="<?php echo $formValue[3]; ?>"  class="form-control"  />
										</div>
									</div>


									<div class="col-md-6">
										<div class="form-group">
											<label>Twitter </label>
											<input type="url" name="twitter" value="<?php echo $formValue[4]; ?>" class="form-control" />
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Facebook </label>
											<input type="url" name="facebook" value="<?php echo $formValue[5]; ?>" class="form-control" />
										</div>
									</div>


									<div class="col-md-6">
										<div class="form-group">
											<label>Linkedin </label>
											<input type="url" name="linkedin" value="<?php echo $formValue[6]; ?>" class="form-control"  />
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Instagram </label>
											<input type="url" name="instagram" value="<?php echo $formValue[7]; ?>" class="form-control"  />
										</div>
									</div>
                                   <div class="col-md-12">
										<div class="form-group">
											<label>Google </label>
											<input type="url" name="google" value="<?php echo $formValue[8]; ?>" class="form-control"  />
										</div>
									</div>

									<div class="col-md-6">
										<div class="form-group">
											<label>Website Title </label>
											<input type="text" name="page_title" value="<?php echo $formValue[9]; ?>" class="form-control"  />
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Website Keyword </label>
											<input type="text" name="keyword" value="<?php echo $formValue[10]; ?>" class="form-control"  />
										</div>
									</div>


									<div class="col-md-6">
										<div class="form-group">
											<label>Upload Logo</label>
											<input type="file" name="logo" value="<?php echo $formValue[15]; ?>" class="form-control">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Previous Logo</label><br>
											<?php if ($formValue[15] == "") {
    echo "<center><b>No-Logo</b></center>";
} else {
    echo "<img style='height:80px;width:250px' src='" . $url . "assets/img/" . $formValue[15] . "' >";
}?>
										</label>
									</div>
								</div>


								<div class="col-md-12">
									<div class="form-group">
										<label>Marquee heading</label><br>
										<textarea class="form-control ckeditor" name="marquee"><?php echo $formValue[11]; ?></textarea>
									</div>
								</div>


								<div class="col-md-12">
									<div class="form-group">
										<label>Embed Map</label>
										<textarea class="form-control" name="map"><?php echo $formValue[12]; ?></textarea>
									</div>
								</div>
                                <div class="12">
								<div class="form-group">
									<input type="submit" name="submit" class="form-control btn btn-primary" value="Update">
								</div>
							</div>
							</div>
						</form>
					</div>
					<div class="col-md-2"></div>
				</div>

				<div class="spacer100"></div>
				<div class="clearfix"></div>

			</div>
			<div class="clearfix"></div>
			<?php include "include/footer.php";?>
		</div>
		<!-- /.container-fluid -->

	</div>
	<!-- /.content-wrapper -->

</div>
<!-- /#wrapper -->

<!-- Custom scripts for all pages-->

<?php include "include/common_js.php";?>
<script src="//cdnjs.cloudflare.com/ajax/libs/parsley.js/2.9.0/parsley.min.js"></script>
<script type="text/javascript">
	$('#regform').parsley();

</script>

</body>
</html>