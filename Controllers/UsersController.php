<?php
include("models/access.php");
include("models/modules.php");
include("models/users.php");
class UsersController extends Controller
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

		$TP = new TemplatePower("views/users/index.html");

		$TP -> prepare();

		$TP -> assign("MODULE_ID",$module_id);
		$TP -> assign("MODULE_NAME",$module_data[0]['module_name']);
		$TP -> assign("MENU_NAME",$module_data[0]['menu_name']);

		$TP->assign("MODULE_MENU_ID",$module_data[0]['module_menu_id']);
		$TP->assign("MVC_ROUTE",$module_data[0]['mvc_route']);

		$TP -> printToScreen();
	}
	function head_users()
	{
		$TP = new TemplatePower("views/users/HeadUsers.html");

		$TP -> prepare();

		$TP -> printToScreen();

	}
	function load_list_users()
	{
		$objUsu 		= new users();
		$TP 			= new TemplatePower("views/users/ListUsers.html");

		$texto 		= isset($_POST['texto']) ? $_POST['texto'] : '';
		$estados 	= isset($_POST['estados']) ? $_POST['estados'] : '1,0';

		$list_users = $objUsu -> users_list($texto, $estados);

		$TP -> prepare();

		if (isset($list_users[0]))
		{
			$i=0;
			foreach($list_users AS $lu)
			{
				$TP -> newBlock("list");
				$TP -> assign("NRO",$i+1);
				$TP -> assign("USER_ID",$lu['user_id']);
				$TP -> assign("USUARIO",$lu['username']);
				$TP -> assign("NOMBRES",$lu['nombres']);
				$TP -> assign("APELLIDO_PATERNO",$lu['apellido_paterno']);
				$TP -> assign("APELLIDO_MATERNO",$lu['apellido_materno']);

				if($lu['master']=='1')
					$TP -> assign("MASTER_BADGE","<span class='ml-2 inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800'>Master</span>");
				else
					$TP -> assign("MASTER_BADGE","");

				if($lu['active_account']=='1')
				{
					$TP -> assign("ESTADO_BADGE","<span class='inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800'>Activo</span>");
					$TP -> assign("ESTADO_ACCION_ICONO","bx bx-lock-open-alt");
					$TP -> assign("ESTADO_ACCION_TITULO","Desactivar");
					$TP -> assign("ESTADO_ACCION_VALOR","0");
					$TP -> assign("FILA_OPACA","");
				}
				else if($lu['active_account']=='0')
				{
					$TP -> assign("ESTADO_BADGE","<span class='inline-flex items-center rounded-full bg-slate-200 px-2 py-0.5 text-xs font-medium text-slate-700'>Inactivo</span>");
					$TP -> assign("ESTADO_ACCION_ICONO","bx bx-lock-alt");
					$TP -> assign("ESTADO_ACCION_TITULO","Activar");
					$TP -> assign("ESTADO_ACCION_VALOR","1");
					$TP -> assign("FILA_OPACA","opacity-60");
				}
				else
				{
					$TP -> assign("ESTADO_BADGE","<span class='inline-flex items-center rounded-full bg-rose-100 px-2 py-0.5 text-xs font-medium text-rose-800'>Eliminado</span>");
					$TP -> assign("ESTADO_ACCION_ICONO","bx bx-lock-alt");
					$TP -> assign("ESTADO_ACCION_TITULO","Activar");
					$TP -> assign("ESTADO_ACCION_VALOR","1");
					$TP -> assign("FILA_OPACA","opacity-40");
				}

				$i++;
			}
		}

		$TP -> printToScreen();
	}
	function agregar_usuario()
	{
		if(!$this->es_master())
		{
			echo "<div class='p-6 text-sm text-rose-600'>No tienes permisos para crear usuarios.</div>";
			return;
		}

		$objMod 	= new modules();
		$modulos 	= $objMod -> module_list();

		$TP = new TemplatePower("views/users/FormUsuario.html");
		$TP -> prepare();

		$TP -> assign("MODO","crear");
		$TP -> assign("TITULO_FORM","Nuevo usuario");
		$TP -> assign("USER_ID","");
		$TP -> assign("USERNAME","");
		$TP -> assign("RUT","");
		$TP -> assign("NOMBRES","");
		$TP -> assign("APELLIDO_PATERNO","");
		$TP -> assign("APELLIDO_MATERNO","");
		$TP -> assign("FECHA_NACIMIENTO","");
		$TP -> assign("MAIL","");
		$TP -> assign("MASTER_CHECKED","");
		$TP -> assign("PASSWORD_REQUERIDA","required");
		$TP -> assign("PASSWORD_AYUDA","Obligatoria para un usuario nuevo.");
		$TP -> assign("ACTIVO_SEL_1","selected");
		$TP -> assign("ACTIVO_SEL_0","");
		$TP -> assign("ACTIVO_SEL_M1","");

		$this->pintar_modulos($TP, $modulos, array());

		$TP -> printToScreen();
	}
	function editar_usuario()
	{
		if(!$this->es_master())
		{
			echo "<div class='p-6 text-sm text-rose-600'>No tienes permisos para editar usuarios.</div>";
			return;
		}

		$user_id = isset($_POST['user_id']) ? $_POST['user_id'] : (isset($_GET['user_id']) ? $_GET['user_id'] : '');

		$objUsu 	= new users();
		$objMod 	= new modules();

		$datos 		= $objUsu -> get_user($user_id);
		$modulos 	= $objMod -> module_list();

		if(!isset($datos['0']))
		{
			echo "<div class='p-6 text-sm text-rose-600'>El usuario no existe.</div>";
			return;
		}

		$asignados 		= $objUsu -> users_modules_ids($user_id);
		$asignados_ids 	= array();
		foreach($asignados AS $a)
			$asignados_ids[] = $a['module_id'];

		$u = $datos['0'];

		$TP = new TemplatePower("views/users/FormUsuario.html");
		$TP -> prepare();

		$TP -> assign("MODO","editar");
		$TP -> assign("TITULO_FORM","Editar usuario");
		$TP -> assign("USER_ID",$u['user_id']);
		$TP -> assign("USERNAME",$u['username']);
		$TP -> assign("RUT",$u['rut']);
		$TP -> assign("NOMBRES",$u['nombres']);
		$TP -> assign("APELLIDO_PATERNO",$u['apellido_paterno']);
		$TP -> assign("APELLIDO_MATERNO",$u['apellido_materno']);
		$TP -> assign("FECHA_NACIMIENTO",$u['fecha_nacimiento']);
		$TP -> assign("MAIL",$u['mail']);
		$TP -> assign("MASTER_CHECKED",$u['master']=='1' ? 'checked' : '');
		$TP -> assign("PASSWORD_REQUERIDA","");
		$TP -> assign("PASSWORD_AYUDA","Déjala en blanco para no cambiarla.");
		$TP -> assign("ACTIVO_SEL_1",$u['active_account']=='1' ? 'selected' : '');
		$TP -> assign("ACTIVO_SEL_0",$u['active_account']=='0' ? 'selected' : '');
		$TP -> assign("ACTIVO_SEL_M1",$u['active_account']=='-1' ? 'selected' : '');

		$this->pintar_modulos($TP, $modulos, $asignados_ids);

		$TP -> printToScreen();
	}
	function guardar_usuario()
	{
		header('Content-Type: application/json');

		if(!$this->es_master())
		{
			echo json_encode(array('status'=>0,'message'=>'No tienes permisos para esta acción.'));
			return;
		}

		$user_id 			= isset($_POST['user_id']) ? trim($_POST['user_id']) : '';
		$username 			= isset($_POST['username']) ? trim($_POST['username']) : '';
		$password 			= isset($_POST['password']) ? trim($_POST['password']) : '';
		$active_account 	= isset($_POST['active_account']) ? $_POST['active_account'] : '1';
		$master 			= isset($_POST['master']) ? '1' : '0';
		$rut 				= isset($_POST['rut']) ? trim($_POST['rut']) : '';
		$nombres 			= isset($_POST['nombres']) ? trim($_POST['nombres']) : '';
		$apellido_paterno 	= isset($_POST['apellido_paterno']) ? trim($_POST['apellido_paterno']) : '';
		$apellido_materno 	= isset($_POST['apellido_materno']) ? trim($_POST['apellido_materno']) : '';
		$fecha_nacimiento 	= isset($_POST['fecha_nacimiento']) ? trim($_POST['fecha_nacimiento']) : '';
		$mail 				= isset($_POST['mail']) ? trim($_POST['mail']) : '';
		$modulos 			= isset($_POST['modulos']) ? $_POST['modulos'] : array();

		if($username == '' || $nombres == '')
		{
			echo json_encode(array('status'=>0,'message'=>'El usuario y el nombre son obligatorios.'));
			return;
		}

		$objUsu = new users();

		if($user_id == '')
		{
			if($password == '')
			{
				echo json_encode(array('status'=>0,'message'=>'La contraseña es obligatoria para un usuario nuevo.'));
				return;
			}
			if($objUsu -> username_available($username) == 0)
			{
				echo json_encode(array('status'=>0,'message'=>'Ese nombre de usuario ya está en uso.'));
				return;
			}

			$nuevo_id = $objUsu -> create_user($username,$password,$active_account,$master,$rut,$nombres,$apellido_paterno,$apellido_materno,$fecha_nacimiento,$mail);

			if($nuevo_id > 0)
			{
				$objUsu -> assign_modules($nuevo_id, $modulos);
				echo json_encode(array('status'=>1,'message'=>'Usuario creado correctamente.'));
			}
			else
			{
				echo json_encode(array('status'=>0,'message'=>'No se pudo crear el usuario.'));
			}
		}
		else
		{
			if($objUsu -> username_available($username, $user_id) == 0)
			{
				echo json_encode(array('status'=>0,'message'=>'Ese nombre de usuario ya está en uso.'));
				return;
			}

			$objUsu -> update_user($user_id,$username,$active_account,$master,$rut,$nombres,$apellido_paterno,$apellido_materno,$fecha_nacimiento,$mail);
			$objUsu -> assign_modules($user_id, $modulos);

			if($password != '')
				$objUsu -> update_password($user_id, $password);

			echo json_encode(array('status'=>1,'message'=>'Usuario actualizado correctamente.'));
		}
	}
	function verificar_username()
	{
		header('Content-Type: application/json');

		$username 	= isset($_POST['username']) ? $_POST['username'] : '';
		$user_id 	= isset($_POST['user_id']) ? $_POST['user_id'] : null;

		$objUsu = new users();

		if(trim($username) == '')
		{
			echo json_encode(array('disponible'=>0));
			return;
		}

		echo json_encode(array('disponible'=> $objUsu -> username_available($username, $user_id)));
	}
	function cambiar_estado_usuario()
	{
		header('Content-Type: application/json');

		if(!$this->es_master())
		{
			echo json_encode(array('status'=>0,'message'=>'No tienes permisos para esta acción.'));
			return;
		}

		$user_id 	= isset($_POST['user_id']) ? $_POST['user_id'] : '';
		$estado 	= isset($_POST['estado']) ? $_POST['estado'] : '';

		if($user_id == '' || ($estado !== '0' && $estado !== '1'))
		{
			echo json_encode(array('status'=>0,'message'=>'Datos incompletos.'));
			return;
		}

		$objUsu = new users();
		$objUsu -> set_active($user_id, $estado);

		echo json_encode(array('status'=>1,'message'=> $estado=='1' ? 'Usuario activado.' : 'Usuario desactivado.'));
	}
	function eliminar_usuario()
	{
		header('Content-Type: application/json');

		if(!$this->es_master())
		{
			echo json_encode(array('status'=>0,'message'=>'No tienes permisos para esta acción.'));
			return;
		}

		$user_id = isset($_POST['user_id']) ? $_POST['user_id'] : '';

		if($user_id == '')
		{
			echo json_encode(array('status'=>0,'message'=>'Falta el usuario.'));
			return;
		}

		if($user_id == $_SESSION['USER_ID'])
		{
			echo json_encode(array('status'=>0,'message'=>'No puedes eliminar tu propia cuenta.'));
			return;
		}

		$objUsu = new users();
		$objUsu -> delete_user($user_id);

		echo json_encode(array('status'=>1,'message'=>'Usuario eliminado.'));
	}
	function resetear_password_usuario()
	{
		header('Content-Type: application/json');

		if(!$this->es_master())
		{
			echo json_encode(array('status'=>0,'message'=>'No tienes permisos para esta acción.'));
			return;
		}

		$user_id 	= isset($_POST['user_id']) ? $_POST['user_id'] : '';
		$password 	= isset($_POST['password']) ? trim($_POST['password']) : '';

		if($user_id == '' || strlen($password) < 4)
		{
			echo json_encode(array('status'=>0,'message'=>'La contraseña debe tener al menos 4 caracteres.'));
			return;
		}

		$objUsu = new users();
		$objUsu -> update_password($user_id, $password);

		echo json_encode(array('status'=>1,'message'=>'Contraseña actualizada.'));
	}
	private function es_master()
	{
		$objUsu = new users();
		return $objUsu -> is_master($_SESSION['USER_ID']) == 1;
	}
	private function pintar_modulos($TP, $modulos, $asignados_ids)
	{
		if(isset($modulos[0]))
		{
			foreach($modulos AS $m)
			{
				$TP -> newBlock("modulo");
				$TP -> assign("MODULE_ID",$m['module_id']);
				$TP -> assign("MODULE_NAME",$m['module_name']);
				$TP -> assign("MODULE_CHECKED", in_array($m['module_id'],$asignados_ids) ? 'checked' : '');
			}
		}
	}
}
?>
