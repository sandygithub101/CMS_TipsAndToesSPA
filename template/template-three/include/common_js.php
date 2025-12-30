<script src="<?php echo $jsUrl; ?>aos.js"></script>

<script src="<?php echo $jsUrl; ?>glightbox.min.js"></script>
<script src="<?php echo $jsUrl; ?>isotope.pkgd.min.js"></script>
<script src="<?php echo $jsUrl; ?>validate.js"></script>
<script src="<?php echo $jsUrl; ?>purecounter.js"></script>
<script src="<?php echo $jsUrl; ?>swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script src="<?php echo $jsUrl; ?>main.js?ver=<?php echo rand(1, 999); ?>"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js" integrity="sha512-XtmMtDEcNz2j7ekrtHvOVR4iwwaD6o/FUJe6+Zq+HgcCsk3kj4uSQQR8weQ2QVj1o0Pk6PwYLohm206ZzNfubg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="<?php echo $jsUrl; ?>lightgallery.js"></script>
<script src="<?php echo $jsUrl; ?>lg-video.min.js"></script>
<script src="<?php echo $jsUrl; ?>lg-thumbnail.min.js"></script>
<script src="<?php echo $jsUrl; ?>lg-autoplay.min.js"></script>
<script src="<?php echo $jsUrl; ?>jquery.singlefull.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js" integrity="sha512-Eak/29OTpb36LLo2r47IpVzPBLXnAMPAVypbSZiZ4Qkf8p/7S/XRG5xp7OKWPPYfJT6metI+IORkR5G8F900+g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="//www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit"
async defer></script>
<!--<script src="<?php echo $jsUrl; ?>lightbox.min.js"></script>-->

					                 <!-- Button trigger modal
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#knowMoreModal">
  Launch demo modal
</button> -->

<!-- Modal -->
<div class="modal fade" id="knowMoreModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Contact Us</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="<?php echo $url; ?>source/contact_form.php" method="post" >
          <div class="row">
            <div class="col-md-6 form-group">
              <div class="input-group mb-3">
                <span class="input-group-text" id="basic-addon1"><i class="far fa-user"></i></span>
                <input type="text" name="first_name" class="form-control" id="first_name" placeholder="First Name" required aria-label="Username" aria-describedby="basic-addon1">
              </div>
            </div>
            <div class="col-md-6 form-group mt-3 mt-md-0">
              <div class="input-group mb-3">
                <span class="input-group-text" id="basic-addon1"><i class="far fa-user"></i></span>
                <input type="text" class="form-control" name="last_name" id="last_name" placeholder="Last Name" required aria-label="Username" aria-describedby="basic-addon1">
              </div>
            </div>
          </div>
          <div class="row mt-3">
            <div class="col-md-6 form-group">
              <div class="input-group mb-3">
                <span class="input-group-text" id="basic-addon1"><i class="far fa-envelope"></i></span>
                <input type="email" name="email" class="form-control" id="email" placeholder="Email" required aria-label="Username" aria-describedby="basic-addon1">
              </div> 
            </div>
            <div class="col-md-6 form-group mt-3 mt-md-0">
              <div class="input-group mb-3">
                <span class="input-group-text" id="basic-addon1"><i class="fas fa-phone-alt"></i></span>
                <input type="number" class="form-control" name="mobile" id="mobile" placeholder="Mobile No" required aria-label="Username" aria-describedby="basic-addon1">
              </div>  
            </div>
          </div>
          <div class="form-group mt-3">
            <div class="input-group mb-3">
                <span class="input-group-text" id="basic-addon1"><i class="far fa-user"></i></span>
                 <textarea class="form-control" name="message" rows="5" placeholder="Message" required aria-label="Username" aria-describedby="basic-addon1"></textarea> 
              </div> 
           
          </div>
          <div class="my-3">
            <center>
              <div class="form-group">
               <div id="captchaFieldTwo"   name="g-recaptcha-response" class="g-recaptcha" data-rule="required" data-msg="Please Captcha"required  ></div>
             </div>
             <br>
             <input type="hidden" name="type" value="1">
             <input type="submit" name="submit" class="btn btn-primary" disabled id="submitBtn" value="Contact us">
           </center>
         </div>
       </form>
     </div> 
   </div>
 </div>
</div>

<script type="text/javascript">
  $(".contactone").click(function(){ 
   $('#knowMoreModal').modal('show');
 });
  var trip_category;
  var wrapper = $("#trip_category_data");
  $("#trip_category").change(function(){
    trip_category = $("#trip_category").val();
    $.ajax({
      type: "POST",
      url: "ajax/trip_cat_data.php",
      data: { 
        trip_category: trip_category,
      },
      success: function(result) {
       $('#trip_category_data').html(result);
     },
   });
  });
</script>
<script type="text/javascript">
  var onloadCallback = function() {
   grecaptcha.render('captchaFieldTwo', {
    'sitekey' : '6Lfg0QYcAAAAAAlG2C5lJI2G9O6nRAGdzPFiysCm',
    'callback' : function(response) {
     $("#submitBtn").removeAttr("disabled");
   }
 });
 };
</script>
<script>
  $(document).ready(function(){
   var onloadCallback = function(response) {
    statusCaptcha = 1;
    captchaResponse = response;
            //alert(captchaResponse);
          };
        });

    $('.blog-slider').slick({
  slidesToShow: 4,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 2000,
});
      </script>
