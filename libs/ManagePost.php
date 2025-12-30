<?php
class ManagePost
{
    public $conn;
    public $supportLib;
    public $clean;

    public function __construct($conn, $clean, $supportLib)
    {

        $this->conn = $conn;
        $this->clean = $clean;
        $this->supportLib = $supportLib;

    }

    public function createPost($postData)
    {
        if (!is_array($postData)) {
            return false;
        }

        $post_name = ($postData['post_name']);
        $post_title = ($postData['post_title']);
        $parent_post = ($postData['parent_post']);

        /*
        if($postData['post_slug'] =='jal-shakti-abhiyan'){
        $post_content=$postData['post_content']."#tzi#1#tzi#".$post_title;
        var_dump($post_content);exit;
        }
        else{
        $post_content=($postData['post_content']);
        }
         */

        $post_content = ($postData['post_content']);
        $post_priority = ($postData['post_priority']);
        if ($postData['post_status'] == "publish" || $postData['post_status'] == "inherit") {
            $post_status = 1;
        } else if ($postData['post_status'] == "draft" || $postData['post_status'] == "auto-draft" || $postData['post_status'] == "trash" || $postData['post_status'] == "deleted") {
            $post_status = 0;
        }
        $content_type = ($postData['content_type']);
        $post_type = ($postData['post_type']);
        $post_slug = ($postData['post_slug']);
        $wp_post_id = ($postData['wp_post_id']);
        $category_id = ($postData['category_id']);

        $filename = '';
        $content_link = '';
        //    $post_type = '';

        $sql = "INSERT INTO `manage_post`(`post_name`, `post_title`, `parent_post`, `post_content`, `post_image`, `post_status`, `post_priority`, `content_type`,`post_type`,`content_link`,`slug`,`wp_post_id`,`category_id`)
			VALUES ('" . $post_name . "','" . $post_title . "','" . $parent_post . "','" . $post_content . "','" . $filename . "','" . $post_status . "','" . $post_priority . "','" . $content_type . "','" . $post_type . "','" . $content_link . "','" . $post_slug . "','" . $wp_post_id . "','" . $category_id . "')";

        //    echo $sql;exit;
        $result = mysqli_query($this->conn, $sql);
        if ($result == true) {
            $last_id = $this->conn->insert_id;
            return $last_id;
        } else {
            return false;
        }
    }

    public function updatePost($colName, $postData, $postid)
    { // $postid should base64 encoded
        if (!is_array($postData)) {
            return false;
        }
        foreach ($postData as $key => $value) {
            $sql = "UPDATE `manage_post` SET  `" . $colName . "` = '" . $value . "' WHERE `post_id` = '" . $postid . "'";
            $result = mysqli_query($this->conn, $sql);
            if ($result == false) {
                //echo $sql;
                return false;
            }

        }
        return true;
    }

    public function getPost($postid)
    { // $postid should base64 encoded
        if (!is_array($postData)) {
            return false;
        }
        //return $postData/false
    }

    public function deletePost($postid)
    { // $postid should base64 encoded
        if (!is_array($postData)) {
            return false;
        }

        //return true/false
    }

    /*FOR TEMPLATE PURPOSE*/

    public function getCategoryId($category_slug)
    {
        $return = false;
        $sql = "SELECT `category_id` FROM `page_category` WHERE `category_slug` = '" . $category_slug . "' ";
        //echo $sql;
        $result = $this->conn->query($sql);
        if ($result->num_rows == 1) {
            $data = $result->fetch_assoc();
            $return = $data['category_id'];
        }
        return $return;
    }

    public function getSubCategoryInfoBycCatId($category_id,$limit="")
    {
        $return = false;
        $temp = array();
        $sql = "SELECT `category_id`,`category_name`,`category_slug`,`category_description`,`cat_img`,`category_priority` FROM `page_category` WHERE `parent_category` = '" . $category_id . "' ORDER BY `category_priority` ASC";
        //echo $sql;
        if (!empty($limit) || $limit != 0) {
            $sql .= " LIMIT " . $limit . " ";
        }

        $result = $this->conn->query($sql);
        if ($result->num_rows > 0) {
            while ($resultInfo = $result->fetch_assoc()) {
                array_push($temp, $resultInfo);
            }
            $return = $temp;
        }
        return $return;
    }

