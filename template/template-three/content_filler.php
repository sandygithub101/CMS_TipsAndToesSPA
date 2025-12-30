<div  class="p-5 shadow-sm md-5" style="background-image:url('<?php echo $tempUrl; ?>');"  id="backgroundHlf">
		<div class="layer"></div>
		 <?php
		 if($slug == 'adventure-activities' || $slug == 'tours' || $slug == 'contact-us' || $slug == 'faq' || $slug == 'blog' || $slug == 'team' || $slug == 'what-travellers-say-about-us'){
		 	$slugId = 16;
		 	$headingTemp = 'LATEST BLOG';
		 	$urlSeprator = "blog";
		 	$buttonName = "Blogs";
		 }else{
		 	$headingTemp = 'LATEST ITINERARYS';
		 	$category_id = $managePost->getCategoryId($slug);
		 	$slugId = $category_id;
		 	$urlSeprator = $slug;
		 	$buttonName = "Itinerarys";
		 }
                $displayContent = $managePost->getAllPostByCategoryId($slugId);
                if($displayContent)
                {   
                    ?>
        <div class="row p-4">
            <div class="section-title" data-aos="fade-in" data-aos-delay="100">
                            <h2 title="<?php echo $commonSeoString;?>"><?php echo $headingTemp;?></h2>
                        </div>
            <div class="blog-slider">
                    <?php
                    foreach($displayContent as $key => $displayInfo)
                    {
                    	if($displayInfo['post_image'] !=''){
                    		 $postImageUrl = $uploadsImageUrl.$displayInfo['post_type']."/".$displayInfo['content_type']."/".$displayInfo['post_image'];
                    	}else{
                    		$postImageUrl = $displayInfo['featured_image'];
                    	}

                        $postTitle =  $displayInfo['post_name'];
                        $category_slug =  $displayContent['category_slug'];
                        $postUrl = $url.$urlSeprator.'/'.$displayInfo['slug'];
                        ?> 
                        <div class="col-3 p-4"> 
                        <div class="card" style="height: 230px;"> 
                            <div class="img-card-top"> 
                              <a alt='<?php echo $postTitle;?>' href="<?php echo $postUrl; ?>" class="stretched-link" title="<?php echo $postTitle; ?>" >
                                <img title="<?php echo $commonSeoString;?>" alt="" src="<?php echo $postImageUrl; ?>" class="w-100 img-fluid" style="height:166px;"/>
                            </a>
                        </div>
                        <div class="card-body h-100 align-item-center p-0 mt-1 border-blue-bottom">
                          <div class="d-flex align-items-center "> 
                            <div class="p-2 w-100"> 
                              <h3 style="font-size: 15px !important;color:#f39d33;" class="card-heading text-center"><?php echo $postTitle;?> 
                          </h3>  
                      </div>
                  </div> 
                  </div> 
              </div>
          </div>
          <?php
      }
      ?> 
</div>
<div class="col-md-12 text-center">
    <a title="<?php echo $commonSeoString;?>" alt='blog' href="<?php echo $url.$urlSeprator; ?>" class="about-btn-two">View All <?php echo $buttonName;?> <i class="fas fa-chevron-circle-right"></i></a>
</div>
</div>
 <?php
  }
  ?>
	</div>
	<!------<div class="container-fluid ">
		<div class="row no-gutters">
			<div class="col-md-12 bg-theme p-5  text-center">
				<h1 title=" <?php #echo $commonSeoString;?>" class="text-white text-quote h2">Success is  <b><i><u>Journey</u></i></b> &amp; Not A  <b><i><u>Destination</u></i></b></h1>
			</div>
		</div>
	</div>------->
	<br>
	<div class="container-fluid m-0 p-3 pt-0 ">
		<div class="row no-gutters"> 
			<?php   
			$displayAssocGalleryPost = $managePost->getAllAssocGalleryPostId('143');
                      // var_dump($displayAssocGalleryPost);exit;
			if($displayAssocGalleryPost){ 
				foreach ($displayAssocGalleryPost as $key => $displayAssocGalleryInfo) {
					$postImageUrl = $uploadsImageUrl . $displayAssocGalleryInfo['post_type'] . "/" . $displayAssocGalleryInfo['content_type'] . "/" . $displayAssocGalleryInfo['content_link'];
					?>
					<div class="col-md-2 col-lg-2 col-4 p-1  pt-0 text-center">
						<a href="<?php echo $postImageUrl; ?>" data-gallery="gallery-home" class="portfolio-lightbox" title="<?php #echo $displayAssocGalleryInfo['post_title']; ?>" alt="">
							<img title="<?php echo $displayAssocGalleryInfo['post_title'];?> <?php echo $commonSeoString;?>" alt="<?php echo $displayAssocGalleryInfo['post_title'];?>" src="<?php echo $postImageUrl; ?>" class="w-100 h-100 img-fluid" style="max-width: 250px;max-height:166px;">
						</a>
					</div>
					<?php
				} 
			} 
			?>
		</div>
	</div>
	<br><br>