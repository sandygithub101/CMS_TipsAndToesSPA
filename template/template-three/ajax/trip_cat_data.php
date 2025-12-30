<?php
if(isset($_POST['trip_category'])){
  $trip_category = $_POST['trip_category'];
  $sqlCatId = "SELECT * FROM `manage_post` WHERE `category_id` = (".$trip_category.") AND (`post_type`='post') ";
  $resultCatId = $conn->query($sqlCatId);
  if ($resultCatId->num_rows > 0) {
    ?>
    <div class="form-group">
          <label>Trip Itinerary</label>
          <select class="form-control" id="trip_itinerary" name="trip_itinerary">
             <option value="">--Select--</option> 
    <?php
    while($rowCatId = $resultCatId->fetch_assoc()) {
      ?>
            <option value="<?php echo $rowCatId['post_id']?>"><?php echo $rowCatId['post_name']?></option> 
        <?php
    }
    ?>
     </select>
        </div> 
    <?php
  }else{
    ?>
    <div class="form-group">
          <label>Trip Itinerary</label>
          <select class="form-control" id="trip_itinerary" name="trip_itinerary">
             <option value="">No trip itinerary found</option> 
              </select>
        </div> 
        <?php
  }
}
?>