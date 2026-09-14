<?php
include("models/tanu_ia.php");
include("models/modulos.php");
include("models/vistas.php");
include("models/usuarios.php");
include("libs/vendor/PHPExcel/Classes/PHPExcel.php");
include("libs/vendor/tcpdf/tablaspdf.php");
class tanu_ia_controller extends Controller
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
		$tpl = new TemplatePower("views/tanu_ia/index.html");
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
	function base_aves_va()
	{
		$_SESSION['SUBMODULO'] = trim($_POST['codigo']);
		$tpl = new TemplatePower("views/tanu_ia/base_aves_va.html");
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
	function lista_aves_va_detects()
	{
		$cntT = new tanu_ia();

		$tpl = new TemplatePower("views/tanu_ia/lista_aves_va_detects.html");

		$lista = $cntT->lista_aves_va_detects();

		$tpl->prepare();

		if(isset($lista[0]))
		{
			$i=0;
			foreach($lista AS $l):
				$tpl->newBlock("lista");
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
				$tpl->assign("ID_TRA",$l['id_tra']);
				$tpl->assign("ID_CLASE",$l['id_clase']);
				$tpl->assign("COORDENADA_1",$l['coordenada_1']);
				$tpl->assign("COORDENADA_2",$l['coordenada_2']);
				$tpl->assign("COORDENADA_3",$l['coordenada_3']);
				$tpl->assign("COORDENADA_4",$l['coordenada_4']);
				$tpl->assign("FECHA",$l['fecha']);
				$tpl->assign("JPG_FILE",$l['jpg_file']);
				$tpl->assign("TXT_FILE",$l['txt_file']);
				$i++;
			endforeach;
		}
		else
		{
			$tpl->newBlock("sin_datos");
		}

		$tpl->printToScreen();

	}
	function ver_imagen()
	{
		//WSDL de Ambiente de certificación:
		//Sin Seguridad:
		$wsdlUrlS = 'https://ws2.sii.cl/WSCOMPROBANTEBOLETACERT/comprobanteboletaservice?wsdl';

		//Con Seguridad:
		$wsdlUrlC = 'https://ws2.sii.cl/WSCOMPROBANTEBOLETACERTAUT/comprobanteboletaservice?wsdl';

		$wsdlUrlCr = 'https://palena.sii.cl/DTEWS/CrSeed.jws?WSDL';
		$wsdlUrlGe = 'https://palena.sii.cl/DTEWS/GetTokenFromSeed.jws?WSDL';

		try
		{
			// Crear una instancia de SoapClient
			$client = new SoapClient($wsdlUrlCr);

			// Llamar a un método del servicio web
			$result = $client->getSeed();

			// Manipular el resultado
			var_dump($result);

			// Crear un objeto SimpleXML
			$xml = simplexml_load_string($result);

			// Registrar el espacio de nombres
			$xml->registerXPathNamespace('sii', 'http://www.sii.cl/XMLSchema');

			// Obtener los valores usando XPath
			$semilla = $xml->xpath('//sii:RESP_BODY/SEMILLA');
			$estado = $xml->xpath('//sii:RESP_HDR/ESTADO');

			// Convertir los resultados de XPath en cadenas
			$semilla = (string) $semilla[0];
			$estado = (string) $estado[0];

			// Imprimir los valores
			echo "Semilla: ".$semilla."<br>";
			echo "Estado: ".$estado."";
		}
		catch (SoapFault $e) 
		{
			// Capturar errores si ocurrieron
			echo "Error: " . $e->getMessage();
		}












		$id_tra = $_POST['id_tra'];

		$cntT = new tanu_ia();

		$tpl = new TemplatePower("views/tanu_ia/ver_imagen.html");

		$img_bool = $cntT->imagen_bool($id_tra);

		$tpl->prepare();

		echo "<br>Hola";	

		$tpl->assign("IMAGEN",'<center><img src="data:image/' . 'jpg' . ';base64,' . base64_encode($img_bool[0]['img']) . '" width="850" height="650" alt="Imagen"/></center>');

		$tpl->printToScreen();
	}
}