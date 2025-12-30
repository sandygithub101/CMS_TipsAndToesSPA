						<form action="source/template_data.php" method="post" enctype="multipart/form-data">
							<?php

							if (isset($_GET["status"])) {
								$status = $_GET["status"];
								if ($status == 1) {?>
									<div class="alert alert-info alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										Inserted Successfully.
									</div>
									<?php
								} elseif ($status == 2) {?>
									<div class="alert alert-warning alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										Sorry, only JPG, JPEG, PNG & GIF files are allowed.
									</div>
								<?php	} elseif ($status == 4) {?>
									<div class="alert alert-warning alert-dismissible">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										Sorry, there was an error uploading your file.
									</div>
								<?php	}
							}
							?>
							<div class="spacer20"></div>
							<div class="bg-white p-5">
								<center><h1>Manage Template Content</h1></center>
								<hr>
								<div class="row">
									<?php $sql = "SELECT * FROM `cms_options`";
									$result = mysqli_query($conn, $sql);
									$formValue = array();
									while ($data = $result->fetch_assoc()) {
										array_push($formValue, $data['term_value']);
									}
//echo "<pre>";
//var_dump($formValue);
//echo "</pre>";
									?> 
										<div class="col-md-12">
											<div class="form-group">
												<label>Address</label>
												<textarea name="address"  class="form-control ckeditor"><?php echo $address['term_value']; ?></textarea>
											</div>
										</div> 
										<div class="col-md-12">
											<div class="form-group">
												<label>Website Description </label>
												<textarea name="description" class="form-control ckeditor"><?php echo $description['term_value']; ?></textarea>
											</div>
										</div> 

										<div class="col-md-12">
											<div class="form-group">
												<label>Welcome Message</label>
												<input type="text" name="welcome_msg" value="<?php echo $welcome_msg['term_value']; ?>" class="form-control">
											</div>
										</div> 
										<div class="col-md-6">
											<div class="form-group">
												<label>Welcome Sub Message</label>
												<input type="text" name="welcome_sub_msg" value="<?php echo $welcome_sub_msg['term_value']; ?>" class="form-control">
											</div>
										</div> <div class="col-md-6">
											<div class="form-group">
												<label>Main Tag Line </label>
												<input type="text" name="main_tag_line" value="<?php echo $main_tag_line['term_value']; ?>" class="form-control">
											</div>
										</div> 

									<div class="col-md-6">
										<div class="form-group">
											<label>Phone No (Seprated by Comma [,] ) </label>
											<input type="text" placeholder="For Ex: Mob1, Mob2" name="phone[]" class="form-control" value="<?php echo $phone['term_value']; ?>">
										</div>
									</div>

									<div class="col-md-6">
										<div class="form-group">
											<label>Email (Seprated by Comma [,] )</label>
											<input type="text" placeholder="For Ex: email1, email2"  name="email[]" value="<?php echo $email['term_value']; ?>"  class="form-control"  />
										</div>
									</div>


									<div class="col-md-6">
										<div class="form-group">
											<label>Twitter </label>
											<input type="url" name="twitter" value="<?php echo $twitter['term_value']; ?>" class="form-control" />
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Facebook </label>
											<input type="url" name="facebook" value="<?php echo $facebook['term_value']; ?>" class="form-control" />
										</div>
									</div>


									<div class="col-md-6">
										<div class="form-group">
											<label>Linkedin </label>
											<input type="url" name="linkedin" value="<?php echo $linkedin['term_value']; ?>" class="form-control"  />
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Instagram </label>
											<input type="url" name="instagram" value="<?php echo $instagram['term_value']; ?>" class="form-control"  />
										</div>
									</div>

									<div class="col-md-6">
										<div class="form-group">
											<label>WhatsApp</label>
											<input type="url" name="whatsapp" value="<?php echo $whatsapp['term_value']; ?>" class="form-control"  />
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Telegram </label>
											<input type="url" name="telegram" value="<?php echo $telegram['term_value']; ?>" class="form-control"  />
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Google </label>
											<input type="url" name="google" value="<?php echo $google['term_value']; ?>" class="form-control"  />
										</div>
									</div>

									<div class="col-md-6">
										<div class="form-group">
											<label>Main Video YouTube Link </label>
											<input type="url" name="main_video_link" value="<?php echo $main_video_link['term_value']; ?>" class="form-control"  />
										</div>
									</div>

									<div class="col-md-6">
										<div class="form-group">
											<label>Website Title </label>
											<input type="text" name="page_title" value="<?php echo $page_title['term_value']; ?>" class="form-control"  />
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Website Keyword </label>
											<input type="text" name="keyword" value="<?php echo $keyword['term_value']; ?>" class="form-control"  />
										</div>
									</div>

									<div class="col-md-6">
										<div class="form-group">
											<label>Display Content Block One</label>
											<textarea name="display_content_one" class="form-control ckeditor"><?php echo $display_content_one['term_value']; ?></textarea>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Display Content Block Two</label>
											<textarea name="display_content_two" class="form-control ckeditor"><?php echo $display_content_two['term_value']; ?></textarea>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Inner Page Content Filler First</label>
											<textarea name="inner_page_content_fill_first" class="form-control ckeditor"><?php echo $inner_page_content_fill_first['term_value']; ?></textarea>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Inner Page Content Filler First</label>
											<textarea name="inner_page_content_fill_two" class="form-control ckeditor"><?php echo $inner_page_content_fill_two['term_value']; ?></textarea>
										</div>
									</div>
									<div class="col-md-12">
										<div class="form-group">
											<label>Display Content Block Three</label>
											<textarea name="display_content_three" class="form-control ckeditor"><?php echo $display_content_three['term_value']; ?></textarea>
										</div>
									</div>


									<div class="col-md-6">
										<div class="form-group">
											<label>Upload Content Block Two Image</label>
											<input type="file" name="block_two_image" value="" class="form-control">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Previous Image</label><br>
											<?php if ($block_two_image['term_value'] == "") {
												echo "<center><b>No-image</b></center>";
											} else {
												echo "<img style='height:80px;width:250px' src='" . $url . "assets/img/" . $block_two_image['term_value'] . "' >";
											}?> 
										</div>
									</div>

									<div class="col-md-6">
										<div class="form-group">
											<label>Upload Logo</label>
											<input type="file" name="logo" value="" class="form-control">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Previous Logo</label><br>
											<?php if ($formValue[16] == "") {
												echo "<center><b>No-Logo</b></center>";
											} else {
												echo "<img style='height:80px;width:250px' src='" . $url . "assets/img/" . $logo['term_value'] . "' >";
											}?> 
										</div>
									</div>


									<!----<div class="col-md-12">
										<div class="form-group">
											<label>Marquee heading</label><br>
											<textarea class="form-control ckeditor" name="marquee"><?php #echo $marquee['term_value']; ?></textarea>
										</div>
									</div>---->


									<div class="col-md-12">
										<div class="form-group">
											<label>Embed Map</label>
											<textarea class="form-control" name="map"><?php echo $map['term_value']; ?></textarea>
										</div>
									</div>
									<div class="12">
										<div class="form-group">
											<input type="submit" name="submit" class="form-control btn btn-primary" value="Update">
										</div>
									</div>
								</div>
							</form>