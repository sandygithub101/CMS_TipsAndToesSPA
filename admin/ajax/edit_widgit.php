<?php
	include("../../include/common.php");
	if(isset($_POST['widget_edit_Id']))
	{
	$id=$_POST['widget_edit_Id'];
		$sql = "SELECT `id`, `term_key`, `term_value`, `term_extra_value`, `term_category`, `date_time` FROM `cms_options` WHERE `id`='".$id."'";
		$result = $conn->query($sql); 
		if ($result->num_rows > 0)
		{ 
			$row = $result->fetch_assoc();
			$term_extra_value = $row['term_extra_value'];
			$term_value = $row['term_value'];
			$term_category = $row['term_category'];
			$widget_id = $row['id'];
		?>
		<form method="post" action="source/insert_widgets.php" enctype="multipart/form-data">
			<div class="form-group">
				<label>Title</label>
				<input class="form-control" type="text" value="<?php echo $term_extra_value;?>" name="title">
			</div>
			<div class="form-group">
				<label>Add (Html/Css/javascript)</label>
				<textarea class="form-control" type="text" row="10" name="term_value"><?php echo $term_value;?></textarea>
			</div> 
			<input type="hidden" value="<?php echo $widget_id;?>" name="widget_id">
			<input type="hidden" value="<?php echo $term_category;?>" name="term_category">
			<input type="submit" name="submit" class="btn-primary btn-sm btn float-right ml-2" value="Submit">
			<button type="button" class="btn btn-danger btn-sm float-right" data-dismiss="modal">Close</button>
		</form>
		<?php
		}
	}
?>