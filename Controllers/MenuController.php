<?php
include("models/modules.php");

class MenuController extends Controller
{
	function __construct()
	{
		parent::__construct();
		if(!isset($_SESSION['USER_ID']))
		{
			$this->salir("Sesión expirada");
		}
	}
	function menu_list()
	{
		$module_id 	= $_POST['module_id'];
		$TP 		= new TemplatePower("views/menu/menus.html");
		/*$cntM 		= new modulos();
		$cntU 		= new usuarios();*/

		$objMod 	= new modules();

		$TP -> prepare();
		
		
		/*if($cntU->es_administrador($_SESSION['COD_PERSONA']))
			$submodulos = $cntM->listado_todos_los_submodulos($id_modulo);
		else
			$submodulos = $cntM->listado_submodulos_activos($id_modulo);*/

		$menus_module = $objMod -> user_menu_modules($module_id);

		if(isset($menus_module['0']))
		{
			foreach($menus_module AS $m):
				$TP->newBlock("menus_module");
				$TP->assign("MODULE_MENU_ID",$m['module_menu_id']);
				$TP->assign("MENU_NAME",$m['menu_name']);
				$TP->assign("MVC_ROUTE",$m['mvc_route']);
			endforeach;
		}

		/*if(isset($submodulos['0']))
		{
			foreach($submodulos AS $s):
				$TP->newBlock("submodulos");
				$TP->assign("ID_SUBMODULO",$s['id_submodulo']);
				$TP->assign("NOM_SUBMODULO",$s['nom_submodulo']);
				$TP->assign("VISTA",$s['ruta_mvc']);
				$TP->assign("ITEM",$s['item']);
			endforeach;
		}*/
		$TP->printToScreen();
	}

}
?>