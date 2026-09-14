<?php
include("models/access.php");
include("models/modules.php");
class ModulesController extends Controller
{
	function __construct()
	{
		session_start();
		if(!isset($_SESSION['USER_ID']))
		{
			$this->salir("Sesión expirada");
		}
	}
	function index()
	{
		$module_id 		= $_POST['module_id'];

		$objMod 		= new modules();

		$module_data 	= $objMod -> module_data($module_id);

		$TP = new TemplatePower("views/modules/index.html");

		$TP -> prepare();

		$TP -> assign("MODULE_ID",$module_id);
		$TP -> assign("MODULE_NAME",$module_data[0]['module_name']);
		$TP -> assign("MENU_NAME",$module_data[0]['menu_name']);

		$TP->assign("MODULE_MENU_ID",$module_data[0]['module_menu_id']);
		$TP->assign("MVC_ROUTE",$module_data[0]['mvc_route']);

		$TP -> printToScreen();
	}
	function head_modulos()
	{
		$TP = new TemplatePower("views/modules/HeadModules.html");

		$TP -> prepare();

		$TP -> printToScreen();

	}
	function head_menus()
	{
		$TP = new TemplatePower("views/modules/HeadMenus.html");

		$TP -> prepare();

		$TP -> printToScreen();
	}
	function load_list_modules()
	{
		$objMod 		= new modules();
		$TP 			= new TemplatePower("views/modules/ListModules.html");

		$list_modules = $objMod -> module_list();

		$TP -> prepare();

		if (isset($list_modules[0])) 
		{
			$i=0;
			foreach($list_modules AS $lm)
			{
				$TP -> newBlock("list");
				$TP -> assign("NRO",$i+1);
				$TP -> assign("MODULE_ID",$lm['module_id']);
				$TP -> assign("MODULE_NAME",$lm['module_name']);
				$TP -> assign("MODULE_DESCRIPTION",$lm['module_description']);
				$TP -> assign("MVC_ROUTE",$lm['mvc_route']);
				$TP -> assign("IMAGE_FILE",$lm['image_file']);
				$i++;
			}
		}

		$TP -> printToScreen();
	}
	function load_list_menus()
	{
		$objMod 		= new modules();
		$TP 			= new TemplatePower("views/modules/ListMenus.html");

		$list_menus = $objMod -> menus_list();

		$TP -> prepare();

		if (isset($list_menus[0])) 
		{
			$i=0;
			foreach($list_menus AS $lm)
			{
				$TP -> newBlock("list");
				$TP -> assign("LIN",$i+1);
				$TP -> assign("ID_MENU",$lm['module_menu_id']);
				$TP -> assign("NOMBRE_MENU",$lm['menu_name']);
				$TP -> assign("DESCRIPCION_MENU",$lm['menu_description']);
				$TP -> assign("RUTA_MVC",$lm['order_number']);
				$i++;
			}
		}

		$TP -> printToScreen();
	}
}
?>