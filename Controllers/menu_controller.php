<?php
include("models/modulos.php");
include("models/usuarios.php");
class Menu_controller extends Controller
{
	function __construct()
	{
		parent::__construct();
		if(!isset($_SESSION['COD_PERSONA']))
		{
			$this->salir("Sesión expirada");
		}
	}
	function menu()
	{
		$tpl = new TemplatePower("views/menu/menu.html");
		$tpl->prepare();
		$codigo = $_POST['codigo'];
		$titulo = trim($_POST['titulo']);
		$tpl->assign("CODIGO",$codigo);
		$tpl->assign("TITULO",$titulo);
		$cntU = new usuarios();
		if($cntU->es_administrador($_SESSION['COD_PERSONA'])=='1')
			$vistas = $cntU->vistas_lineas_full();
		else
			$vistas = $cntU->vistas_lineas_usr();
		if(isset($vistas['0']))
		{
			$bloq = "";
			$cadena_parametros = "";
			foreach($vistas AS $v):
				$bloq = "menu_bloq";
				$cadena_parametros = "";
				$tpl->newBlock("lst_vistas");
				$tpl->assign("ID_VISTA",$v['id_vista']);
				$tpl->assign("NOM_VISTA",$v['nom_vista']);
				$tpl->assign("IMAGEN",$v['imagen']);
				if($v['habilitado']=='1')
				{
					$bloq = "menu_activo";
					switch($v['cod_tipo_ventana'])
					{
						case '1'	:	$tpl->assign("ONCLICK","abrir_vista('".$v['ruta_mvc']."','base_submodulo','".$codigo."','".$v['id_vista']."');");
										break;
						case '2'	:	$tpl->assign("ONCLICK","abrir_popup('".$v['ruta_mvc']."','".$v['capa']."','".$codigo."','".$v['id_vista']."');");
										break;
						case '3'	:	$tpl->assign("ONCLICK",$v['jscript']."('$codigo','".$v['js_destino']."');");
										break;
						default 	:	$tpl->assign("ONCLICK","jAlert('Error de BD');");
										break;
					}
				}
				$tpl->assign("BLOQ",$bloq);
			endforeach;
		}
		$tpl->printToScreen();
	}
	function submodulos()
	{
		$tpl = new TemplatePower("views/menu/submodulos.html");
		$tpl->prepare();
		$cntM = new modulos();
		$cntU = new usuarios();
		$id_modulo = $_POST['id_modulo'];
		if($cntU->es_administrador($_SESSION['COD_PERSONA']))
			$submodulos = $cntM->listado_todos_los_submodulos($id_modulo);
		else
			$submodulos = $cntM->listado_submodulos_activos($id_modulo);
		if(isset($submodulos['0']))
		{
			foreach($submodulos AS $s):
				$tpl->newBlock("submodulos");
				$tpl->assign("ID_SUBMODULO",$s['id_submodulo']);
				$tpl->assign("NOM_SUBMODULO",$s['nom_submodulo']);
				$tpl->assign("VISTA",$s['ruta_mvc']);
				$tpl->assign("ITEM",$s['item']);
			endforeach;
		}
		$tpl->printToScreen();
	}
}

?>