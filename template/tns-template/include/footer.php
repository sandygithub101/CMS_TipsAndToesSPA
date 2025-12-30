<footer class="w-100 footer-uncover" style="background-color: #FAF3ED;height: 516px;">

    <div class="container-fluid" style="padding: 5% 0px;">
        <div class="row">
            <div class="col-12 footer-logo text-center">
                <?php
                $term_key = "logo";
                $settings = $managePost->getOptionsByKey($term_key);
                ?>
                <img class="footer-img" src="<?php echo $url; ?>assets/img/<?php echo $settings['term_value'];?>" style="max-width: 100%;height: auto;width: 280px;" alt="">
            </div>
            <div class="col-7 mt-5 mb-4 mx-auto">
                <div class="row justify-content-center">
                    
                    <div class="p-0 col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4 col-xxl-4 my-1 d-flex justify-content-center align-items-center">
                        <p class="triple-column-text text-center m-0">
                            Phone: <?php
                                    $term_key = "phone";
                                    $settings = $managePost->getOptionsByKey($term_key);
                                    $phone_no = explode(",", $settings['term_value']);
                                    foreach ($phone_no as $key => $phone) {
                                        echo '<a title="'.$commonSeoString.'" alt="phone" class="tamplate-orange-color" href="tel:' . str_replace(" ", "", $phone) . '">' . $phone . '</a><br>';
                                    }
                                    ?>
                        </p>
                    </div>
                    <div class="p-0 col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4 col-xxl-4 my-1 d-flex justify-content-center align-items-center">
                        <p class="triple-column-text text-center m-0">
                            Email: <?php
                                    $term_key = "email";
                                    $settings = $managePost->getOptionsByKey($term_key);
                                    $email = explode(",", $settings['term_value']);
                                    foreach ($email as $key => $mail) {
                                        echo '<a title="'.$commonSeoString.'" alt="email" class="tamplate-orange-color" href="mailto:' . $mail . '">' . $mail . '</a><br>';
                                    }
                                    ?>
                        </p>
                    </div>
                </div>
            </div>   
            <div class="col-12 text-center">
                <a class="social-icon-widget-holder icon-has-hover" href="<?php $term_key = "facebook";
                    $settings = $managePost->getOptionsByKey($term_key);
                    echo $settings['term_value'];?>" style="color: rgb(208, 147, 106); font-size: 50px; margin: 0px 25px 0px 10px;">
                    <span class="icon-has-text-over"> facebook </span>
                    <span class="social-icon-widget fab fa-facebook-f"></span>
                </a>
                <a class="social-icon-widget-holder icon-has-hover" href="<?php $term_key = "instagram";
                    $settings = $managePost->getOptionsByKey($term_key);
                    echo $settings['term_value'];?>" style="color: rgb(208, 147, 106); font-size: 50px; margin: 0px 25px 0px 10px;">
                    <span class="icon-has-text-over"> instagram </span>
                    <span class="social-icon-widget fab fa-instagram"></span>
                </a>
                <a class="social-icon-widget-holder icon-has-hover" href="<?php $term_key = "twitter";
                    $settings = $managePost->getOptionsByKey($term_key);
                    echo $settings['term_value'];?>" style="color: rgb(208, 147, 106); font-size: 50px; margin: 0px 25px 0px 10px;">
                    <span class="icon-has-text-over">  twitter </span>
                    <span class="social-icon-widget fab fa-twitter"></span>
                </a>
                <a class="social-icon-widget-holder icon-has-hover" href="<?php $term_key = "linkedin";
                    $settings = $managePost->getOptionsByKey($term_key);
                    echo $settings['term_value'];?>" style="color: rgb(208, 147, 106); font-size: 50px; margin: 0px 25px 0px 10px;">
                    <span class="icon-has-text-over"> linkedin </span>
                    <span class="social-icon-widget fab fa-linkedin"></span>
                </a>
            </div>
            
            <div class="col-12 d-flex justify-content-center align-items-center mt-5">
                <div id="newsLetter" class="widget widget_search" style="width:380px">
                    <form id="subscribe" novalidate class="searchform w-100">
                        <label class="screen-reader-text">Search for:</label>
                        <div class="input-holder clearfix">
                            <input type="email" class="search-field bg-white border-0 subscribe form-control m-0" placeholder="Enter your email" id="subscribe-email" data-parsley-errors-container="#Email-errorBlock" required>
                            <button type="submit" class="search-submit bg-white border-0">
                                <span aria-hidden="true" class="right-arrow bi bi-arrow-right"></span>							
                            </button>
                        </div>
                        <div id="Email-errorBlock"></div>
                    </form>
                </div>
            </div>
            <!-- <div class="newsletter-form-two-columns mb-5 mt-5">
                <div class="left-column">
                    <form id="subscribe" novalidate>
                        <span class="form-control-wrap your-email">
                            <div class="input-group mb-3" style="box-shadow: 2px 2px 20px 0 rgba(208,147,106,.17);">
                                <input type="email" id="subscribe-email" class="form-control border-0 bg-white m-0 subscribe" style="border:0px!important;" placeholder="Enter your email" 
                                data-parsley-errors-container="#Email-errorBlock" aria-label="Enter your email" aria-describedby="basic-addon2" required>
                                <button type="submit" style="box-shadow: 2px 2px 20px 0 rgba(208,147,106,.17);" class="input-group-text bg-white border-0 rounded-0" id="basic-addon2"><i class="bi bi-arrow-right"></i></button>
                            </div>
                            <div id="Email-errorBlock"></div>
                        </span>
                    </form>
                </div>
            </div>

            -->

            <div class="pb-4 col-12 d-flex justify-content-center align-items-center">
                <p class="triple-column-text text-center m-0">
                    <a class="m-0" href="#">
                        &copy; <?php echo date('Y');?> TipsandToes. All Rights Reserved 
                    </a>
                </p>
            </div>

            <nav class="navbar navbar-expand bottom-0 py-4 border-top page-footer d-none" style="background-color: #FAF3ED; border-color: #d4a88a!important; color:#d4a88a">
                <ul class="navbar-nav mx-auto widget_nav_menu">
                    <li class="">
                        <a class=" mx-3" href="#">Home</a>
                    </li>
                    <li class="">
                        <a class=" mx-3" href="#">About</a>
                    </li>
                    <li class="">
                        <a class=" mx-3" href="#">Portfolio</a>
                    </li>
                    <li class="">
                        <a class=" mx-3" href="#">Blog</a>
                    </li>
                </ul>
            </nav>

        </div>
    </div>

</footer>