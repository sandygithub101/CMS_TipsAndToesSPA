<style> 
	.bg-light {
	background-color:  <?php echo $bgcolor; ?> !important;
	}
	nav a, #footer_section li a{
	color:<?php echo $textcolor; ?> !important;
	font-size:14px; !important;
	}
	.navbar-collapse.collapse.show{
	overflow:auto;
	}
	.slogan{ 
	font-size: 14px !important;
	line-hight: 0 !important;
	margin-top:5px;
	text-align: center; 
	}
</style>
<?php  $term_key ="logo"; $settings = $managePost->getOptionsByKey($term_key); ?>
<nav class="navbar navbar-expand-lg navbar-light shadow-sm bg-light fixed-top navMob">
	<a class="  p-sm-1 p-xs-1 navbar-brand " href="<?php echo $url; ?>">
		<img src="<?php echo $url;?>assets/img/<?php echo $settings['term_value'];?>" alt="Plustech Logo">
		<img src="<?php echo $template_url;?>assets/img/crisil-mark_new.png?ver=2" class="d-none d-md-inline-block d-lg-inline-block d-xl-inline-block" alt="Plustech Logo">
		<div class="slogan"><b><i>Developing Solutions; Delivering Quality</i></b></div>
	</a>
	<button class="navbar-toggler " type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
		<span class="navbar-toggler-icon"></span>
	</button>
	
	<div class="collapse navbar-collapse flex-column ml-lg-0 mr-3" id="navbarSupportedContent">
		<ul class="navbar-nav ml-auto">
			<!--<li class="nav-item active">
				<a class="nav-link" href="#"><i class="fa fa-home" aria-hidden="true"></i> Home <span class="sr-only">(current)</span></a>
			</li>-->
			<?php  
				$sqlMenu = "SELECT * FROM `cms_options` WHERE `term_category` = 'menu'";
				$resultMenu = $conn->query($sqlMenu); 
				if ( $resultMenu->num_rows > 0 ) { 
					$menu = $resultMenu->fetch_assoc();
					$mainManue = json_decode($menu['term_value'], true);
					$showMenu = $menu['term_extra_value'];
				} 
				if($showMenu == 1){
					//var_dump($mainManue[1]['children']);exit;
					for($x = 0; $x <= sizeof($mainManue); $x++){
						if (array_key_exists("children",$mainManue[$x]))
						{ 
						?>
						<li class="nav-item dropdown right">
							<a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">
								<i class="<?php echo $mainManue[$x]['icon'];?>"></i>&nbsp;&nbsp;<?php echo $mainManue[$x]['text'];?>
							</a> 
							<div class="dropdown-menu dropdown-content">
								<?php  
									foreach ($mainManue[$x]['children'] as $value) 
									{ 
									?>
									<a class="dropdown-item" href="<?php echo $value['href'];?>"><i class="<?php echo $value['icon'];?>"></i>&nbsp;&nbsp;<?php echo $value['text'];?></a>
									<?php
									}
								?>
							</div> 
						</li>
						<?php 
						}
						else
						{
						?>
						<li class="nav-item">
							<a class="nav-link" href="<?php echo $mainManue[$x]['href'];?>"><i class="<?php echo $mainManue[$x]['icon'];?>"></i> <?php echo $mainManue[$x]['text'];?></a>
						</li>
						<?php
						}
					}
				}
				else
				{ 
				?>
				<li class="nav-item active">
					<a class="nav-link" href="<?php echo URL;?>"><i class="fa fa-home" aria-hidden="true"></i> Home <span class="sr-only">(current)</span></a>
				</li>
				<?php
					//$reserveCategory = array("product","services");
					if(!empty($lang))
					{
						$sql = "SELECT * FROM `page_category` WHERE `menu_display` = 1 AND `lang`='".WEB_LANG."' ORDER BY category_priority asc";
					}
					else
					{
						$sql = "SELECT * FROM `page_category` WHERE `menu_display` = 1 AND `lang`='".WEB_LANG_DEFAULT."' ORDER BY category_priority asc";
					} 
					//echo $sql;exit;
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
									<a class="nav-link" href="<?php 
										if(!empty($lang))
										{
											echo $url.WEB_LANG."/".$submenu_slug; 
										}
										else
										{
											echo $url.$submenu_slug; 
										}
									?>"><?php echo $submenu_name;?></a>
								</li>
								<?php 
								}
								else
								{
								?>
								<li class="nav-item dropdown right">
									<a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">
										<?php echo $category_name; ?>
									</a>
									<div class="dropdown-menu dropdown-content">
										<?php
											while($subMenuDisplay = $subMenuResult->fetch_assoc()) {
												$submenu_name = $subMenuDisplay['post_title'];
												$submenu_slug = $subMenuDisplay['slug'];
											?>
											<a class="dropdown-item" href="<?php 
												if(!empty($lang))
												{
													echo $url.WEB_LANG."/".$submenu_slug; 
												}
												else
												{
													echo $url.$submenu_slug; 
												}?>">
											<i class="fa fa-angle-right"></i> <?php echo $submenu_name; ?></a>
											<?php 
											}
										?>
									</div>
									<?php	
									} 
								?> 
								<?php 
								} 
								else 
								{
								?>
								<li class="nav-item">
									<a class="nav-link" href="<?php 
										if(!empty($lang))
										{
											echo $url.WEB_LANG."/".$category_slug; 
										}
										else
										{
											echo $url.$category_slug;
										}
										#echo $url.$category_slug;#echo $url."category/".$category_slug; ?>"  >
										<?php echo $category_name; ?>
									</a> 
								</li>
								<?php 
								}
							?> 
							<?php	
							} 
						?> 
						<?php	
						}
					} 
				?> 
				<!--<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="#">
					<i class="fa fa-book" aria-hidden="true"></i> About
					</a>
					<div class="dropdown-menu" aria-labelledby="navbarDropdown"> 
					<a class="dropdown-item" href="<?php #echo $template_url; ?>client_list.php">Our Clients</a>
					<a class="dropdown-item" href="#">Achievements</a>
					<a class="dropdown-item" href="#">Management &amp; Leadership</a>
					<a class="dropdown-item" href="#">Industry Focus</a>
					</div>
					</li>
					
					<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="#">
					<i class="far fa-image"></i> Media Releases
					</a>
					<div class="dropdown-menu" aria-labelledby="navbarDropdown">
					<a class="dropdown-item" href="<?php #echo $template_url; ?>media_gallery.php">Image Gallery</a>
					<a class="dropdown-item" href="<?php #echo $template_url; ?>video_gallery.php">Video Gallery</a>
					<a class="dropdown-item" href="<?php #echo $template_url; ?>blog_description_page.php">Events</a>
					</div>
					</li> 
					
					<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" id="navbarDropdown1" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="#"><i class="fa fa-cogs" aria-hidden="true"></i> Services</a>
					<div class="dropdown-menu" aria-labelledby="navbarDropdown1">
					<a class="dropdown-item" href="<?php #echo $template_url; ?>service_product_list.php">Our Services</a>
					</div>
					</li>
					<li class="nav-item">
					<a class="nav-link" href="#features"><i class="fab fa-product-hunt" aria-hidden="true"></i> Projects</a>
					</li>
					<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="#"><i class="fa fa-briefcase" aria-hidden="true"></i> Products</a>
					<div class="dropdown-menu" aria-labelledby="navbarDropdown">
					<a class="dropdown-item" href="<?php #echo $template_url; ?>service_product_list.php">Our Products</a>
					</div>
					</li>
					<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<i class="fa fa-industry"></i> Industry
					</a>
					<div class="dropdown-menu" aria-labelledby="navbarDropdown">
					<a class="dropdown-item" href="#">Automobile</a>
					<a class="dropdown-item" href="#">Manufacturing Units</a>
					<a class="dropdown-item" href="#">General Purpose Industry</a>
					</div>
					</li>
					<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="#"><i class="fa fa-film"></i> Testimonials</a>
					<div class="dropdown-menu" aria-labelledby="navbarDropdown">
					<a class="dropdown-item" href="<?php #echo $template_url; ?>testimonial_page.php">Client Testimonials</a>
					</div>
					</li>
					<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="#"><i class="fa fa-address-book" aria-hidden="true"></i> Contact</a>
					<div class="dropdown-menu" aria-labelledby="navbarDropdown">
					<a class="dropdown-item" href="<?php #echo $template_url; ?>contact_us.php">Contact Us</a>
					<a class="dropdown-item" href="<?php #echo $template_url; ?>career.php">Carrier</a>
					<a class="dropdown-item" href="<?php #echo $template_url; ?>feedback.php">Feedback</a>
					</div>
				</li> -->
			</ul>
		</div>
	</nav>																			