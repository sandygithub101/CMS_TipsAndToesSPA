<?php	
	include("../include/common.php");
	include_once("../libs/HelperClass.php");
	include_once("../libs/ManagePost.php");
	$helperClass =  new HelperClass();
	$managePost =  new ManagePost($conn,$clean,$helperClass);
	$displayMsg = "<table border=1 cellpadding=10>";
	$displayMsg .= "<tr> <th>Sr. No.</th> <th>Category</th> <th>Parent Post Id</th> <th>Parent Post Title</th> <th>Parent Assoc File</th> <th>Child Info</th> </tr>";
	$postInfo = array();
	$postid = 1;
	//var_dump($managePost->createPost($postData));exit; 
	
	$counter = 1;
	$termSql = "SELECT `term_id`,`name`  FROM `wp_terms` WHERE 1";
	$termRes = mysqli_query($conn,$termSql);
	while($term = mysqli_fetch_assoc($termRes))
	{  
		$taxoSql = "SELECT `term_taxonomy_id` FROM `wp_term_taxonomy` WHERE `term_id`  =  '".$term['term_id']."' ";
		$taxoRes = mysqli_query($conn,$taxoSql);
		while($taxonomy = mysqli_fetch_assoc($taxoRes)){  
			
			$termRelSql = "SELECT `object_id`   FROM `wp_term_relationships` WHERE `term_taxonomy_id` = '".$taxonomy['term_taxonomy_id']."'";
			$termRelRes = mysqli_query($conn,$termRelSql);
			while($termRelation = mysqli_fetch_assoc($termRelRes)){
				
				$parentSql = "SELECT *  FROM `wp_posts` WHERE `ID` = '".$termRelation["object_id"]."' ORDER BY `ID` DESC";
				$parentRes  = mysqli_query($conn,$parentSql);
				while($parent = mysqli_fetch_assoc($parentRes))
				{ 
					
					#Map the table fields
					$postInfo['post_title'] = $parent['post_title'];
					$postInfo['post_name'] = $parent['post_title']; 
					$postInfo['parent_post'] = $parent['post_parent'];
					$postInfo['post_content'] = $parent['post_content'];
					
					$postInfo['post_image'] = '';
					
					$postInfo['post_status'] = $parent['post_status'];
					$postInfo['post_priority'] = $parent['menu_order'];
					//var_dump($parent['post_mime_type'];
					if(!empty($parent['post_mime_type'])){
						$postInfo['content_type'] = $helperClass->getContentType($parent['post_mime_type'], 1); ; echo $postInfo['content_type'] ;  
					}
					else{
						$postInfo['content_type'] = 'descriptive';
					}
					$postInfo['post_slug'] = $parent['post_name'];
					if($parent['post_type'] == "post" || $parent['post_type'] == "page" || $parent['post_type'] == "attachment" ){
						$postInfo['post_type'] = $parent['post_type'];
					}
					else if($parent['post_type'] == "post" ){
						$postInfo['post_type'] = 'other';
					}
					//$postInfo['guid'] = $parent['content_link'];
					$parentId = $managePost->createPost($postInfo);
					if($parentId == false){
						echo "Not Inserted";exit;
					}
					else{
						
						$fileAttachSql = "SELECT `meta_value` FROM `wp_postmeta` WHERE `post_id` = '".$parent['ID']."' AND `meta_key` = '_wp_attached_file' ";
						$fileAttachRes = mysqli_query($conn,$fileAttachSql);
						//$fileAttach = mysqli_fetch_assoc($fileAttachRes);
						
						
						
						$displayMsg .='<tr>';
						$displayMsg .='<td>'.$counter++.'</td>';
						$displayMsg .='<td>'.$term['name'].'</td>';
						$displayMsg .='<td>'.$parent['ID'].'</td>';
						$displayMsg .='<td>'.$parent['post_title'].'</td>'; 
						
						while($fileAttach = mysqli_fetch_assoc($fileAttachRes)){
							$displayMsg .= '<td>'.$fileAttach['meta_value'].'</td>';
							if($postInfo['post_type'] != "other"){
								$fromDir = getcwd()."prev_backup2/".$fileAttach['meta_value'];
								$newName= getcwd().str_replace("/","-",$fileAttach['meta_value']);
								$toDir = "uploads/".$postInfo['post_type']."/".$postInfo['content_type']."/".$newName;
								if(!copy($fromDir, $toDir)){
									echo "failed to copy - ". $fromDir;exit;
								}
							}
						}
						
						$displayMsg .='<td>';
						
						$childSql = "SELECT *  FROM `wp_posts` WHERE `post_parent` = '".$parent['ID']."'  ORDER BY `ID` DESC";
						//echo $childSql;
						$childRes = mysqli_query($conn,$childSql);
						if($childRes->num_rows > 0 ){
							while($child = mysqli_fetch_assoc($childRes)){
								
								#Map the table fields
								$postInfo['post_title'] = $child['post_title'];
								$postInfo['post_name'] = $child['post_title']; 
								$postInfo['parent_post'] = $child['post_parent'];
								$postInfo['post_content'] = $child['post_content'];
								
								$postInfo['post_image'] = '';
								
								$postInfo['post_status'] = $child['post_status'];
								$postInfo['post_priority'] = $child['menu_order'];
								//var_dump($child['post_mime_type'];
								if(!empty($child['post_mime_type'])){
									$postInfo['content_type'] = $helperClass->getContentType($child['post_mime_type'], 1); ; //echo $postInfo['content_type'] ;  
								}
								else{
									$postInfo['content_type'] = 'descriptive';
								}
								$postInfo['post_slug'] = $child['post_name'];
								if($child['post_type'] == "post" || $child['post_type'] == "page" || $child['post_type'] == "attachment" ){
									$postInfo['post_type'] = $child['post_type'];
								}
								else if($child['post_type'] == "post" ){
									$postInfo['post_type'] = 'other';
								}
								
								//$postInfo['guid'] = $parent['content_link'];
								$childId = $managePost->createPost($postInfo);
								if($childId > 0){
									$displayMsg .= '<table border=1 cellpadding=10>';
									$displayMsg .='<tr>';
									$displayMsg .='<td>'.$counter++.'</td>';
									$displayMsg .='<td>'.$term['name'].'</td>';
									$displayMsg .='<td>'.$parent['ID'].'</td>'; 
									$displayMsg .='<td>'.$child['ID'].'</td>';
									$displayMsg .='<td>'.$child['post_title'].'</td>';
									
									
									$fileAttachSql = "SELECT `meta_value` FROM `wp_postmeta` WHERE `post_id` = '".$child['ID']."' AND `meta_key` = '_wp_attached_file' ";
									$fileAttachRes = mysqli_query($conn,$fileAttachSql);
									
									while($fileAttach = mysqli_fetch_assoc($fileAttachRes)){
										$displayMsg .= '<td>'.$fileAttach['meta_value'].'</td>';
										if($postInfo['post_type'] != "other"){
											$fromDir = getcwd()."prev_backup2/".$fileAttach['meta_value'];
											$newName= getcwd().str_replace("/","-",$fileAttach['meta_value']);
											$toDir = "uploads/".$postInfo['post_type']."/".$postInfo['content_type']."/".$newName;
											if(!copy($fromDir, $toDir)){
												echo "failed to copy - ". $fromDir;exit;
											}
										}
									}
									
									$displayMsg .='</tr>';
									$displayMsg .='</table>';
								}
								else{
									$displayMsg .='No Associated Child Post File';
								}
							}
							}
							else{
								$displayMsg .='no child post';
								}
								}
								$displayMsg .='</td>';
								$displayMsg .='</tr>'; 
				}
			}
			}
								}
								$displayMsg .= "</table>	";
								echo $displayMsg;
