<?php 
	
	
?>
<div class="px-3 mt-2 sidebar-item" >
	<div class="make-me-sticky" >
		<?php
			$sidebarSlug = "sidebar-right";
			$category_info = $managePost->getOptionsByCategory($sidebarSlug);
			if($category_info)
			{
				for($i=0; $i<=sizeof($category_info); $i++)
				{
					echo htmlspecialchars_decode($category_info[$i]['term_value']); 
				} 
			}
		?>
		<!--<div class="row mb-4  d-none d-md-block d-lg-block ">
			<div class="col-md-12">
			<div class="card shadow-sm bg-white">
			<div class="card-header subHeading text-center">
			<b>Scan QR code for access website on phone</b>
			</div>
			<div class="card-body">
			<center> 
			<img src="https://www.qrcode-monkey.com/img/default-preview-qr.svg" class="img-fluid" style="height:200px;">
			</center>
			</div>
			</div>
			</div>
			</div>
			
			<div class="row mb-4 d-none d-md-block d-lg-block">
			<div class="col-md-12">
			<div class="card shadow-sm bg-white">
			<div class="card-header subHeading text-center">
			<b>Search for website</b>
			</div>
			<div class="card-body">
			<center> 
			<form>
			<div class="input-group mb-3">
			<input type="text" class="form-control" name="name" placeholder="search" aria-label="Recipients username" aria-describedby="basic-addon2"/>
			<div class="input-group-append">
			<span class="input-group-text"><i class="fa fa-search" aria-hidden="true"></i></span>
			</div>
			</div>
			</form>
			</center>
			</div>
			</div>
			</div>
		</div>-->
		
		<div class="row mb-4  d-none   ">
			<div class="col-md-12">
				<div class="card shadow-sm bg-white">
					<div class="card-header subHeading text-center">
						<b>Scan QR code to access website on mobile</b>
					</div>
					<div class="card-body">
						<center><img class="img-fluid" style="height:75px;" src="http://api.qrserver.com/v1/create-qr-code/?data=<?php echo $pageqrCodeUrl;?>"></center>						
					</div>
				</div>
			</div>
		</div>
		<?php  
			$sideBarLimit = '3';
			$newsAndEventsSlug = 'innovations';
			$category_id = $managePost->getCategoryId($newsAndEventsSlug);
			if($category_id){
				$displayContent = $managePost->getAllPostByCategoryId($category_id, $sideBarLimit);
				if($displayContent){
				?>
				<div class="row mb-4">
					<div class="col-md-12">
						<div class="card p-0 shadow-sm bg-white">
							<div class="card-header subHeading text-center">
								<b>Latest Innovations</b>
							</div>
							<div class="card-body border-purple-bottom">
								<?php 
									foreach($displayContent as $key => $displayInfo ){
										$postImageUrl = $uploadsImageUrl.$displayInfo['post_type']."/".$displayInfo['content_type']."/".$displayInfo['post_image'];
									?>
									<div class="row">
										<div class="col-md-5 p-md-0  pl-md-2 ">
											<?php
												if(!empty($displayInfo['post_image']))
												{
												?>
												<div class="d-flex align-items-center h-100">
													<img src="<?php echo $postImageUrl;?>" style="width:100%;min-height: 100px;">
												</div>
												<?php
												}
											?>
										</div>
										<div class="col-md-7">
											<?php 
												if(!empty($displayInfo['post_content'])){
													#echo $helperClass->trunc(strip_tags($helperClass->displayContent(($displayInfo['post_content']))),6);
												} 
												$displayUrl = URL.$newsAndEventsSlug."/".$displayInfo['slug'];
											?>
											<div class="d-flex align-items-center h-100">
												<div class="w-100">
												<a href="<?php echo $displayUrl;?>" style="color:#32325C;" class="text-left"><?php echo $displayInfo['post_name'];?> &nbsp;<i class="fas fa-angle-double-right"></i></a></b>
											</div>
										</div>
										<!--<button categorySlug="<?php #echo $displayInfo['post_id'];?>" postId="<?php #echo $displayInfo['post_id'];?>" class="btn btn-sm btn-info relatedResponse">Read More <i class="fa fa-angle-right"></i></button>--> 
									</div>
								</div> <hr> 
								<?php 
								}
							?> 
						</div>
					</div>
				</div>
			</div>
			
			<?php
			}
		}
	?>   
	
	<!------------------------latest 3 related post------------------------------------------->
	<!------------------------------------------------------------------->
	<div class="row mb-4 d-none">
		<div class="col-md-12">
			<div class="card shadow-sm bg-white">
				<div class="card-header subHeading text-center">
					<b>Related Post</b>
				</div>
				<div class="card-body">
					<?php  
						/*$sideBarLimit = '3';
							$category_id = $managePost->getCategoryId($slug);
							if($category_id){
							$displayContent = $managePost->getAllPostByCategoryId($category_id, $sideBarLimit);
							if($displayContent){ 
							foreach($displayContent as $key => $displayInfo ){
							$postImageUrl = $uploadsImageUrl.$displayInfo['post_type']."/".$displayInfo['content_type']."/".$displayInfo['post_image'];
							?>
							<div class="row">
							<div class="col-md-4 ">
							<?php
							if(!empty($displayInfo['post_image']))
							{
							?>
							<div class="d-flex align-items-center h-100">
							<img src="<?php echo $postImageUrl;?>" style="width:100%;">
							</div>
							<?php
							}
							?>
							</div>
							<div class="col-md-8">
							<p><b><!--<a href="#"></a>--><?php echo $displayInfo['post_name'];?></b><br>
							<?php 
							if(!empty($displayInfo['post_content'])){
							echo $helperClass->trunc(strip_tags($helperClass->displayContent(($displayInfo['post_content']))),10);
							} 
							$displayUrl = URL.$slug;
							?>
							<small><b> 
							<a href="<?php echo $displayUrl;?>" class="btn btn-sm btn-info">Read More <i class="fa fa-angle-right"></i></a>
							<!--<button categorySlug="<?php #echo $displayInfo['post_id'];?>" postId="<?php #echo $displayInfo['post_id'];?>" class="btn btn-sm btn-info relatedResponse">Read More <i class="fa fa-angle-right"></i></button>-->
							</b></small></p>
							</div>
							</div> 
							<?php 
							} 
							}
							else
							{ ?>
							<div class="alert alert-warning">
							<center> <strong>Sorry </strong> No related post found. Please refine your search . </center>
							</div>
							
							<?php
							} ?> 
							<?php
							}
							else
							{ ?>
							<div class="alert alert-warning">
							<center><strong>Sorry </strong> No Such Category Found. Please refine your search .</center>
							</div>
							<?php 	
						}*/
					?>   
				</div>
			</div>
		</div>
	</div>
	<!------------------------latest 3 related post end------------------------------------------->
	
	<!--<div class="row mb-4">
		<div class="col-md-12">
		<div class="card shadow-sm bg-white">
		<div class="card-header subHeading text-center">
		<b>Subscribe Our Newsletter</b>
		</div>
		<div class="card-body">
		<form>
		<div class="form-group">
		<label>Enter Your email id here</label>
		<input type="email" name="email" class="form-control"><br>
		<center><input type="submit" name="submit" class="btn btn-sm btn-info" value="Submit"></center>
		</div>
		</form>
		</div>
		</div>
		</div>
	</div>-->
</div>																		
</div>			
<div class="modal fade" id="relatedPostDetails">
	<div class="modal-dialog">
		<div class="modal-content">
			
			<!-- Modal Header -->
			<div class="modal-header">
				<h4 class="modal-title">Related Post Details</h4>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>
			
			<!-- Modal body -->
			<div class="modal-body">
				<div id="relatedPostResponse"></div>
			</div>
			
			<!-- Modal footer -->
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
			</div>
			
		</div>
	</div>
</div>

<script>
	$( document ).ready(function(){
		$(".relatedResponse").on( 'click', function(){ 
			alert('related');
			var post_id = $(this).attr('postId');
			$.ajax({
				type: "POST",
				url: "ajax/ajax_details.php",
				data: { 
					post_id: post_id, 
				},
				success: function(result) {
					$("#relatedPostResponse").html(result);
					$("#relatedPostDetails").modal('show');
				}, 
			});
		});
	}); 
	</script>																					