    public function getCategorySlug($category_id)
    {
        $return = false;
        $sql = "SELECT `category_slug` FROM `page_category` WHERE `category_id` = '" . $category_id . "' ";
        $result = $this->conn->query($sql);
        if ($result->num_rows == 1) {
            $data = $result->fetch_assoc();
            $return = $data['category_slug'];
        }
        return $return;
    }

    public function getCategoryInfoBySlug($category_slug)
    {
        $return = false;
        if (WEB_LANG == "en") {
            $colmunsForlang = "`category_id`,`category_name`, `category_slug`, `category_description`, `template_type`, `cat_img`";
        } else {
            $colmunsForlang = "`category_id`,`category_name`, `category_slug`, `category_description`, `template_type`, `cat_img`";
        }
        $sql = "SELECT " . $colmunsForlang . " FROM `page_category` WHERE `category_slug` = '" . $category_slug . "' ";
        //echo $sql;exit;
        $result = $this->conn->query($sql);
        if ($result->num_rows == 1) {
            $data = $result->fetch_assoc();
            $return = $data;
        }
        return $return;
    }

    public function getCategoryIdByExtraInfo($extra_info)
    {
        $return = false;
        if (WEB_LANG == "en") {
            $colmunsForlang = "`category_name`, `category_slug`, `category_description`, `template_type`, `cat_img`";
        } else {
            $colmunsForlang = "`category_id`, `category_name`, `category_slug`, `category_description`, `category_priority`, `menu_display,`parent_category`, `template_type`, `cat_img`, `lang`, `assoc_category`, `extra_info`";
        }
        $sql = "SELECT " . $colmunsForlang . " FROM `page_category` WHERE `extra_info` = '" . $extra_info . "' ";
        //echo $sql;exit;
        $result = $this->conn->query($sql);
        if ($result->num_rows == 1) {
            $data = $result->fetch_assoc();
            $return = $data;
        }
        return $return;
    }

    public function getCategoryInfoById($category_id)
    {
        $return = false;
        $category_slug = $this->getCategorySlug($category_id);
        if ($category_slug) {
            $data = $this->getCategoryInfoBySlug($category_slug);
            if ($data) {
                $return = $data;
            }
        }
        return $return;
    }

    public function getAllPostByCategoryId($category_id)
    {
        return $this->getAllPost($category_id, "", 0);
    }

    public function getAllPostByCategoryIdWithLimit($category_id, $limit)
    {
        return $this->getAllPost($category_id, "", $limit);
    }

    public function getAllPostByCategoryIdWithKeyword($category_id, $postKeyword)
    {
        return $this->getAllPost($category_id, $postKeyword, 0);
    }

    public function getAllPostByCategoryIdWithKeywordLimit($category_id, $postKeyword, $limit)
    {
        return $this->getAllPost($category_id, $postKeyword, $limit);
    }

    public function getAllPost($category_id, $postKeyword, $limit)
    {
        $return = false;
        $temp = array();

        $colmunsForlang = " `post_id`,`post_name`,`post_title`,`post_keyword`,`short_discription`,`parent_post`,`post_content`,`post_image`,`featured_image`,`post_priority`, `content_link`, `content_type`,`post_type`,`slug`,`post_date`,`template_type`, `video_gallery_link`";
        $sql = "SELECT " . $colmunsForlang . "  FROM `manage_post` WHERE `parent_post` = 0 AND `post_type` = 'post' AND `post_status`='1'";

        if (!empty($category_id)) {
            $sql .= " AND `category_id` = '" . $category_id . "'   ";
        }

        if (defined('WEB_LANG')) {
            $sql .= " AND `lang` = '" . WEB_LANG . "' ";
        } else {
            $sql .= " AND  `lang` = '" . WEB_LANG_DEFAULT . "' ";
        }
        if (!empty($postKeyword) && isset($postKeyword)) {
            $sql .= " AND  `post_keyword` = '" . $postKeyword . "'";
        }

        $sql .= " ORDER BY `post_priority` ASC  ";
        if (!empty($limit) || $limit != 0) {
            $sql .= " LIMIT " . $limit . " ";
        } else {
            $sql .= " LIMIT 10 ";
        }
        //echo $sql;

        $result = $this->conn->query($sql);
        if ($result->num_rows > 0) {
            while ($resultInfo = $result->fetch_assoc()) {
                //var_dump($resultInfo);
                array_push($temp, $resultInfo);
            }
            $return = $temp;
        }
        return $return;
        //return $postData/false
    }

