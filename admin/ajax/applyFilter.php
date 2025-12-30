<?php
	include("../../include/common.php");
?>

<!-- Nav tabs -->
<ul class="nav nav-tabs">
	<li class="nav-item mr-1">
		<a class="nav-link active  btn-primary" data-toggle="tab" href="#media">Media Content</a>
	</li>
	<li class="nav-item  mr-1">
		<a class="nav-link  btn-primary" data-toggle="tab" href="#postMedia">Uploaded Media In Post</a>
	</li>
	<li class="nav-item  mr-1">
		<a class="nav-link  btn-primary" data-toggle="tab" href="#pageMedia">Uploaded Media In Page</a>
	</li>
	<li class="nav-item  mr-1">
		<a class="nav-link  btn-primary" data-toggle="tab" href="#attachMedia">Uploaded Media In Associated Post</a>
	</li>
</ul> 
<!-- Tab panes -->
<div class="tab-content">
	<div class="tab-pane container active" id="media">
		<div class="row my-2" >
			<?php 
				$sqlMedia = "SELECT * FROM `media_library` WHERE `media` !='' AND `is_archive`='0'"; 
				if(!empty($_POST['searchAll'])){
					$keyword = $_POST['searchAll']; 
					$sqlMedia .= " AND (  `media_type` LIKE '%".$keyword."%'  OR `category_id` LIKE '%".$keyword."%'  OR `media_title` LIKE '%".$keyword."%'  )  ";
				}
				
				if(!empty($_POST['mediaType'])){
					$keyword = $_POST['mediaType']; 
					$sqlMedia .= " AND `media_type` LIKE '%".$_POST['mediaType']."%' ";
				} 
				
				if(!empty($_POST['byDate'])){
					$keyword = $_POST['byDate']; 
					$input_date=$_POST['byDate'];
					$date=date("Y-m-d",strtotime($input_date));
					$sqlMedia .= " AND DATE(`creation_date`) = '".$date."' ";
					//echo $sql;
				}
				
				if(!empty($_POST['searchByCategory'])){
					$keyword = $_POST['searchByCategory']; 
					$sqlMedia .= " AND `category_id` = '".$_POST['searchByCategory']."' ";
				}
				if(empty($_POST['showAllMedia'])){
					$sqlMedia .= "ORDER BY `id` DESC LIMIT 0,20"; 
				}
				$mediaResult = $conn->query($sqlMedia); 
				
				if($mediaResult->num_rows > 0 ) {
				?>
				<?php 
					while($mediaData = $mediaResult->fetch_assoc()){
					?> 
					<div class="col-md-3  my-2"> 
						<div class="card">
							<div class="card-header" style="font-size:12px;"><?php echo $mediaData['media_title'];?></div>
							
							<?php
							//$mediaUrl = $url."uploads/".$mediaData['media_type']."/".$mediaData['media'];
							$mediaUrl = $url."uploads/other/".$mediaData['media'];
								if($mediaData['media_type'] == 'image'){?>
								<img style="height:100px;" class="card-img-top" src="<?php echo $mediaUrl;?>" >
								<?php } 
								else if($mediaData['media_type'] == 'documents'){ ?>
								<center><a href="<?php echo $mediaUrl;?>" style="color:#13818a;" target="_blank"><i class="fas fa-file-pdf fa-4x"></i></a></center>
								<?php }else if($mediaData['media_type'] == 'audio'){?>
								<center><a href="<?php echo $mediaUrl;?>" style="color:#13818a;" target="_blank"><i class="fas fa-file-audio fa-4x"></i></a></center>
								<?php
								}else if($mediaData['media_type'] == 'video'){?>
								<center><a href="<?php echo $mediaUrl;?>" style="color:#13818a;" target="_blank"><i class="fas fa-file-video fa-4x"></i></a></center>
								<?php
								}else if($mediaData['media_type'] == 'descriptive'){?>
								<?php
								}
							?>
							<?php
								if($mediaData['content_type'] != 'image'){
								echo "<center><b>";
								$fileName = explode('.',$mediaData['media']);
								$withoutExt = str_replace('-', ' ',$fileName[0]);
									
								echo $withoutExt."</b></center>";
								}
								?>
							<div class="card-footer ">
								<div class="row">
									<div class="col-md-12 wrap">
										<?php
											if($mediaData['media_type'] == 'image'){?>
											<button type="button" class="btn btn-sm  btn-warning btn-block  mediaLinkCopy" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">Copy Link</button>
											<button  type="button" class="btn btn-sm  btn-warning btn-block addToFeatured" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">+Featured Image</button>
											<button  type="button" class="btn btn-sm  btn-warning btn-block addToEditor" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">+Add To Editor</button>
											<?php } 
											else if($mediaData['media_type'] == 'documents'){ ?>
											<button type="button" class="btn btn-sm  btn-warning btn-block  mediaLinkCopy" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">Copy Link</button>
											<button  type="button" class="btn btn-sm  btn-warning btn-block addToEditor" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">+Add To Editor</button>
											<?php }else if($mediaData['media_type'] == 'audio'){?>
											<button type="button" class="btn btn-sm  btn-warning btn-block  mediaLinkCopy" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">Copy Link</button>
											<button  type="button" class="btn btn-sm  btn-warning btn-block addToEditor" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">+Add To Editor</button>
											<?php
											}else if($mediaData['media_type'] == 'video'){?>
											<button type="button" class="btn btn-sm  btn-warning btn-block  mediaLinkCopy" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">Copy Link</button>
											<button  type="button" class="btn btn-sm  btn-warning btn-block addToEditor" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">+Add To Editor</button>
											<?php
											}else if($mediaData['media_type'] == 'descriptive')
											{?>
											<button type="button" class="btn btn-sm  btn-warning btn-block  mediaLinkCopy" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">Copy Link</button>
											<button  type="button" class="btn btn-sm  btn-warning btn-block addToFeatured" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">+Featured Image</button>
											<button  type="button" class="btn btn-sm  btn-warning btn-block addToEditor" data-clipboard-text="<?php echo $mediaUrl;?>" data-clipboard-action="copy">+Add To Editor</button>
											<?php
											}
										?>
									</div>
								</div>
							</div>
						</div> 
					</div>
					<?php
					}
				}
				else{ ?>
				<div class="col-md-12 text-white my-3" > 
					<div class="alert alert-warning">
						<center> No Related Media Found.</center>
					</div>
				</div>
				<?php 
				}
			?> 
		</div>	
	</div>
	<?php 
		$tabsPane = array(
		"postMedia" => "post",
		"pageMedia" => "page",
		"attachMedia" => "attachment",
		);
		
		foreach($tabsPane as $key => $value){
		?>
		<div class="tab-pane container fade" id="<?php echo $key ?>">
			<div class="row my-2" >
				<?php 
					
					$attachMediasql = "SELECT * FROM `manage_post` WHERE `post_type` = '".$value."' AND ( content_link != '' OR post_image != '' )"; 
					
					if(!empty($_POST['searchAll'])){
						$keyword = $_POST['searchAll']; 
						$attachMediasql .= " AND ( `media_type` LIKE '%".$keyword."%'  OR `category_id` LIKE '%".$keyword."%'  OR `post_name` LIKE '%".$keyword."%'   OR `post_title` LIKE '%".$keyword."%'  )  ";
					}
					
					if(!empty($_POST['mediaType'])){
						$keyword = $_POST['mediaType']; 
						$attachMediasql .= " AND `content_type` LIKE '%".$_POST['mediaType']."%' ";
					} 
					
					if(!empty($_POST['byDate'])){
						$keyword = $_POST['byDate']; 
						$input_date=$_POST['byDate'];
						$date=date("Y-m-d",strtotime($input_date));
						$attachMediasql .= " AND DATE(`post_date`) = '".$date."' ";
						//echo $sql;
					}
					
					if(!empty($_POST['searchByCategory'])){
						$keyword = $_POST['searchByCategory']; 
						$attachMediasql .= " AND `category_id` = '".$_POST['searchByCategory']."' ";
					}
					if(empty($_POST['showAllMedia'])){
						$attachMediasql .= "ORDER BY `post_id` DESC LIMIT 0,20"; 
					}
					//echo $attachMediasql;
					$attachMediaResult = $conn->query($attachMediasql); 
					
					if ( $attachMediaResult->num_rows > 0 ) {
					?>
					<?php 
						while($attachMedia = $attachMediaResult->fetch_assoc()){
							$tempUrlMedia = '';
						?>
						
						<div class="col-md-3  my-2"> 
							<div class="card " >
								<div class="card-header" style="font-size:12px;"><?php echo $attachMedia['post_name'];?></div>
								
								<?php
									if($attachMedia['content_type'] == 'image'){
										$tempUrlMedia = $url."uploads/".$attachMedia['post_type']."/".$attachMedia['content_type']."/".$attachMedia['content_link'];
									?>
									<img style="height:100px;" class="card-img-top" src="<?php echo $tempUrlMedia; ?>" >
									<?php } 
									else if($attachMedia['content_type'] == 'document'){ 
										$tempUrlMedia = $url."uploads/".$attachMedia['post_type']."/".$attachMedia['content_type']."/".$attachMedia['content_link'];
									?>
									<center><a href="<?php echo $tempUrlMedia; ?>" style="color:#13818a;" target="_blank"><i class="fas fa-file-pdf fa-4x"></i></a></center>
									<?php }
									else if($attachMedia['content_type'] == 'audio'){
										$tempUrlMedia = $url."uploads/".$attachMedia['post_type']."/".$attachMedia['content_type']."/".$attachMedia['content_link'];
									?>
									<center><a href="<?php echo $tempUrlMedia; ?>" style="color:#13818a;" target="_blank"><i class="fas fa-file-audio fa-4x"></i></a></center>
									<?php
										}else if($attachMedia['content_type'] == 'video'){
										$tempUrlMedia  = $url."uploads/".$attachMedia['post_type']."/".$attachMedia['content_type']."/".$attachMedia['content_link'];
									?>
									<center><a href="<?php echo $tempUrlMedia; ?>" style="color:#13818a;" target="_blank"><i class="fas fa-file-video fa-4x"></i></a></center>
									<?php
									}
									else if($attachMedia['content_type'] == 'descriptive'){
										if(!empty($attachMedia['post_image'])){
											$tempUrlMedia = $url."uploads/".$attachMedia['post_type']."/".$attachMedia['content_type']."/".$attachMedia['post_image'];
										?> 
										<img style="height:150px;" class="card-img-top" src="<?php echo $tempUrlMedia; ?>">
										<?php
										}
									}  
								?>
								<?php
								if($attachMedia['content_type'] != 'image'){
								echo "<center><b>";
								$fileName = explode('.',$attachMedia['content_link']);
								$withoutExt = str_replace('-', ' ',$fileName[0]);
									
								echo $withoutExt."</b></center>";
								}
								?>
								<div class="card-footer ">
									<div class="row">
										<div class="col-md-12 wrap">
											<?php
												if(!empty($tempUrlMedia)){ 
												?>
												<button type="button" class="btn btn-sm btn-warning btn-block mediaLinkCopy" data-clipboard-text="<?php echo $tempUrlMedia; ?>" data-clipboard-action="copy">Copy Link</button>
												<button type="button"  class="btn btn-sm  btn-warning btn-block  addToFeatured" data-clipboard-text="<?php echo $tempUrlMedia; ?>" data-clipboard-action="copy">+Featured Image</button>
												<button  type="button" class="btn btn-sm  btn-warning btn-block addToEditor" data-clipboard-text="<?php echo $tempUrlMedia;?>" data-clipboard-action="copy">+Add To Editor</button>
											<?php } ?>  
										</div>
									</div>
								</div>
							</div> 
						</div>
						<?php
						}
					}
					else{ ?>
					<div class="col-md-12 text-white my-3" > 
						<div class="alert alert-warning">
							<center> No Related Media Found For <?php echo $value; ?>.</center>
						</div>
					</div>
					<?php 
					}
				?> 
			</div>
		</div>
	<?php } ?>
</div>
