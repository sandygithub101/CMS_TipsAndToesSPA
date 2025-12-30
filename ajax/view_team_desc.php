
<?php
if(isset($_POST['team_post_id'])){
  $team_post_id = $_POST['team_post_id'];
  $sqlCatId = "SELECT * FROM `manage_post` WHERE `post_id` = '".$team_post_id."' "; 
  $resultCatId = $conn->query($sqlCatId);
  if ($resultCatId->num_rows > 0) {
    $row = $resultCatId->fetch_assoc();
    ?>
    <p><?php echo $row['post_content']; ?></p>
    <?php
  }else{
    ?>
   <p> Details Not Avaliable</p>
        <?php
  }
}
?>