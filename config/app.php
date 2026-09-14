<?php
class App
{
	function __construct()
	{
		if(isset($_GET['url']))
		{
			$requestPath = $_GET['url'];
			$requestPath = rtrim($requestPath,"/");
			$requestPath = explode("/",$requestPath);
			$FileController = "Controllers/".$requestPath[0].'.php';

			if(file_exists($FileController))
			{
				include($FileController);
				$controller = new $requestPath[0];
				if(isset($requestPath[1]))
				{
					$controller->{$requestPath[1]}();
				}
			}
			else
			{
				include("config/controller.php");
				$controller = new controller;
				$controller->salir("Problema de ruta");
			}
		}
		else
		{
			include("Controllers/AccessController.php");
			$controller = new AccessController;
			$controller->index();
		}

	}
}

?>