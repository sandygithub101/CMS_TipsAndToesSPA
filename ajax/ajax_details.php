<?php
	require_once("../include/common.php"); 
	if(isset($_POST['post_id'])){
		$post_id=$_POST['post_id']; 
		//var_dump($_POST['post_id']);exit;
		$sql="SELECT `post_title`, `post_content`, `post_type`, `post_image`, `content_type`, `short_discription` FROM `manage_post` WHERE `post_id`='".$post_id."'"; 
		//echo $sql;
		$result = $conn->query($sql);
		if ($result->num_rows > 0){ 
			$row = $result->fetch_assoc();
			$tempUrl = $url."uploads/".$row['post_type']."/".$row['content_type']."/".$row['post_image'];
		?>
		<div class="row">
			<div class="col-md-12">
					<center>
					<?php
					if(empty($_POST['cat_slug'])){
					?>
						<img class="img-fluid card-border shadow" style="min-height:250px;max-height:400px;" src="<?php echo $tempUrl;?>" alt="<?php echo $row['post_title'];?>"> 
						<?php
					}
					else{
					?>
					<img class="img-fluid card-border" style="min-height:250px;max-height:400px;" src="<?php echo $tempUrl;?>" alt="<?php echo $row['post_title'];?>"> 
					<?php 
					}
					?>
					</center>
				</div> 
			
			</div>
			<div class="row my-2">
				<div class="col-md-12">
				<div class="px-3 mb-2">
					<h2 class="text-center"><b><?php echo $row['post_title'];?></b></h2>
					<center><span style="font-size:13px;"><b>(<?php echo $row['short_discription'];?>)</b></span></center>
						<div id="postDescriptionAjax" style="font-weight: normal!important;">
							<?php echo $row['post_content'];?> 
						</div>
					</div>
				</div>
			</div>
			<?php
			}
		}
	?>