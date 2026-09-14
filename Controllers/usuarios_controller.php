<?php
include("models/personas.php");
include("models/modulos.php");
include("models/usuarios.php");
include("models/vistas.php");
class Usuarios_controller extends Controller
{
	function __construct()
	{
		parent::__construct();
	}
	function index()
	{
		$tpl = new TemplatePower("views/usuarios/index.html");
		$tpl->prepare();
		$tpl->assign("RAND",rand());
		$cntM = new modulos();
		$id_modulo = $_POST['id_modulo'];
		$modulo = $cntM->info_modulo($id_modulo);
		if(isset($modulo['0']))
		{
			if(file_exists("C:/wamp/www/ayudas/MODULO".$id_modulo.".pdf"))
			{
				$tpl->assign("BLOQ","");
				$tpl->assign("MSG_HELP","clic para ver manual de ayuda del servicio ".$modulo['0']['titulo']);
				$tpl->assign("ONCLIC_HELP","cargar_pdf('http://".$_SERVER['SERVER_ADDR']."/ayudas/MODULO".$id_modulo.".pdf');");
			}
			else
			{
				$tpl->assign("BLOQ","disabled");
				$tpl->assign("MSG_HELP","No hay documentaci&oacute;n de ayuda disponible");
				$tpl->assign("ONCLIC_HELP","javascript:void(0);");
			}
			$tpl->assign("ID_MODULO",$id_modulo);
			$tpl->assign("ICONO_MODULO",$modulo['0']['icono']);
			$tpl->assign("NOM_MODULO",$modulo['0']['nom_modulo']);
			$tpl->assign("VISTA_INICIAL",$modulo['0']['ruta_mvc']);
			$tpl->assign("ID_SBM_INICIAL",$modulo['0']['id_submodulo']);
			$tpl->assign("NOM_SUBMODULO",mb_convert_case($modulo['0']['nom_submodulo'], MB_CASE_TITLE, "UTF-8"));
		}
		$tpl->printToScreen();
	}
	function base_usr()
	{
		$_SESSION['SUBMODULO'] = trim($_POST['codigo']);
		$tpl = new TemplatePower("views/usuarios/base_usr.html");
		$tpl->prepare();
		$cntU = new usuarios();
		if($cntU->es_administrador($_SESSION['COD_PERSONA'])=='1')
			$vista_cabecera = $cntU->obtener_vista_cabecera_full();
		else
			$vista_cabecera = $cntU->obtener_vista_cabecera();
		if(isset($vista_cabecera['0']))
		{
			foreach ($vista_cabecera AS $v):
				$tpl->newBlock("cabecera");
				$tpl->assign("NOM_VISTA",$v['nom_vista']);
				$tpl->assign("IMAGEN",$v['imagen']);
				switch($v['cod_tipo_ventana'])
				{
					case '1'	:	$tpl->assign("ONCLICK","abrir_vista('".$v['ruta_mvc']."','base_submodulo','0','".$v['id_vista']."');");
								break;
					case '2'	:	$tpl->assign("ONCLICK","abrir_popup('".$v['ruta_mvc']."','".$v['capa']."','0','".$v['id_vista']."');");
								break;
					case '3'	:	$tpl->assign("ONCLICK",$v['jscript']."('$codigo','".$v['js_destino']."');");
									break;
					default 	:	$tpl->assign("ONCLICK","jAlert('Error de BD')");
									break;
				}
			endforeach;
		}
		$tpl->printToScreen();
	}
	function buscar_prs()
	{
		$tpl = new TemplatePower("views/usuarios/buscar_prs.html");
		$tpl->prepare();
		$cntP = new personas();
		$texto = trim($_POST['texto']);
		$personas = $cntP->buscar_persona($texto);
		if(isset($personas['0']))
		{
			$i=0;
			foreach($personas AS $p):
				$tpl->newBlock("personas");
				if($i%2==0)
				{
					$tpl->assign("STYLE","lectura1");
					$tpl->assign("STYLE_I","lectura1_i");
				}
				else
				{
					$tpl->assign("STYLE","lectura2");
					$tpl->assign("STYLE_I","lectura2_i");
				}
				$tpl->assign("COD_PERSONA",$p['cod_persona']);
				if(file_exists("../img/img_usuarios/".$p['cod_persona'].".jpg"))
					$tpl->assign("IMGURL",$p['cod_persona'].".jpg");
				else
					$tpl->assign("IMGURL", "default.png");
				$tpl->assign("RUT",$p['rut']);
				$tpl->assign("NOMBRE",$p['nombre']." ".$p['apellidos']);
				$i++;
			endforeach;
		}
		unset($personas);
		$tpl->printToScreen();
	}
	function editar_usr()
	{
		$tpl = new TemplatePower("views/usuarios/editar_usr.html");
		$tpl->prepare();
		$cntV = new vistas();
		$cntU = new usuarios();
		$cod_persona = $_POST['codigo'];
		$cod_vista = $_POST['cod_vista'];
		$info_vista = $cntV->select_vista($cod_vista);
		if(isset($info_vista['0']))
		{
			$tpl->assign("LEGEND",$info_vista['0']['nom_vista']);
			$tpl->assign("COD_PERSONA",$cod_persona);
		}
		$tpl->assign("IMGURL","default.png");
		if($cod_persona!='0')
		{
			$persona=$cntU->info_usuario($cod_persona);
			if(isset($persona['0']))
			{
				$tpl->assign("COD_PERSONA",$persona['0']['cod_persona']);
				$tpl->assign("LOGIN",$persona['0']['login']);
				if($persona['0']['cuenta_activa']=='1')
					$tpl->assign("ACTIVO","checked");
				else
					$tpl->assign("ACTIVO","");
				if(file_exists("img/img_usuarios/".$persona['0']['cod_persona'].".jpg"))
					$tpl->assign("IMGURL",$persona['0']['cod_persona'].".jpg");
				else
					$tpl->assign("IMGURL","default.png");
				$tpl->assign("RUT",$persona['0']['rut']);
				$tpl->assign("NOMBRE",$persona['0']['nombre']." ".$persona['0']['apellidos']);
				$tpl->assign("CCO",$persona['0']['nom_cco']);
				$tpl->assign("CARGO",$persona['0']['nom_cargo']);
			}
		}
		else
		{
			$tpl->assign("LEGEND","NUEVA");
			$tpl->assign("COD_PERSONA",'0');
		}
		$tpl->printToScreen();
	}
	function eliminar_usr()
	{
		$cndU = new usuarios();
		$cod_persona=$_POST['cod_persona'];
		$cndU->eliminar_usuario($cod_persona);
	}
	function guardar_sbm_usr()
	{
		$cntM = new modulos();
		$cod_persona = $_POST['cod_persona'];
		$id_modulo = $_POST['id_modulo'];
		$cntM->eliminar_submodulo_persona($cod_persona,$id_modulo);
		$sbm = explode(",",$_POST['sbm']);
		if(is_array($sbm))
		{
			for($i=0;isset($sbm[$i]);$i++)
			{
				$cntM->nuevo_submodulo_persona($sbm[$i],$cod_persona);
			}
		}
		else
		{
			$cntM->nuevo_submodulo_persona($_POST['sbm'],$cod_persona);
		}
	}
	function guardar_usr()
	{
		$cntU = new usuarios();
		$cod_persona = $_POST['cod_persona'];
		$login = trim($_POST['login']);
		$passwd = trim($_POST['passwd']);
		$activa = $_POST['activa'];
		$ingreso = $cntU->ingresar_usuario($cod_persona,$login,$passwd,$activa);
		echo "ok=".$ingreso;
	}
	function guardar_vista_usr()
	{
		$cntV = new vistas();
		$cod_persona = $_POST['cod_persona'];
		$id_submodulo = $_POST['id_submodulo'];
		$cntV->eliminar_vista_persona($cod_persona,$id_submodulo);
		$vista = explode(",",$_POST['vista']);
		if(is_array($vista))
		{
			for($i=0;isset($vista[$i]);$i++)
			{
				$cntV->nueva_vista_persona($vista[$i],$cod_persona);
			}
		}
		else
		{
			$cntV->nueva_vista_persona($vista[0],$cod_persona);
		}
	}
	function lista_usr()
	{
		$tpl = new TemplatePower("views/usuarios/lista_usr.html");
		$tpl->prepare();
		$cntU= new usuarios();
		$cod_persona=$_POST['cod_persona'];
		$cod_cco=$_POST['cod_cco'];
		$cod_cargo=$_POST['cod_cargo'];
		$cod_estado_prs=$_POST['cod_estado_prs'];
		$cod_estado=$_POST['cod_estado'];
		$texto=$_POST['texto'];

		$usuarios=$cntU->listado_usuarios($cod_persona,$cod_cco,$cod_cargo,$cod_estado_prs,$cod_estado,$texto);
		$i=0;
		if(isset($usuarios['0']))
		{
			foreach($usuarios AS $u):
				$tpl->newBlock("usuarios");
				if($i%2==0)
				{
					$tpl->assign("STYLE","lectura1");
					$tpl->assign("STYLE_I","lectura1_i");
				}
				else
				{
					$tpl->assign("STYLE","lectura2");
					$tpl->assign("STYLE_I","lectura2_i");
				}
				$tpl->assign("LOGIN",$u['CUENTA']);
				$tpl->assign("COD_PERSONA",$u['cod_persona']);
				if(file_exists("../img/img_usuarios/".$u['cod_persona'].".jpg"))
					$tpl->assign("IMGURL", $u['cod_persona'].".jpg");
				else
					$tpl->assign("IMGURL", "default.png");
				$tpl->assign("NOMBRE_COMPLETO",$u['NOMBRE_COMPLETO']);
				$tpl->assign("COD_CCO",$u['cod_cco']);
				$tpl->assign("NOM_CCO",$u['NOM_CCO']);
				$tpl->assign("CARGO_TRABAJADOR",$u['NOM_CARGO']);
				$tpl->assign("ESTADO_PERSONA",$u['nom_estado_prs']);
				switch($u['cuenta_activa'])
				{
					case '-1'	:	$tpl->assign("STYLE_E","eliminado_td");
									break;
					case '0'	:	$tpl->assign("STYLE_E","no_vigente_td");
									break;
					case '1'	:	$tpl->assign("STYLE_E","vigente_td");
									break;
				}
				$i++;
			endforeach;
		}
		unset($usuarios);
		$tpl->newBlock("totales");
		$tpl->assign("TOTAL",$i);
		$tpl->printToScreen();
	}
	function mod_usr()
	{
		$tpl = new TemplatePower("views/usuarios/mod_usr.html");
		$tpl->prepare();
		$cntU = new usuarios();
		$cod_persona = $_POST['codigo'];
		$tpl->assign("COD_PERSONA",$cod_persona);
		$usuario = $cntU->info_usuario($cod_persona);
		if(isset($usuario['0']))
		{
			$tpl->assign("NOM_USUARIO",$usuario['0']['nombre']);
			$tpl->assign("LOGIN",$usuario['0']['login']);
		}
		$cntM = new modulos();
		$modulos=$cntM->lista_modulos_persona($cod_persona);
		if(isset($modulos['0']))
		{
			foreach($modulos AS $m):
				$tpl->newBlock("modulos");
				$tpl->assign("ID_MODULO",$m['id_modulo']);
				$tpl->assign("NOM_MODULO", $m['nom_modulo']);
				$tpl->assign("COLOR",$m['color']);
				$tpl->assign("ICONO",$m['icono']);
				$tpl->assign("DESCRIPCION",$m['descripcion']);
				if($m['disponible']=='1')
				{
					$tpl->assign("CHECK",'checked');
					$tpl->assign("ASIGNARMODULOICONO",'CajaSrvLargo');
				}
				else
				{
					$tpl->assign("CHECK",'');
					$tpl->assign("ASIGNARMODULOICONO",'CajaSrvLargoNoSel');
				}
			endforeach;
		}
		$tpl->printToScreen();
	}
	function mostrar_sbr()
	{
		$tpl = new TemplatePower("views/usuarios/ver_srv.html");
		$tpl->prepare();
		$cntM = new modulos();
		$cod_persona=$_POST['cod_persona'];
		$id_modulo=$_POST['id_modulo'];
		$tpl->assign("ID_MODULO",$id_modulo);
		$datos_modulo = $cntM->datos_modulo($id_modulo);
		if(isset($datos_modulo['0']))
		{
			$tpl->assign("NOM_MODULO",$datos_modulo['0']['nom_modulo']);
		}
		$servicios=$cntM->listado_servicios_disponibles($id_modulo,$cod_persona);
		if(isset($servicios['0']))
		{
			foreach($servicios AS $s):
				if($s['disponible']=='1')
				{
					$tpl->newBlock("servicios");
					$tpl->assign("ID_SERVICIO",$s['id_servicio']);
					$tpl->assign("NOM_SERVICIO",$s['nom_servicio']);
				}
			endforeach;
		}
		$tpl->printToScreen();
	}
	function mostrar_usr()
	{
		$tpl = new TemplatePower("views/usuarios/ver_usr.html");
		$tpl->prepare();
		$cntU= new usuarios();
		$cntM = new modulos();
		$anexo_css = "#FFFFFF 5px 4px no-repeat; background-size: 52px 52px;";
		if($_SESSION['ANDROID']==1)
		{
			$anexo_css = "#FFFFFF 3px 3px no-repeat; background-size: 80px 80px;";
		}
		$cod_persona = $_POST['codigo'];
		$persona = $cntU->info_usuario($cod_persona);
		if(isset($persona['0']))
		{
			$tpl->assign("COD_PERSONA",$persona['0']['cod_persona']);
			$tpl->assign("LOGIN",$persona['0']['login']);
			if($persona['0']['cuenta_activa']=='1')
				$tpl->assign("ACTIVO","vigente_td");
			else
				$tpl->assign("ACTIVO","no_vigente_td");
			if(file_exists("img/img_usuarios/".$persona['0']['cod_persona'].".jpg"))
				$tpl->assign("IMGURL",$persona['0']['cod_persona'].".jpg");
			else
				$tpl->assign("IMGURL","default.png");
			$tpl->assign("RUT",$persona['0']['rut']);
			$tpl->assign("NOMBRE",$persona['0']['nombre']." ".$persona['0']['apellidos']);
			$tpl->assign("CCO",$persona['0']['nom_cco']);
			$tpl->assign("CARGO",$persona['0']['nom_cargo']);
		}
		$modulos=$cntM->lista_modulos_persona($cod_persona);
		if(isset($modulos['0']))
		{
			foreach($modulos AS $m):
				if($m['disponible']=='1')
				{
					$tpl->newBlock("modulos");
					$tpl->assign("COLOR",$m['color']);
					$tpl->assign("ID_MODULO",$m['id_modulo']);
					$tpl->assign("NOM_MODULO", $m['nom_modulo']);
					$tpl->assign("ICONO",$m['icono']);
					$tpl->assign("DESCRIPCION",$m['descripcion']);
				}
			endforeach;
		}
		$tpl->printToScreen();
	}
	function mostrar_vista()
	{
		$tpl = new TemplatePower("views/usuarios/mostrar_vistas.html");
		$tpl->prepare();
		$cntM = new modulos();
		$cntU = new usuarios();
		$cod_persona = $_POST['cod_persona'];
		$id_submodulo = $_POST['id_submodulo'];
		$tpl->assign("SUBMODULO",$id_submodulo);
		$submodulo = $cntM->datos_submodulo($id_submodulo);
		if(isset($submodulo['0']))
		{
			$tpl->assign("NOM_SUBMODULO",$submodulo['0']['nom_submodulo']);
		}
		$vistas = $cntU->obtener_vistas_habilitadas($id_submodulo,$cod_persona);
		if(isset($vistas['0']))
		{
			foreach($vistas AS $v):
				if($f['habilitado']=='1')
				{
					$tpl->newBlock("vistas");
					$tpl->assign("ESTILO",$f['estilo']);
					$tpl->assign("ID_VISTA",$f['id_vista']);
					$tpl->assign("NOM_FUNCION",$f['nom_funcion']);
					$tpl->assign("DISABLED_FNC","");
				}
			endforeach;
		}
		$tpl->printToScreen();
	}
	function sbm_usr()
	{
		$tpl = new TemplatePower("views/usuarios/sbm_usr.html");
		$tpl->prepare();
		$cntM = new modulos();
		$cod_persona=$_POST['cod_persona'];
		$id_modulo=$_POST['id_modulo'];
		$tpl->assign("ID_MODULO",$id_modulo);
		$datos_modulo = $cntM->datos_modulo($id_modulo);
		if(isset($datos_modulo['0']))
		{
			$tpl->assign("NOM_MODULO",$datos_modulo['0']['nom_modulo']);
		}
		$submodulos = $cntM->listado_submodulos_disponibles($id_modulo,$cod_persona);
		if(isset($submodulos['0']))
		{
			foreach($submodulos AS $s):
				$tpl->newBlock("submodulos");
				$tpl->assign("ID_SUBMODULO",$s['id_submodulo']);
				$tpl->assign("NOM_SUBMODULO",$s['nom_submodulo']);
				if($s['disponible']=='0')
					$tpl->assign("SELEC","");
				else	
					$tpl->assign("SELEC","checked");
			endforeach;
		}
		$tpl->printToScreen();
	}
	function validar_login_usr()
	{
		$cndU = new usuarios();
		$disponible=$cndU->login_disponible(trim($_POST['login']));
		echo "disponible=".$disponible;
	}
	function vista_usr()
	{
		$tpl = new TemplatePower("views/usuarios/vista_usr.html");
		$tpl->prepare();
		$cntM = new modulos();
		$cntU = new usuarios();
		$cod_persona = $_POST['cod_persona'];
		$id_submodulo = $_POST['id_submodulo'];
		$tpl->assign("ID_SUBMODULO",$id_submodulo);
		$submodulo = $cntM->datos_submodulo($id_submodulo);
		if(isset($submodulo['0']))
		{
			$tpl->assign("NOM_SUBMODULO",$submodulo['0']['nom_submodulo']);
		}
		$cabecera = $cntU->obtener_vistas_habilitadas($id_submodulo,$cod_persona,'1');
		if(isset($cabecera['0']))
		{
			foreach($cabecera AS $c):
				$tpl->newBlock("cabecera");
				$tpl->assign("IMAGEN",$c['imagen']);
				$tpl->assign("ID_VISTA",$c['id_vista']);
				$tpl->assign("NOM_VISTA",$c['nom_vista']);
				$tpl->assign("DISABLED_VISTA","");
				if($c['habilitado']=='1')
					$tpl->assign("CHECK_VISTA","checked");
				else
					$tpl->assign("CHECK_VISTA","");
			endforeach;
		}
		$lineas = $cntU->obtener_vistas_habilitadas($id_submodulo,$cod_persona,'2');
		if(isset($lineas['0']))
		{
			foreach($lineas AS $l):
				$tpl->newBlock("lineas");
				$tpl->assign("IMAGEN",$l['imagen']);
				$tpl->assign("ID_VISTA",$l['id_vista']);
				$tpl->assign("NOM_VISTA",$l['nom_vista']);
				$tpl->assign("DISABLED_VISTA","");
				if($l['habilitado']=='1')
					$tpl->assign("CHECK_VISTA","checked");
				else
					$tpl->assign("CHECK_VISTA","");
			endforeach;
		}
		$tpl->printToScreen();
	}
}

?>