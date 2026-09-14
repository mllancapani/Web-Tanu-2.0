<?php
	include("db/cnt_localhost.php");
	class Users
	{
		private $DataBase = null;
		function __construct()
		{
			$this->DataBase = CBaseDatos::get_instancia();
		}
		function select_user_data($user_id)
		{
			/*return $this->db->query("SELECT *, DATE_FORMAT(fecha_registro,'%d/%m/%Y') AS fecha
									FROM personas p
									INNER JOIN prs_estado e ON e.cod_estado_prs=p.cod_estado_prs
									LEFT JOIN prs_vinculacion v ON v.cod_persona=p.cod_persona AND v.vigente='1'
									LEFT JOIN prs_calidad q ON q.cod_prs_calidad=v.cod_prs_calidad AND q.vigente='1'
									LEFT JOIN centro_costo a ON a.cod_cco=p.cod_cco AND a.vigente='1'
									LEFT JOIN prs_cargo c ON c.cod_cargo=p.cod_cargo
									LEFT JOIN sedes s ON s.cod_sede=p.cod_sede
									LEFT JOIN empresas m ON m.cod_empresa=p.cod_empresa
									WHERE p.cod_persona='$cod_persona';");*/
			return $this->DataBase->query("SELECT ud.rut,
													ud.nombres,
													ud.apellido_paterno,
													ud.apellido_materno,
													ud.fecha_nacimiento,
													ud.mail
											FROM user_data ud
											WHERE ud.user_id = $user_id");
		}
		function is_master($user_id)
		{
			if(isset($this->DataBase->query("SELECT user_id FROM base_users WHERE user_id='$user_id' AND master='1';")['0']))
				return 1;
			else
				return 0;
		}
		function users_list($texto = '', $estados = '1,0')
		{
			$query = "";
			$texto = trim($texto);
			if($texto != '' && $texto != 'Buscar...')
			{
				$texto = $this->DataBase->formatear($texto);
				$query .= " AND (bu.username LIKE '%".$texto."%'
								OR ud.nombres LIKE '%".$texto."%'
								OR ud.apellido_paterno LIKE '%".$texto."%'
								OR ud.apellido_materno LIKE '%".$texto."%'
								OR ud.rut LIKE '%".$texto."%')";
			}
			$estados = trim($estados);
			if($estados != '' && $estados != '-99')
			{
				$lista_estados = array();
				foreach(explode(',', $estados) AS $e)
				{
					$e = trim($e);
					if($e !== '')
						$lista_estados[] = "'".$this->DataBase->formatear($e)."'";
				}
				if(count($lista_estados) > 0)
					$query .= " AND bu.active_account IN (".implode(',', $lista_estados).")";
			}
			return $this->DataBase->query("SELECT 	bu.user_id,
													bu.username,
													bu.active_account,
													bu.master,
													ud.rut,
													ud.nombres,
													ud.apellido_paterno,
													ud.apellido_materno
											FROM user_data ud
											INNER JOIN base_users bu ON bu.user_id = ud.user_id
											WHERE 1 = 1
											".$query."
											ORDER BY bu.active_account DESC, ud.nombres, ud.apellido_paterno;");
		}
		function get_user($user_id)
		{
			$user_id = $this->DataBase->formatear($user_id);
			return $this->DataBase->query("SELECT 	bu.user_id,
													bu.username,
													bu.active_account,
													bu.master,
													ud.rut,
													ud.nombres,
													ud.apellido_paterno,
													ud.apellido_materno,
													DATE_FORMAT(ud.fecha_nacimiento,'%d/%m/%Y') AS fecha_nacimiento,
													ud.mail
											FROM base_users bu
											INNER JOIN user_data ud ON ud.user_id = bu.user_id
											WHERE bu.user_id = '".$user_id."';");
		}
		function username_available($username, $exclude_user_id = null)
		{
			$username = $this->DataBase->formatear(trim($username));
			$query = "SELECT user_id FROM base_users WHERE username = '".$username."'";
			if($exclude_user_id !== null && $exclude_user_id !== '')
				$query .= " AND user_id != '".$this->DataBase->formatear($exclude_user_id)."'";
			$tmp = $this->DataBase->query($query.";");
			if(isset($tmp['0']))
				return 0;
			else
				return 1;
		}
		function users_modules_ids($user_id)
		{
			$user_id = $this->DataBase->formatear($user_id);
			return $this->DataBase->query("SELECT module_id FROM users_modules WHERE user_id = '".$user_id."';");
		}
		function fecha_a_mysql($fecha_ddmmyyyy)
		{
			$fecha_ddmmyyyy = trim($fecha_ddmmyyyy);
			if($fecha_ddmmyyyy == '')
				return null;
			$partes = explode('/', $fecha_ddmmyyyy);
			if(count($partes) != 3)
				return null;
			return $partes[2]."-".$partes[1]."-".$partes[0];
		}
		function create_user($username, $password, $active_account, $master, $rut, $nombres, $apellido_paterno, $apellido_materno, $fecha_nacimiento, $mail)
		{
			$username 			= $this->DataBase->formatear(trim($username));
			$password 			= $this->DataBase->formatear($password);
			$active_account 	= $this->DataBase->formatear($active_account);
			$master 			= $this->DataBase->formatear($master);
			$rut 				= $this->DataBase->formatear(trim($rut));
			$nombres 			= $this->DataBase->formatear(trim($nombres));
			$apellido_paterno 	= $this->DataBase->formatear(trim($apellido_paterno));
			$apellido_materno 	= $this->DataBase->formatear(trim($apellido_materno));
			$mail 				= $this->DataBase->formatear(trim($mail));

			$fecha_mysql = $this->fecha_a_mysql($fecha_nacimiento);
			$fecha_sql = $fecha_mysql === null ? 'NULL' : "'".$this->DataBase->formatear($fecha_mysql)."'";

			$user_id = $this->DataBase->query("INSERT INTO base_users (username, password, active_account, master, failed_attempt)
												VALUES ('".$username."', MD5('".$password."'), '".$active_account."', '".$master."', '0');");

			if($user_id > 0)
			{
				$this->DataBase->query("INSERT INTO user_data (user_id, rut, nombres, apellido_paterno, apellido_materno, fecha_nacimiento, mail)
											VALUES ('".$user_id."', '".$rut."', '".$nombres."', '".$apellido_paterno."', '".$apellido_materno."', ".$fecha_sql.", '".$mail."');");
			}
			return $user_id;
		}
		function update_user($user_id, $username, $active_account, $master, $rut, $nombres, $apellido_paterno, $apellido_materno, $fecha_nacimiento, $mail)
		{
			$user_id 			= $this->DataBase->formatear($user_id);
			$username 			= $this->DataBase->formatear(trim($username));
			$active_account 	= $this->DataBase->formatear($active_account);
			$master 			= $this->DataBase->formatear($master);
			$rut 				= $this->DataBase->formatear(trim($rut));
			$nombres 			= $this->DataBase->formatear(trim($nombres));
			$apellido_paterno 	= $this->DataBase->formatear(trim($apellido_paterno));
			$apellido_materno 	= $this->DataBase->formatear(trim($apellido_materno));
			$mail 				= $this->DataBase->formatear(trim($mail));

			$fecha_mysql = $this->fecha_a_mysql($fecha_nacimiento);
			$fecha_set = $fecha_mysql === null ? "" : ", fecha_nacimiento = '".$this->DataBase->formatear($fecha_mysql)."'";

			$this->DataBase->query("UPDATE base_users
										SET username = '".$username."',
											active_account = '".$active_account."',
											master = '".$master."'
										WHERE user_id = '".$user_id."';");

			$this->DataBase->query("UPDATE user_data
										SET rut = '".$rut."',
											nombres = '".$nombres."',
											apellido_paterno = '".$apellido_paterno."',
											apellido_materno = '".$apellido_materno."',
											mail = '".$mail."'
											".$fecha_set."
										WHERE user_id = '".$user_id."';");
			return 1;
		}
		function update_password($user_id, $password)
		{
			$user_id = $this->DataBase->formatear($user_id);
			$password = $this->DataBase->formatear($password);
			$this->DataBase->query("UPDATE base_users SET password = MD5('".$password."'), failed_attempt = '0' WHERE user_id = '".$user_id."';");
			return 1;
		}
		function set_active($user_id, $active_account)
		{
			$user_id = $this->DataBase->formatear($user_id);
			$active_account = $this->DataBase->formatear($active_account);
			$this->DataBase->query("UPDATE base_users SET active_account = '".$active_account."', failed_attempt = '0' WHERE user_id = '".$user_id."';");
			return 1;
		}
		function delete_user($user_id)
		{
			$user_id = $this->DataBase->formatear($user_id);
			$this->DataBase->query("UPDATE base_users SET active_account = '-1' WHERE user_id = '".$user_id."';");
			return 1;
		}
		function assign_modules($user_id, $module_ids)
		{
			$user_id = $this->DataBase->formatear($user_id);
			$this->DataBase->query("DELETE FROM users_modules WHERE user_id = '".$user_id."';");
			if(is_array($module_ids))
			{
				foreach($module_ids AS $module_id)
				{
					$module_id = $this->DataBase->formatear($module_id);
					if($module_id != '')
						$this->DataBase->query("INSERT INTO users_modules (user_id, module_id) VALUES ('".$user_id."', '".$module_id."');");
				}
			}
			return 1;
		}
	}
?>