    public function getAllAsssocPostByPostId($parent_post_id)
    {
        $return = false;
        $temp = array();

        $colmunsForlang = " `post_id`,`post_name`,`post_title`,`post_keyword`,`short_discription`,`post_content`,`content_link`, `content_type`,`post_type`,`slug`,`template_type`, `video_gallery_link` ";
        $sql = "SELECT " . $colmunsForlang . "  FROM `manage_post` WHERE `parent_post` ='" . $parent_post_id . "' AND `post_type` = 'attachment' ";
        $sql .= " ORDER BY `post_priority` ASC  ";
        //echo $sql;
        $result = $this->conn->query($sql);
        if ($result->num_rows > 0) {
            while ($resultInfo = $result->fetch_assoc()) {
                //var_dump($resultInfo);
                array_push($temp, $resultInfo);
            }
            $return = $temp;
        }
        return $return;
    }

    public function getAllAssocAlbumPostId($parentPostId)
    {
        $return = false;
        $temp = array();

        $colmunsForlang = " `post_id`,`post_name`,`post_title`,`post_keyword`,`short_discription`,`post_content`,`content_link`, `content_type`,`post_type`,`slug`,`template_type`, `video_gallery_link`,`associated_gallery`";
        $sql = "SELECT " . $colmunsForlang . "  FROM `manage_post` WHERE `post_id` ='" . $parentPostId . "' AND `associated_gallery` != '' ";
        $sql .= " ORDER BY `post_priority` ASC  ";
       // echo $sql;
        $result = $this->conn->query($sql);
        if ($result->num_rows > 0) {
            while ($resultInfo = $result->fetch_assoc()) {
                //var_dump($resultInfo);
                array_push($temp, $resultInfo);
            }
            $return = $temp;
        }
        return $return;
    }

    public function getAllAssocGalleryPostId($parentPostId)
    {
        $return = false;
        $temp = array();

        $colmunsForlang = " `post_id`,`post_name`,`post_title`,`post_keyword`,`short_discription`,`post_content`,`content_link`, `content_type`,`post_type`,`slug`,`template_type`, `video_gallery_link`,`associated_gallery`";
        $sql = "SELECT " . $colmunsForlang . "  FROM `manage_post` WHERE `parent_post` ='" . $parentPostId . "' AND `post_type` = 'attachment' ";
        $sql .= " ORDER BY `post_priority` ASC  ";
        //echo $sql;
        $result = $this->conn->query($sql);
        if ($result->num_rows > 0) {
            while ($resultInfo = $result->fetch_assoc()) {
                //var_dump($resultInfo);
                array_push($temp, $resultInfo);
            }
            $return = $temp;
        }
        return $return;
    }

    public function getAllPageByCategoryId($category_id)
    {
        $return = false;
        $temp = array();

        if (WEB_LANG == "en") {
            $colmunsForlang = " `post_id`,`post_name`,`post_title`,`post_keyword`,`short_discription`,`post_content`,`post_image`, `content_type`,`post_type`,`slug`,`template_type`,`associated_gallery` ";
        }

        $sql = "SELECT " . $colmunsForlang . "  FROM `manage_post` WHERE `category_id` = '" . $category_id . "' AND `parent_post` = 0 AND `post_type` = 'page' ORDER BY `post_id` DESC ";
        //echo $sql;
        $result = $this->conn->query($sql);
        if ($result->num_rows > 0) {
            while ($resultInfo = $result->fetch_assoc()) {
                //var_dump($resultInfo);
                array_push($temp, $resultInfo);
            }
            $return = $temp;
        }
        return $return;
        //return $postData/false
    }


    public function getPageDetailBySlug($slug)
    {
        $return = false;
        $temp = array();

        if (WEB_LANG == "en") {
            $colmunsForlang = " `post_id`,`post_name`,`post_title`,`post_keyword`,`short_discription`,`post_content`,`post_image`, `content_type`,`post_type`,`slug`,`template_type`,`associated_gallery` ";
        }

        $sql = "SELECT " . $colmunsForlang . "  FROM `manage_post` WHERE `slug` = '" . $slug . "' AND `parent_post` = 0 AND `post_type` = 'page' ORDER BY `post_id` DESC ";
        //echo $sql;
        $result = $this->conn->query($sql);
        if ($result->num_rows > 0) {
            while ($resultInfo = $result->fetch_assoc()) {
                //var_dump($resultInfo);
                array_push($temp, $resultInfo);
            }
            $return = $temp;
        }
        return $return;
        //return $postData/false
    }

