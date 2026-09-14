<?php
include("models/personas.php");
include("models/modulos.php");
include("models/vistas.php");
include("models/usuarios.php");
include("libs/vendor/PHPExcel/Classes/PHPExcel.php");
include("libs/vendor/tcpdf/tablaspdf.php");
class personas_controller extends Controller
{
	function __construct()
	{
		session_start();
		if(!isset($_SESSION['COD_PERSONA']))
		{
			$this->salir("Sesión expirada");
		}
	}
	function index()
	{
		$tpl = new TemplatePower("views/personas/index.html");
		$tpl->prepare();
		$tpl->assign("RAND",rand());
		$cntM = new modulos();
		$id_modulo = $_POST['id_modulo'];
		$modulo = $cntM->info_modulo($id_modulo);
		if(isset($modulo['0']))
		{
			if(file_exists("C:/wamp/www/ayudas/PERSONAS".$id_modulo.".pdf"))
			{
				$tpl->assign("BLOQ","");
				$tpl->assign("MSG_HELP","clic para ver manual de ayuda del servicio ".$modulo['0']['titulo']);
				$tpl->assign("ONCLIC_HELP","cargar_pdf('http://".$_SERVER['SERVER_ADDR']."/ayudas/PERSONAS".$id_modulo.".pdf');");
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
	function base_prs()
	{
		$_SESSION['SUBMODULO'] = trim($_POST['codigo']);
		$tpl = new TemplatePower("views/personas/base_prs.html");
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
					case '4'	:	$tpl->assign("ONCLICK",$v['jscript']."();");
									break;
					default 	:	$tpl->assign("ONCLICK","jAlert('Error de BD')");
									break;
				}
			endforeach;
		}
		$tpl->printToScreen();
	}
	function ciudades_prs()
	{
		$tpl = new TemplatePower("views/personas/ciudades_prs.html");
		$tpl->prepare();
		$cntP= new personas();
		$cod_pais=$_POST['cod_pais'];
		$texto=trim($_POST['texto']);
		$destino=$_POST['destino'];
		$ciudades=$cntP->buscar_ciudades($cod_pais,$texto);
		if(isset($ciudades['0']))
		{
			$i=0;
			foreach($ciudades AS $c):
				$tpl->newBlock("ciudades");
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
				if(file_exists("content/img/banderas/".$c['FLAG'].".png"))
					$tpl->assign("FLAG",$c['FLAG']);
				else
					$tpl->assign("FLAG", "default.png");
				$tpl->assign("DESTINO",$destino);
				$tpl->assign("COD_CIUDAD",$c['cod_ciudad']);
				$tpl->assign("NOM_CIUDAD",$c['nom_ciudad']);
				$i++;
			endforeach;
		}
		unset($ciudades);
		$tpl->printToScreen();
	}
	function editar_prs()
	{
		$tpl = new TemplatePower("views/personas/editar_prs.html");
		$tpl->prepare();
		$cntP = new personas();
		$cntV = new vistas();
		$cod_persona = $_POST['codigo'];
		$cod_vista = $_POST['cod_vista'];
		$info_vista = $cntV->select_vista($cod_vista);
		if(isset($info_vista['0']))
		{
			$tpl->assign("LEGEND",$info_vista['0']['nom_vista']);
			$tpl->assign("COD_PERSONA",$cod_persona);
		}
		if($cod_persona!='0')
		{
			$info=$cntP->select_general($cod_persona);
			if(isset($info['0']))
			{
				list($rut,$dv)=explode("-",$info['0']['rut']);
				$tpl->assign("RUT",(int)$rut);
				$tpl->assign("DV",$dv);
				$tpl->assign("NOMBRE",$info['0']['nombre']);
				$tpl->assign("APELLIDOS",$info['0']['apellidos']);
				$tpl->assign("DIRECCION",$info['0']['direccion']);
				$tpl->assign("COD_PAIS_NAC",$info['0']['cod_pais_nac']);
				$tpl->assign("COD_CIUDAD_NAC",$info['0']['cod_ciudad_nac']);
				$tpl->assign("NOM_CIUDAD_NAC",$info['0']['NOM_CIUDAD_NAC']);
				$tpl->assign("ISO_NAC",$info['0']['ISO_NAC']);
				$tpl->assign("COD_PAIS_RES",$info['0']['cod_pais_res']);
				$tpl->assign("COD_CIUDAD_RES",$info['0']['cod_ciudad_res']);
				$tpl->assign("NOM_CIUDAD_RES",$info['0']['NOM_CIUDAD_RES']);
				$tpl->assign("ISO_RES",$info['0']['ISO_RES']);
				$tpl->assign("FEC_NAC",$info['0']['FEC_NAC']);
				if($info['0']['cod_estado_prs'] > 0)
					$tpl->assign("VIGENTE","checked");
				else
					$tpl->assign("VIGENTE","");
			}
			else
			{
				$tpl->assign("VIGENTE","checked");
				$tpl->assign("COD_CIUDAD_NAC","0");
				$tpl->assign("COD_CIUDAD_RES","0");
				$tpl->assign("ISO_NAC","default.png");
				$tpl->assign("ISO_RES","default.png");
			}
		}
		else
		{
			$tpl->assign("VIGENTE","checked");
			$tpl->assign("COD_CIUDAD_NAC","0");
			$tpl->assign("COD_CIUDAD_RES","0");
			$tpl->assign("ISO_NAC","default");
			$tpl->assign("ISO_RES","default");
		}
		$tpl->printToScreen();
	}
	function eliminar_imagen()
	{
		unlink("../img/img_usuarios/IMG10/".$_POST['cod_persona'].".jpg");
	}
	function eliminar_prs()
	{
		$cntP = new personas();
		$cod_persona=$_POST['cod_persona'];
		$cntP->eliminar_persona($cod_persona);
	}
	function guardar_img()
	{
		$cntU = new util();
		$cod_empresa = $_GET['cod_empresa'];
		$cod_persona = $_GET['cod_persona'];
		$filename = $_FILES['archivo']['name'];
		$tmp_name = $_FILES['archivo']['tmp_name'];
		$filesize = $_FILES['archivo']['size'];
		$uploaddir = "../img/img_usuarios/IMG".$cod_empresa."/".$cod_persona.".jpg";
		/*if(trim($_SERVER['SERVER_ADDR'])=='192.165.9.40')
			$uploaddir2 = "\\\\192.165.6.10/c$/wamp/www/sna/img/img_usuarios/IMG".$cod_empresa."/".$cod_persona.".jpg";
		else
			$uploaddir2 = "\\\\192.165.9.40/c$/wamp/www/sna/img/img_usuarios/IMG".$cod_empresa."/".$cod_persona.".jpg";*/
		$exito=0;
		$exito2=0;
		$tmp_uploaddir="C:/wamp/www/temp/TMP.png";
		$exito=move_uploaded_file($tmp_name,$tmp_uploaddir);
		list($ancho, $altura, $tipo, $atr)=getimagesize($tmp_uploaddir);
		if($ancho > '100' || $altura > '100')
		{
			if($exito)
			{
				$new_altura=(100*$altura)/$ancho;
				$cntU->load($tmp_uploaddir);
				$cntU->resize(100,$new_altura);
				$cntU->save($uploaddir);
				//$cntU->save($uploaddir2);
			}	
		}
		else
		{
			$exito=move_uploaded_file($tmp_name,$uploaddir);
			//$exito2=move_uploaded_file($tmp_name,$uploaddir2);
		}
		unlink($tmp_uploaddir);
	}
	function guardar_prs()
	{
		$cntP = new personas();
		$cod_persona=trim($_POST['cod_persona']);
		$rut=$_POST['rut'];
		$cod_estado_prs=$_POST['cod_estado_prs'];
		$nombre=mb_strtoupper(trim($_POST['nombre']),'utf8');
		$apellidos=mb_strtoupper(trim($_POST['apellidos']),'utf8');
		$fecha_nac=$_POST['fecha_nac'];
		$cod_ciudad_nac=$_POST['cod_ciudad_nac'];
		$cod_ciudad_res=$_POST['cod_ciudad_res'];
		$direccion=trim($_POST['direccion']);
		$existe='0';
		list($cod_persona,$dv)=explode("-",$rut);
		if($cntP->esta_persona($cod_persona)=='0')
		{
			$existe=$cntP->crear_base_persona((int)$cod_persona,$rut,$cod_estado_prs,$nombre,$apellidos,$fecha_nac,$cod_ciudad_nac,$cod_ciudad_res,$direccion);
		}
		else
		{
			$cntP->modificar_persona((int)$cod_persona,$rut,$cod_estado_prs,$nombre,$apellidos,$fecha_nac,$cod_ciudad_nac,$cod_ciudad_res,$direccion);
		}
		echo "existe=".$existe;
	}
	function lista_prs()
	{
		$tpl = new TemplatePower("views/personas/lista_prs.html");
		$tpl->prepare();
		$cntP = new personas();
		$cod_persona = $_POST['cod_persona'];
		$cod_cargo = $_POST['cod_cargo'];
		$cod_prs_calidad = $_POST['cod_prs_calidad'];
		$cod_cco = $_POST['cod_cco'];
		$cod_estado = $_POST['cod_estado'];
		$texto = $_POST['texto'];

		$personas = $cntP->listado_personas($cod_persona,$cod_cargo,$cod_prs_calidad,$cod_cco,$cod_estado,$texto);
		$i=0;
		if(isset($personas['0']))
		{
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
				$tpl->assign("STYLE_E",$p['css_estado_prs']);
				$tpl->assign("STYLE_V",$p['CSS_CALIDAD']);
				$tpl->assign("RUT",$p['rut']);
				$tpl->assign("NOMBRE",$p['nombre']." ".$p['apellidos']);
				$tpl->assign("COD_ESTADO_PRS",$p['cod_estado_prs']);
				$tpl->assign("ESTADO_PERSONA",$p['nom_estado_prs']);
				$tpl->assign("COD_PRS_CALIDAD",$p['COD_PRS_CAL']);
				$tpl->assign("NOM_PRS_CALIDAD",$p['NOM_PRS_CAL']);
				$tpl->assign("COD_CARGO",$p['COD_CARGO']);
				$tpl->assign("CARGO",$p['NOM_CARGO']);
				$tpl->assign("COD_CCO",$p['COD_CCO']);
				$tpl->assign("NOM_CCO",$p['NOM_CCO']);
				$i++;
			endforeach;

			$tpl->newBlock("totales");
			$tpl->assign("TOTAL",$i);
		}
		unset($personas);
		$tpl->printToScreen();
	}
	function mostrar_prs()
	{
		$tpl = new TemplatePower("views/personas/mostrar_prs.html");
		$tpl->prepare();
		$cntP= new personas();
		$cntU= new usuarios();
		$cod_persona=$_POST['codigo'];
		$persona=$cntP->select_persona($cod_persona);
		if(isset($persona['0']))
		{
			$tpl->assign("COD_PERSONA",$persona['0']['cod_persona']);
			if(file_exists("../img/img_usuarios/".$persona['0']['cod_persona'].".jpg"))
				$tpl->assign("IMGURL", "IMG/".$persona['0']['cod_persona'].".jpg");
			else
				$tpl->assign("IMGURL", "default.png");
			switch($persona['0']['cod_estado_prs'])
			{
				case '0':	$tpl->assign("EST_STYLE","bg_gris");
							break;
				case '1':	$tpl->assign("EST_STYLE","bg_verde");
							break;
				default:	$tpl->assign("EST_STYLE","bg_rojo");
							break;
			}
			$tpl->assign("NOMBRE",$persona['0']['nombre']." ".$persona['0']['apellidos']);
			$tpl->assign("RUT",$persona['0']['rut']);
			$tpl->assign("ESTADO",$persona['0']['nom_estado_prs']);
			$tpl->assign("NOM_CALIDAD",$persona['0']['nom_prs_calidad']);
			$tpl->assign("CARGO",$persona['0']['nom_cargo']);
			$tpl->assign("EMPRESA",$persona['0']['nom_empresa']);
			$tpl->assign("FCONTRATO",$persona['0']['fecha']);
			$tpl->assign("NOM_SEDE",$persona['0']['nom_sede']);
			$tpl->assign("COD_CCO",$persona['0']['cod_cco']);
			$tpl->assign("CCO",$persona['0']['nom_cco']);			
		}
		$tpl->printToScreen();
	}
	function paises_prs()
	{
		$tpl = new TemplatePower("views/personas/paises_prs.html");
		$tpl->prepare();
		$cntP= new personas();
		$texto=trim($_POST['texto']);
		$destino=$_POST['destino'];
		$paises=$cntP->buscar_pais($texto);
		if(isset($paises['0']))
		{
			$i=0;
			foreach($paises AS $p):
				$tpl->newBlock("paises");
				if($i%2==0)
					$tpl->assign("STYLE","lectura1");
				else
					$tpl->assign("STYLE","lectura2");
				if(file_exists("content/img/banderas/".$p['FLAG'].".png"))
					$tpl->assign("FLAG",$p['FLAG']);
				else
					$tpl->assign("FLAG", "default.png");
				$tpl->assign("DESTINO",$destino);
				$tpl->assign("COD_PAIS",$p['cod_pais']);
				$tpl->assign("NOM_PAIS",$p['nom_pais']);
				$i++;
			endforeach;
		}
		unset($paises);
		$tpl->printToScreen();
	}
	function ver_perfil()
	{
		$tpl = new TemplatePower("views/personas/ver_perfil.html");
		$tpl->prepare();
		$cntP= new personas();
		$cntU= new usuarios();
		$cod_persona=$_POST['cod_persona'];
		$persona=$cntP->select_persona($cod_persona);
		if(isset($persona['0']))
		{
			$tpl->assign("COD_PERSONA",$persona['0']['cod_persona']);
			if(file_exists("../img/img_usuarios/".$persona['0']['cod_persona'].".jpg"))
				$tpl->assign("IMGURL", "IMG/".$persona['0']['cod_persona'].".jpg");
			else
				$tpl->assign("IMGURL", "default.png");
			switch($persona['0']['cod_estado_prs'])
			{
				case '0':	$tpl->assign("EST_STYLE","bg_gris");
							break;
				case '1':	$tpl->assign("EST_STYLE","bg_verde");
							break;
				default:	$tpl->assign("EST_STYLE","bg_rojo");
							break;
			}
			$tpl->assign("NOMBRE",$persona['0']['nombre']." ".$persona['0']['apellidos']);
			$tpl->assign("RUT",$persona['0']['rut']);
			$tpl->assign("ESTADO",$persona['0']['nom_estado_prs']);
			$tpl->assign("CARGO",$persona['0']['nom_cargo']);
			$tpl->assign("EMPRESA",$persona['0']['nom_empresa']);
			$tpl->assign("FCONTRATO",$persona['0']['fecha']);
			$tpl->assign("NOM_SEDE",$persona['0']['nom_sede']);
			$tpl->assign("COD_CCO",$persona['0']['cod_cco']);
			$tpl->assign("CCO",$persona['0']['nom_cco']);			
		}
		$tpl->printToScreen();
	}
}

?>