<?php
	if(defined('CONFIG_PHP')) 
		return ;

	define('CONFIG_PHP',1);

	include("mysql.php");

	define("TFW_DB_SERVER","localhost");
	define("TFW_DB_NAME","tanu");
	define("TFW_DB_USER","root");
	define("TFW_DB_PASSWORD","");
	define("TFW_DB_TYPE","mysql");
	
	ini_set('display_errors', 0);
	ini_set('display_startup_errors', 0);
?>