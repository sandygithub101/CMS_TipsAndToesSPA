<form name="audio_form" id="audio_form" action="" method="post" enctype="multipart/form-data">
	<fieldset>
		<label>Audio File:</label>
		<input name="audio_file" id="audio_file" type="file"/>
		<input type="submit" name="Submit" id="Submit" value="Submit"/>
	</fieldset>
</form>

Create one blank folder names "Audios" in your project to save audio files.

After Submitting form page will be redirect to same page.We can check file type using below:

<?php
	
	if(isset($_POST['Submit']))
	{
		$file_name = $_FILES['audio_file']['name'];
		//var_dump($file_name); exit;
		if($_FILES['audio_file']['type']=='mpeg' || $_FILES['audio_file']['type']=='mpeg3' || $_FILES['audio_file']['type']=='x-mpeg3' || $_FILES['audio_file']['type']=='mp3' || $_FILES['audio_file']['type']=='x-wav' || $_FILES['audio_file']['type']=='wav')
		{ 
			$new_file_name=$_FILES['audio_file']['name'];
			
			// Where the file is going to be placed
			$target_path = "Audios/".$new_file_name;
			
			//target path where u want to store file.
			
			//following function will move uploaded file to audios folder. 
			if(move_uploaded_file($_FILES['audio_file']['tmp_name'], $target_path)) {
				
			
			}
				
		}
		$sql="INSERT INTO login (audio) VALUES ('$file_name')";
				echo $sql; exit;
	}
	
?>