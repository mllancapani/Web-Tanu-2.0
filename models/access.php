<?php
	include("db/cnt_localhost.php");
	class Access
	{
		private $db = null;
		function __construct()
		{
			$this->db = CBaseDatos::get_instancia();
		}
		function validate_account($usuario)
		{
			return $this->db->query("SELECT u.user_id,
											u.username,
											u.active_account,
											u.password,
											ud.nombres,
											ud.apellido_paterno,
											ud.apellido_materno,
											ud.mail
										FROM base_users u
										INNER JOIN user_data ud ON ud.user_id = u.user_id
										WHERE u.username='".$usuario."';");
		}
		function reset_account($usuario)
		{
			$this->db->query("UPDATE base_users SET active_account = '1', failed_attempt='0' WHERE user_id = '$usuario';");
		}
		function increase_failed_attempt($user_id)
		{
			$this->db->query("UPDATE base_users SET failed_attempt = (failed_attempt+1)	WHERE user_id = '$user_id';");
		}
		function failed_attempts_count($user_id)
		{
			$temp = $this->db->query("SELECT failed_attempt
										FROM base_users u 
										WHERE user_id = '$user_id';");
			if(isset($temp['0']))
				return $temp['0']['failed_attempt'];
			else
				return 0;
		}
		function deactivate_account($user_id)
		{
			$this->db->query("UPDATE base_users SET active_account = '0' WHERE user_id = '$user_id';");
		}

		function lista_tanus()
		{
			$qry = "SELECT tanu_id,
							cod_tanu,
							nombre_tanu,
							lat,
							lng,
							altura_camara,
							marca_camara,
							modelo_camara
						FROM base_tanu 
						WHERE active='1'";
			return $this->db->query($qry);
		}
		function datos_base_tanu($cod_tanu_ini)
		{
			$qry = "SELECT cod_tanu,
							nombre_tanu,
							lat,
							lng,
							altura_camara,
							marca_camara,
							modelo_camara
						FROM base_tanu 
						WHERE tanu_id = '$cod_tanu_ini'";

			return $this->db->query($qry);
		}
		function datos_variables_meteorologicas($cod_tanu)
		{
			$qry = "SELECT temperatura,humedad,viento 
					FROM tanu_registro_actual 
					WHERE tanu_id = '$cod_tanu'";
			
			return $this->db->query($qry);
		}


















		function validar_cuenta($usuario)
		{
			return $this->db->query("SELECT u.cod_persona, rut, cod_empresa, cod_sede, cuenta_activa, login, passwd_md5, cod_cco, cod_cargo, nombre, apellidos
										FROM usuarios u
										INNER JOIN personas p ON p.cod_persona=u.cod_persona
											WHERE login='".$usuario."';");
		}
		function resetear_cuenta($cod_persona)
		{
			$this->db->query("UPDATE usuarios 
									SET intento_fallido = 0,
									cuenta_activa = '1'
									WHERE cod_persona = '$cod_persona';");
		}
		function incrementar_intento_fallido($cod_persona)
		{
			$this->db->query("UPDATE usuarios
									SET intento_fallido = (intento_fallido+1)
									WHERE cod_persona = '$cod_persona';");
		}
		function nro_intentos_fallidos($cod_persona)
		{
			$tmp=$this->db->query("SELECT intento_fallido AS INTENTO 
									FROM usuarios u 
									WHERE cod_persona = '$cod_persona';");
			if(isset($tmp['0']))
				return $tmp['0']['INTENTO'];
			else
				return 0;
		}
		function inactivar_cuenta($cod_persona)
		{
			$this->db->query("UPDATE usuarios
									SET cuenta_activa = '0'
									WHERE cod_persona = '$cod_persona';");
		}
	}
?>
