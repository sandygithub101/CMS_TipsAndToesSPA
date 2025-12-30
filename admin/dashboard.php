<?php
	require_once("../include/common.php");
	//$inputEmail=$_SESSION["inputEmail"];
	
	include("include/check_session_dashboard.php");
	//var_dump($_SESSION); exit;
	$admin_id=$_SESSION['admin_id'];
	$colors = array("warning","primary","secondary","info","danger","success","dark");
	$i=0;
	$title=$adminTitle;
	$keywords= "" ;
	$description= "" ;
	$pageImage= "" ;
?>
<!DOCTYPE html>
<html lang="en">
	<title><?php echo $title; ?></title>
	<script src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
	<head>
		
		<?php include("include/common_meta.php"); ?>
		
		<!-- Custom styles for this template-->
		<?php include("include/common_css.php"); ?>
	</head>
	
	<body id="page-top">
			
		
		<?php include("include/nav_bar.php"); ?>
		
		<div id="wrapper">
			
			<?php include("include/side_bar.php"); ?>
			
			<div id="content-wrapper">
				
				<?php if(isset($_GET["status"])){
					$status=$_GET["status"];
					if($status ==1){
					?>
					<div class="alert alert-success alert-dismissible">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						<strong>Login successful.</strong> 
					</div> 
					<?php
					}
				} ?>
				
				&nbsp <p class="text-center page-header bg-white well"><?php echo $adminTitle;?> || <i></i>Admin Panel
			 </p>

				
				<!-- /.container-fluid -->
				<!----Body_card start-------->
				<div class="container">
					<div class="row no-gutters">
						<!----card-->
						<!-- <div class="col-md-12">
							<div class=" card ">
								<div class="card-header">
									<h5 class="text-primary 
									text-center font-weight-bold">Summerize</h5>
								</div>
								<div class="card-body "> 	 
									 <div id="piechart"></div>
								</div>
							</div>	
						</div>

						<div class="spacer50"></div> -->
						
						<div class="col-md-4 pr-3"> 
							<div class=" card bg-white"> 
								<div class="card-header">
									<h5 class="text-<?php echo $colors[($i%7)];?> text-center">Total Contacts </h5>
								</div>
								<div class="card-body"> 
									<?php