?>	
<?php 
	/*	
		//List of all possible  mime-type
		define('APACHE_MIME_TYPES_URL','http://svn.apache.org/repos/asf/httpd/httpd/trunk/docs/conf/mime.types');
		
		function generateUpToDateMimeArray($url){
		$s=array();
		foreach(@explode("\n",@file_get_contents($url))as $x)
        if(isset($x[0])&&$x[0]!=='#'&&preg_match_all('#([^\s]+)#',$x,$out)&&isset($out[1])&&($c=count($out[1]))>1)
		for($i=1;$i<$c;$i++)
		//$s[]='&nbsp;&nbsp;&nbsp;\''.$out[1][$i].'\' => \''.$out[1][0].'\'';
		$s[$out[1][$i]]= $out[1][0];
		//return  @sort($s)?'$mime_types = array(<br />'.implode($s,',<br />').'<br />);':false;
		return $s;
		}
		$fileTypes = array();
		$types =  generateUpToDateMimeArray(APACHE_MIME_TYPES_URL);
		//	echo ($types);exit;
		
		foreach($types as $key => $values){
		$temp = explode("/",$values);
		//var_dump($temp);
		array_push( $fileTypes, $temp[0] ); 
		}
		//var_dump(array_unique($fileTypes));exit;
	*/
?>

