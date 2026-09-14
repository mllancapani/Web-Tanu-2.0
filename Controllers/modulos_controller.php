<?php
include("models/modulos.php");
include("models/usuarios.php");
include("models/vistas.php");
include("libs/vendor/PHPExcel/Classes/PHPExcel.php");
include("libs/vendor/tcpdf/tablaspdf.php");
class modulos_controller extends Controller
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
		$tpl = new TemplatePower("views/modulos/index.html");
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
	function base_mod()
	{
		$_SESSION['SUBMODULO'] = trim($_POST['codigo']);
		$tpl = new TemplatePower("views/modulos/base_mod.html");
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
	function lista_mod()
	{
		$tpl = new TemplatePower("views/modulos/lista_mod.html");
		$tpl->prepare();

		$id_modulo = $_POST['id_modulo'];
		$id_supermodulo = $_POST['id_supermodulo'];
		$cod_cco = $_POST['cod_cco'];
		$cod_estado = $_POST['cod_estado'];
		$texto = $_POST['texto'];

		$cntM = new modulos();
		$modulo = $cntM->listado_modulos($id_modulo,$id_supermodulo,$cod_cco,$cod_estado,$texto);
		if(isset($modulo['0']))
		{
			$i=0;
			foreach($modulo AS $m):
				$tpl->newBlock("modulos");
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
				$tpl->assign("ID_MODULO",$m['id_modulo']);
				$tpl->assign("COLOR",$m['color']);
				$tpl->assign("ICONO",$m['icono']);
				$tpl->assign("NOM_MODULO",$m['nom_modulo']);
				$tpl->assign("ID_SUPERMODULO",$m['id_supermodulo']);
				$tpl->assign("NOM_SUPERMODULO",$m['nom_supermodulo']);
				$tpl->assign("COD_CCO",$m['COD_CCO']);
				$tpl->assign("NOM_CCO",$m['nom_cco']);
				$tpl->assign("COD_ESTADO",$m['vigente']);
				if($m['vigente']=='1')
				{
					$tpl->assign("NOM_ESTADO","VIGENTE");
					$tpl->assign("STYLE_E","vigente_td");
				}
				else
				{
					$tpl->assign("NOM_ESTADO","NO VIGENTE");
					$tpl->assign("STYLE_E","no_vigente_td");
				}
				$tpl->assign("DESCRIPCION",$m['descripcion']);
				$i++;
			endforeach;

			$tpl->newBlock("totales");
			$tpl->assign("TOTAL",$i);
		}
		$tpl->printToScreen();
	}
	function editar_mod()
	{
		$tpl = new TemplatePower("views/modulos/editar_mod.html");
		$tpl->prepare();
		$cntV = new vistas();
		$cntM = new modulos();
		$id_modulo = $_POST['codigo'];
		$cod_vista = $_POST['cod_vista'];
		$info_vista = $cntV->select_vista($cod_vista);
		if(isset($info_vista['0']))
		{
			$tpl->assign("LEGEND",$info_vista['0']['nom_vista']);
			$tpl->assign("ID_MODULO",$id_modulo);
		}
		if($id_modulo != '0')
		{
			$modulo = $cntM->datos_modulo($id_modulo);
			if(isset($modulo['0']))
			{
				$tpl->assign("ID_SUPERMODULO",$modulo['0']['id_supermodulo']);
				$tpl->assign("COD_CCO",$modulo['0']['cod_cco']);
				$tpl->assign("NOM_MODULO",$modulo['0']['nom_modulo']);
				$tpl->assign("DESCRIPCION",$modulo['0']['descripcion']);
				$tpl->assign("URL",$modulo['0']['url']);
				$tpl->assign("COLOR",$modulo['0']['color']);
				$tpl->assign("ICONO",$modulo['0']['icono']);
				if($modulo['0']['vigente'] == '1')
					$tpl->assign("VARCHECKED","checked");
				else
					$tpl->assign("VARCHECKED","");
			}
		}
		else
		{
			$tpl->assign("LEGEND","NUEVO");
			$tpl->assign("ID_MODULO",'0');
			$tpl->assign("ICONO","sin_icono.png");
		}
		$supermodulos = $cntM->obtener_supermodulos();
		if(isset($supermodulos['0']))
		{
			foreach($supermodulos AS $s):
				$tpl->newBlock("supermodulos");
				$tpl->assign("ID_SUPERMODULO",$s['id_supermodulo']);
				$tpl->assign("NOM_SUPERMODULO",$s['nom_supermodulo']);
			endforeach;
		}
		$cco = $cntM->obtener_ccos();
		if(isset($cco['0']))
		{
			foreach($cco AS $c):
				$tpl->newBlock("ccos");
				$tpl->assign("COD_CCO",$c['cod_cco']);
				$tpl->assign("NOM_CCO",$c['nom_cco']);
			endforeach;
		}
		$tpl->printToScreen();
	}
	function eliminar_mod()
	{
		$cndS = new modulos();
		$id_modulo = $_POST['id_modulo'];
		$cndS->elimina_modulo($id_modulo);
	}
	function guardar_mod()
	{
		$cntM = new modulos();
		$id_modulo = $_POST['id_modulo'];
		$nom_modulo = mb_strtoupper(trim($_POST['nom_modulo']),'utf8');
		$descripcion = mb_strtoupper(trim($_POST['descripcion']),'utf8');
		$url = $_POST['url'];
		$icono = $_POST['icono'];
		$id_supermodulo = $_POST['id_supermodulo'];
		$cod_cco = $_POST['cod_cco'];
		$vigente = $_POST['vigente'];
		if($id_modulo == 0)
		{
			$cntM->nuevo_modulo($cod_cco,$id_supermodulo,$nom_modulo,$descripcion,$url,$icono,$vigente);
		}
		else
		{
			$cntM->actualiza_modulo($id_modulo,$cod_cco,$id_supermodulo,$nom_modulo,$descripcion,$url,$icono,$vigente);
		}
	}
	function mostrar_mod()
	{
		$tpl = new TemplatePower("views/modulos/mostrar_mod.html");
		$tpl->prepare();
		$cntM = new modulos();
		$id_modulo = $_POST['codigo'];
		$modulo = $cntM->datos_modulo($id_modulo);
		if(isset($modulo['0']))
		{
			if($modulo['0']['vigente']=='1')
				$tpl->assign("STYLE_E","vigente_td");
			else
				$tpl->assign("STYLE_E","no_vigente_td");
			$tpl->assign("ICONO",$modulo['0']['icono']);
			$tpl->assign("NOM_MODULO",$modulo['0']['nom_modulo']);
			$tpl->assign("URL",$modulo['0']['url']);
			$tpl->assign("COLOR",$modulo['0']['color']);
			$tpl->assign("ICONO",$modulo['0']['icono']);
			$tpl->assign("NOM_CCO",$modulo['0']['nom_supermodulo']);
		}
		$tpl->printToScreen();
	}
	function xlsx_modulos()
	{
		$objPHPExcel = new PHPExcel();
		$objPHPExcel->getProperties()->setCreator("Maarten Balliauw")
								 ->setLastModifiedBy("Maarten Balliauw")
								 ->setTitle("Office 2007 XLSX Test Document")
								 ->setSubject("Office 2007 XLSX Test Document")
								 ->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.")
								 ->setKeywords("office 2007 openxml php")
								 ->setCategory("Test result file");
		$cntM = new modulos();
		$id_modulo = $_POST['id_modulo'];
		$id_supermodulo = $_POST['id_supermodulo'];
		$cod_cco = $_POST['cod_cco'];
		$cod_estado = $_POST['cod_estado'];
		$texto = $_POST['texto'];
		$modulo = $cntM->listado_modulos($id_modulo,$id_supermodulo,$cod_cco,$cod_estado,$texto);
		$i=3;
		$estilo = array(
			'fill' => array( 
	                    'type' => PHPExcel_Style_Fill::FILL_SOLID, 
	                    'color' => array('rgb'=>'004d71'), 
	                ), 
			'font'  => array(
				'bold'  => true,
				'size'  => 9,
				'color' => array('rgb'=>'ffffff'), 
			));
		$lectura1 = array(
			'fill' => array( 
	                    'type' => PHPExcel_Style_Fill::FILL_SOLID, 
	                    'color' => array('rgb'=>'f7f7f7'), 
	                ),
			'font'  => array(
				'size'  => 9,
			));
		$lectura2 = array(
			'fill' => array( 
	                    'type' => PHPExcel_Style_Fill::FILL_SOLID, 
	                    'color' => array('rgb'=>'e2e2e2'), 
	                ),
			'font'  => array(
				'size'  => 9,
			));
		if(isset($modulo['0']))
		{
			$estado="NO VIGENTE";
			$objPHPExcel->setActiveSheetIndex(0)
	            ->setCellValue('A2',"FECHA")
				->setCellValue('B2',"CÓDIGO")
				->setCellValue('C2',"MÓDULO")
	            ->setCellValue('D2',"DESCRIPCIÓN")
				->setCellValue('E2',"URL")
				->setCellValue('F2',"ESTADO")
				->setCellValue('G2',"USUARIO CREADOR")
				->setCellValue('H2',"ÁMBITO");
			$objPHPExcel->setActiveSheetIndex(0)->getStyle("A2")->applyFromArray($estilo);
			$objPHPExcel->setActiveSheetIndex(0)->getStyle("B2")->applyFromArray($estilo);
			$objPHPExcel->setActiveSheetIndex(0)->getStyle("C2")->applyFromArray($estilo);
			$objPHPExcel->setActiveSheetIndex(0)->getStyle("D2")->applyFromArray($estilo);
			$objPHPExcel->setActiveSheetIndex(0)->getStyle("E2")->applyFromArray($estilo);
			$objPHPExcel->setActiveSheetIndex(0)->getStyle("F2")->applyFromArray($estilo);
			$objPHPExcel->setActiveSheetIndex(0)->getStyle("G2")->applyFromArray($estilo);
			$objPHPExcel->setActiveSheetIndex(0)->getStyle("H2")->applyFromArray($estilo);
			$objPHPExcel->setActiveSheetIndex(0)->getColumnDimension("A")->setAutoSize(true);
			$objPHPExcel->setActiveSheetIndex(0)->getColumnDimension("B")->setAutoSize(true);
			$objPHPExcel->setActiveSheetIndex(0)->getColumnDimension("C")->setAutoSize(true);
			$objPHPExcel->setActiveSheetIndex(0)->getColumnDimension("D")->setAutoSize(true);
			$objPHPExcel->setActiveSheetIndex(0)->getColumnDimension("E")->setAutoSize(true);
			$objPHPExcel->setActiveSheetIndex(0)->getColumnDimension("F")->setAutoSize(true);
			$objPHPExcel->setActiveSheetIndex(0)->getColumnDimension("G")->setAutoSize(true);
			$objPHPExcel->setActiveSheetIndex(0)->getColumnDimension("H")->setAutoSize(true);
			$estilo_linea=array(array());
			foreach($modulo AS $m):
				if($m['vigente']=='1')
					$estado="VIGENTE";
				else
					$estado="NO VIGENTE";
				$objPHPExcel->setActiveSheetIndex(0)
				->setCellValue('A'.$i,$m['FECHA_C'])
				->setCellValue('B'.$i,$m['id_modulo'])
				->setCellValue('C'.$i,$m['nom_modulo'])
	            ->setCellValue('D'.$i,$m['descripcion'])
	            ->setCellValue('E'.$i,$m['url'])
	            ->setCellValue('F'.$i,$estado)
	            ->setCellValue('G'.$i,$m['apellidos']." ".$m['nombre'])
				->setCellValue('H'.$i,$m["nom_cco"]);
				if($i%2==0)
					$estilo_linea = $lectura1;
				else
					$estilo_linea = $lectura2;
				$objPHPExcel->setActiveSheetIndex(0)->getStyle('A'.$i)->applyFromArray($estilo_linea);
				$objPHPExcel->setActiveSheetIndex(0)->getStyle('B'.$i)->applyFromArray($estilo_linea);
				$objPHPExcel->setActiveSheetIndex(0)->getStyle('C'.$i)->applyFromArray($estilo_linea);
				$objPHPExcel->setActiveSheetIndex(0)->getStyle('D'.$i)->applyFromArray($estilo_linea);
				$objPHPExcel->setActiveSheetIndex(0)->getStyle('E'.$i)->applyFromArray($estilo_linea);
				$objPHPExcel->setActiveSheetIndex(0)->getStyle('F'.$i)->applyFromArray($estilo_linea);
				$objPHPExcel->setActiveSheetIndex(0)->getStyle('G'.$i)->applyFromArray($estilo_linea);
				$objPHPExcel->setActiveSheetIndex(0)->getStyle('H'.$i)->applyFromArray($estilo_linea);
				$i++;
			endforeach;
		}
		$filename = "MOD".date("y").date("m").date("d").date("i").date("s").".xlsx";
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header("Content-Disposition: attachment;filename=".$filename);
		header("Cache-Control: max-age=0");
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		mkdir("c:/wamp64/www/outexcel/","0777");
		$objWriter->save("c:/wamp64/www/outexcel/".$filename);
		mkdir("c:/wamp64/www/outexcel/","0755");
		echo "filename=".$filename;
	}
	/***************** SUB-MODULOS*******************/
	function base_sbm()
	{
		$_SESSION['SUBMODULO'] = trim($_POST['codigo']);
		$tpl = new TemplatePower("views/modulos/base_sbm.html");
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
	function lista_sbm()
	{
		$tpl = new TemplatePower("views/modulos/lista_sbm.html");
		$tpl->prepare();
		$id_submodulo = $_POST['id_submodulo'];
		$id_modulo = $_POST['id_modulo'];
		$id_supermodulo = $_POST['id_supermodulo'];
		$cod_estado = $_POST['cod_estado'];
		$texto = $_POST['texto'];

		$cntM = new modulos();
		$submodulo = $cntM->listado_submodulos($id_submodulo,$id_modulo,$id_supermodulo,$cod_estado,$texto);
		$i=0;
		if(isset($submodulo['0']))
		{
			foreach($submodulo AS $s):
				$tpl->newBlock("submodulos");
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
				$tpl->assign("ID_SUBMODULO",$s['id_submodulo']);
				$tpl->assign("NOM_SUBMODULO",$s['nom_submodulo']);
				$tpl->assign("ID_MODULO",$s['id_modulo']);
				$tpl->assign("NOM_MODULO",$s['nom_modulo']);
				if($s['vigente']=='1')
					$tpl->assign("STYLE_E","vigente_td");
				else
					$tpl->assign("STYLE_E","no_vigente_td");
				$tpl->assign("ID_SUPERMODULO",$s['id_supermodulo']);
				$tpl->assign("NOM_SUPERMODULO",$s['nom_supermodulo']);
				$tpl->assign("COD_CCO",$s['cod_cco']);
				$tpl->assign("NOM_CCO",$s['nom_cco']);
				$tpl->assign("ITEM",$s['item']);
				$i++;
			endforeach;
		}
		$tpl->newBlock("totales");
		$tpl->assign("TOTAL",$i);
		$tpl->printToScreen();
	}
	function editar_sbm()
	{
		$tpl = new TemplatePower("views/modulos/editar_sbm.html");
		$tpl->prepare();
		$cntM = new modulos();
		$cntV = new vistas();
		$id_submodulo = $_POST['codigo'];
		$cod_vista = $_POST['cod_vista'];
		$info_vista = $cntV->select_vista($cod_vista);
		if(isset($info_vista['0']))
		{
			$tpl->assign("LEGEND",$info_vista['0']['nom_vista']);
			$tpl->assign("ID_SUBMODULO",$id_submodulo);
		}
		if($id_submodulo!='0')
		{
			$sbm = $cntM->select_submodulo($id_submodulo);
			if(isset($sbm['0']))
			{
				$tpl->assign("NOM_SUBMODULO",$sbm['0']['nom_submodulo']);
				$tpl->assign("VISTA",$sbm['0']['nom_vista']);
				$tpl->assign("ID_MODULO",$sbm['0']['id_modulo']);
				$tpl->assign("ITEM",$sbm['0']['item']);
				if($sbm['0']['vigente']=='1')
					$tpl->assign("ACTIVO","checked");
				else
					$tpl->assign("ACTIVO","");
			}
		}
		$modulos = $cntM->listado_modulos_activos();
		if(isset($modulos['0']))
		{
			foreach($modulos AS $m):
				$tpl->newBlock("modulos");
				$tpl->assign("ID_MODULO",$m['id_modulo']);
				$tpl->assign("NOM_MODULO",$m['nom_modulo']);
			endforeach;
		}
		$vistas = $cntV->listado_vistas_base_activas();
		if(isset($vistas['0']))
		{
			foreach($vistas AS $v):
				$tpl->newBlock("vistas");
				$tpl->assign("ID_VISTA",$v['id_vista']);
				$tpl->assign("NOM_VISTA",$v['nom_vista']);
			endforeach;
		}
		for($i=1;$i<7;$i++)
		{
			$tpl->newBlock("items");
			$tpl->assign("ITEM",$i);
		}
		$tpl->printToScreen();
	}
	function items()
	{
		$tpl = new TemplatePower("views/modulos/items.html");
		$tpl->prepare();
		$cntS = new modulos();
		$items = $cntS->items_no_disponibles($_POST['id_modulo']);
		if(isset($items['0']))
		{
			$valido = 1;
			for($i = 1;$i <= 8;$i++)
			{
				foreach($items AS $it):
					if($i == $it['item'])
					{
						$valido = 0;
						break;
					}
				endforeach;
				if($valido == 1)
				{
					$tpl->newBlock("items");
					$tpl->assign("ITEM",$i);
				}
				$valido = 1;
			}
		}
		else
		{
			$tpl->newBlock("items");
			$tpl->assign("ITEM","1");
		}
		$tpl->printToScreen();
	}
	function guardar_sbm()
	{
		$cntV = new vistas();
		$cntM = new modulos();
		$id_submodulo = $_POST['id_submodulo'];
		$id_modulo = $_POST['id_modulo'];
		$nom_submodulo = mb_strtoupper(trim($_POST['nom_submodulo']),'utf8');
		$id_vista = $_POST['id_vista'];
		$item = $_POST['item'];
		$activo = $_POST['activo'];
		$salida = '0';
		if($id_submodulo == 0)
		{
			if($cntV->esta_vista_sbm($id_submodulo,$id_vista)=='0')
			{
				$cntM->nuevo_submodulo($id_modulo,$nom_submodulo,$id_vista,$activo,$item);
				$salida = '1';
			}
		}
		else
		{
			$cntM->modificar_submodulo($id_submodulo,$id_modulo,$nom_submodulo,$id_vista,$activo,$item);
		}
	}
	function mostrar_sbm()
	{
		$tpl = new TemplatePower("views/modulos/mostrar_sbm.html");
		$tpl->prepare();
		$cntM= new modulos();
		$id_submodulo = $_POST['codigo'];
		$sbm = $cntM->select_submodulo($id_submodulo);
		if(isset($sbm['0']))
		{
			if($sbm['0']['vigente']=='1')
				$tpl->assign("STYLE_E","vigente_td");
			else
				$tpl->assign("STYLE_E","no_vigente_td");
			$tpl->assign("NOM_SERVICIO",$sbm['0']['nom_submodulo']);
			$tpl->assign("NOM_MODULO",$sbm['0']['nom_modulo']);
			$tpl->assign("VISTA",$sbm['0']['nom_vista']);
			$tpl->assign("ITEM",$sbm['0']['item']);
		}
		$tpl->printToScreen();
	}
	function eliminar_sbm()
	{
		$cndS = new modulos();
		$id_submodulo = $_POST['id_submodulo'];
		$cndS->elimina_submodulo($id_submodulo);
	}
	function base_vista_sbm()
	{
		$_SESSION['SUBMODULO'] = trim($_POST['codigo']);
		$tpl = new TemplatePower("views/modulos/base_vistas_sbm.html");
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
	function base_vistas()
	{
		$_SESSION['SUBMODULO'] = trim($_POST['codigo']);
		$tpl = new TemplatePower("views/modulos/base_vistas.html");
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
	function lista_vistas()
	{
		$tpl = new TemplatePower("views/modulos/lista_vistas.html");
		$tpl->prepare();
		$cntV = new vistas();
		$id_vista = $_POST['id_vista'];
		$vigente = $_POST['vigente'];
		$cod_ubicacion = $_POST['cod_ubicacion'];
		$cod_tipo_vista = $_POST['cod_tipo_vista'];
		$cod_usuario = $_POST['cod_usuario'];
		$texto = $_POST['texto'];

		$vistas = $cntV->listado_vistas($id_vista,$cod_tipo_vista,$cod_ubicacion,$vigente,$cod_usuario,$texto);
		$i=0;
		$ruta_base = explode("\\",getcwd());
		array_pop($ruta_base);
		if(isset($vistas['0']))
		{
			$id_modulo = array();
			$id_submodulo = array();
			foreach($vistas AS $v):
				$tpl->newBlock("vistas");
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
				$tpl->assign("ID_VISTA",$v['id_vista']);
				$tpl->assign("NOM_VISTA",$v['nom_vista']);
				$tpl->assign("COD_TIPO_VISTA",$v['cod_tipo_vista']);
				$tpl->assign("NOM_TIPO_VISTA",$v['nom_tipo_vista']);
				$tpl->assign("COD_UBICACION",$v['cod_ubicacion']);
				$tpl->assign("NOM_UBICACION",$v['nom_ubicacion']);
				$tpl->assign("RUTA",$v['ruta']);
				$tpl->assign("USUARIO",$v['nombre']." ".$v['apellidos']);
				if($v['vigente']=='1')
					$tpl->assign("STYLE_E","vigente_td");
				else
					$tpl->assign("STYLE_E","no_vigente_td");
				if(file_exists(implode("/",$ruta_base)."/".$v['ruta']))
					$tpl->assign("STYLE_D","vigente_td");
				else
					$tpl->assign("STYLE_D","no_vigente_td");
				$i++;
			endforeach;
			$tpl->newBlock("totales");
			$tpl->assign("TOTAL",$i);
		}
		$tpl->printToScreen();
	}
	function editar_vista()
	{
		$tpl = new TemplatePower("views/modulos/editar_vista.html");
		$tpl->prepare();
		$cntV = new vistas();
		$cntM = new modulos();
		$id_vista = $_POST['codigo'];
		$cod_vista = $_POST['cod_vista'];
		$info_vista = $cntV->select_vista($cod_vista);
		if(isset($info_vista['0']))
		{
			$tpl->assign("LEGEND",$info_vista['0']['nom_vista']);
			$tpl->assign("ID_VISTA",$id_vista);
		}
		if($id_vista!='0')
		{
			$vista = $cntV->select_vista($id_vista);
			if(isset($vista['0']))
			{
				$tpl->assign("ID_VISTA",$vista['0']['id_vista']);
				$tpl->assign("NOM_VISTA",$vista['0']['nom_vista']);
				$tpl->assign("COD_TIPO_VISTA",$vista['0']['cod_tipo_vista']);
				$tpl->assign("JSCRIPT",$vista['0']['jscript']);
				$tpl->assign("RUTA",$vista['0']['ruta']);
				$tpl->assign("IMAGEN",$vista['0']['imagen']);
				$tpl->assign("COD_UBICACION",$vista['0']['cod_ubicacion']);
				if($vista['0']['vigente'] == '1')
					$tpl->assign("CHECKED","checked");
				else
					$tpl->assign("CHECKED","");
			}
			else
			{
				$tpl->assign("IMAGEN","sin_icono.png");
			}
		}
		else
		{
			$tpl->assign("IMAGEN","sin_icono.png");
		}
		$vistas = $cntV->listado_tipo_vistas_activas();
		if(isset($vistas['0']))
		{
			foreach($vistas AS $v):
				$tpl->newBlock("tipo_vistas");
				$tpl->assign("COD_TIPO_VISTA",$v['cod_tipo_vista']);
				$tpl->assign("NOM_TIPO_VISTA",$v['nom_tipo_vista']);
			endforeach;
		}
		$ubicaciones = $cntV->listado_ubicaciones();
		if(isset($ubicaciones['0']))
		{
			foreach($ubicaciones AS $u):
				$tpl->newBlock("ubicaciones");
				$tpl->assign("COD_UBICACION",$u['cod_ubicacion']);
				$tpl->assign("NOM_UBICACION",$u['nom_ubicacion']);
			endforeach;
		}
		$tpl->printToScreen();
	}
	function lista_vistas_sbm()
	{
		$tpl = new TemplatePower("views/modulos/lista_vistas_sbm.html");
		$tpl->prepare();
		$cntV = new vistas();
		$id_vista = $_POST['id_vista'];
		$id_modulo = $_POST['id_modulo'];
		$id_submodulo = $_POST['id_submodulo'];
		$vigente = $_POST['vigente'];
		$cod_tipo_vista = $_POST['cod_tipo_vista'];
		$texto = $_POST['texto'];
		$vistas = $cntV->listado_vistas_sbm($id_vista,$id_modulo,$id_submodulo,$cod_tipo_vista,$vigente,$texto);
		$i=0;
		if(isset($vistas['0']))
		{
			$id_modulo = array();
			$id_submodulo = array();
			foreach($vistas AS $v):
				$tpl->newBlock("vistas");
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
				$tpl->assign("ID_VISTA_SBM",$v['id_vista_sbm']);
				$tpl->assign("ID_VISTA",$v['id_vista']);
				$tpl->assign("NOM_VISTA",$v['nom_vista']);
				$tpl->assign("ID_MODULO",$v['id_modulo']);
				$tpl->assign("NOM_MODULO",$v['nom_modulo']);
				$tpl->assign("ID_SUBMODULO",$v['id_submodulo']);
				$tpl->assign("NOM_SUBMODULO",$v['nom_submodulo']);
				$tpl->assign("COD_TIPO_VISTA",$v['cod_tipo_vista']);
				$tpl->assign("NOM_TIPO_VISTA",$v['nom_tipo_vista']);
				if($v['vigente']=='1')
					$tpl->assign("STYLE_E","vigente_td");
				else
					$tpl->assign("STYLE_E","no_vigente_td");
				$i++;
			endforeach;
			$tpl->newBlock("totales");
			$tpl->assign("TOTAL",$i);
		}
		$tpl->printToScreen();
	}
	function editar_vista_sbm()
	{
		$tpl = new TemplatePower("views/modulos/editar_vista_sbm.html");
		$tpl->prepare();
		$cntV = new vistas();
		$cntM = new modulos();
		$id_vista_sbm = $_POST['codigo'];
		$cod_vista = $_POST['cod_vista'];
		$info_vista = $cntV->select_vista($cod_vista);
		if(isset($info_vista['0']))
		{
			$tpl->assign("LEGEND",$info_vista['0']['nom_vista']);
			$tpl->assign("ID_VISTA_SBM",$id_vista_sbm);
		}
		if($id_vista_sbm!='0')
		{
			$vista_sbm = $cntV->select_vista_sbm($id_vista_sbm);
			if(isset($vista_sbm['0']))
			{
				$tpl->assign("ID_SUBMODULO",$vista_sbm['0']['id_submodulo']);
				$tpl->assign("ID_VISTA",$vista_sbm['0']['id_vista']);
				$tpl->assign("ID_VISTA_PADRE",$vista_sbm['0']['id_vista_padre']);
				$tpl->assign("COD_TIPO_VENTANA",$vista_sbm['0']['cod_tipo_ventana']);
				$tpl->assign("CAPA",$vista_sbm['0']['capa']);
				$tpl->assign("JS_DESTINO",$vista_sbm['0']['js_destino']);
				$tpl->assign("ANCHO",$vista_sbm['0']['ancho']);
				$tpl->assign("ALTO",$vista_sbm['0']['alto']);
				if($vista_sbm['0']['vigente'] == '1')
					$tpl->assign("ACTIVO","checked");
				else
					$tpl->assign("ACTIVO","");
				if($vista_sbm['0']['auto_dimension'] == '1')
					$tpl->assign("AUTO_ACTIVO","checked");
				else
					$tpl->assign("AUTO_ACTIVO","");
			}
		}
		$submodulos = $cntM->listado_submodulos_vigentes();
		if(isset($submodulos['0']))
		{
			foreach($submodulos AS $s):
				$tpl->newBlock("submodulos");
				$tpl->assign("ID_SUBMODULO",$s['id_submodulo']);
				$tpl->assign("NOM_SUBMODULO",$s['nom_modulo']." / ".$s['nom_submodulo']);
			endforeach;
		}
		$tipo_ventana = $cntV->listado_tipo_ventanas_activas();
		if(isset($tipo_ventana['0']))
		{
			foreach($tipo_ventana AS $t):
				$tpl->newBlock("tipo_ventanas");
				$tpl->assign("COD_TIPO_VENTANA",$t['cod_tipo_ventana']);
				$tpl->assign("NOM_TIPO_VENTANA",$t['nom_tipo_ventana']);
			endforeach;
		}
		$tpl->printToScreen();
	}
	function guardar_vista()
	{
		$cntV = new vistas();
		$id_vista = $_POST['id_vista'];
		$vigente = $_POST['vigente'];
		$nom_vista = mb_strtoupper(trim($_POST['nom_vista']),'utf8');
		$cod_tipo_vista = $_POST['cod_tipo_vista'];
		$ruta = $_POST['ruta'];
		$cod_ubicacion = $_POST['cod_ubicacion'];
		$jscript = $_POST['jscript'];
		$imagen = $_POST['imagen'];
		$ruta_base = explode("\\",getcwd());
		array_pop($ruta_base);
		$salida = '0';
		if(file_exists(implode("/",$ruta_base)."/".$ruta))
		{
			if($id_vista == 0)
			{
				$cntV->ingresar_vista($cod_tipo_vista,$cod_ubicacion,$nom_vista,$ruta,$jscript,$imagen,$vigente);
			}
			else
			{
				$cntV->modificar_vista($id_vista,$cod_tipo_vista,$cod_ubicacion,$nom_vista,$ruta,$jscript,$imagen,$vigente);
			}
			$salida = '1';
		}
		echo "salida=".$salida;
	}
	function guardar_vista_sbm()
	{
		$cndV = new vistas();
		$id_vista_sbm = $_POST['id_vista_sbm'];
		$id_submodulo = $_POST['id_submodulo'];
		$id_vista = $_POST['id_vista'];
		$id_vista_padre = $_POST['id_vista_padre'];
		$cod_tipo_ventana = $_POST['cod_tipo_ventana'];
		$capa = $_POST['capa'];
		$auto_dimension = $_POST['auto_dimension'];
		$ancho = $_POST['ancho'];
		$alto = $_POST['alto'];
		$js_destino = $_POST['js_destino'];
		$vigente = $_POST['vigente'];
		
		if($id_vista_sbm == 0)
		{
			$cndV->ingresar_vista_sbm($id_submodulo,$id_vista,$id_vista_padre,$capa,$cod_tipo_ventana,$js_destino,$auto_dimension,$ancho,$alto,$vigente);
		}
		else
		{
			$cndV->modificar_vista_sbm($id_vista_sbm,$id_submodulo,$id_vista,$id_vista_padre,$capa,$cod_tipo_ventana,$js_destino,$auto_dimension,$ancho,$alto,$vigente);
		}
	}
	function mostrar_vista()
	{
		$tpl = new TemplatePower("templates/ver_vista.html");
		$tpl->prepare();
		$cntV= new vistas();
		$cntM= new modulos();
		$id_vista = $_POST['codigo'];
		$vista = $cntV->select_vista($id_vista);
		if(isset($vista['0']))
		{
			$tpl->assign("RUTA",$vista['0']['ruta']);
			$tpl->assign("NOM_VISTA",$vista['0']['nom_vista']);
			$destino = $vista['0']['destino'];
			if($vista['0']['vigente']=='1')
				$tpl->assign("ACTIVO","checked");
			else
				$tpl->assign("ACTIVO","");
		}
		$tpl->printToScreen();
	}
	function pdf_modulos()
	{
		$id_modulo=$_GET['id_modulo'];
		$cod_cco=$_GET['cod_cco'];
		$cod_estado=$_GET['cod_estado'];
		$texto=$_GET['texto'];

		$pdf = new tablaspdf();
		if(preg_match('/Firefox/i',$_SERVER['HTTP_USER_AGENT']))
			$textfont = 'helvetica';
		else
			$textfont = 'arial';
		$pdf->SetMargins(6, 28, PDF_MARGIN_RIGHT);
		$pdf->AddPage('P','LETTER');

		$cntM = new modulos();
		$modulo = $cntM->listado_modulos($id_modulo,$cod_cco,$cod_estado,$texto);
		if(isset($modulo['0']))
		{
			$j=0;
			$pdf->SetFont($textfont, "B", 8);
			$pdf->SetFillColor(90, 90, 90);
			$pdf->SetTextColor(255,255,255);
			$pdf->SetWidths(array(8,18,84,28,50,16));
			$pdf->Row(array("N°","MÓDULO","DESCRIPCIÓN","RUTA INICIO","ÁMBITO","ESTADO"),'1','C');
			$pdf->SetTextColor(10,10,10);
			$pdf->SetFont($textfont, "N", 8);
			foreach($modulo AS $m):
				if($j%2==0)
					$pdf->SetFillColor(250, 250, 250);
				else
					$pdf->SetFillColor(220, 220, 220);
				if($m['vigente']=='1')
					$estado="VIGENTE";
				else
					$estado="NO VIGENTE";
				$pdf->Row(array($m['id_modulo'],$m['nom_modulo'],$m['descripcion'],$m['url'],$m['nom_cco'],$estado),'1','L');
				$j++;
			endforeach;
		}
		$pdf->Output("MODULOS".date("y").date("m").date("d").date("i").date("s").".pdf", 'I'); 
	}
	function pdf_sbm()
	{
		$id_submodulo=$_GET['id_submodulo'];
		$id_modulo=$_GET['id_modulo'];
		$cod_cco=$_GET['cod_cco'];
		$cod_estado=$_GET['cod_estado'];
		$texto=$_GET['texto'];

		$pdf = new TABLASPDF();
		if(preg_match('/Firefox/i',$_SERVER['HTTP_USER_AGENT']))
			$textfont = 'helvetica';
		else
			$textfont = 'arial';

		$pdf->SetMargins(6, 28, PDF_MARGIN_RIGHT);
		$pdf->AddPage('P','LETTER');

		$cntM = new modulos();
		$submodulos = $cntM->listado_submodulos($id_submodulo,$id_modulo,$id_supermodulo,$cod_estado,$texto);
		if(isset($submodulos['0']))
		{
			$j=0;
			$pdf->SetFont($textfont, "B", 8);
			$pdf->SetFillColor(90, 90, 90);
			$pdf->SetTextColor(255,255,255);
			$pdf->SetWidths(array(10,20,38,20,56,20,20,20));
			$pdf->Row(array("N°","SUB-M&Oacute;DULO","RUTA","MÓDULO","ÁMBITO","ESTADO","USUARIO","FECHA"),'1','C');
			$pdf->SetTextColor(10,10,10);
			$pdf->SetFont($textfont, "N", 8);
			foreach($submodulos AS $s):
				if($j%2==0)
					$pdf->SetFillColor(250, 250, 250);
				else
					$pdf->SetFillColor(220, 220, 220);
				if($s['vigente']=='1')
					$estado="VIGENTE";
				else
					$estado="NO VIGENTE";
				$pdf->Row(array($s['id_submodulo'],$s['nom_submodulo'],$s['vista'],$s['nom_modulo'],$s['nom_cco'],$estado,$s['nombre'],$s['FECHA_C']),'1','L');
				$j++;
			endforeach;
		}
		$pdf->Output("SERVICIOS".date("y").date("m").date("d").date("i").date("s").".pdf", 'I');
	}
	function cargar_imagen_vista()
	{
		$tpl = new TemplatePower("templates/cargar_imagen_vista.html");
		$tpl->prepare();
		$archivos = scandir('../content/img/vistas/');
		$salto = 0;
		$n = count($archivos);
		for($i=0;$i<$n;$i++)
		{
			if($archivos[$i] != '' && $archivos[$i] != '.' && $archivos[$i] != '..' && $archivos[$i] != 'originales' && $archivos[$i] != 'Thumbs.db')
			{
				$tpl->newBlock("archivos");
				if($salto%5==0)
					$tpl->assign("SALTO","</tr><tr>");
				else
					$tpl->assign("SALTO","");
				$tpl->assign("ARCHIVO",$archivos[$i]);
				$salto++;
			}
		}
		$tpl->printToScreen();
	}
	function select_vistas_disp()
	{
		$tpl = new TemplatePower("templates/select_vistas_disp.html");
		$tpl->prepare();
		$cntV = new vistas();
		$id_submodulo = $_POST['id_submodulo'];
		$vistas_padre = $cntV->listado_vistas_base_disp($id_submodulo);
		if(isset($vistas_padre['0']))
		{
			foreach($vistas_padre AS $vp):
				$tpl->newBlock("vistas_padre");
				$tpl->assign("ID_VISTA_PADRE",$vp['id_vista']);
				$tpl->assign("NOM_VISTA_PADRE",$vp['nom_vista']);
			endforeach;
		}
		$vistas = $cntV->listado_vistas_disponibles($id_submodulo);
		if(isset($vistas['0']))
		{
			foreach($vistas AS $v):
				$tpl->newBlock("vistas");
				$tpl->assign("ID_VISTA",$v['id_vista']);
				$tpl->assign("NOM_VISTA",$v['nom_vista']." / ".$v['nom_tipo_vista']." / ".$v['ruta']);
			endforeach;
		}
		$tpl->printToScreen();
	}
	function eliminar_vista_sbm()
	{
		$cntV = new vistas();
		$id_vista_sbm = $_POST['id_vista_sbm'];
		$ok = '1';
		$cntV->eliminar_vista_sbm($id_vista_sbm);
		echo "ok=".$ok;
	}
	function mostrar_usr()
	{

	}
}

?>