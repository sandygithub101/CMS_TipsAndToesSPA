<style>
	#footer_section{
	padding-top:160px;
	}
	@media  (max-width: 768px) {
	#footer_section{
	padding-top:100px;
	}
	}
</style>
<button onclick="topFunction()" id="scrolTopBtn" title="Go to top"><i class='fas fa-angle-up'></i></button>
<footer id="footer_section"  style="position:relative;width:100%;">
	<div class="contactPadding">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-6 footer-info mb-2">
					<h4 class="text-center dark-text">PLUSTECH</h4> 
					<p><?php $term_key ="description"; $settings = $managePost->getOptionsByKey($term_key); echo htmlspecialchars_decode($settings['term_value']);?></p>
					<a href="" class="btn btn-info btn-sm">Read More</a>
					<br>
					<hr>
					<label style="font-size: 14px;">View in another language:</label>
					<div class="ml-3">
						<ul  style="font-size: 13px;" >
							<li><a title="English" alt="English" href="#"> English</a></li>
							<li><a title="French" alt="Français" href="#"> Français</a></li>
							<li><a title="German" alt="Deutsche" href="#"> Deutsche</a></li>
							<li><a title="Japanese" alt="日本人" href="#"> 日本人</a></li> 
						</ul> 
					</div>
				</div>
				
				<div class="col-lg-3 col-md-6 footer-links  mb-2">
					<h4><?php if(isset($lang)){ echo $lang['lang']['usefulLinks'];}else{ echo "Useful Links";}?></h4>
					<ul class="mx-auto" style="font-size: 13px;" >
						<li> <a href="<?php echo $url; ?>">Home</a></li>
						<li> <a href="<?php echo $url; ?>about-us">About us</a></li>
						<li> <a href="<?php echo $url; ?>our-services">Services</a></li>
						<li> <a href="<?php echo $url; ?>terms-of-service">Terms of service</a></li>
						<li> <a href="<?php echo $url; ?>disclaimer">Disclaimer</a></li>
					</ul>
				</div>
				
				<div class="col-lg-3 col-md-6 footer-contact  mb-2">
					<h4><?php if(isset($lang)){ echo $lang['lang']['contact'];}else{ echo "Contact Us";}?></h4>
					
					<?php $term_key ="address"; $settings = $managePost->getOptionsByKey($term_key); echo htmlspecialchars_decode($settings['term_value']);?>
					<p><b><?php if(isset($lang)){ echo $lang['lang']['phone'];}else{ echo "Phone";}?>:</b>
						<?php
							$term_key ="phone";
							$settings = $managePost->getOptionsByKey($term_key); 
							$ph = explode(',',$settings['term_value']);
							foreach($ph as $key => $phoneNumber){
							?>
							<a  class="text-dark" target="_blank" href="tel:<?php echo $phoneNumber;?>">
							<?php echo $phoneNumber.",";?></a>
							<?php
							}
						?>
					</p>
					<p><b><?php if(isset($lang)){ echo $lang['lang']['email'];}else{ echo "Email";}?>:</b>
						<?php
							$term_key ="email";
							$settings = $managePost->getOptionsByKey($term_key); 
							$email = explode(',',$settings['term_value']);
							foreach($email as $key => $emailTo){
							?>
							<a  class="text-dark" target="_blank" href="mailto:<?php echo $emailTo;?>">
							<?php echo $emailTo.",";?></a>
							<?php
							}
						?>
					</p>
					
					<div class="social-links">
						<center><!--<a href="<?php #$term_key ="twitter"; $settings = $managePost->getOptionsByKey($term_key); echo $settings['term_value'];?>" class="twitter" target="_blank"><i class="fab fa-twitter"></i></a>-->
						<a href="<?php $term_key ="facebook"; $settings = $managePost->getOptionsByKey($term_key); echo $settings['term_value'];?>" class="facebook" target="_blank"><i class="fab fa-facebook"></i></a>
					<!--	<a href="<?php #$term_key ="instagram"; $settings = $managePost->getOptionsByKey($term_key); echo $settings['term_value'];?>" class="instagram" target="_blank"><i class="fab fa-instagram"></i></a> 
						<a href="<?php $term_key ="google"; $settings = $managePost->getOptionsByKey($term_key); echo $settings['term_value'];?>" class="google-plus" target="_blank"><i class="fab fa-google-plus"></i></a>-->
						<a href="<?php $term_key ="linkedin"; $settings = $managePost->getOptionsByKey($term_key); echo $settings['term_value'];?>" class="linkedin" target="_blank"><i class="fab fa-linkedin"></i></a></center>
					</div> 
				</div>
				
				<div class="col-lg-3 col-md-6 footer-newsletter  mb-2">
					<h4><?php if(isset($lang)){ echo $lang['lang']['locate'];}else{ echo "Locate Us";}?></h4>
					<?php $term_key ="map"; $settings = $managePost->getOptionsByKey($term_key);?>
					<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3783.078819749329!2d73.86465005040127!3d18.52533997380166!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c06725555555%3A0xac8f7426df3c562d!2sPlustech%20Systems%20%26%20Solutions!5e0!3m2!1sen!2sin!4v1582785726411!5m2!1sen!2sin" style="width:100%; height:210px;" frameborder="0" style="border:0;" allowfullscreen=""></iframe>
					
					<div class="row d-none d-md-block d-lg-block ">
						<div class="mt-3 col-md-12 mx-auto">
							<div class="mb-1 text-center" style="font-size:12px;">  Scan QR code to access website on mobile </div>
							<center><img class="img-fluid" style="height:75px;" src="http://api.qrserver.com/v1/create-qr-code/?data=<?php echo $url;?>"></center>
						</div> 
					</div>
				</div>
				
			</div>
		</div> 
	</div>  
	<div class="container">
		<div class="copyright  p-1 pb-5" >
			<h4 class="text-center" style="text-transform: none;">&copy; <?php if(isset($lang)){ echo $lang['lang']['copyright'];}else{ echo "Copyright";}?>  2006 - <?php echo date('Y');?> <strong>Plustech Systems & Solutions Pvt. Ltd.</strong> <?php if(isset($lang)){ echo $lang['lang']['allRightsReserved'];}else{ echo "All Rights Reserved";}?></h4>
		</div> 
	</div>
	<div class="overlay overlay-boxify">
		<nav>
			<ul>
				<li><a href="#about"><i class="fab fa-heart"></i>About</a></li>
				<li><a href="#features"><i class="fab fa-flash"></i>Projects</a></li>
			</ul>
			<ul>
				<li><a href="#screenshots"><i class="fab fa-desktop"></i>Products</a></li>
				<li><a href="#services"><i class="fab fa-download"></i>Services</a></li>
			</ul>
		</nav>
	</div>
</footer>