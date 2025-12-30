<nav class="navbar navbar-expand-lg   navbar-dark navbar-custom">
	<!-- Brand -->
	<div class="container">
		<a class="navbar-brand d-md-none " href="#">Navigation</a>
		
		<!-- Toggler/collapsibe Button -->
		<button class="navbar-toggler " type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
			<i class="fa fa-bars"></i>
		</button>
		
		<div class="collapse navbar-collapse" id="collapsibleNavbar">
			<ul class="navbar-nav">
				<li class="nav-item">
					<a class="nav-link" href="<?php echo $url; ?>">Home</a>
				</li>
				<?php
					//$reserveCategory = array("product","services");
					$sql = "SELECT * FROM `page_category` WHERE `menu_display` = 1 ORDER BY category_priority asc";
					$result = $conn->query($sql); 
					if ( $result->num_rows > 0 ) {
						
						while($display = $result->fetch_assoc()) {
							$category_id = $display['category_id'];
							$category_name = $display['category_name'];
							$category_slug = $display['category_slug']; 
							
							$sql = "SELECT `post_title`,`slug` FROM `manage_post` WHERE `category_id` = '".$category_id."' AND `parent_post` = 0 AND `post_type` = 'page' ORDER BY post_priority asc";
							
							$subMenuResult = $conn->query($sql);
							
							if ( $subMenuResult->num_rows > 0 ) {
								$subMenuCounter = $subMenuResult->num_rows;
								
								if($subMenuCounter == 1){
									$subMenuDisplay = $subMenuResult->fetch_assoc();
									$submenu_name = $subMenuDisplay['post_title'];
									$submenu_slug = $subMenuDisplay['slug'];
								?>
								<li class="nav-item">
									<a class="nav-link" href="<?php echo $url."".$submenu_slug; ?>"><?php echo $submenu_name; ?></a>
								</li>
								<?php 
								}
								else{
								?>
								<li class="nav-item dropdown right">
									<a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">
										<?php echo $category_name; ?>
									</a>
									<div class="dropdown-menu dropdown-content">
										<?php
											
											// output data of each row
											while($subMenuDisplay = $subMenuResult->fetch_assoc()) {
												$submenu_name = $subMenuDisplay['post_title'];
												$submenu_slug = $subMenuDisplay['slug'];
											?>
											<a class="dropdown-item" href="<?php echo $url.$submenu_slug; ?>"><i class="fa fa-angle-right"></i> <?php echo $submenu_name; ?></a>
										<?php } ?>
										
									</div>
									<?php	} ?> 
									<?php } 
									else { ?>
									<li class="nav-item">
										<a class="nav-link" href="<?php echo $url."category/".$category_slug; ?>"  >
											<?php echo $category_name; ?>
										</a> 
									<?php } ?>
								</li> 
						<?php	} ?> 
					<?php	} ?> 
					
					<li class="nav-item">
						<a class="nav-link" href="<?php echo $url."category/careers"; ?>">Career</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="<?php echo $url."contact-us"; ?>">Contact us</a>
					</li>
				</ul>
			</div>
		</div>
	</nav>