<?php
include("models/access.php");
include("models/modules.php");
include("models/users.php");
include("models/tanu.php");

class TanuController extends Controller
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

		$TP = new TemplatePower("views/tanu/index.html");

		$TP -> prepare();

		$TP -> assign("MODULE_ID",$module_id);
		$TP -> assign("MODULE_NAME",$module_data[0]['module_name']);
		$TP -> assign("MENU_NAME",$module_data[0]['menu_name']);

		$TP->assign("MODULE_MENU_ID",$module_data[0]['module_menu_id']);
		$TP->assign("MVC_ROUTE",$module_data[0]['mvc_route']);

		$TP -> printToScreen();
	}
	function head_detecciones()
	{
		$TP = new TemplatePower("views/tanu/HeadDetecciones.html");

		$TP -> prepare();

		$TP -> printToScreen();

	}
	function head_clases()
	{
		$TP = new TemplatePower("views/tanu/HeadClases.html");

		$TP -> prepare();

		$TP -> printToScreen();

	}
	function load_list_clases()
	{
		$objTanu 		= new tanu();
		$TP 			= new TemplatePower("views/tanu/ListClases.html");

		$list_clases = $objTanu -> lista_clases();

		$TP -> prepare();

		if (isset($list_clases[0])) 
		{
			$i=0;
			foreach($list_clases AS $l)
			{
				$TP -> newBlock("list");
				$TP -> assign("LIN",$i+1);
				$TP -> assign("ID_CLASE",$l['id_cls']);
				$TP -> assign("NOM_CLASE",$l['nom_clase']);
				$TP -> assign("ID_DATA_YAML",$l['id_data_yaml']);
				$TP -> assign("VIGENTE",$l['vigente']);
				$TP -> assign("RUTA",$l['ruta_imagen']);
				$i++;
			}
		}

		$TP -> printToScreen();
	}
	function load_list_detecciones()
	{
		$objTanu 		= new tanu();
		$TP 			= new TemplatePower("views/tanu/ListDetecciones.html");

		$list_deteciones = $objTanu -> lista_detecciones();

		$TP -> prepare();

		if (isset($list_deteciones[0])) 
		{
			$i=0;
			foreach($list_deteciones AS $l)
			{
				$TP -> newBlock("list");
				$TP -> assign("LIN",$i+1);
				$TP -> assign("ID_DETECCION",$l['id_det']);
				$TP -> assign("ID_CLASE_TXT",$l['id_clase_txt']);
				$TP -> assign("NOM_CLASE",$l['nom_clase']);
				/*$TP -> assign("COORDENADA_1",$l['coordenada1']);
				$TP -> assign("COORDENADA_2",$l['coordenada2']);
				$TP -> assign("COORDENADA_3",$l['coordenada3']);
				$TP -> assign("COORDENADA_4",$l['coordenada4']);*/
				$TP -> assign("CONFIANZA",number_format($l['confianza']*100,2));
				$TP -> assign("ANCHO",$l['ancho']);
				$TP -> assign("ALTO",$l['alto']);
				$TP -> assign("DISTANCIA",number_format($l['distancia'],2,',','.'));
				$TP -> assign("ALTURA_SUELO",number_format($l['altura_suelo'],2,',','.'));
				$TP -> assign("IMG_DETECCION","./assets/detecciones/".$l['img_deteccion']);
				$TP -> assign("IMG_BRUTA","./assets/detecciones/".$l['img_bruta']);

				$i++;
			}
		}

		$TP -> printToScreen();

	}
	function ver_imagen()
	{
		$ruta_img = $_POST['ruta_img'];

		$TP = new TemplatePower("views/tanu/ver_imagen.html");

		$TP -> prepare();

		$TP -> assign("RUTA",$ruta_img);

		$TP -> printToScreen();
	}
	function head_tanus()
	{
		$TP = new TemplatePower("views/tanu/HeadTanus.html");

		$TP -> prepare();

		$TP -> printToScreen();

	}
	function load_list_tanus()
	{
		$objTanu 		= new tanu();
		$TP 			= new TemplatePower("views/tanu/ListTanus.html");

		$list_tanus = $objTanu -> lista_tanus();

		$TP -> prepare();

		if (isset($list_tanus[0])) 
		{
			$i=0;
			foreach($list_tanus AS $l)
			{
				$TP -> newBlock("list");
				$TP -> assign("LIN",$i+1);
				$TP -> assign("NOMBRE_TANU",$l['nombre_tanu']);
				$TP -> assign("LAT",$l['lat']);
				$TP -> assign("LNG",$l['lng']);
				$TP -> assign("ALTURA",$l['altura_camara']);
				$TP -> assign("MARCA",$l['marca_camara']);
				$TP -> assign("MODELO",$l['modelo_camara']);
				

				$i++;
			}
		}

		$TP -> printToScreen();

	}
}

?>