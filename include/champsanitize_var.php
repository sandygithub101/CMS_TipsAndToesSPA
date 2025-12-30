<?php
	
	class champsanitize_var{
		public $conn=NULL;
		public function __construct($conn)
		{
			$this->conn=$conn;
			//echo 'class created';
		}
		
		public function sanitize($var) { 
			$var = trim($var); 
			$var = stripslashes($var); 
			$var = htmlspecialchars($var,ENT_IGNORE); 
			$var = mysqli_real_escape_string($this->conn,$var); 
			return $var;
		}
		
		public function sanitizeEmail($var) {
			$var = filter_var($var, FILTER_SANITIZE_EMAIL);
			return $var;
		}
		
		
		public function sanitizeIntNum($var) {
			$var = filter_var($var, FILTER_SANITIZE_NUMBER_INT);
			return $var;
		}
		
		public function sanitizeMagicQuotes($var) {
			$var = filter_var($var, FILTER_SANITIZE_MAGIC_QUOTES);
			return $var;
		}
		
		/**
			$flag=1 --->FILTER_FLAG_ALLOW_FRACTION - Allow fraction separator (like . )
			$flag=2 --->FILTER_FLAG_ALLOW_THOUSAND - Allow thousand separator (like , )
			$flag=3 --->FILTER_FLAG_ALLOW_SCIENTIFIC - Allow scientific notation (like e and E)
			anything else will return Default action without the flag
		**/
		
		public function sanitizeFloatNum($var,$flag) {
			
			if($flag==1)
			$var = filter_var($var,FILTER_SANITIZE_NUMBER_FLOAT,FILTER_FLAG_ALLOW_FRACTION);
			else if($flag==2)
			$var = filter_var($var, FILTER_SANITIZE_NUMBER_FLOAT,FILTER_FLAG_ALLOW_THOUSAND);
			else if($flag==3)
			$var = filter_var($var,FILTER_SANITIZE_NUMBER_FLOAT,FILTER_FLAG_ALLOW_SCIENTIFIC);
			else
			$var = filter_var($var,FILTER_SANITIZE_NUMBER_FLOAT);
			return $var;
		}
		
		
		/**
			
			$flag=1 --->FILTER_FLAG_STRIP_LOW - Remove characters with ASCII value < 32
			$flag=2 --->FILTER_FLAG_STRIP_HIGH - Remove characters with ASCII value > 127
			$flag=3 --->FILTER_FLAG_ENCODE_LOW - Encode characters with ASCII value < 32
			$flag=4 --->FILTER_FLAG_ENCODE_HIGH - Encode characters with ASCII value > 127
			Anything else will return Default action without the flag
			
		**/
		
		public function sanitizeEncoded($var,$flag) {
			
			if($flag==1)
			$var = filter_var($var,FILTER_SANITIZE_ENCODED,FILTER_FLAG_STRIP_LOW);
			else if($flag==2)
			$var = filter_var($var,FILTER_SANITIZE_ENCODED,FILTER_FLAG_STRIP_HIGH);
			else if($flag==3)
			$var = filter_var($var,FILTER_SANITIZE_ENCODED,FILTER_FLAG_ENCODE_LOW);
			else if($flag==4)
			$var = filter_var($var,FILTER_SANITIZE_ENCODED,FILTER_FLAG_ENCODE_HIGH);
			else 
			$var = filter_var($var,FILTER_SANITIZE_ENCODED);
			return $var;
		}
		
		/*****
			$flag=1 --> FILTER_FLAG_NO_ENCODE_QUOTES - Do not encode quotes
			$flag=2 --> FILTER_FLAG_STRIP_LOW - Remove characters with ASCII value < 32
			$flag=3 --> FILTER_FLAG_STRIP_HIGH - Remove characters with ASCII value > 127
			$flag=4 --> FILTER_FLAG_ENCODE_LOW - Encode characters with ASCII value < 32
			$flag=5 --> FILTER_FLAG_ENCODE_HIGH - Encode characters with ASCII value > 127
			$flag=6 --> FILTER_FLAG_ENCODE_AMP - Encode the "&" character to &amp;
			Anything else will return Default action without the flag
		***/
		
		public function sanitizeString($var) {
			if($flag==1)
			$var = filter_var($var, FILTER_SANITIZE_STRING,FILTER_FLAG_NO_ENCODE_QUOTES);
			else if($flag==2)
			$var = filter_var($var, FILTER_SANITIZE_STRING,FILTER_FLAG_STRIP_LOW);
			else if($flag==3)
			$var = filter_var($var, FILTER_SANITIZE_STRING,FILTER_FLAG_STRIP_HIGH);
			else if($flag==4)
			$var = filter_var($var, FILTER_SANITIZE_STRING,FILTER_FLAG_ENCODE_LOW );
			else if($flag==5)
			$var = filter_var($var, FILTER_SANITIZE_STRING,FILTER_FLAG_ENCODE_HIGH);
			else if($flag==6)
			$var = filter_var($var, FILTER_SANITIZE_STRING,FILTER_FLAG_ENCODE_AMP);
			else
			$var = filter_var($var, FILTER_SANITIZE_STRING);
			
			return $var;
		}
		
		
		/*****
			$flag=1 --> FILTER_FLAG_STRIP_LOW - Strip characters with ASCII value below 32
			$flag=2 --> FILTER_FLAG_STRIP_HIGH - Strip characters with ASCII value above 32
			$flag=3 --> FILTER_FLAG_ENCODE_HIGH - Encode characters with ASCII value above 32
			Anything else will return Default action without the flag
		***/
		
		public function sanitizeSpecialChar($var) {
			if($flag==1)
			$var = filter_var($var, FILTER_SANITIZE_SPECIAL_CHARS,FILTER_FLAG_STRIP_LOW);
			else if($flag==2)
			$var = filter_var($var, FILTER_SANITIZE_SPECIAL_CHARS,FILTER_FLAG_STRIP_HIGH);
			else if($flag==3)
			$var = filter_var($var, FILTER_SANITIZE_SPECIAL_CHARS,FILTER_FLAG_ENCODE_HIGH);
			else 
			$var = filter_var($var, FILTER_SANITIZE_SPECIAL_CHARS);
			
			return $var;
		}
		public function createSlug($string) {
			$string = str_replace(' ', '-', strtolower($string)); // Replaces all spaces with hyphens.
			return preg_replace('/[^A-Za-z0-9\-]/', '-', $string); // Removes special chars.
		}
	}