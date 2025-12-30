<!-- Sidebar -->
<ul class="sidebar navbar-nav">
	
	<li class="nav-item active">
		<a class="nav-link" href="dashboard.php">
			<i class="fa fa-home"></i>&nbsp &nbsp
			<span>Home</span>
		</a>
	</li>
	<li class="nav-item active">
		<a class="nav-link" href="<?php echo $adminUrl;?>page_category.php">
			<i class="fa fa-list-alt"></i>&nbsp &nbsp
			<span>Manage Category</span>
		</a>
	</li>
	<li class="nav-item active dropdown">
		<a class="nav-link dropdown-toggle" href="" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			<i class="far fa-image"></i>&nbsp &nbsp
			<span>Manage Media</span>
		</a>
		<div class="dropdown-menu" aria-labelledby="pagesDropdown"> 
			<a class="dropdown-item" href="<?php echo $adminUrl;?>media_gallery.php">Add Media </a>
			<a class="dropdown-item" href="<?php echo $adminUrl;?>manage_media_gallery.php">All Media</a>
			<!-----<a class="dropdown-item" href="<?php #echo $adminUrl;?>manage_media_archived.php">Archived Media</a>---->
		</div> 
	</li>
	<li class="nav-item active dropdown">
		<a class="nav-link dropdown-toggle" href="" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			<i class="far fa-sticky-note"></i>&nbsp &nbsp
			<span>Manage Pages</span>
		</a>
		<div class="dropdown-menu" aria-labelledby="pagesDropdown"> 
			<a class="dropdown-item" href="<?php echo $adminUrl;?>create_page.php"> Create Page </a>
			<a class="dropdown-item" href="<?php echo $adminUrl;?>manage_page.php"> All Pages </a>
		</div> 
	</li> 
	<li class="nav-item active dropdown">
		<a class="nav-link dropdown-toggle" href="" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			<i class="fas fa-address-card"></i>&nbsp &nbsp
			<span>Manage Posts</span>
		</a>
		<div class="dropdown-menu" aria-labelledby="pagesDropdown"> 
			<a class="dropdown-item" href="<?php echo $adminUrl;?>create_post.php"> Create Post </a>
			<a class="dropdown-item" href="<?php echo $adminUrl;?>manage_post.php"> All Post </a>
		</div> 
	</li>
	
	<!----<li class="nav-item active dropdown">
		<a class="nav-link dropdown-toggle" href="" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			<i class="far fa-calendar-alt"></i>&nbsp &nbsp
			<span>Manage Events</span>
		</a>
		<div class="dropdown-menu" aria-labelledby="pagesDropdown"> 
			<a class="dropdown-item" href="<?php #echo $adminUrl;?>create_events.php"> Create Events </a>
			<a class="dropdown-item" href="<?php #echo $adminUrl;?>manage_events.php"> All Events </a>
		</div> 
	</li>------>
	<li class="nav-item active dropdown">
		<a class="nav-link dropdown-toggle" href="" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			<i class="fa fa-camera"></i>&nbsp &nbsp
			<span>Manage gallery</span>
		</a>
		<div class="dropdown-menu" aria-labelledby="pagesDropdown"> 
			<a class="dropdown-item" href="<?php echo $adminUrl;?>gallery.php">Add gallery </a>
			<a class="dropdown-item" href="<?php echo $adminUrl;?>manage_gallery.php">All Gallery post</a>
			
		</div> 
	</li>
	<li class="nav-item active">
		<a class="nav-link" href="<?php echo $adminUrl;?>view_contact.php">
			<i class="far fa-address-book"></i>&nbsp &nbsp
			<span>Manage Contacts</span>
		</a>
	</li>
	<li class="nav-item active dropdown">
		<a class="nav-link dropdown-toggle" href="" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			<i class="fas fa-fw fa-cog"></i>&nbsp &nbsp
			<span>Settings</span>
		</a>
		<div class="dropdown-menu" aria-labelledby="pagesDropdown"> 
			<?php 
			$privileges=$_SESSION['privileges'];
			if($privileges==0){ ?>
				<a class="dropdown-item" href="<?php echo $adminUrl;?>sub_admin.php">Create Sub-Admin </a>
				<a class="dropdown-item" href="<?php echo $adminUrl;?>website_stats.php">Website stats</a>
				<a class="dropdown-item" href="<?php echo $adminUrl;?>change_password.php"> Change password </a>
				<!--<a class="dropdown-item" href="<?php echo $adminUrl;?>settings.php"> Site Config </a>----->
				<a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">Logout</a>
			<?php } else{  ?>
				<a class="dropdown-item" href="<?php echo $adminUrl;?>website_stats.php">Website stats</a>
				<a class="dropdown-item" href="<?php echo $adminUrl;?>change_password.php"> Change password </a>
				<a class="dropdown-item" href="<?php echo $adminUrl;?>source/admin_logout.php"> Logout </a>
			<?php } ?>
		</div> 
	</li> 
	<!-- <li class="nav-item active dropdown">
		<a class="nav-link dropdown-toggle" href="" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
		<i class="fa fa-list-alt"></i>&nbsp &nbsp
			<span style="font-size: 14px;">Manage Trip Itinerary</span>
		</a>
		<div class="dropdown-menu" style="font-size: 13px;" aria-labelledby="pagesDropdown"> 
			<a class="dropdown-item" href="<?php #echo $adminUrl;?>add_itinerary_master.php">Add Itinerary Master</a>
			<a class="dropdown-item" href="<?php #echo $adminUrl;?>add_itinerary_category.php">Add Itinerary Category</a>
			<a class="dropdown-item"  href="<?php #echo $adminUrl;?>manage_itinerary_category.php">Manage Itinerary Category</a>
			<a class="dropdown-item"  href="<?php #echo $adminUrl;?>add_itinerary.php">Add Itinerary</a>
			<a class="dropdown-item"  href="<?php #echo $adminUrl;?>manage_itinerary.php">Manage Itinerary</a>
		</div> 
	</li>  -->

	<li class="nav-item active dropdown">
		<a class="nav-link dropdown-toggle" href="" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
		<i class="fa fa-list-alt"></i>&nbsp &nbsp
			<span>Plugins</span>
		</a>
		<div class="dropdown-menu" aria-labelledby="pagesDropdown"> 
			<a class="dropdown-item" href="<?php echo $adminUrl;?>add_testimonial.php">Add Testimonial</a>
			<a class="dropdown-item" href="<?php echo $adminUrl;?>manage_testimonial.php">All Testimonial</a>
			<a class="dropdown-item" href="<?php echo $adminUrl;?>add_faq.php">Add Faq</a>
			<a class="dropdown-item" href="<?php echo $adminUrl;?>manage_faq.php">All Faq</a>
			<a class="dropdown-item" href="<?php echo $adminUrl;?>add_menu.php">Menu/Blocks Builder</a>
			<!----<a class="dropdown-item" href="<?php #echo $adminUrl;?>add_language.php">Language Translation</a>---->
		</div> 
	</li> 
	<li class="nav-item active dropdown">
		<a class="nav-link dropdown-toggle" href="" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
		<i class="fa fa-list-alt"></i>&nbsp &nbsp
			<span>Manage Template</span>
		</a>
		<div class="dropdown-menu" aria-labelledby="pagesDropdown"> 
			<a class="dropdown-item" href="<?php echo $adminUrl;?>settings.php">Template Settings</a>
			<!---<a class="dropdown-item" href="<?php #echo $adminUrl;?>add_template.php">Add Template</a>
			<a class="dropdown-item" href="<?php #echo $adminUrl;?>add_widgets.php">Manage Widgets</a>--->
		</div> 
	</li> 
	<!--<li class="nav-item active border border-warning">
		<a class="nav-link" href="http://thefoundationschool.edu.in/user-guide/"target="_blank">
			<i class="fas fa-book"></i>&nbsp &nbsp
			<span>User Manual</span>
		</a>
	</li> -->
</ul>		