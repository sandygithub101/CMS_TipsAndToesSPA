<?php	
include("../include/common.php");
include("include/check_session_dashboard.php");
$title=$adminTitle;
$keywords= "" ;
$description= "" ;
$pageImage= "" ;
if(!isset($_POST['event_id'])){
	header("location:manage_events.php");
}else{
	$_SESSION['temp_post_id'] = $_POST['event_id'];
}
$event_id=$_POST['event_id'];
$sql="SELECT * FROM `manage_event` WHERE id='$event_id'";
$result=mysqli_query($conn,$sql);
$data=mysqli_fetch_array($result);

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
							<strong></strong>Events succesfully Updated.
						</div>
						<?php
					}
					if($status==2){
						?>
						<div class="alert alert-danger
						alert-dismissible">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Events succesfully Deleted...
					</div>
					<?php
				}
				else{ ?>
					<div class="alert alert-danger
					alert-dismissible">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					something went wrong...
				</div>
			<?php }
		} ?>
		<div class="row">
			<div class="col-md-3"></div>
			<div class="col-md-6">
				<form id="regform" action="source/events_update.php" method="post" enctype="multipart/form-data"> 
					<div class="spacer20"></div>
					<div class="well bg-white">
						<div class="page-header">Update Events</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label><b>Event Name</b></label>
									<input type="text" name="event_name" value="<?php echo $data['event_name'];?>" class="form-control"  required>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label><b>Event Title</b></label>
									<input type="text" name="event_title" value="<?php echo $data['event_title'];?>" class="form-control"  required>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label><b>Event Description</b></label>
									<textarea name="event_description" class="form-control ckeditor"><?php echo htmlspecialchars_decode($data['event_description']);?></textarea>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label><b>Event Image</b></label>
									<input type="file" name="img" class="form-control">
									<?php
									if(!empty($data['img'])){
										?>
										<img src="<?php echo $uploadsImageUrl."event/".$data['img'];?>" style="height: 50px;width: 50%;">
										<?php
									}else{
										echo "No previous image uploaded";
									}
									?>
									
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label><b>Event date</b></label>
									<input type="date" name="event_date" value="<?php echo $data['event_date'];?>" class="form-control">
								</div>
							</div>
						</div>
						<div class="form-group">
							<input type="hidden" name="event_id" value="<?php echo $event_id;?>">
							<input type="hidden" name="priv_image" value="<?php echo $data['img'];?>">
							<center><button type="submit" value="Submit" name="submit" class="btn btn-md btn-primary"><i class='fas fa-sign-in-alt'></i>&nbsp;&nbsp;Submit</button></center>
						</div>
					</div>	
				</form>
			</div>

			<div class="col-md-3">

			</div>
		</div>
	</div>
	<div class="clearfix"></div>
</div>
<!-- /.container-fluid -->	
</div>
<?php include("include/common_js.php"); ?>
<?php include("include/footer.php"); ?>
<script type="text/javascript">
	$(document).ready(function(){
		$('input[type="checkbox"]').click(function(){
			if($('input.check').filter(':checked').length == 1)
				$('input.check:not(:checked)').attr('disabled', 'disabled');
			else
				$('input.check').removeAttr('disabled');
			var inputValue = $(this).attr("value");
			$("." + inputValue).toggle();
		});

	});
</script>
<script type="text/javascript">
	$('#regform').parsley();
</script>
</body>
</html>																											