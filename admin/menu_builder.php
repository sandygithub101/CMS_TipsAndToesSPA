<?php	
include("../include/common.php");
$title=$adminTitle;
$keywords= "";
$description= "";
$pageImage= "";
$id = base64_decode($_REQUEST['id']);
	$sql="SELECT * FROM `menu_builder`  WHERE `id`='".$id."'";
	//echo $sql;
	$result = $conn->query($sql); 
	if ($result->num_rows > 0) { 
		$row = $result->fetch_assoc();
		$term_key = $row['term_key'];
		$menue_id = $row['id'];
		$menu_activation = $row['term_extra_value'];
	} 
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<?php include("include/common_meta.php"); ?>

	<!-- Custom styles for this template-->
	<?php include("include/common_css.php"); ?>
</head>

<body id="page-top">

	<?php include("include/nav_bar.php"); ?>

	<div id="wrapper">

		<?php include("include/side_bar.php"); ?>

		<div id="content-wrapper"> 
			<div class="container"> 
				<div class="bg-white p-4">
					<div class="row">
						<div class="col-md-12 ">
							<center><h1 class="font-weight-bold">Build Menu</h1></center>
						</div> 
						<div class="col-md-6">
						 <div class="card border-primary mb-3">
						<div class="card-header bg-secondary text-white">Edit Specific Menu</div>
							<div class="card-body">
						<form id="frmEdit" class="form-horizontal">
					<div class="form-group">
						<label for="text">Text</label>
																	<div class="input-group">
																		<input type="text" class="form-control item-menu" name="text" id="text" placeholder="Text">
																		<div class="input-group-append">
																			<button type="button" id="myEditor_icon" class="btn btn-outline-secondary"></button>
																		</div>
																	</div>
																	<input type="hidden" name="icon" class="item-menu">
																</div>
																<div class="form-group">
																	<label for="href">Link-To URL</label>
																	<input type="text" class="form-control item-menu" id="href" name="href" placeholder="URL">
																</div>
																<div class="form-group">
																	<label for="medialUrl">Media Link (optional)</label>
																	<input type="text" class="form-control item-menu" id="medialUrl" name="medialUrl" placeholder="Full Link to Media URL">
																</div>
																<div class="form-group">
																	<label for="target">Target</label>
																	<select name="target" id="target" class="form-control item-menu">
																		<option value="_self">Self</option>
																		<option value="_blank">Blank</option>
																		<option value="_top">Top</option>
																	</select>
																</div>
																
																<div class="form-group"> 
																	<label for="title">Tooltip Text/Description</label>
																	<textarea class="form-control item-menu d-none" name="title" id="title"></textarea>
																	<br>
																	<textarea class="form-ocntrol  ckeditor" name="title1" id="title1"></textarea>
																	
																</div>
																
															</form>
														</div>
														<div class="card-footer">
															<button type="button" id="btnUpdate" class="btn btn-primary" disabled><i class="fas fa-sync-alt"></i> Update</button>
															<button type="button" id="btnAdd" class="btn btn-success"><i class="fas fa-plus"></i> Add</button>
														</div>
													</div>
												</div>
						<div class="col-md-6">
							<div class="card mb-3">
								<div class="card-header"><h5 class="float-left">Menu<i class="fas fa-list-ul mx-2"></i></h5>
									<div class="float-right">
										<button id="btnReload" type="button" class="btn btn-outline-secondary">
											<i class="fa fa-play"></i> Load Data</button>
										</div>
									</div>
									<div class="card-body">
										<ul id="myEditor" class="sortableLists list-group">
									

										
										</ul>
									</div>
								</div> 
								<form method="post" id="menu_form" action="source/insert_menu.php">
									<div class="card d-none"> 
										<div class="card-body">
											<div class="form-group">
												<textarea id="out" class="form-control" name="nav_menu" cols="50" rows="10"></textarea>
											</div>
											<input type="hidden" id="menu_id" name="menu_id" value="<?php echo base64_decode($_GET['id']);?>">
										</div> 
									</div>
									<center><button type="button" id="btnOutput" class="btn d-none btn-md btn-primary mt-2">Submit</button></center>
								</form>
							</div>
						</div> 
					</div>
					<div class="clearfix"></div> 
				</div>
			</div>
			<!-- /.container-fluid -->	
			
		</div>
		<!-- /.content-wrapper -->
		<!-- /#wrapper -->
		
		
		<!-- Custom scripts for all pages-->
		
		
		<?php include("include/add_media_filter.php"); ?>
		<?php include("include/common_js.php"); ?>
		<script src="//cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.0/clipboard.min.js"></script>
		<?php include("include/footer.php"); ?>
		<script>
			var arrayjson = "";
				var descData = "";
				var term_key = "";
				var editor ;

			toastr.options = {
				"closeButton": true,
				"debug": false,
				"newestOnTop": false,
				"progressBar": false,
				"positionClass": "toast-top-right",
				"preventDuplicates": false,
				"onclick": null,
				"showDuration": "300",
				"hideDuration": "1000",
				"timeOut": "5000",
				"extendedTimeOut": "1000",
				"showEasing": "swing",
				"hideEasing": "linear",
				"showMethod": "fadeIn",
				"hideMethod": "fadeOut"
			} 			
			CKEDITOR.config.allowedContent = true;
			CKEDITOR.config.htmlEncodeOutput = true;
			CKEDITOR.config.disallowedContent = 'script; *[on*]';
			CKEDITOR.on('instanceReady', function(ev) {
				
				// Ends self closing tags the HTML4 way, like <br>.
				ev.editor.dataProcessor.htmlFilter.addRules({
					elements: {
						$: function(element) {
							// Output dimensions of images as width and height
							if (element.name == 'img') {
								var style = element.attributes.style;
								
								if (style) {
									// Get the width from the style.
									var match = /(?:^|\s)width\s*:\s*(\d+)px/i.exec(style),
									width = match && match[1];
									
									// Get the height from the style.
									match = /(?:^|\s)height\s*:\s*(\d+)px/i.exec(style);
									var height = match && match[1];
									
									// Get the float from the style.
									match = /(?:^|\s)float\s*:\s*(\w+)/i.exec(style);
									var float = match && match[1];
									
									if (width) {
										element.attributes.style = element.attributes.style.replace(/(?:^|\s)width\s*:\s*(\d+)px;?/i, '');
										element.attributes.width = width;
									}
									
									if (height) {
										element.attributes.style = element.attributes.style.replace(/(?:^|\s)height\s*:\s*(\d+)px;?/i, '');
										element.attributes.height = height;
									}
									if (float) {
										element.attributes.style = element.attributes.style.replace(/(?:^|\s)float\s*:\s*(\w+)/i, '');
										element.attributes.align = float;
									}
									
								}
							}
							
							if (!element.attributes.style) delete element.attributes.style;
							
							return element;
						}
					}
				});
			});
			
			

			$(document).ready(function () {
				/* =============== DEMO =============== */
				// menu items

				// icon picker options
				var iconPickerOptions = {searchText: "Search...", labelHeader: "{0}/{1}"};
				// sortable list options
				var sortableListOptions = {
					placeholderCss: {'background-color': "#cccccc"}

					
				};
				
				editor = new MenuEditor('myEditor', {listOptions: sortableListOptions, iconPicker: iconPickerOptions});
				editor.setForm($('#frmEdit'));
				editor.setUpdateButton($('#btnUpdate'));
				 
				

				$('#btnReload').on('click', function (){
					menu_id = $("#menu_id").val();
					$.ajax({
						type: "POST",
						url: "ajax/preload_data.php",
						data: { 
							menu_id: menu_id,
						},
						success: function(result) {
							 // arrayjson = result;
							// editor.setData(arrayjson);
							// alert(result.length); 
							if(result == 1){
									$("#myEditor").html('<h3 class="alert alert-warning">Please add atleast one block item. </h3>');
									$('#btnOutput').addClass("d-none");
									//toastr.info('no menu found');
								}
								else{
								$('#btnOutput').removeClass("d-none");
								// Command: toastr["warning"]("No previous menu was uploded.") 
								arrayjson = result;
								editor.setData(arrayjson);
							}
						},
					}); 
				});
				
				$("#myEditor").on('click','a.btnEdit', function () {
					//alert('btnEdit');
					//$('#title').val();
					
					setTimeout(function(){ $('#title').trigger("click"); }, 100);
				});

 

				$("#myEditor").on('click','a.btnRemove', function () {
					//alert('btnEdit');
					//$('#title').val();
					if(editor.getString() == "" || editor.getString() == "[]"){
						$("#myEditor").html('<h3 class="alert alert-warning">Please add atleast one block item. </h3>');
						$('#btnOutput').addClass("d-none");
					}
					else{
						alert(editor.getString());
					}
					//setTimeout(function(){ $('#title').trigger("click"); }, 100);
				});
				
				
				$('#btnOutput').on('click', function () {
					var str = editor.getString();
					$("#out").text(str);

					//arrayjson = $('textarea#out').val();
					if(str != "" && str !="[]")
					{
						$("#menu_form").submit();
					}
					else{
						toastr.error('Block items cannot be empty. Please add atleast one block item.');
						//alert("empty_menu_item");
					}
				});
				$('#title').on('keyup keypress click change', function(e) {
					//alert("trigerred title");
					descData =  decodeURI($(this).val());
					CKEDITOR.instances.title1.setData(descData);
				});
				
				CKEDITOR.instances.title1.on('change', function(e) {
					//alert("trigerred title1"); 
					setTimeout(function(){ 
						$('#title').val( encodeURI(CKEDITOR.instances.title1.getData()));
					}, 100);
				});
				
				$("#btnUpdate").click(function(){
					$('#btnOutput').removeClass("d-none");
					editor.update();
					
				});
				
				$('#btnAdd').click(function(){
					//$('#myEditor').empty();
					$('#btnOutput').removeClass("d-none");
					editor.add();
					setTimeout(function(){ CKEDITOR.instances.title1.setData(); }, 100);
					//instance.add();
					//alert(editor);
					
				});
				/* ====================================== */
				
				/** PAGE ELEMENTS **/
					$('[data-toggle="tooltip"]').tooltip();
					$.getJSON( "https://api.github.com/repos/davicotico/jQuery-Menu-Editor", function( data ) {
						$('#btnStars').html(data.stargazers_count);
						$('#btnForks').html(data.forks_count);
					});

				$('#btnReload').trigger('click');

				});
				
				
				
			</script>
</body>

</html>		

 <?php
											//$formKeyword=base64_decode($_GET['id']);
											//$sqlone="SELECT * FROM `cms_options`  WHERE  `id`='".$formKeyword."'";
											//$result=$conn->query($sqlone);
											//while ($row = mysqli_fetch_assoc($result)) 
											
												//echo "<pre>";
												//print_r($row);

												//echo "</pre>";
											//}
										?>																																																				