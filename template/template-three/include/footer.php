 <!-- ======= Footer ======= -->
 <footer id="footer" class="shadow-lg">
  <div class="footer-top">
    <div class="container">
      <div class="row">

        <div class="col-lg-5 col-md-5">
          <div class="footer-info">
            <h3 title="DR. Arun Gupta"><?php $term_key = "main_tag_line";
            $settings = $managePost->getOptionsByKey($term_key);
            echo $settings['term_value'];?>
            </h3>
            <em><?php $term_key = "description";
            $settings = $managePost->getOptionsByKey($term_key);
            echo htmlspecialchars_decode($settings['term_value']);?></em>
            <p class="my-3">
              <?php if (isset($lang)) {echo $lang['lang']['address'];} else {echo "";}?><?php $term_key = "address";
              $settings = $managePost->getOptionsByKey($term_key);
              echo htmlspecialchars_decode($settings['term_value']);?><br><br>
              <strong>Phone:</strong><?php if (isset($lang)) {echo $lang['lang']['phone'];} else {echo "";}?>
              <?php
              $term_key = "phone";
              $settings = $managePost->getOptionsByKey($term_key);
              $phone_no = explode(",", $settings['term_value']);
              foreach ($phone_no as $key => $phone) {
                echo '<a title="'.$commonSeoString.'" alt="phone" class="tamplate-orange-color" href="tel:' . str_replace(" ", "", $phone) . '"><b>' . $phone . '</b></a><br>';
              }?><br>
              <strong>Email:</strong><?php if (isset($lang)) {echo $lang['lang']['email'];} else {echo "";}?>
              <?php
              $term_key = "email";
              $settings = $managePost->getOptionsByKey($term_key);
              $email = explode(",", $settings['term_value']);
              foreach ($email as $key => $mail) {
                echo '<a title="'.$commonSeoString.'" alt="email" class="tamplate-orange-color" href="mailto:' . $mail . '"><b>' . $mail . '</b></a><br>';
              }?><br>
            </p>
            <div class="social-links mt-3">
              <a title="twitter" alt="twitter" href="<?php $term_key = "twitter";
              $settings = $managePost->getOptionsByKey($term_key);
              echo $settings['term_value'];?>" class="twitter" target="_blank"><i class="bx bxl-twitter"></i></a>
              <a title="facebook" alt="facebook" href="<?php $term_key = "facebook";
              $settings = $managePost->getOptionsByKey($term_key);
              echo $settings['term_value'];?>" class="facebook" target="_blank"><i class="bx bxl-facebook"></i></a>
              <a title="instagram" alt="instagram"  href="<?php $term_key = "instagram";
              $settings = $managePost->getOptionsByKey($term_key);
              echo $settings['term_value'];?>" class="instagram" target="_blank"><i class="bx bxl-instagram"></i></a>
              <a title="linkedin" alt="linkedin"  href="<?php $term_key = "linkedin";
              $settings = $managePost->getOptionsByKey($term_key);
              echo $settings['term_value'];?>" class="linkedin" target="_blank"><i class="bx bxl-linkedin"></i></a>
            </div>
          </div>
        </div>

        <div class="col-lg-2 col-md-2 footer-links">
          <h4 title="<?php echo $commonSeoString;?>">Useful Links</h4>
          <ul>
            <?php
            for ($x = 0; $x < sizeof($mainManue); $x++) {
              if (array_key_exists("children", $mainManue[$x])) {
                ?>
                <!---<li><i class="bx bx-chevron-right"></i> <a href="<?php #echo $value['href']; ?>"><?php #echo $mainManue[$x]['text']; ?></a></li>---->
                <?php
              } else {
                ?> 
                <li><i class="bx bx-chevron-right"></i> <a title="<?php echo $mainManue[$x]['text']; ?>" alt="<?php echo $mainManue[$x]['text']; ?>" href="<?php echo $mainManue[$x]['href']; ?>"><?php echo $mainManue[$x]['text']; ?></a></li> 
                <?php
              }
            }
            ?>
            <!---<li><i class="bx bx-chevron-right"></i> <a href="#">Home</a></li>
            <li><i class="bx bx-chevron-right"></i> <a href="#">About us</a></li>
            <li><i class="bx bx-chevron-right"></i> <a href="#">Services</a></li>
            <li><i class="bx bx-chevron-right"></i> <a href="#">Terms of service</a></li>
            <li><i class="bx bx-chevron-right"></i> <a href="#">Privacy policy</a></li>--->
          </ul>
        </div>

        <!-----<div class="col-lg-2 col-md-6 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><i class="bx bx-chevron-right"></i> <a href="#">Treks</a></li>
            <li><i class="bx bx-chevron-right"></i> <a href="#">River Rafting</a></li>
            <li><i class="bx bx-chevron-right"></i> <a href="#">Experienced Team</a></li>
            <li><i class="bx bx-chevron-right"></i> <a href="#">Safety Conscious</a></li>
          </ul>
        </div>----->

        <div class="col-lg-5 justify-content-center d-flex col-md-5 footer-links">
          <?php
          $term_key = "logo";
          $settings = $managePost->getOptionsByKey($term_key);
          ?>
          <a title="<?php echo $commonSeoString;?>" href="<?php echo $url; ?>index.php"><img title="<?php echo $commonSeoString;?>" style="max-height:25vh;" src="<?php echo $url; ?>assets/img/<?php echo $settings['term_value']; ?>" alt="Dr arun gupta" class="img-fluid"></a>
        </div>
          <!---<div class="col-lg-4 col-md-6 footer-newsletter">
            <h4>Our Newsletter</h4>
            <p>Tamen quem nulla quae legam multos aute sint culpa legam noster magna</p>
            <form action="" method="post">
              <input type="email" name="email"><input type="submit" value="Subscribe">
            </form>

          </div>---->

        </div>
      </div>
    </div>

    <div class="container">
      <div class="copyright">
        &copy; Copyright <strong><span>Dr. Arun Gupta MD FIAP</span></strong>. All Rights Reserved
      </div>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/squadfree-free-bootstrap-template-creative/ -->
        Designed by <a title="<?php echo $commonSeoString;?>" alt="" href="https://www.tzisolutions.com/">TZi Solutions Private Limited</a>
      </div>
    </div>
  </footer><!-- End Footer -->