$sql=" SELECT count( contact_id ) AS 'count' FROM contact  ";
										$result=mysqli_query($conn,$sql);
										$data=mysqli_fetch_assoc($result);
									?>
									<div id="contactdiv" class="text-center display-4 font-weight-bold text-<?php echo $colors[($i%7)]; ?>"> <?php echo  $data['count']; ?></div>
									
								</div>
								<div class="card-footer">
									<a href="<?php echo $adminUrl;?>view_contact.php" class="card-link btn btn-<?php echo $colors[($i%7)]; ?> btn-block">Manage Contacts</a>
								</div>
							</div>
						</div>
						
						<div class="col-md-4 <?php $i++; ?>pr-3"> 
							<div class=" card bg-white"> 
								<div class="card-header">
									<h5 class="text-<?php echo $colors[($i%7)];?> text-center">Total Posts </h5>
								</div>
								<div class="card-body"> 
									<?php
										$sql=" SELECT count(post_id) AS 'count' FROM manage_post WHERE parent_post='0' ";
										$result=mysqli_query($conn,$sql);
										$data=mysqli_fetch_assoc($result);
									?>
									<div id = "postdiv" class="text-center display-4 font-weight-bold text-<?php echo $colors[($i%7)]; ?>"> <?php echo  $data['count']; ?></div>
									
								</div>
								<div class="card-footer">
									<a href="<?php echo $adminUrl;?>manage_post.php" class="card-link btn btn-<?php echo $colors[($i%7)]; ?> btn-block">Manage Posts</a>
								</div>
							</div>
						</div>
						
						<div class="col-md-4 <?php $i++; ?>pr-3"> 
							<div class=" card bg-white"> 
								<div class="card-header">
									<h5 class="text-<?php echo $colors[($i%7)];?> text-center">Total Pages </h5>
								</div>
								<div class="card-body"> 
									<?php
										$sql=" SELECT count(post_id) AS 'count' FROM manage_post WHERE post_type='page'";
										$result=mysqli_query($conn,$sql);
										$data=mysqli_fetch_assoc($result);
									?>
									<div id ="pagediv" class="text-center display-4 font-weight-bold text-<?php echo $colors[($i%7)]; ?>"> <?php echo  $data['count']; ?></div>

											

								</div>

								<div class="card-footer">
									<a href="<?php echo $adminUrl;?>manage_page.php" class="card-link btn btn-<?php echo $colors[($i%7)]; ?> btn-block">Manage Pages</a>
								</div>
							</div>
						</div>
						<div class="spacer50"></div>
						<div class="col-md-4 <?php $i++; ?>pr-3"> 
							<div class=" card bg-white"> 
								<div class="card-header">
									<h5 class="text-<?php echo $colors[($i%7)];?> text-center">Last Login </h5>
								</div>
								<div class="card-body"> 
									<table  id="search_table" class="table  table-responsive" >
										<tbody>
											<?php
												$sql="SELECT * FROM login_history WHERE `admin_id`='$admin_id' ORDER BY id DESC LIMIT 0,1";
												$res = mysqli_query($conn,$sql);
												if(mysqli_num_rows($res) > 0){
												while($data = mysqli_fetch_assoc($res))
												{ 
												?>
												<thead>
												<tr>
														<td><th>Admin-Id</th></td><td><?php echo $data['admin_id']; ?></td>
													</tr>
													<tr>
														<td><th>Date</th></td><td><?php echo $data['date']; ?></td>
													</tr>
													<tr>
														<td><th>Time</th></td><td><?php echo $data['time']; ?></td>
													</tr>
													<tr>
														<td><th>Ip</th></td><td><?php echo $data['ip']; ?></td>
													</tr>
													<tr>
														<td><th>Device</th></td><td><?php echo $data['device']; ?></td>
													</tr>
													<tr>
														<td><th>Os</th></td><td><?php echo $data['os']; ?></td>
													</tr>
													<tr>
														<td><th>Browser</th></td><td><?php echo $data['browser']; ?></td>
													</tr>
													<tr>
														<td><th>Useragent</th></td><td><?php echo $data['useragent'];?></td>
													</tr>
												</thead>
											<?php } }
											?>
										</tbody>
									</table>
									<div class="text-center display-4 font-weight-bold text-<?php echo $colors[($i%7)]; ?>"> <?php echo  $data['count']; ?></div>
									
								</div>
								<div class="card-footer"><center>
								<a href="<?php echo $adminUrl;?>login_history.php" class="card-link btn btn-<?php echo $colors[($i%7)]; ?> btn-block" > View History Details</a></center>
								</div>
							</div>
						</div>
						<div class="col-md-4 <?php $i++; ?>pr-3"> 
							<div class=" card bg-white"> 
								<div class="card-header">
									<h5 class="text-<?php echo $colors[($i%7)];?> text-center">Total Category </h5>
								</div>
								<div class="card-body"> 
									<?php
										$sql=" SELECT count(category_id) AS 'count' FROM `page_category` ";
										$result=mysqli_query($conn,$sql);
										$data=mysqli_fetch_assoc($result);
									?>
									<div id = "Categorydiv" class="text-center display-4 font-weight-bold text-<?php echo $colors[($i%7)]; ?>"> <?php echo  $data['count']; ?></div>
								</div>
								<div class="card-footer">
									<a href="<?php echo $adminUrl;?>page_category.php" class="card-link btn btn-<?php echo $colors[($i%7)]; ?> btn-block">Manage Category</a>
								</div>
							</div>
						</div>
						<div class="col-md-4 <?php $i++; ?>pr-3"> 
							<div class=" card bg-white"> 
								<div class="card-header">
									<h5 class="text-<?php echo $colors[($i%7)];?> 
									text-center"> Total Media </h5>

								</div>
								<div class="card-body"> 
									<?php
										$sql=" SELECT count(post_id) AS 'count' FROM `manage_post` WHERE post_type='post' && category_id='11'";
										$result=mysqli_query($conn,$sql);
										$data=mysqli_fetch_assoc($result);
									?>
									<div id="mediadiv" class="text-center display-4 font-weight-bold text-<?php echo $colors[($i%7)]; ?>"> <?php echo  $data['count']; ?></div>
									
								</div>
								<div class="card-footer">
									<a href="<?php echo $adminUrl;?>manage_media_gallery.php" class="card-link btn btn-<?php echo $colors[($i%7)]; ?> btn-block">Media gallery</a>
								</div>
							</div>
						</div>

						 
						
						 
						

					</div>
				</div>

	
			</div>
		</div>
		<!-- Custom scripts for all pages-->
		<?php include("include/common_js.php"); ?>
		<?php include("include/footer.php"); ?>
		
		<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
		<script type="text/javascript">
			// Load google charts
			google.charts.load('current', {'packages':['corechart']});
			google.charts.setOnLoadCallback(drawChart);
				// var mb = $('#contactdiv').html();
				 //var ex= parseInt(mb);
				 	var contact = $('#contactdiv').html();
				 	var contactdiv= parseInt(contact);
				 	var posts = $('#postdiv').html();
				 	var postsdiv= parseInt(posts);
				 	var pages = $('#pagediv').html();
				 	var pagesdiv = parseInt(pages);
				 	var category  = $('#Categorydiv').html();
				 		var categorydiv = parseInt(category);
				 	var media  = $('#mediadiv').html();
				 	var mediadiv = parseInt(media);

				 	 
 
			function drawChart(){
  				var data = google.visualization.arrayToDataTable([
  				  ['Task', 'Hours per Day'],
				  ['Contact',contactdiv],
				  ['Posts',postsdiv],
  				  ['Pages',pagesdiv],
  				  ['Category', categorydiv],
  				  ['Media',mediadiv]
				]);

  				// Optional; add a title and set the width and height of the chart
  				var options = {'title':'Average Report',is3D:true, 'width':1050, 'height':300};
 
  				var chart = new google.visualization.PieChart(document.getElementById('piechart'));
  					chart.draw(data, options);
			}
		</script>


	</body>
</html>