    public function getAllSubPostByPostId($parentPostId)
    {
        $return = false;
        $temp = array();

        //$colmunsForlang = " `post_id`,`post_name`,`post_title`,`post_content`,`content_link`,`content_type`,`post_type`,`slug`,`template_type`, `video_gallery_link`";
        $colmunsForlang = " *";
        $sql = "SELECT " . $colmunsForlang . "  FROM `manage_post` WHERE `parent_post` ='" . $parentPostId . "' AND `post_type` = 'post' ";
        $sql .= " ORDER BY `post_priority` ASC  ";
        //echo $sql;exit;
        $result = $this->conn->query($sql);
        if ($result->num_rows > 0) {
            while ($resultInfo = $result->fetch_assoc()) {
                //var_dump($resultInfo);
                array_push($temp, $resultInfo);
            }
            $return = $temp;
        }
        return $return;
    }

    /*function getAllPageByCategoryId($category_id){
    $return = FALSE;
    $temp = array();

    if(WEB_LANG == "en"){
    $colmunsForlang = " `post_id`,`post_name`,`post_title`,`post_content`,`post_image`, `content_type`,`post_type`,`slug`,`template_type`,`associated_gallery`";
    }

    $sql = "SELECT ".$colmunsForlang."  FROM `manage_post` WHERE `category_id` = '".$category_id."' AND `parent_post` = 0 AND `post_type` = 'page' ORDER BY `post_id` DESC ";
    //echo $sql;
    $result = $this->conn->query($sql);
    if ( $result->num_rows > 0 )
    {
    while($resultInfo = $result->fetch_assoc()){
    //var_dump($resultInfo);
    array_push($temp,$resultInfo);
    }
    $return = $temp;
    }
    return $return;
    //return $postData/false
    }*/

    public function getAllPostByCategorySlug($category_slug)
    {
        $return = false;
        $temp = array();
        $category_id = $this->getCategoryId($slug);
        if ($category_id) {
            $displayContent = $this->getAllPostByCategoryId($category_id);
            if ($displayContent) {
                $return = $displayContent;
            }
        }
        return $return;
    }
    /************All Post By Slug ********************/
    public function getAllPostByCategorySlugDetails($category_slug)
    {
        $return = false;
        $temp = array();

        $colmunsForlang = " `post_id`,`post_name`,`post_title`,`post_keyword`,`short_discription`,`parent_post`,`post_content`,`post_image`,`featured_image`, `content_link`, `content_type`,`post_type`,`slug`,`post_date`,`template_type`, `video_gallery_link`,`associated_gallery`";
        $sql = "SELECT " . $colmunsForlang . "  FROM `manage_post` WHERE `parent_post` = 0 AND `post_type` = 'post' ";

        if (!empty($category_slug)) {
            $sql .= " AND `slug` = '" . $category_slug . "'   ";
        }

        if (defined('WEB_LANG')) {
            $sql .= " AND `lang` = '" . WEB_LANG . "' ";
        } else {
            $sql .= " AND  `lang` = '" . WEB_LANG_DEFAULT . "' ";
        }

        $sql .= " ORDER BY `post_id` DESC  ";
        if (!empty($limit)) {
            $sql .= " LIMIT " . $limit . " ";
        }

        // echo $sql;
        $result = $this->conn->query($sql);
        if ($result->num_rows > 0) {
            $resultInfo = $result->fetch_assoc();
            $return = $resultInfo;
        }
        return $return;
    }
    /************All Post By Slug ********************/

    public function getAllPageByCategorySlug($category_slug)
    {
        $return = false;
        $temp = array();
        $category_id = $this->getCategoryId($slug);
        if ($category_id) {
            $displayContent = $this->getAllPageByCategoryId($category_id);
            if ($displayContent) {
                $return = $displayContent;
            }
        }
        return $return;
    }

