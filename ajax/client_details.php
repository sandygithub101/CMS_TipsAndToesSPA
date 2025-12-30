<?php
	require_once("../include/common.php"); 
	if(isset($_POST['client_id'])){
		$client_id=$_POST['client_id']; 
		$sql="SELECT `post_content`, `post_image` FROM `manage_post` WHERE `post_id`='".$client_id."'"; 
		$result = $conn->query($sql);
		if ($result->num_rows > 0){ 
			$row = $result->fetch_assoc();
			$tempUrl = $url."uploads/".$subMenuDisplay['post_type']."/image/".$subMenuDisplay['post_image'];
		?>
		<div class="row">
			<div class="col-md-4">
				<div class="d-flex align-items-center h-100">
					<img class="card-img-top shadow-sm" style="height:150px;" src="<?php echo $tempUrl;?>" alt="Card image">
				</div>
			</div>
			<div class="col-md-8">
				<p><b><a href="#">Client Description</a></b><br>
				<?php echo $subMenuDisplay['post_content'];?>
				</p>
			</div>
		</div>
		<?php
		}
	}
?>