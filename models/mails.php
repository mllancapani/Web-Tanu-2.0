<?php
	include("db/cnt_localhost.php");
	include("PHPMailer/class.phpmailer.php");
    class Mails
	{
		private $db = null;
		private $footer;
		private $email;
		function __construct()
		{
			$this->email = new PHPMailer();
			$this->email->IsSMTP();
			$this->email->SMTPAuth = true;
			$this->email->SMTPSecure = "tls";
			$this->email->Host = "smtp.office365.com";
			$this->email->Port = "587";
			$this->email->Username = "scannernova@novaustral.cl";
			$this->email->Password = "12345678";
			$this->email->From = 'scannernova@novaustral.cl';
			$this->email->SetFrom('scannernova@novaustral.cl','SNA');
			$this->email->IsHTML(true);
			$this->db = CBaseDatos::get_instancia();
			$this->footer = "<br>
							<a href='http://nova-austral.cl'>
								<span style='text-decoration: none; font-family: Arial Black; font-size: 36px; color: #9c9a9a;'>Nova</span><span style='text-decoration: none;'>&nbsp;&nbsp;</span><span style='text-decoration: none; font-family: Arial Black; font-size: 36px; color: #ee771b;'>Austral</span>
							</a>
							<br>
							&nbsp;<span style='font-family: Arial; font-size: 12px; color: #9c9a9a;'>PURE SALMON FROM ANTARTIC WATERS</span>
							<br>
							<br>
							<span style='font-family: Arial; font-size: 13px; color: #1f497d;'><b>SNA | Sistema de Informaci&oacute;n Nova Austral</b></span>
							<br>
							<br>
							<span style='font-family: Arial; font-size: 11px; color: #8a8a54;'>
								Phone Punta Arenas  + 56 (61) 229 4100<br>
								Phone Porvenir  + 56 (61) 258 1120<br>
							</span>";
		}
		function notificacion_habilitada($item)
		{
			return $this->db->query("SELECT * FROM acc_notificacion n
										WHERE item='$item';");
		}
		function mail_administrador()
		{
			$tmp=$this->db->query("SELECT mail FROM personas p
                                    INNER JOIN detalle_categoria dc ON dc.cod_persona=p.cod_persona
                                    WHERE cod_categoria='1'
									AND estado_trabajador!='0';");
			if(isset($tmp['0']))
				return $tmp['0']['mail'];
			else
				return "ebarria@novaustral.cl";
		}
		function obtener_mail($cod_persona)
		{
			$tmp=$this->db->query("SELECT mail FROM personas p
											WHERE cod_persona='$cod_persona'
											AND estado_trabajador!='0';");
			if(isset($tmp['0']))
				return $tmp['0']['mail'];
			else
				return NULL;
		}
		function my_email()
		{
			$tmp=$this->db->query("SELECT mail FROM personas p
											WHERE cod_persona='".$_SESSION['ID_USUARIO']."'
											AND estado_trabajador!='0';");
			if(isset($tmp['0']))
				return $tmp['0']['mail'];
			else
				return NULL;
		}
		function datos_para_mail_ac($cod_acc)
		{
			return $this->db->query("SELECT cod_acc, nro_acc, t.tipo_acc, e.estado_acc, pp.mail AS mail_p, pa.mail AS mail_a, pp.nombre AS nombre_p, 
										pa.nombre AS nombre_a, pp.cod_cco AS id_area_p, ap.centro_costo AS nom_area_p, pa.cod_cco AS id_area_a, aa.centro_costo AS nom_area_a
										FROM acc_documento d
										INNER JOIN personas pp ON pp.cod_persona=d.cod_persona
										INNER JOIN personas pa ON pa.cod_persona=cod_persona_a
										INNER JOIN centro_costo ap ON ap.cod_cco=pp.cod_cco
										INNER JOIN centro_costo aa ON aa.cod_cco=pa.cod_cco
										INNER JOIN acc_tipo t ON t.cod_tipo=d.cod_tipo
										INNER JOIN acc_estado e ON e.cod_estado=d.cod_estado
										WHERE cod_acc='$cod_acc'
										AND pp.estado_trabajador!='0'
										AND pa.estado_trabajador!='0';");
		}
		function plazos_por_vencer()
		{
			return $this->db->query("SELECT tp.cod_acc, tp.nro_acc, id_accion,
                                tp.descripcion,
                                CONVERT(VARCHAR,plazo,103) AS plazo,
                                d.cod_persona_a
                                FROM (SELECT id_accion, a.cod_acc, nro_acc, plazo, a.descripcion
                                FROM acc_accion a
								INNER JOIN acc_documento d ON d.cod_acc=a.cod_acc
                                WHERE DATEDIFF(day,GETDATE(),plazo) >= 1
                                AND DATEDIFF(day,GETDATE(),plazo) <= 3) AS tp
                                INNER JOIN acc_documento d ON d.cod_acc=tp.cod_acc
                                WHERE cod_estado='1'
                                ORDER BY d.cod_persona;");
		}
		function mail_personas()
		{
			return $this->db->query("SELECT pa.cod_persona AS COD_ASIGNADO,
                                pp.cod_persona AS COD_PROP,
                                pa.nombre AS NOMBRE_A,
                                pa.mail AS MAIL_A,
                                pp.nombre AS NOMBRE_P,
                                pp.mail AS MAIL_P
                                FROM (SELECT id_accion, cod_acc, plazo
                                FROM acc_accion a
                                WHERE DATEDIFF(day,GETDATE(),plazo) >= 1
                                AND DATEDIFF(day,GETDATE(),plazo) <= 3) AS tp
                                INNER JOIN acc_documento d ON d.cod_acc=tp.cod_acc
                                INNER JOIN personas pa ON pa.cod_persona=d.cod_persona_a
                                INNER JOIN personas pp ON pp.cod_persona=d.cod_persona
								WHERE pp.estado_trabajador!='0'
								AND pa.estado_trabajador!='0';");
		}
		function plazos_vencidos()
		{
			return $this->db->query("SELECT tp.cod_acc, tp.nro_acc, id_accion,
                                tp.descripcion,
                                CONVERT(VARCHAR,plazo,103) AS plazo,
                                d.cod_persona_a
                                FROM (SELECT id_accion, a.cod_acc, nro_acc, plazo, a.descripcion
                                FROM acc_accion a
                                INNER JOIN acc_documento d ON d.cod_acc=a.cod_acc
                                WHERE plazo < GETDATE()
                                AND cod_estado='1') AS tp
                                INNER JOIN acc_documento d ON d.cod_acc=tp.cod_acc
                                WHERE cod_estado='1'
                                AND id_accion NOT IN (SELECT a.id_accion FROM acc_accion a
                                                        INNER JOIN acc_documento d ON d.cod_acc=a.cod_acc
                                                        INNER JOIN acc_seguimiento s ON s.id_accion=a.id_accion
                                                        WHERE cod_estado='1')
                                ORDER BY d.cod_persona");
		}
		function mail_personas_plazos_vencidos()
		{
			return $this->db->query("SELECT pa.cod_persona AS COD_ASIGNADO,
                                pp.cod_persona AS COD_PROP,
                                pa.nombre AS NOMBRE_A,
                                pa.mail AS MAIL_A,
                                pp.nombre AS NOMBRE_P,
                                pp.mail AS MAIL_P
                                FROM (SELECT id_accion, cod_acc, plazo, descripcion
                                FROM acc_accion a
                                WHERE plazo < GETDATE()) AS tp
                                INNER JOIN acc_documento d ON d.cod_acc=tp.cod_acc
                                INNER JOIN personas pa ON pa.cod_persona=d.cod_persona_a
                                INNER JOIN personas pp ON pp.cod_persona=d.cod_persona
                                WHERE cod_estado='1'
                                AND id_accion NOT IN (SELECT a.id_accion FROM acc_accion a
                                                        INNER JOIN acc_documento d ON d.cod_acc=a.cod_acc
                                                        INNER JOIN acc_seguimiento s ON s.id_accion=a.id_accion
                                                        WHERE cod_estado='1')
								AND pp.estado_trabajador!='0'
								AND pa.estado_trabajador!='0'
								GROUP BY pa.cod_persona,pp.cod_persona,pa.nombre,pa.mail,pp.nombre,pp.mail;");
		}
		function mails_adm_calidad()
		{
			return $this->db->query("SELECT mail FROM personas p
											INNER JOIN detalle_categoria dc ON dc.cod_persona=p.cod_persona
											WHERE cod_categoria='6'
											AND estado_trabajador!='0'
											GROUP BY mail;");
		}
		function mails_sup_cc()
		{
			return $this->db->query("SELECT mail,nombre FROM personas p
											INNER JOIN detalle_categoria dc ON dc.cod_persona=p.cod_persona
											WHERE cod_categoria='14'
											AND estado_trabajador!='0'
											GROUP BY mail,nombre;");
		}
		function mails_usuario_equipo($id_equipo)
		{
			return $this->db->query("SELECT mail FROM personas p
											INNER JOIN inv_usuario u ON u.cod_persona=p.cod_persona
											WHERE id_equipo='$id_equipo';");
		}
		function intervencion_equipo($id_intervencion)
		{
			return $this->db->query("SELECT *, CONVERT(VARCHAR,fecha_int,103) AS FECHA 
										FROM inv_intervencion i
										INNER JOIN inv_equipo e ON e.id_equipo=i.id_equipo
											WHERE id_intervencion='$id_intervencion';");
		}
		function datos_para_mail_sps($id_permiso)
		{
			return $this->db->query("SELECT id_permiso, p.cod_persona, t.nombre AS nombre_p, t.mail AS mail_p, cod_autoriza, a.nombre AS nombre_a, a.mail AS mail_a,
										cod_persona_ing, i.mail AS mail_ing,
										CONVERT(VARCHAR,dt_salida,103) fecha_salida, CONVERT(VARCHAR,dt_salida,108) hora_salida, cod_estado_permiso
										FROM permisos p
										INNER JOIN personas t ON t.cod_persona=p.cod_persona
										INNER JOIN personas a ON a.cod_persona=p.cod_autoriza
										INNER JOIN personas i ON i.cod_persona=p.cod_persona_ing
										WHERE id_permiso='$id_permiso';");
		}
		function unidades_cc()
		{
			return $this->db->query("SELECT u.cod_unidad, nom_unidad
                                    FROM cc_unidad u
                                    INNER JOIN cc_compra c on c.cod_unidad=u.cod_unidad
									WHERE eliminada='0'
									GROUP BY u.cod_unidad, nom_unidad;");
		}
		function listado_personas_cumpleanos()
		{
			return $this->db->query("SELECT p.cod_empresa, p.cod_persona,
                                        id_trabajador,
                                        nombre,
                                        c.cargo_trabajador,
                                        p.cod_cco,
                                        a.centro_costo,
										CONVERT(VARCHAR,p.fecha_nac,103) AS FECHA
                                        FROM personas p
                                        INNER JOIN centro_costo a ON a.cod_cco=p.cod_cco AND a.cod_empresa=p.cod_empresa
                                        INNER JOIN cargo_trabajador c ON c.cod_cargo=p.cod_cargo AND c.cod_empresa=p.cod_empresa
                                        WHERE estado_trabajador IN (1,2,3)
                                        AND p.cod_cargo!='506'
                                        AND MONTH(fecha_nac)=MONTH(GETDATE())
                                        ORDER BY DAY(fecha_nac) ASC, nombre;");
		}
		function info_ot($id_ot)
		{
			return $this->db->query("SELECT nro_ot, p.descripcion AS prioridad, t.nom_tipo_proced, q.id_equipo, q.desc_corta AS nom_equipo, o.descripcion, r.descripcion AS plan_mant,CAST(c.cod_cco AS VARCHAR)+' '+centro_costo AS CCO,estado_ot,s.mail AS mail_sol, s.nombre AS nombre_sol, a.mail AS mail_aut, a.nombre AS nombre_aut, CONVERT(VARCHAR,fecha_ini,103) AS FECHA_INI,
                                        CONVERT(VARCHAR,fecha_fin,103) AS FECHA_FIN
                                        FROM mant_ot o
                                        INNER JOIN mant_ot_prioridad p ON p.id_prioridad=o.cod_prioridad
                                        INNER JOIN centro_costo c ON c.cod_cco=o.cod_cco
                                        INNER JOIN mant_ot_estado e ON e.cod_estado_ot=o.cod_estado_ot
                                        LEFT JOIN personas s ON s.cod_persona=o.cod_solicita
                                        LEFT JOIN personas a ON a.cod_persona=o.cod_autoriza
                                        LEFT JOIN mant_proced r ON r.id_proced=o.id_proced
                                        LEFT JOIN mant_equipo q ON q.id_equipo=r.id_equipo
                                        LEFT JOIN mant_proced_tipo t ON t.cod_tipo_proced=r.cod_tipo_proced
                                        WHERE id_ot='$id_ot';");
		}
		function info_equipo($id_equipo)
		{
			return $this->db->query("SELECT e.id_equipo, s.id_seccion, e.id_origen, nom_seccion, e.desc_corta, e.desc_larga, o.desc_larga AS desc_larga_o, e.cod_marca, nom_marca, e.cod_modelo, nom_modelo, e.id_servicio_equipo, nom_servicio, e.id_tipo_equipo, nom_tipo_equipo, e.nro_serie, e.ano_fab,CONVERT(VARCHAR,e.fecha_alta,103) AS fechaalta, CONVERT(VARCHAR,e.fecha_baja,103) AS fechabaja, e.vigente
                                        FROM mant_equipo e
										INNER JOIN mant_seccion s ON s.id_seccion=e.id_seccion
                                        INNER JOIN mant_equipo_marca m ON m.cod_marca=e.cod_marca
                                        INNER JOIN mant_equipo_modelo mo ON mo.cod_modelo=e.cod_modelo
                                        INNER JOIN mant_equipo_tipo t ON t.id_tipo_equipo=e.id_tipo_equipo
                                        LEFT JOIN mant_equipo_servicio se ON se.id_servicio_equipo=e.id_servicio_equipo
										LEFT JOIN mant_equipo o ON o.id_equipo=e.id_origen
										WHERE e.id_equipo='$id_equipo';");
		}
		function replica_diaria()
		{
			$dt_in = date("Y")."-".date("m")."-".date("d")." 00:00:00";
			$dt_out = date("Y")."-".date("m")."-".date("d")." 23:59:59";
			return $this->db->query("SELECT CONVERT(VARCHAR,fecha,103) AS dia, nom_tabla, nom_servidor, n_registros, t_registros
										FROM traza.dbo.replica_historico h
										INNER JOIN traza.dbo.replica_tabla t ON t.id_tabla=h.id_tabla
										INNER JOIN traza.dbo.replica_servidor s ON s.id_servidor=t.id_servidor
										WHERE fecha >= CONVERT(DATETIME,'".$dt_in."',102)
										AND fecha <= CONVERT(DATETIME,'".$dt_out."',102)
										AND activa='1'
										ORDER BY t.id_tabla;");
		}
		function historial_mail_enviados($mail,$asunto,$msn)
		{
			$new_msn=strip_tags($msn.$this->footer);
			$this->db->query("INSERT INTO historico_mails(fecha_envio,mail,from,cc,asunto,msn,id_servicio)
								VALUES(GETDATE(),'".$mail."','".$this->email->From."','','".utf8_decode($asunto)."','".utf8_decode($new_msn)."','".$_SESSION['SERVICIO']."');");
		}
		function enviar_mail_ac($cod_acc,$item)
		{
			$notificacion=$this->notificacion_habilitada($item);
			if(isset($notificacion['0']))
			{
				$msn="<span style='font-family: Arial; font-size: 13px;'>".utf8_decode($notificacion['0']['msn']." ");
				$evento=$notificacion['0']['habilitado'];
			}
			$datos=$this->datos_para_mail_ac($cod_acc);
			if(isset($datos['0']))
			{
				$nro_acc=$datos['0']['nro_acc'];
				$tipo_acc=$datos['0']['tipo_acc'];
				$estado_acc=$datos['0']['estado_acc'];
				$nombre_p=$datos['0']['nombre_p'];
				$mail_p=$datos['0']['mail_p'];
				$mail_a=$datos['0']['mail_a'];
				$nombre_a=$datos['0']['nombre_a'];
				$depto_p=$datos['0']['nom_area_p']." (".$datos['0']['id_area_p'].")";
				$depto_a=$datos['0']['nom_area_a']." (".$datos['0']['id_area_a'].")";

				$asunto="AC ".strtolower($tipo_acc)." Nro. ".$nro_acc;
				$msn .= strtolower($tipo_acc)." Nro. ".$nro_acc."<br><br>";
				$msn .= "Propuesta por :<br>";
				$msn .= utf8_decode($nombre_p." ".$depto_p)."<br><br>";
				$msn .= "Asignado a :<br>";
				$msn .= utf8_decode($nombre_a." ".$depto_a)."<br>";
				$msn .= "<table>";
				$msn .= "<td style='font-family: Arial; font-size: 13px;'> Ver Documento: </td>";
				$msn .= "<td><a href='http://192.165.6.10/sna/acc/ver_acc_pdf.php?codigo=$cod_acc'>clic aquí</a></td>";
				$msn .= "</table></span>";
				$this->enviar_mail_acc($mail_a,$mail_p,$asunto,$msn,$evento);
			}
		}
		function enviar_mail_acc($mail_a,$mail_p,$asunto,$msn,$evento)
		{
			$mail=1;
			$adm_calidad=$this->mails_adm_calidad();
			$this->email->AddAddress($mail_a);
			switch($evento)
			{
				case '1':	$this->email->AddCC($mail_p);
							if(isset($adm_calidad['0']))
							{
								foreach($adm_calidad AS $c):
									$this->email->AddCC($c['mail']);
								endforeach;
							}
							break;

				case '2':	if(isset($adm_calidad['0']))
							{
								foreach($adm_calidad AS $c):
									$this->email->AddCC($c['mail']);
								endforeach;
							}
							break;

				case '3':	$this->email->AddCC($mail_p);
							break;

				default	:	$mail=0;
							break;
			}
			if($mail==1)
			{
				$this->email->Subject = $asunto;
				$this->email->MsgHTML($msn.$this->footer);
				$result=$this->email->Send();
				$this->email->ClearAddresses();
				if($result)
					$this->historial_mail_enviados($mail_a,$asunto,$msn);
			}
		}
		function enviar_mail_permisos($id_permiso)
		{
			$ini_asunto="";
			$solicitud="";
			$solicitud2="";
			$remitente=$this->obtener_mail($_SESSION['ID_USUARIO']);
			$datos=$this->datos_para_mail_sps($id_permiso);
			if(isset($datos['0']))
			{
				$cod_persona=$datos['0']['cod_persona'];
				$nombre_p=$datos['0']['nombre_p'];
				$mail_p=$datos['0']['mail_p'];
				$cod_autoriza=$datos['0']['cod_autoriza'];
				$nombre_a=$datos['0']['nombre_a'];
				$destinatario=$datos['0']['mail_a'];
				$cod_persona_ing=$datos['0']['cod_persona_ing'];
				$mail_ing=$datos['0']['mail_ing'];
				$fecha=$datos['0']['fecha_salida'];
				$hora=$datos['0']['hora_salida'];
				$cod_estado_permiso=$datos['0']['cod_estado_permiso'];
			}
			switch($cod_estado_permiso)
			{
				case '1':	$ini_asunto="Nueva";
							$solicitud="ingresado";
							$solicitud2="a la espara de autorización de";
							break;
				case '2':	$ini_asunto="Aprobada";
							$solicitud="aprobado";
							$solicitud2="aprobado por";
							break;
				case '3':	$ini_asunto="Rechazada";
							$solicitud="rechazado";
							$solicitud2="rechazado por";
							break;
				case '4':	$ini_asunto="Efectiva";
							$solicitud="hecho efectiva";
							$solicitud2="aprobado por";
							break;
				default:	$ini_asunto="Error";
							$solicitud="ingresado con error de estado";
							$solicitud2="(se recomienda eliminar SPS e ingresarla de nuevo)";
							break;
			}
			$asunto=$ini_asunto." SPS Nro. ".$id_permiso." ".$nombre_p;
			$msn = "<span style='font-family: Arial; font-size: 13px;'>Se ha ".$solicitud." la solicitud de permiso de salida para:<br>";
			$msn .= $nombre_p."<br>";
			$msn .= "Con fecha ".$fecha.", a las ".$hora.", ".$solicitud2.":<br>";
			$msn .= $nombre_a."<br>";
			$msn .= "<table>";
			$msn .= "<td style='font-family: Arial; font-size: 13px;'> Para ver permiso: </td>";
			$msn .= "<td><a href='http://192.165.6.10/sna/permisos/ver_permiso_pdf.php?codigo=$id_permiso'>clic aquí</a></td>";
			$msn .= "</table></span>";
			$this->email->Subject = $asunto;
			$this->email->MsgHTML($msn.$this->footer);
			if($cod_estado_permiso=='2')
			{
				$this->email->AddAddress("personaspor@novaustral.cl");
				$this->email->AddCC("seguridadpor@novaustral.cl");
				switch($_SESSION['CCO'])
				{
					/*case '700'	:	$this->email->AddCC("produccionplanta@novaustral.cl");
									break;*/
					case '751'	:	$this->email->AddCC("mantencion@novaustral.cl");
									break;
					case '752'	:	$this->email->AddCC("ccalidad@novaustral.cl");
									break;
					/*case '104'	:	$this->email->AddCC("bodegapor@novaustral.cl");
									break;*/
					case '123'	:	$this->email->AddCC("frigorifico@novaustral.cl");
									break;
					default		:	$this->email->AddCC($mail_ing);
									break;
				}
			}
			else
			{
				$this->email->AddAddress($destinatario);
			}
			$this->email->AddCC($remitente);
			if($mail_p!=NULL)
				$this->email->AddCC($mail_p);
			$result=$this->email->Send();
			$this->email->ClearAddresses();
			if($result)
				$this->historial_mail_enviados($destinatario,$asunto,$msn);
		}
		function mail_produccion($fecha)
		{	
			$asunto="Informe kilos/piezas dia: ".$fecha;
			$msn="<span style='font-family: Arial; font-size: 13px;'>El Informe de producción de Kilos/Piezas del dia: ".$fecha." se ha cambiado a estado cerrado, por lo tanto, ya esta disponible la opción de generar el bono de producción de ese día</span>";
			$this->email->Subject = $asunto;
			$this->email->MsgHTML($msn.$this->footer);
			$this->email->AddAddress("personaspor@novaustral.cl");
			$this->email->AddCC("jbarrien@novaustral.cl");
			$this->email->AddCC("jstormensan@novaustral.cl");
			$result=$this->email->Send();
			$this->email->ClearAddresses();
			if($result)
				$this->historial_mail_enviados($destinatario,$asunto,$msn);
		}
		function enviar_mail_replica()
		{
			$asunto="Notificación Replica Sistemas";
			$destinatario=$this->mail_administrador();
			$datos=$this->replica_diaria();
			$msn = "<span style='font-family: Arial; font-size: 13px;'>LOS SIGUIENTES REGISTROS CON FECHA DE HOY FUERON ACTUALIZADOS:</span>";
			if(isset($datos['0']))
			{
				$msn .= "<table border='1'>";
				$msn .= "<tr><th><span style='font-family: Arial; font-size: 13px;'>Fecha</span></th>
				<th><span style='font-family: Arial; font-size: 13px;'>Servidor</span></th>
				<th><span style='font-family: Arial; font-size: 13px;'>Copiados</span></th>
				<th><span style='font-family: Arial; font-size: 13px;'>Total</span></th>
				<th><span style='font-family: Arial; font-size: 13px;'>Tabla</span></th></tr>";
				foreach($datos AS $r):
					$msn .= "<tr>";
					$msn .= "<td><span style='font-family: Arial; font-size: 13px;'>".$r['dia']."</span></td>";
					$msn .= "<td><span style='font-family: Arial; font-size: 13px;'>".$r['nom_servidor']."</span></td>";
					$msn .= "<td><span style='font-family: Arial; font-size: 13px;'>".$r['n_registros']."</span></td>";
					$msn .= "<td><span style='font-family: Arial; font-size: 13px;'>".$r['t_registros']."</span></td>";
					$msn .= "<td><span style='font-family: Arial; font-size: 13px;'>".$r['nom_tabla']."</span></td>";
					$msn .= "</tr>";
				endforeach;
				$msn .= "</table>";
			}
			$this->email->Subject = $asunto;
			$this->email->MsgHTML($msn.$this->footer);
			$this->email->AddAddress($destinatario);
			$result=$this->email->Send();
			$this->email->ClearAddresses();
			if($result)
				$this->historial_mail_enviados($destinatario,$asunto,$msn);
		}
		function enviar_mail_cc($asunto,$msn)
		{
			$this->email->Subject = $asunto;
			$this->email->MsgHTML($msn.$this->footer);
			$mails=$this->mails_sup_cc();
			if(isset($mails['0']))
			{
				foreach($mails AS $m):
					$this->email->AddAddress($m['mail'],$m['nombre']);	
				endforeach;
				$this->email->Send();
				$this->email->ClearAddresses();
			}
		}
		function enviar_mail_intervencion($id_intervencion)
		{
			$inter=$this->intervencion_equipo($id_intervencion);
			if(isset($inter['0']))
			{
				$destinatario = "informatica@novaustral.cl";
				$id_equipo = $inter['0']['id_equipo'];
				$usuarios = $this->mails_usuario_equipo($id_equipo);
				$hostname = $inter['0']['hostname'];
				$asunto = "Intervencion de Equipo ".$hostname;
		$msn = "<span style='font-family: Arial; font-size: 13px;'>Se notifica que con fecha ".$inter['0']['FECHA']." se ha realizado la siguiente intervención en la estaci&oacute;n de trabajo ".$inter['0']['hostname'].":<br><br>";
				$msn .= utf8_decode($inter['0']['desc_int'])."<br><br></span>";
				$msn .= "<table>";
				$msn .= "<td style='font-family: Arial; font-size: 13px;'> Para ver estado actual del equipo, vea el adjunto, o bien: </td>";
				$msn .= "<td><a href='http://".$_SERVER['SERVER_ADDR']."/sna/inventario/ver_equipo_pdf.php?id_equipo=$id_equipo'>clic aquí</a></td>";
				$msn .= "</table>";
				$this->email->Subject = $asunto;
				$this->email->MsgHTML($msn.$this->footer);
				$this->email->AddAddress($destinatario);
				if(isset($usuarios['0']))
				{
					foreach($usuarios AS $u):
						$this->email->AddCC($u['mail']);
					endforeach;
				}
				$this->email->AddAttachment("C:/wamp/www/inv/".$hostname."/".$hostname.".pdf");
				$result=$this->email->Send();
				$this->email->ClearAddresses();
				if($result)
					$this->historial_mail_enviados($destinatario,$asunto,$msn);
			}
		}
		function enviar_mail_termo($id_periodo,$notificacion)
		{
			$tmp = $this->db->query("SELECT nom_arch, CONVERT(VARCHAR,desde,103) AS DESDE, CONVERT(VARCHAR,hasta,103) AS HASTA,
										ubicacion AS UBICACION, estado_periodo AS ESTADO, pi.mail AS MAIL_I, pa.mail AS MAIL_A, pi.nombre AS NOMBRE_I, pa.nombre AS NOMBRE_A, u.cod_cco AS CCO
										FROM termo_periodo t
										INNER JOIN termo_ubicacion u ON u.cod_ubicacion=t.cod_ubicacion
										INNER JOIN termo_estado e ON e.cod_estado_periodo=t.cod_estado_periodo
										INNER JOIN personas pi ON pi.cod_persona=t.cod_persona_ing
										INNER JOIN personas pa ON pa.cod_persona=t.cod_persona_aut
										WHERE id_periodo='$id_periodo';");
			if(isset($tmp['0']))
			{
				$mail_i = $tmp['0']['MAIL_I'];
				$mail_a = $tmp['0']['MAIL_A'];
				$archivo = $tmp['0']['nom_arch'];
				$desde = $tmp['0']['DESDE'];
				$hasta = $tmp['0']['HASTA'];
				$ubicacion = $tmp['0']['UBICACION'];
				$estado = $tmp['0']['ESTADO'];
				$cod_cco = $tmp['0']['CCO'];
				$nombre_i = $tmp['0']['NOMBRE_I'];
				$nombre_a = $tmp['0']['NOMBRE_A'];
			}
			$asunto = "Evaluación de Temperatura ".$ubicacion;
			$msn = "<span style='font-family: Arial; font-size: 13px;'>Se han ".$estado." los registros de temperatura informados por: ".$nombre_i." desde : ".$desde." hasta ".$hasta.", visado por: ".$nombre_a."</span>";
			$msn .= "<br><br><b><a style='text-decoration:none; font-family: Arial; font-size: 13px; color: #585858;' href='http://192.165.6.10/sna/termo/templates/grafico_periodo.html?id_periodo=".$id_periodo."'>".$ubicacion."</a></b>";
			$this->email->Subject = $asunto;
			$this->email->MsgHTML($msn.$this->footer);
			$this->email->AddAddress($mail_i);
			$this->email->AddCC($mail_a);
			$result=$this->email->Send();
			$this->email->ClearAddresses();
		}
		function enviar_mail_ingreso_termo($id_periodo)
		{
			$tmp = $this->db->query("SELECT nom_arch, CONVERT(VARCHAR,desde,103) AS DESDE, CONVERT(VARCHAR,hasta,103) AS HASTA,
										ubicacion AS UBICACION, estado_periodo AS ESTADO, pi.mail AS MAIL_I, pi.nombre AS NOMBRE_I, u.cod_cco AS CCO
										FROM termo_periodo t
										INNER JOIN termo_ubicacion u ON u.cod_ubicacion=t.cod_ubicacion
										INNER JOIN termo_estado e ON e.cod_estado_periodo=t.cod_estado_periodo
										INNER JOIN personas pi ON pi.cod_persona=t.cod_persona_ing
										WHERE id_periodo='$id_periodo';");
			if(isset($tmp['0']))
			{
				$mail_i = $tmp['0']['MAIL_I'];
				$archivo = $tmp['0']['nom_arch'];
				$desde = $tmp['0']['DESDE'];
				$hasta = $tmp['0']['HASTA'];
				$ubicacion = $tmp['0']['UBICACION'];
				$estado = $tmp['0']['ESTADO'];
				$cod_cco = $tmp['0']['CCO'];
				$nombre_i = $tmp['0']['NOMBRE_I'];
			}
			$asunto = "Evaluación de Temperatura ".$ubicacion;
			$msn = "<span style='font-family: Arial; font-size: 13px;'>Se ha informado un nuevo reporte de temperatura, ingresado por: ".$nombre_i." desde : ".$desde." hasta ".$hasta."</span>";
			$msn .= "<br><br><b><a style='text-decoration:none; font-family: Arial; font-size: 13px; color: #585858;' href='http://192.165.6.10/sna/termo/templates/grafico_periodo.html?id_periodo=".$id_periodo."'>".$ubicacion."</a></b>";
			$this->email->Subject = $asunto;
			$this->email->MsgHTML($msn.$this->footer);
			$mails_visadores = $this->db->query("SELECT mail FROM personas p
													INNER JOIN detalle_categoria d ON d.cod_persona=p.cod_persona
													WHERE cod_categoria='17';");
			$this->email->AddAddress($mail_i);
			if(isset($mails_visadores['0']))
			{
				foreach($mails_visadores AS $m):
					$this->email->AddCC($m['mail']);
				endforeach;
			}
			$result = $this->email->Send();
			$this->email->ClearAddresses();
			return $result;
		}
		function enviar_mail_cumpleanos()
		{
			$asunto = utf8_decode("PRÓXIMOS CUMPLEAÑOS");
			$msn="<span style='font-family: Arial; font-size: 13px;'>Las siguientes personas están de cumpleanos la proxima semana:<br>";
			$personas=$this->listado_personas_cumpleanos();
			if(isset($personas['0']))
			{
				$msn .= "<table style='font-family: Arial; font-size: 12px;'>";
				foreach($personas AS $p):
					$msn .= "<tr>";
					if(file_exists("C:/wamp/www/sna/img/img_usuarios/IMG".$p['cod_empresa']."/".$p['cod_persona'].".jpg"))
						$msn .= "<td rowspan='4'><img src='http://192.165.6.10/sna/img/img_usuarios/IMG".$p['cod_empresa']."/".$p['cod_persona'].".jpg' width='90'></img></td>";
					else
						$msn .= "<td rowspan='4'><img src='http://192.165.6.10/sna/img/img_usuarios/default.jpg' width='90'></img></td>";
					$msn .= "<td colspan='2' style='text-align: left;'>".$p['nombre']."</td>";
					$msn .= "</tr><tr>";
					$msn .= "<th style='text-align: left;'>FECHA: </th><td style='text-align: left;'>".$p['FECHA']."</td>";
					$msn .= "</tr><tr>";
					$msn .= "<th style='text-align: left;'>CARGO: </th><td style='text-align: left;'>".$p['cargo_trabajador']."</td>";
					$msn .= "</tr><tr>";
					$msn .= "<th style='vertical-align: top; text-align: left;'>CCO: </th><td style='vertical-align: top; text-align: left;'>".$p['cod_cco']." ".$p['centro_costo']."</td>";
					$msn .= "</tr>";
				endforeach;
				$msn .= "</table></span>";
			}
			unset($personas);
			$this->email->Subject = $asunto;
			$this->email->MsgHTML($msn.$this->footer);
			if(trim(php_uname('n'))=="SNA-PAR")
			{
				//$this->email->AddAddress("gerencia.par@novaustral.cl");
				$this->email->AddAddress("recepcion.novaustral@novaustral.cl");
			}
			else
			{
				$this->email->AddAddress("vmartic@novaustral.cl");
			}
			$result = $this->email->Send();
			$this->email->ClearAddresses();
			return $result;
		}
		function enviar_mail_equipo($id_equipo)
		{
			$equipo = $this->info_equipo($id_equipo);
			if(isset($equipo['0']))
			{
				$id_equipo = $equipo['0']['id_equipo'];
				$nom_equipo = utf8_decode($equipo['0']['desc_corta']);
				$my_mail = $this->my_email();
				$msn = "<span style='font-family: Arial; font-size: 13px;'> Se ha generado/modificado Objetivo: ".$nom_equipo." con los siguientes datos:</span><br><br>";
				$msn .= "<table style='font-family: Arial; font-size: 13px;'>";
				$msn .= "<tr><th style='text-align: left;'>TIPO</th><td style='text-align: left;'> : ".$equipo['0']['nom_tipo_equipo']."</td>";
				$msn .= "<tr><th style='text-align: left;'>SECCI&Oacute;N</th><td style='text-align: left;'> : ".$equipo['0']['nom_seccion']."</td>";
				$msn .= "<tr><th style='text-align: left;'>DESC. CORTA</th><td style='text-align: left;'> : ".$nom_equipo."</td></tr>";
				$msn .= "<tr><th style='text-align: left;'>DESC. LARGA</th><td style='text-align: left;'> : ".utf8_decode($equipo['0']['desc_larga'])."</td>";
				$msn .= "<tr><th style='text-align: left;'>MARCA</th><td style='text-align: left;'> : ".$equipo['0']['nom_marca']."</td></tr>";
				$msn .= "<tr><th style='text-align: left;'>MODELO</th><td style='text-align: left;'> : ".$equipo['0']['nom_modelo']."</td>";
				$msn .= "<tr><th style='text-align: left;'>SERVICIO</th><td style='text-align: left;'> : ".$equipo['0']['nom_servicio']."</td></tr>";
				$msn .= "<tr><th style='text-align: left;'>NRO. SERIE</th><td style='text-align: left;'> : ".$equipo['0']['nro_serie']."</td></tr>";
				$msn .= "</table>";
				$asunto = "OBJETIVO : ".$nom_equipo;
				$this->email->Subject = $asunto;
				$this->email->MsgHTML($msn.$this->footer);
				$this->email->AddAddress($my_mail);
				$this->email->AddAttachment("C:/wamp/www/mant/EQ".$id_equipo."/EQ".$id_equipo.".pdf");
				$result=$this->email->Send();
				$this->email->ClearAddresses();
			}
		}
		function enviar_mail_ot($id_ot)
		{
			$ot = $this->info_ot($id_ot);
			if(isset($ot['0']))
			{
				$nro_ot = $ot['0']['nro_ot'];
				$id_equipo = $ot['0']['id_equipo'];
				$mail_sol = $ot['0']['mail_sol'];
				$mail_aut = $ot['0']['mail_aut'];
				$msn = "<span style='font-family: Arial; font-size: 13px;'> Se ha generado/modificado OT Nro. $nro_ot con los siguientes datos:</span><br><br>";
				$msn .= "<table style='font-family: Arial; font-size: 13px;'>";
				$msn .= "<tr><th style='text-align: left;'>ESTADO</th><td style='text-align: left;'> : ".$ot['0']['estado_ot']."</td>";
				$msn .= "<tr><th style='text-align: left;'>TIPO</th><td style='text-align: left;'> : ".$ot['0']['nom_tipo_proced']."</td></tr>";
				$msn .= "<tr><th style='text-align: left;'>PRIORIDAD</th><td style='text-align: left;'> : ".$ot['0']['prioridad']."</td>";
				$msn .= "<tr><th style='text-align: left;'>OBJETIVO</th><td style='text-align: left;'> : ".utf8_decode($ot['0']['nom_equipo'])."</td></tr>";
				$msn .= "<tr><th style='text-align: left;'>PLAN DE MANT.</th><td style='text-align: left;'> : ".utf8_decode($ot['0']['plan_mant'])."</td></tr>";
				$msn .= "<tr><th style='text-align: left;'>CENTRO COSTO</th><td style='text-align: left;'> : ".$ot['0']['CCO']."</td>";
				$msn .= "<tr><th style='text-align: left;'>RESPONSABLE</th><td style='text-align: left;'> : ".$ot['0']['nombre_sol']."</td></tr>";
				$msn .= "<tr><th style='text-align: left;'>AUTORIZA</th><td style='text-align: left;'> : ".$ot['0']['nombre_aut']."</td></tr>";
				$msn .= "</table>";
				$asunto = "OT Nro. ".$nro_ot;
				$this->email->Subject = $asunto;
				$this->email->MsgHTML($msn.$this->footer);
				$this->email->AddAddress($mail_aut);
				$this->email->AddCC($mail_sol);
				if(trim(php_uname('n'))=="SNA")
					$this->email->AddCC("bodegapor@novaustral.cl");
				$this->email->AddAttachment("C:/wamp/www/mant/EQ".$id_equipo."/INTERVENCIONES/OT".$id_ot."/OT".$nro_ot.".pdf");
				$result=$this->email->Send();
				$this->email->ClearAddresses();
			}
		}
		function enviar_mail_test($mail,$asunto,$msn)
		{
			$this->email->Subject = $asunto;
			$this->email->MsgHTML($msn.$this->footer);
			$this->email->AddAddress($mail);
			//$this->email->AddAttachment('http://192.165.6.10/sna/permisos/ver_permiso_pdf.php?codigo=13485');
			$result = $this->email->Send();	
			$this->email->ClearAddresses();
			return $result;
		}
		function listado_ot_generadas()
		{
			return $this->db->query("SELECT nro_ot,o.descripcion,nom_tipo_proced,tipo_periodo,CONVERT(VARCHAR,fecha_inicio,103) AS FECHA_INICIO,CONVERT(VARCHAR,o.registro,103)+' '+CONVERT(VARCHAR,o.registro,108) AS REGISTRO
								FROM mant_ot o
								INNER JOIN mant_proced p ON p.id_proced=o.id_proced
                                INNER JOIN mant_equipo m ON m.id_equipo=p.id_equipo
                                INNER JOIN mant_proced_tipo t ON t.cod_tipo_proced=p.cod_tipo_proced
								INNER JOIN mant_proced_periodo r ON r.cod_tipo_periodo=p.cod_tipo_periodo
                                WHERE ot_automatica='1'
                                AND cod_estado_ot IN (2,3,4);");
		}
		function enviar_mail_ot_generadas()
		{
			$ot_generadas=$this->listado_ot_generadas();
			if(isset($ot_generadas['0']))
			{
				$asunto="SNA OT Automática";
				$msn="<span style='font-family: Arial; font-size: 13px;'>Los siguientes OT generadas automaticamente se encuentran a&uacute;n en curso:</span><br></br>";
				$msn .= "<table border='1' style='font-family: Arial; font-size: 12px;'>";
				$msn .= "<tr><th>NRO. OT</th><th>DESCRIPCI&Oacute;N</th><th>TIPO OT</th><th>PERIODO</th><th>FECHA INICIO</th><th>CREACI&Oacute;N</th></tr>";
				foreach($ot_generadas AS $o):
					$msn .= "<tr>";
					$msn .= "<td style='text-align: left;'>".$o['nro_ot']."</td>";
					$msn .= "<td style='text-align: left;'>".$o['descripcion']."</td>";
					$msn .= "<td style='text-align: left;'>".$o['nom_tipo_proced']."</td>";
					$msn .= "<td style='text-align: left;'>".$o['tipo_periodo']."</td>";
					$msn .= "<td style='text-align: left;'>".$o['FECHA_INICIO']."</td>";
					$msn .= "<td style='text-align: left;'>".$o['REGISTRO']."</td>";
					$msn .= "</tr>";
				endforeach;
				$msn .= "</table>";
				//$this->email->AddAddress("ebarria@novaustral.cl");
				if(trim(php_uname('n'))=="SNA-PAR")
					$this->email->AddAddress("adm.mantencion@novaustral.cl");
				else
					$this->email->AddAddress("nelson.bahamonde@novaustral.cl");
				$this->email->Subject = $asunto;
				$this->email->MsgHTML($msn.$this->footer);
				$result=$this->email->Send();
			}
		}
		function info_ficha($id_ficha)
		{
			return $this->db->query("SELECT p.id_producto,id_ficha,f.cod_tipo_ficha,tipo_ficha,descripcion 
										FROM prod_esp p
										INNER JOIN prod_ficha f ON f.id_producto=p.id_producto
										INNER JOIN prod_tipo_ficha t ON t.cod_tipo_ficha=f.cod_tipo_ficha
										WHERE id_ficha='$id_ficha';");
		}
		function enviar_mail_esp($id_ficha,$nom_archivo)
		{
			$ficha = $this->info_ficha($id_ficha);
			if(isset($ficha['0']))
			{
				$cod_esp = $ficha['0']['id_producto'];
				$id_ficha = $ficha['0']['id_ficha'];
				$cod_tipo_ficha = $ficha['0']['cod_tipo_ficha'];
				$nom_tipo_ficha = $ficha['0']['tipo_ficha'];
				$desc_esp = utf8_decode($ficha['0']['descripcion']);
				$ruta_interna="C:/wamp/www/productos/ESP".$cod_esp."/FICHA".$cod_tipo_ficha."_N".$id_ficha."/".$nom_archivo;
				$ruta_publica="http://".$_SERVER['SERVER_ADDR']."/productos/ESP".$cod_esp."/FICHA".$cod_tipo_ficha."_N".$id_ficha."/".$nom_archivo;

				$msn = "<span style='font-family: Arial; font-size: 13px;'> Se ha ingresado/modificado documento de especificación de ".$tipo_ficha." producto ".$cod_esp." ".$desc_esp.", puede obtenerelo descargando archivo adjunto, o bien haciendo click en el siguiente enlace: <br><br>".$ruta_publica."</span><br><br>";
				$msn .= "Para ver detalles, ingrese a SNA: http://".$_SERVER['SERVER_ADDR']."/sna<br><br>";
				$asunto = "ESP. PRODUCTO ".$cod_esp;
				$this->email->Subject = $asunto;
				$this->email->MsgHTML($msn.$this->footer);
				$this->email->AddAddress("produccionplanta@novaustral.cl");
				$this->email->AddCC("ccalidad@novaustral.cl");
				$this->email->AddCC("frigorifico@novaustral.cl");
				$this->email->AddCC("mantencion@novaustral.cl");
				$this->email->AddCC("bodegapor@novaustral.cl");
				$this->email->AddCC("rodrigo.pinto@novaustral.cl");
				$this->email->AddCC("maritza.gonzalez@novaustral.cl");
				if(file_exists($ruta_interna))
					$this->email->AddAttachment($ruta_interna);
				$result=$this->email->Send();
				$this->email->ClearAddresses();
			}
		}
		/********************************************************** END MAILS ***************************************************************/
	}
?>
