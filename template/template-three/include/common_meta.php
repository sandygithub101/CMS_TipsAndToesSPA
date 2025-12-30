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

<style>
				
				.pace {
				-webkit-pointer-events: none;
				pointer-events: none;
				-webkit-user-select: none;
				-moz-user-select: none;
				user-select: none;
				}
				
				.pace-inactive {
				display: none;
				}
				
				.pace .pace-progress {
				background: #ff0033;
				position: fixed;
				z-index: 2000;
				top: 0;
				right: 100%;
				width: 100%;
				height: 2px;
				}
				
				.pace .pace-progress-inner {
				display: block;
				position: absolute;
				right: 0px;
				width: 100px;
				height: 100%;
				box-shadow: 0 0 10px #ff0033, 0 0 5px #ff0033;
				opacity: 1.0;
				-webkit-transform: rotate(3deg) translate(0px, -4px);
				-moz-transform: rotate(3deg) translate(0px, -4px);
				-ms-transform: rotate(3deg) translate(0px, -4px);
				-o-transform: rotate(3deg) translate(0px, -4px);
				transform: rotate(3deg) translate(0px, -4px);
				}
				
				.pace .pace-activity {
				display: block;
				position: fixed;
				z-index: 2000;
				top: 15px;
				right: 15px;
				width: 14px;
				height: 14px;
				border: solid 2px transparent;
				border-top-color: #ff0033;
				border-left-color: #ff0033;
				border-radius: 10px;
				-webkit-animation: pace-spinner 400ms linear infinite;
				-moz-animation: pace-spinner 400ms linear infinite;
				-ms-animation: pace-spinner 400ms linear infinite;
				-o-animation: pace-spinner 400ms linear infinite;
				animation: pace-spinner 400ms linear infinite;
				}
				
				@-webkit-keyframes pace-spinner {
				0% { -webkit-transform: rotate(0deg); transform: rotate(0deg); }
				100% { -webkit-transform: rotate(360deg); transform: rotate(360deg); }
				}
				@-moz-keyframes pace-spinner {
				0% { -moz-transform: rotate(0deg); transform: rotate(0deg); }
				100% { -moz-transform: rotate(360deg); transform: rotate(360deg); }
				}
				@-o-keyframes pace-spinner {
				0% { -o-transform: rotate(0deg); transform: rotate(0deg); }
				100% { -o-transform: rotate(360deg); transform: rotate(360deg); }
				}
				@-ms-keyframes pace-spinner {
				0% { -ms-transform: rotate(0deg); transform: rotate(0deg); }
				100% { -ms-transform: rotate(360deg); transform: rotate(360deg); }
				}
				@keyframes pace-spinner {
				0% { transform: rotate(0deg); transform: rotate(0deg); }
				100% { transform: rotate(360deg); transform: rotate(360deg); }
				}
				
			</style>