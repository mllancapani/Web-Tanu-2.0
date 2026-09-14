<?php
class Controller
{
	function __construct()
	{	
		session_set_cookie_params([
		    'lifetime' => 0,
		    'path' => '/',
		    'domain' => 'webtanu.ddns.net',
		    'secure' => true,
		    'httponly' => true,
		    'samesite' => 'None'
		]);
		session_start();
	}
	function salir($msg)
	{
		unset($_SESSION["COD_PERSONA"]);
		unset($_SESSION["LOGIN"]);
		unset($_SESSION['TIPO_PERSONA']);
		unset($_SESSION['COD_EMPRESA']);
		unset($_SESSION['COD_SEDE']);
		unset($_SESSION['COD_CCO']);
		unset($_SESSION['COD_CARGO']);
		unset($_SESSION['NOMBRE']);
		session_destroy();
		$tpl = new TemplatePower("views/controllers/salir.html");
		$tpl->prepare();
		$tpl->assign("MSG",$msg);
		$tpl->printToScreen();
		exit(0);
	}	
}

?>