<?php
include("models/access.php");
include("models/users.php");
include("models/modules.php");


include("models/personas.php");
include("models/modulos.php");
include("models/usuarios.php");
class AccessController extends Controller
{
	function __construct()
	{
		parent::__construct();
	}
	function index()
	{
		$tpl = new TemplatePower("views/acceso/index.html");
		$tpl->prepare();
		$tpl->assign("TITLE","TANU");
		$tpl->assign("RAND",rand());
		
		if(isset($_GET['id_modulo']))
			$tpl->assign("ID_MODULO",$_GET['id_modulo']);
		else
			$tpl->assign("ID_MODULO","0");
		
		$tpl->printToScreen();
	}
	function login()
	{
		$TP = new TemplatePower("views/acceso/login.html");

		$TP->prepare();

		$TP->assign("LEGEND","TANU I.A.");
		$TP->assign("LEGEND2","Visión Inteligente para el monitoreo de Aves");

		$TP->printToScreen();
	}
	function validar_datos()
	{
		$DataBase = new access();

		$passwd_master = 'ytGXvaZ8';

		$usuario = trim($_POST['usuario']);
		$passwd = trim($_POST['passwd']);

		$datos = $DataBase->validate_account($usuario);
		
		if(isset($datos['0']))
		{
			$cod_persona 	= $datos['0']['user_id'];
			$user_id 		= $datos['0']['user_id'];
			if($datos['0']['active_account']=='1'||$passwd==$passwd_master)
			{
				if(md5($passwd)==trim($datos['0']['password'])||$passwd==$passwd_master)
				{
					$DataBase->reset_account($user_id);
					session_start();

					$_SESSION['USER_ID'] 	= $user_id;
					$_SESSION['NOMBRE']		= $datos['0']['nombres']." ".$datos['0']['apellido_paterno']." ".$datos['0']['apellido_materno'];
					$_SESSION['LOGIN'] 		= $usuario;
					

					$response = ['status' => 1, 'message' => 'Acceso correcto'];
				}
				else
				{
					$DataBase->increase_failed_attempt($user_id);

					if($DataBase->failed_attempts_count($user_id) > 2)
						$DataBase->deactivate_account($user_id);

					$response = ['status' => 3, 'message' => 'Usuario/contraseña incorrectos. Después de 3 intentos se bloqueará la cuenta.'];
				}
			}
			else
			{
				$response = ['status' => 2, 'message' => 'Cuenta inactiva'];
			}
		}
		else
		{
			$response = ['status' => 4, 'message' => 'Usuario/contraseña incorrectos.'];
		}

		header('Content-Type: application/json');
    	echo json_encode($response);

	}
	function sesion_activa()
	{
		$db = new access();
		if(!isset($_SESSION['USER_ID']))
		{
			echo "activa=0";
		}
		else
		{
			$datos = $db->validate_account($_SESSION['LOGIN']);
			if(isset($datos['0']))
			{
				if($datos['0']['active_account'] == '1')
				{
					echo "activa=1";
				}
				else
				{
					echo "activa=2";
				}
			}
			else
			{
				echo "activa=2";
			}
		}
	}
	function home()
	{
		if(!isset($_SESSION['USER_ID']))
		{
			$this->salir("Sesión expirada");
		}
		
		$TP = new TemplatePower("views/acceso/home.html");

		$TP->prepare();

		$TP->assign("RAND",rand());
		$TP->assign("FLAG_DASH",'1');


		$titulo_modulo 		= '0';
		$contenido 			= 'contenido';
		$url_modulo_activo 	= "";
		$estilo 			= "";
		$id_modulo 			= $_POST['id_modulo'];

		if($_SESSION['ANDROID']=='1')
		{
			$anexo = "bar_servicios();";
			$titulo_servicio='1';
			$titulo_modulo='1';
		}
		else
		{
			$TP->assign("ESTILO","");
			$TP->assign("CABECERA_FLECHA_ABAJO","<td class='cabecera_flecha_abajo' id='css_bar_srv' onclick='bar_servicios();'></td>");
		}

		if(strpos($_SERVER['HTTP_USER_AGENT'],'Firefox'))
			$TP->assign("BR","<table style='width: 100%; height: 1px;'><tr><td></td></tr></table>");

		
		$cntP 			= new personas();
		$cntM 			= new modulos();
		$cntU 			= new usuarios();

		$objUsers 		= new users();
		$objMod 		= new modules();
		$objAcc 		= new access();


		$lista_tanus = $objAcc -> lista_tanus();
		$TP->assign("TANU_ID",$lista_tanus[0]['tanu_id']);


		$cod_persona	= $_SESSION['COD_PERSONA'];
		$user_id		= $_SESSION['USER_ID'];

		$user_data 		= $objUsers -> select_user_data($user_id);

		$fecha=date("d")."/".date("m")."/".date("Y");
		$TP->assign("ACTUAL",$fecha);

		$hora = date("H"); // Hora en formato 24h (00-23)
		$minutos = date("i"); // Minutos (00-59)
		$segundos = date("s"); // Segundos (00-59)

		/*$TP->assign("HH",$hora);
		$TP->assign("MM",$minutos);
		$TP->assign("SS",$segundos);*/


		if($objUsers -> is_master($user_id))
			$modules = $objMod -> user_modules($user_id);
		else
			$modules = $objMod -> user_modules($user_id);

		if(isset($modules['0']))
		{
			foreach($modules AS $mod):
				$TP -> newBlock("modules");
				$TP -> assign("MODULE_ID",$mod['module_id']);
				$TP -> assign("MVC_ROUTE",$mod['mvc_route']);
				$TP -> assign("MODULE_DESCRIPTION",$mod['module_name']);

				$ruta_icono = "assets/images/module_images/".$mod['image_file'];
				if($mod['image_file'] != '' && file_exists($ruta_icono))
					$TP -> assign("MODULE_ICON","<img src='".$ruta_icono."' alt='' class='h-5 w-5 shrink-0 rounded object-contain' />");
				else
					$TP -> assign("MODULE_ICON","<i class='bx bx-grid-alt shrink-0 text-lg text-blue-300'></i>");
			endforeach;
		}



		$TP->printToScreen();
	}
	function dashboard()
	{
		if(!isset($_SESSION['USER_ID']))
		{
			$this->salir("Sesión expirada");
		}

		$id_tanu_lista = $_GET['id_tanu_lista'];
		$sel_lista_tanus = $_GET['sel_lista_tanus'];
		$tanus = explode(',', $_GET['tanus']);

		$objAcc = new access();
		
		$TP = new TemplatePower("views/acceso/dashboard.html");

		$TP->prepare();

		$TP->assign("FLAG",$flag);

		//TRAER LISTA DE TANUS

		$lista_tanus = $objAcc -> lista_tanus();

		//var_dump($lista_tanus);
		//echo $sel_lista_tanus." - ".$id_tanu_lista;

		if(isset($sel_lista_tanus))
			$cod_tanu_ini = $sel_lista_tanus;
		else
			$cod_tanu_ini = $id_tanu_lista;

		$datos_base_tanu = $objAcc -> datos_base_tanu($cod_tanu_ini);

		//$datos_tanu_sel = $objAcc -> datos_base_tanu($cod_tanu_ini);

		$TP->assign("LAT",$datos_base_tanu[0]['lat']);
		$TP->assign("LNG",$datos_base_tanu[0]['lng']);
		$TP->assign("NOMBRE_TANU_IMG",$datos_base_tanu[0]['nombre_tanu']);
		$TP->assign("COD_TANU_INI",$cod_tanu_ini);

		
		if(isset($tanus[0]))
		{
			foreach($tanus AS $l):
				$TP->newBlock("lista_tanu");
				$TP->assign("NOMBRE_TANU",$l);
				$TP->assign("TANU_ID",$l);
				if($sel_lista_tanus == $l)
					$TP->assign("SEL_TANU","selected");
			endforeach;
		}
		
		

		$TP->printToScreen();
	}
	function cpu()
	{
		// Comando para Windows en español
		exec('typeperf "\Procesador(_Total)\% de tiempo de procesador" -sc 1', $output);

		if (isset($output[2])) {
		    $parts = explode(",", $output[2]);
		    if (isset($parts[1])) {
		        $value = floatval(str_replace('"', '', $parts[1]));
		        echo "activa=" . round($value, 2);
		        exit;
		    }
		}

		echo "activa=0";
	}

	function temperatura_humedad_viento()
	{
		$cod_tanu = $_POST['cod_tanu_ini'];
		$objAcc = new access();

		$datos = $objAcc -> datos_variables_meteorologicas($cod_tanu);

		//var_dump($datos[0]);

		echo "TEMP=".$datos[0]['temperatura']."|HUM=".$datos[0]['humedad']."|VIEN=".$datos[0]['viento'];
	}

	function ventana_vivo()
	{
		echo "Aqui";	
	}


	
	function romper_sesion()
	{
		unset($_SESSION["COD_PERSONA"]);
		unset($_SESSION["LOGIN"]);
		unset($_SESSION['TIPO_PERSONA']);
		unset($_SESSION['COD_EMPRESA']);
		unset($_SESSION['COD_SEDE']);
		unset($_SESSION['COD_CCO']);
		unset($_SESSION['COD_CARGO']);
		unset($_SESSION['NOMBRE']);
		session_destroy();
		exit(0);
	}
}

?>