    public function checkOptionsKeyExist($term_key, $term_category = "")
    {
        $return = false;
        //var_dump($term_key);
        if (!empty($term_key)) {
            $sql = "SELECT COUNT(id) as count FROM `cms_options` WHERE `term_key`='" . $term_key . "' ";
        } else {
            return $return;
        }

        if (!empty($term_category)) {
            $sql .= " AND `term_category`='" . $term_category . "' ";
        }

        //echo $sql;
        $result = $this->conn->query($sql);
        if ($result->num_rows > 0) {
            $resultInfo = $result->fetch_assoc();
            if ($resultInfo['count'] > 0) {
                return true;
            }
        }
        return $return;
    }
    public function getOptionsById($options_id)
    {
        $return = false;
        if (!empty($options_id)) {
            $sql = "SELECT * FROM `cms_options` WHERE `id`='" . $options_id . "' ";
        } else {
            return $return;
        }
 
      //  echo $sql;
        $result = $this->conn->query($sql);
        if ($result->num_rows > 0) {
            $resultInfo = $result->fetch_assoc();
            $return = $resultInfo;
        }
        return $return;
    }

    public function getOptionsByKey($term_key, $term_category = "")
    {
        $return = false;
        if (!empty($term_key)) {
            $sql = "SELECT * FROM `cms_options` WHERE `term_key`='" . $term_key . "' ";
        } else {
            return $return;
        }

        if (!empty($term_category)) {
            $sql .= " AND `term_category`='" . $term_category . "' ";
        }

         //echo $sql;
        $result = $this->conn->query($sql);
        if ($result->num_rows > 0) {
            $resultInfo = $result->fetch_assoc();
            $return = $resultInfo;
        }
        return $return;
    }

    public function getOptionsByKeyTermExtraVal($term_key, $term_extra_value="")
    {
        $return = false;
        if (!empty($term_key)) {
            $sql = "SELECT * FROM `cms_options` WHERE `term_key`='" . $term_key . "' ";
        } else {
            return $return;
        }

        if (!empty($term_extra_value)) { 
            $sql .= " AND `term_extra_value`='" . $term_extra_value . "' ";
        }

         //echo $sql;
        $result = $this->conn->query($sql);
        if ($result->num_rows > 0) {
            $resultInfo = $result->fetch_assoc();
            $return = $resultInfo;
        }
        return $return;
    }

    public function getOptionsByTermExtraValTermCat($term_extra_value="", $term_category="")
    {
        $return = false;
        if (!empty($term_extra_value)) {
            $sql = "SELECT * FROM `cms_options` WHERE `term_extra_value`='" . $term_extra_value . "' ";
        } else {
            return $return;
        }

        if (!empty($term_category)) {
            $sql .= " AND `term_category`='" . $term_category . "' ";
        }
 $result = $this->conn->query($sql);

        if ($result->num_rows > 0) {
            $temp = array();
            while ($resultInfo = $result->fetch_assoc()) {
                array_push($temp, $resultInfo);
            }
            $return = $temp;
        }
        //var_dump($temp);
        return $return;
         
    }

    public function getOptionsByCategory($term_category)
    {
        //echo $term_category;
        $return = false;
        if (!empty($term_category)) {
            $sql = "SELECT * FROM `cms_options` WHERE `term_category`='" . $term_category . "' ";
            //echo $sql;
        } else {
            return $return;
        }

        //echo $sql;
        $result = $this->conn->query($sql);
        //var_dump($result);
        if ($result->num_rows > 0) {
            $temp = array();
            while ($resultInfo = $result->fetch_assoc()) {
                array_push($temp, $resultInfo);
            }
            $return = $temp;
        }
        //var_dump($temp);
        return $return;
    }

    public function getAllEvents()
    {
        $return = false;
        $temp = array();

        $colmunsForlang = " `id`,`event_name`,`event_title`,`event_description`,`event_date`,`img`,`slug`";
        $sql = "SELECT " . $colmunsForlang . "  FROM `manage_event` WHERE event_date > CURDATE() ORDER BY event_date";
        //echo $sql;

        $result = $this->conn->query($sql);
        if ($result->num_rows > 0) {
            while ($resultInfo = $result->fetch_assoc()) {
                //var_dump($resultInfo);
                array_push($temp, $resultInfo);
            }
            $return = $temp;
        }
        return $return;
        //return $postData/false
    }
	
	 public function getItineraryMasterByKey($term_key)
    { 
		 $sql = "SELECT * FROM `cms_options` WHERE `term_key`='" . $term_key . "' ";
       // echo $sql;
        $result = $this->conn->query($sql);
        //var_dump($result);
        if ($result->num_rows > 0) {
            $temp = array();
            while ($resultInfo = $result->fetch_assoc()) {
                array_push($temp, $resultInfo);
            }
            $return = $temp;
        }
        //var_dump($temp);
        return $return;
    }

}
