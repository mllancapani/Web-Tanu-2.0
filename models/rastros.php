<?php
	include("db/cnt_localhost.php");
    class rastros
	{
		private $db = null;
		function __construct()
		{
			$this->db = CBaseDatos::get_instancia();
		}
		function select_rastro($id_rastro)
		{
			return $this->db->query("SELECT *, CONVERT(VARCHAR,fecha,103) AS DT, CONVERT(VARCHAR,fecha,108) AS HORA 
										FROM rastro_sna r
										LEFT JOIN servicios s ON s.id_servicio=r.servicio
										WHERE id_rastro='$id_rastro';");
		}
		function select_mail($id_mail)
		{
			return $this->db->query("SELECT * , CONVERT(VARCHAR,fecha_envio,103) AS FECHA_E, CONVERT(VARCHAR,fecha_envio,108) AS HORA_E, m.mail MAIL
										FROM historico_mails m
										LEFT JOIN personas p ON p.mail=m.mail
										WHERE id_mail='$id_mail';");
		}
		function listado_rastros($fecha_ini,$fecha_fin,$id_servicio=null,$accion=null,$texto=null)
		{
			$query = "";
			if($texto!=null)
			{
				if(is_numeric($texto))
				{
					$query .= " AND p.cod_persona LIKE '".$texto."%'";
				}
				else
				{
					$query .= " AND ((nombre+login+variables) LIKE '%".utf8_decode($texto)."%')";
				}
			}
			if($id_servicio!=null)
			{
				$query .= " AND id_servicio='$id_servicio' ";
			}
			if($accion!=null)
			{
				$query .= " AND accion='".$accion."' ";
			}

			list($dia_i,$mes_i,$ano_i)=explode("/",$fecha_ini);
			$dt_in=$ano_i."-".$mes_i."-".$dia_i." 00:00:00";
			list($dia_t,$mes_t,$ano_t)=explode("/",$fecha_fin);
			$dt_out=$ano_t."-".$mes_t."-".$dia_t." 23:59:59";

			return $this->db->query("SELECT *, CONVERT(VARCHAR,fecha,103) AS DT, CONVERT(VARCHAR,fecha,108) AS HORA 
										FROM rastro_sna r
										LEFT JOIN personas p ON p.cod_persona=r.cod_persona
										LEFT JOIN servicios s ON s.id_servicio=r.servicio
										LEFT JOIN inv_equipo e ON e.hostname=r.hostname
										LEFT JOIN inv_interfaz i ON i.id_equipo=e.id_equipo AND i.ip=r.ip
										WHERE fecha >= CONVERT(DATETIME,'".$dt_in."',102)
										AND fecha <= CONVERT(DATETIME,'".$dt_out."',102)
										".$query."
										ORDER BY fecha DESC;");
		}
		function listado_mis_rastros($fecha_ini,$fecha_fin,$id_servicio=null,$accion=null)
		{
			$query = " AND p.cod_persona = '".$_SESSION['ID_USUARIO']."'";
			if($texto!=null)
			{
				$query .= " AND (variables LIKE '%".utf8_decode($texto)."%')";
			}
			if($id_servicio!=null)
			{
				$query .= " AND id_servicio='$id_servicio' ";
			}
			if($accion!=null)
			{
				$query .= " AND accion='".$accion."' ";
			}

			list($dia_i,$mes_i,$ano_i)=explode("/",$fecha_ini);
			$dt_in=$ano_i."-".$mes_i."-".$dia_i." 00:00:00";
			list($dia_t,$mes_t,$ano_t)=explode("/",$fecha_fin);
			$dt_out=$ano_t."-".$mes_t."-".$dia_t." 23:59:59";

			return $this->db->query("SELECT *, CONVERT(VARCHAR,fecha,103) AS DT, CONVERT(VARCHAR,fecha,108) AS HORA 
										FROM rastro_sna r
										LEFT JOIN personas p ON p.cod_persona=r.cod_persona
										LEFT JOIN servicios s ON s.id_servicio=r.servicio
										LEFT JOIN inv_equipo e ON UPPER(e.hostname)=UPPER(r.hostname)
										WHERE fecha >= CONVERT(DATETIME,'".$dt_in."',102)
										AND fecha <= CONVERT(DATETIME,'".$dt_out."',102)
										".$query."
										ORDER BY fecha DESC;");
		}
		function listado_rastros_cco($fecha_ini,$fecha_fin,$id_servicio=null,$accion=null)
		{
			$query = " AND p.cod_cco = '".$_SESSION['CCO']."'";
			if($texto!=null)
			{
				$query .= " AND (variables LIKE '%".utf8_decode($texto)."%')";
			}
			if($id_servicio!=null)
			{
				$query .= " AND id_servicio='$id_servicio' ";
			}
			if($accion!=null)
			{
				$query .= " AND accion='".$accion."' ";
			}

			list($dia_i,$mes_i,$ano_i)=explode("/",$fecha_ini);
			$dt_in=$ano_i."-".$mes_i."-".$dia_i." 00:00:00";
			list($dia_t,$mes_t,$ano_t)=explode("/",$fecha_fin);
			$dt_out=$ano_t."-".$mes_t."-".$dia_t." 23:59:59";

			return $this->db->query("SELECT *, CONVERT(VARCHAR,fecha,103) AS DT, CONVERT(VARCHAR,fecha,108) AS HORA 
										FROM rastro_sna r
										LEFT JOIN personas p ON p.cod_persona=r.cod_persona
										LEFT JOIN servicios s ON s.id_servicio=r.servicio
										LEFT JOIN inv_equipo e ON e.hostname=r.hostname OR e.ip=r.ip
										WHERE fecha >= CONVERT(DATETIME,'".$dt_in."',102)
										AND fecha <= CONVERT(DATETIME,'".$dt_out."',102)
										".$query."
										ORDER BY fecha DESC;");
		}
		function busqueda_rastro($texto)
		{
			return $this->db->query("SELECT *, CONVERT(VARCHAR,fecha,103) AS DT, CONVERT(VARCHAR,fecha,108) AS HORA
										FROM rastro_sna r
										LEFT JOIN personas p ON p.cod_persona=r.cod_persona
										LEFT JOIN usuarios u ON u.cod_persona=p.cod_persona
										LEFT JOIN servicios s ON s.id_servicio=r.servicio
										LEFT JOIN inv_equipo e ON e.hostname=r.hostname OR e.ip=r.ip
										WHERE (nombre+login) LIKE '".$texto."%'
										ORDER BY fecha DESC
										LIMIT 100;");
		}
		function ingresar_rastro($accion,$variables)
		{
			$tmp=$this->db->query("INSERT INTO rastro_sna(cod_persona,login,hostname,ip,fecha,accion,servicio,variables) VALUES('".$_SESSION['ID_USUARIO']."','".$_SESSION['LOGIN']."','".gethostbyaddr($_SERVER['REMOTE_ADDR'])."','".$_SERVER['REMOTE_ADDR']."',GETDATE(),'".$accion."','".$_SESSION['SERVICIO']."','".str_replace("'","\'",$variables)."')
			SELECT SCOPE_IDENTITY() AS id_rastro;");
			if(isset($tmp['0']))
				return $tmp['0']['id_rastro'];
			else
				return 0;
		}
		function listado_mails($fecha_ini,$fecha_fin,$id_servicio=null,$texto=null)
		{
			list($dia_i,$mes_i,$ano_i)=explode("/",$fecha_ini);
			$dt_in=$ano_i."-".$mes_i."-".$dia_i." 00:00:00";
			list($dia_t,$mes_t,$ano_t)=explode("/",$fecha_fin);
			$dt_out=$ano_t."-".$mes_t."-".$dia_t." 23:59:59";
			if($id_servicio!=null)
				$query .= "AND id_servicio='$id_servicio'";
			if($texto!=null)
			{
				$query .= "AND (m.mail+asunto) LIKE '%".$texto."%'";
			}
			return $this->db->query("SELECT * , CONVERT(VARCHAR,fecha_envio,103) AS FECHA_E, CONVERT(VARCHAR,fecha_envio,108) AS HORA_E, m.mail MAIL
										FROM historico_mails m
										LEFT JOIN personas p ON p.mail=m.mail
										WHERE fecha_envio >= CONVERT(DATETIME,'".$dt_in."',102)
										AND fecha_envio <= CONVERT(DATETIME,'".$dt_out."',102)
										".$query."
										ORDER BY fecha_envio DESC");
		}
		function listado_mis_mails($fecha_ini,$fecha_fin,$id_servicio=null,$texto=null)
		{
			list($dia_i,$mes_i,$ano_i)=explode("/",$fecha_ini);
			$dt_in=$ano_i."-".$mes_i."-".$dia_i." 00:00:00";
			list($dia_t,$mes_t,$ano_t)=explode("/",$fecha_fin);
			$dt_out=$ano_t."-".$mes_t."-".$dia_t." 23:59:59";
			$mail=$this->obtener_mail($_SESSION['ID_USUARIO']);
			$query = "AND (m.mail = '".$mail."' OR cc LIKE '%".$mail."%')";
			if($id_servicio!=null)
				$query .= "AND id_servicio='$id_servicio'";
			if($texto!=null)
			{
				$query .= "AND (m.mail+asunto) LIKE '%".$texto."%'";
			}
			return $this->db->query("SELECT * , CONVERT(VARCHAR,fecha_envio,103) AS FECHA_E, CONVERT(VARCHAR,fecha_envio,108) AS HORA_E, m.mail MAIL
										FROM historico_mails m
										LEFT JOIN personas p ON p.mail=m.mail
										WHERE fecha_envio >= CONVERT(DATETIME,'".$dt_in."',102)
										AND fecha_envio <= CONVERT(DATETIME,'".$dt_out."',102)
										".$query."
										ORDER BY fecha_envio DESC");
		}
		function listado_mails_cco($fecha_ini,$fecha_fin,$id_servicio=null,$texto=null)
		{
			list($dia_i,$mes_i,$ano_i)=explode("/",$fecha_ini);
			$dt_in=$ano_i."-".$mes_i."-".$dia_i." 00:00:00";
			list($dia_t,$mes_t,$ano_t)=explode("/",$fecha_fin);
			$dt_out=$ano_t."-".$mes_t."-".$dia_t." 23:59:59";
			$mail=$this->obtener_mail($_SESSION['ID_USUARIO']);
			$query = "AND (m.mail = '".$mail."' OR cc LIKE '%".$mail."%' OR cod_cco = '".$_SESSION['CCO']."')";
			if($id_servicio!=null)
				$query .= "AND id_servicio='$id_servicio'";
			if($texto!=null)
			{
				$query .= "AND (m.mail+asunto) LIKE '%".$texto."%'";
			}
			return $this->db->query("SELECT * , CONVERT(VARCHAR,fecha_envio,103) AS FECHA_E, CONVERT(VARCHAR,fecha_envio,108) AS HORA_E, m.mail MAIL
										FROM historico_mails m
										LEFT JOIN personas p ON p.mail=m.mail
										WHERE fecha_envio >= CONVERT(DATETIME,'".$dt_in."',102)
										AND fecha_envio <= CONVERT(DATETIME,'".$dt_out."',102)
										".$query."
										ORDER BY fecha_envio DESC");
		}
		function obtener_mail($cod_persona)
		{
			$tmp=$this->db->query("SELECT mail FROM personas p
											WHERE cod_persona='$cod_persona';");
			if(isset($tmp['0']))
				return $tmp['0']['mail'];
			else
				return NULL;
		}
  }
?>
