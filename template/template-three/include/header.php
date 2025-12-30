   <header id="header" class="fixed-top header-transparent">
    <div class="container d-flex align-items-center justify-content-between">

      <div class="logo">
        <h1 class="text-light d-none"><a href="<?php echo $url; ?>index.php"><span><?php echo $title; ?></span></a></h1>
        <!-- Uncomment below if you prefer to use an image logo -->
        <?php
        $term_key = "logo";
        $settings = $managePost->getOptionsByKey($term_key);
        ?>
        <a href="<?php echo $url; ?>index.php" class=" p-3"><img src="<?php echo $url; ?>assets/img/<?php echo $settings['term_value']; ?>" alt="Dr. Arun Gupta" class="img-fluid"></a>
    </div>

    <nav id="navbar" class="navbar">
      <?php
      $sqlMenu = "SELECT * FROM `cms_options` WHERE `term_category` = 'block' AND `term_extra_value`=1 AND `term_sub_category`='navbar_main' ORDER BY `id` DESC LIMIT 0,1";
      $resultMenu = $conn->query($sqlMenu);
      if ($resultMenu->num_rows > 0) {
        $menu = $resultMenu->fetch_assoc();
        $mainManue = json_decode($menu['term_value'], true);
        $showMenu = $menu['term_extra_value'];
    }
    if ($showMenu == 1) {
    //var_dump($mainManue[1]['children']);exit;
      ?>
        <ul>
      <?php
        for ($x = 0; $x < sizeof($mainManue); $x++) {
            if (array_key_exists("children", $mainManue[$x])) {
                ?>
              
                 <li class="dropdown"><a title="<?php echo $mainManue[$x]['text']; ?>" alt="<?php echo $mainManue[$x]['text']; ?>" href=""><i class="<?php echo $mainManue[$x]['icon']; ?>"></i><span>&nbsp;<?php echo $mainManue[$x]['text']; ?></span> <i class="bi bi-chevron-down"></i></a>
                    <ul>
                  <?php
                  foreach ($mainManue[$x]['children'] as $value) {
                    ?>
                        <a href="<?php echo $value['href']; ?>" title="<?php echo $value['text']; ?>" alt="<?php echo $value['text']; ?>"><i class="<?php echo $value['icon']; ?>"></i>&nbsp;<?php echo $value['text']; ?></a>
                    <?php
                }
                ?>
                </ul>
            </li>
        
        <?php
    } else {
        ?> 
         <li><a class="nav-link scrollto" href="<?php echo $mainManue[$x]['href']; ?>" title="<?php echo $mainManue[$x]['text']; ?>" alt="<?php echo $mainManue[$x]['text']; ?>"><i class="<?php echo $mainManue[$x]['icon']; ?>"></i>&nbsp;<?php echo $mainManue[$x]['text']; ?></a>
         </li> 
     <?php
 }
}
?>
</ul>
 <i class="bi bi-list mobile-nav-toggle"></i>
<?php
} else {
    ?>
    <ul>
      <li><a class="nav-link scrollto active" href="<?php echo $url; ?>index.php">Home</a></li>
      <li><a class="nav-link scrollto" href="<?php echo $url; ?>about-us">About Us</a></li>
      <li><a class="nav-link scrollto" href="<?php echo $url; ?>services">Services</a></li>
      <li class="dropdown"><a href=""><span>Gallery</span> <i class="bi bi-chevron-down"></i></a>
        <ul>
          <li><a href="gallery">Photo Gallery</a></li>
      </ul>
  </li>
  <li><a class="nav-link scrollto" href="<?php echo $url; ?>team">Team</a></li>
  <li><a class="nav-link scrollto" href="<?php echo $url; ?>contact-us">Contact</a></li>
</ul>
<i class="bi bi-list mobile-nav-toggle"></i>
<?php
}
?>
</nav><!-- .navbar -->

</div>
</header>