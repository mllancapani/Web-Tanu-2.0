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

				if($lm['active']=='1')
				{
					$TP -> assign("ESTADO_BADGE","<span class='inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800'>Activo</span>");
					$TP -> assign("ESTADO_ACCION_ICONO","bx bx-lock-open-alt");
					$TP -> assign("ESTADO_ACCION_TITULO","Desactivar");
					$TP -> assign("ESTADO_ACCION_VALOR","0");
					$TP -> assign("FILA_OPACA","");
				}
				else
				{
					$TP -> assign("ESTADO_BADGE","<span class='inline-flex items-center rounded-full bg-slate-200 px-2 py-0.5 text-xs font-medium text-slate-700'>Inactivo</span>");
					$TP -> assign("ESTADO_ACCION_ICONO","bx bx-lock-alt");
					$TP -> assign("ESTADO_ACCION_TITULO","Activar");
					$TP -> assign("ESTADO_ACCION_VALOR","1");
					$TP -> assign("FILA_OPACA","opacity-60");
				}
				$i++;
			}
		}

		$TP -> printToScreen();
	}
	function agregar_modulo()
	{
		if(!$this->es_master())
		{
			echo "<div class='p-6 text-sm text-rose-600'>No tienes permisos para crear módulos.</div>";
			return;
		}

		$TP = new TemplatePower("views/modules/FormModulo.html");
		$TP -> prepare();

		$TP -> assign("MODO","crear");
		$TP -> assign("TITULO_FORM","Nuevo módulo");
		$TP -> assign("MODULE_ID","");
		$TP -> assign("MODULE_NAME","");
		$TP -> assign("MODULE_DESCRIPTION","");
		$TP -> assign("MVC_ROUTE","");
		$TP -> assign("ACTIVO_SEL_1","selected");
		$TP -> assign("ACTIVO_SEL_0","");

		$this->pintar_iconos($TP, '');

		$TP -> printToScreen();
	}
	function editar_modulo()
	{
		if(!$this->es_master())
		{
			echo "<div class='p-6 text-sm text-rose-600'>No tienes permisos para editar módulos.</div>";
			return;
		}

		$module_id = isset($_POST['module_id']) ? $_POST['module_id'] : (isset($_GET['module_id']) ? $_GET['module_id'] : '');

		$objMod = new modules();
		$datos 	= $objMod -> get_module($module_id);

		if(!isset($datos['0']))
		{
			echo "<div class='p-6 text-sm text-rose-600'>El módulo no existe.</div>";
			return;
		}

		$m = $datos['0'];

		$TP = new TemplatePower("views/modules/FormModulo.html");
		$TP -> prepare();

		$TP -> assign("MODO","editar");
		$TP -> assign("TITULO_FORM","Editar módulo");
		$TP -> assign("MODULE_ID",$m['module_id']);
		$TP -> assign("MODULE_NAME",$m['module_name']);
		$TP -> assign("MODULE_DESCRIPTION",$m['module_description']);
		$TP -> assign("MVC_ROUTE",$m['mvc_route']);
		$TP -> assign("ACTIVO_SEL_1",$m['active']=='1' ? 'selected' : '');
		$TP -> assign("ACTIVO_SEL_0",$m['active']=='0' ? 'selected' : '');

		$this->pintar_iconos($TP, $m['image_file']);

		$TP -> printToScreen();
	}
	function guardar_modulo()
	{
		header('Content-Type: application/json');

		if(!$this->es_master())
		{
			echo json_encode(array('status'=>0,'message'=>'No tienes permisos para esta acción.'));
			return;
		}

		$module_id 			= isset($_POST['module_id']) ? trim($_POST['module_id']) : '';
		$module_name 		= isset($_POST['module_name']) ? trim($_POST['module_name']) : '';
		$module_description = isset($_POST['module_description']) ? trim($_POST['module_description']) : '';
		$mvc_route 			= isset($_POST['mvc_route']) ? trim($_POST['mvc_route']) : '';
		$image_file 		= isset($_POST['image_file']) ? trim($_POST['image_file']) : '';
		$active 			= isset($_POST['active']) ? $_POST['active'] : '1';

		if($module_name == '' || $mvc_route == '')
		{
			echo json_encode(array('status'=>0,'message'=>'El nombre y la ruta MVC son obligatorios.'));
			return;
		}

		$objMod = new modules();

		if($module_id == '')
		{
			$nuevo_id = $objMod -> create_module($module_name,$module_description,$mvc_route,$image_file,$active);

			if($nuevo_id > 0)
				echo json_encode(array('status'=>1,'message'=>'Módulo creado correctamente.'));
			else
				echo json_encode(array('status'=>0,'message'=>'No se pudo crear el módulo.'));
		}
		else
		{
			$objMod -> update_module($module_id,$module_name,$module_description,$mvc_route,$image_file,$active);
			echo json_encode(array('status'=>1,'message'=>'Módulo actualizado correctamente.'));
		}
	}
	function cambiar_estado_modulo()
	{
		header('Content-Type: application/json');

		if(!$this->es_master())
		{
			echo json_encode(array('status'=>0,'message'=>'No tienes permisos para esta acción.'));
			return;
		}

		$module_id 	= isset($_POST['module_id']) ? $_POST['module_id'] : '';
		$estado 	= isset($_POST['estado']) ? $_POST['estado'] : '';

		if($module_id == '' || ($estado !== '0' && $estado !== '1'))
		{
			echo json_encode(array('status'=>0,'message'=>'Datos incompletos.'));
			return;
		}

		$objMod = new modules();
		$objMod -> set_module_active($module_id, $estado);

		echo json_encode(array('status'=>1,'message'=> $estado=='1' ? 'Módulo activado.' : 'Módulo desactivado.'));
	}
	function eliminar_modulo()
	{
		header('Content-Type: application/json');

		if(!$this->es_master())
		{
			echo json_encode(array('status'=>0,'message'=>'No tienes permisos para esta acción.'));
			return;
		}

		$module_id = isset($_POST['module_id']) ? $_POST['module_id'] : '';

		if($module_id == '')
		{
			echo json_encode(array('status'=>0,'message'=>'Falta el módulo.'));
			return;
		}

		$objMod = new modules();
		$objMod -> delete_module($module_id);

		echo json_encode(array('status'=>1,'message'=>'Módulo eliminado.'));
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
	private function es_master()
	{
		include_once("models/users.php");
		$objUsu = new users();
		return $objUsu -> is_master($_SESSION['USER_ID']) == 1;
	}
	private function pintar_iconos($TP, $image_file_actual)
	{
		$carpeta = "assets/images/module_images/";
		$extensiones_validas = array('png','jpg','jpeg','gif','svg','webp','ico');
		$archivos = array();

		if(is_dir($carpeta))
		{
			foreach(scandir($carpeta) AS $archivo)
			{
				if($archivo=='.' || $archivo=='..')
					continue;
				$ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
				if(in_array($ext, $extensiones_validas))
					$archivos[] = $archivo;
			}
		}

		foreach($archivos AS $archivo)
		{
			$TP -> newBlock("icono");
			$TP -> assign("ARCHIVO",$archivo);
			$TP -> assign("ICONO_SEL", $archivo==$image_file_actual ? 'selected' : '');
		}
	}
}
?>