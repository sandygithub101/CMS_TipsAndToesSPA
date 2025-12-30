<title><?php if(!empty($title)){ echo $title;}?></title>
<link rel="shortcut icon" href="<?php echo $imageUrl ?>favicon.ico" type="image/x-icon">
<link rel="icon" href="<?php echo $imageUrl ?>favicon.ico" type="image/x-icon">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1" /> 

<meta name="description" content="<?php if(!empty($description)){ echo $description;}?>">

<meta property="og:title" content="<?php if(!empty($title)){ echo $title;}?>" />
<meta property="og:type" content="<?php if(!empty($pageImage)){ echo $pageImage;}?>" />
<meta property="og:url" content="<?php echo $url; ?> " />
<meta property="og:description" content="<?php if(!empty($description)){ echo $description;}?> " />
<meta property="fb:pages" content="" />

<meta name="twitter:card" content="<?php if(!empty($title)){ echo $title;}?>">
<meta name="twitter:url" content="<?php echo $url; ?> ">
<meta name="twitter:description" content="<?php if(!empty($description)){ echo $description;}?>">
<meta name="twitter:image" content="<?php if(!empty($pageImage)){ echo $pageImage;}?>" />

<meta itemprop="name" content="<?php if(!empty($title)){ echo $title;}?> ">
<meta itemprop="description" content="<?php if(!empty($description)){ echo $description;}?>">
<meta itemprop="image" content="<?php if(!empty($pageImage)){ echo $pageImage;}?>" />
<meta http-equiv="X-UA-Compatible" content="IE=edge">