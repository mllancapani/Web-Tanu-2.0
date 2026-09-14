<?php
	include("db/cnt_localhost.php");
    class Usuarios
	{
		private $db = null;
		function __construct()
		{
			$this->db = CBaseDatos::get_instancia();
		}
		function obtener_login($cod_persona)
		{
			$tmp=$this->db->query("SELECT login FROM usuarios WHERE cod_persona='$cod_persona';");
			if(isset($tmp['0']))
				return $tmp['0']['login'];
			else
				return NULL;
		}
		function listado_usuarios($cod_persona,$cod_cco,$cod_cargo,$cod_estado_prs,$cod_estado,$texto)
		{
			$query="";
			if($texto!='' && $texto!='Buscar...')
			{
				if(is_numeric($texto))
				{
					$query.="AND p.cod_persona LIKE '".$texto."%'";
				}
				else
				{
					$arr = explode(' ',$texto);
					for($i=0,$cont=0;isset($arr[$i]);$i++)
					{
						if ($arr[$i] != '')
							$palabras[$cont++]=$arr[$i];
					}
					
					for($i=0;isset($palabras[$i]);$i++)
					{
						$query.="AND (nombre+login) LIKE '%".utf8_decode($palabras[$i])."%'";
					}
				}
			}
			if($cod_persona!='-99')
				$query .= " AND p.cod_persona IN ($cod_persona)";
			if($cod_cco!='-99')
				$query .= " AND p.cod_cco IN ($cod_cco)";
			if($cod_cargo!='-99')
				$query .= " AND p.cod_cargo IN ($cod_cargo)";
			if($cod_estado_prs!='-99')
				$query .= " AND p.cod_estado_prs IN ($cod_estado_prs)";
			if($cod_estado!='99')
				$query .= " AND u.login IS NOT NULL AND u.cuenta_activa IN ($cod_estado)";
			return $this->db->query("SELECT p.cod_cco,CASE WHEN p.cod_persona IS NULL THEN 0 ELSE p.cod_persona END AS cod_persona,CONCAT(nombre,' ',apellidos) AS NOMBRE_COMPLETO, UPPER(login) AS CUENTA,
									cuenta_activa,p.cod_estado_prs,nom_estado_prs,
									p.cod_cco AS COD_CCO,
									nom_cco AS NOM_CCO,
									p.cod_cargo AS COD_CARGO,
									nom_cargo AS NOM_CARGO
									FROM personas p
									INNER JOIN prs_estado e ON e.cod_estado_prs=p.cod_estado_prs
									LEFT JOIN usuarios u ON u.cod_persona=p.cod_persona
									LEFT JOIN centro_costo c ON c.cod_cco=p.cod_cco
									LEFT JOIN prs_cargo g ON g.cod_cargo=p.cod_cargo
									WHERE 1=1
									".$query."
									ORDER BY cuenta_activa,apellidos,nombre;");
		}
		function es_administrador($cod_persona)
		{
			$tmp=$this->db->query("SELECT * FROM usuarios WHERE cod_persona='$cod_persona' AND admin='1';");
			if(isset($tmp['0']))
				return 1;
			else
				return 0;
		}
		function info_usuario($cod_persona)
		{
			return $this->db->query("SELECT p.cod_persona,login,passwd_md5,rut,nombre,apellidos,nom_cco,nom_cargo,cuenta_activa
									FROM personas p
									LEFT JOIN usuarios u ON u.cod_persona=p.cod_persona
									LEFT JOIN centro_costo a ON a.cod_cco=p.cod_cco
									LEFT JOIN prs_cargo c ON c.cod_cargo=p.cod_cargo
									WHERE p.cod_persona='$cod_persona';");
		}
		function login_disponible($login)
		{
			$tmp=$this->db->query("SELECT * FROM usuarios WHERE login='$login';");
			if(isset($tmp['0']))
				return 0;
			else
				return 1;
		}
		function resetear_intento_fallido($cod_persona)
		{
			$this->db->query("UPDATE usuarios u 
									SET intento_fallido=0
									WHERE cod_persona='$cod_persona';");
		}
		function obtener_datos_persona($login)
		{
			return $this->db->query("SELECT * FROM usuarios u
									INNER JOIN personas p ON p.cod_persona=u.cod_persona
									WHERE login='$login';");
		}
		function ingresar_usuario($cod_persona,$login,$passwd,$activa)
		{
			if($this->tiene_cuenta($cod_persona)==0 && $this->login_disponible($login)==1)
			{
				$this->db->query("INSERT INTO usuarios VALUES('".strtolower($login)."','$cod_persona','$activa',MD5('".$passwd."'),'0','0','".$_SESSION['COD_PERSONA']."',NOW());");
				return '1';
			}
			else
			{
				$this->modificar_usuario($cod_persona,$login,$passwd,$activa);
				return '2';
			}
			
		}
		function modificar_usuario($cod_persona,$login,$passwd,$activa)
		{
			if($passwd!='')
			{
				$this->db->query("UPDATE usuarios 
									SET cuenta_activa='$activa', 
									login='".$login."', 
									passwd_md5=MD5('".$passwd."')
									WHERE cod_persona='$cod_persona';");
			}
			else
			{
				$this->db->query("UPDATE usuarios 
										SET cuenta_activa='$activa',
										login='".$login."'
									WHERE cod_persona='$cod_persona';");
			}
		}
		function eliminar_usuario($cod_persona)
		{
			$this->db->query("UPDATE usuarios 
										SET cuenta_activa='-1'
									WHERE cod_persona='$cod_persona';");
		}
		function tiene_cuenta($cod_persona)
		{
			$tmp=$this->db->query("SELECT * FROM usuarios
							WHERE cod_persona='$cod_persona';");
			if(isset($tmp['0']))
				return 1;
			else
				return 0;
		}
		function obtener_datos_cuenta($cod_persona)
		{
			return $this->db->query("SELECT * FROM usuarios u
									WHERE cod_persona='$cod_persona';");
		}
		function obtener_vistas_habilitadas($id_submodulo,$cod_persona,$cod_ubicacion)
		{
			return $this->db->query("SELECT v.id_vista,v.nom_vista,t.cod_tipo_vista,nom_tipo_vista,v.imagen,CASE WHEN p.id_vista IS NULL THEN '0' ELSE '1' END AS habilitado
                                        FROM mod_vistas v
                                        INNER JOIN mod_tipo_vista t ON t.cod_tipo_vista = v.cod_tipo_vista
                                        INNER JOIN mod_vista_sbm l ON l.id_vista = v.id_vista
                                        LEFT JOIN mod_vista_persona p ON p.id_vista = v.id_vista AND p.cod_persona = '$cod_persona'
                                        WHERE l.id_submodulo = '$id_submodulo'
                                        AND v.cod_ubicacion = '$cod_ubicacion';");
		}
		function vistas_lineas_usr()
		{
			return $this->db->query("SELECT v.id_vista, nom_vista,ruta,ruta_mvc,ancho,alto,jscript,
										capa,js_destino,capa,cod_tipo_ventana,imagen,
										CASE WHEN id_vista_persona IS NULL THEN 0 ELSE 1 END habilitado
                                        FROM mod_vistas v
                                        INNER JOIN mod_vista_sbm l ON l.id_vista = v.id_vista
                                        INNER JOIN mod_submodulos s ON s.id_submodulo = l.id_submodulo
                                        LEFT JOIN mod_vista_persona p ON p.id_vista = v.id_vista AND p.cod_persona='".$_SESSION['COD_PERSONA']."'
                                        WHERE v.cod_ubicacion = '2'
                                        AND l.id_submodulo = '".$_SESSION['SUBMODULO']."';");
		}
		function vistas_lineas_full()
		{
			return $this->db->query("SELECT v.id_vista, nom_vista,ruta,ruta_mvc,ancho,alto,jscript,
										capa,js_destino,capa,cod_tipo_ventana,imagen,1 AS habilitado
                                        FROM mod_vistas v
                                        INNER JOIN mod_vista_sbm l ON l.id_vista = v.id_vista
                                        INNER JOIN mod_submodulos s ON s.id_submodulo = l.id_submodulo
                                        WHERE v.cod_ubicacion = '2'
                                        AND l.id_submodulo = '".$_SESSION['SUBMODULO']."';");
		}
		function obtener_vista_cabecera()
		{
			return $this->db->query("SELECT v.id_vista,ruta,ruta_mvc,nom_vista,cod_tipo_ventana,ancho,alto,jscript,imagen,capa
                                        FROM mod_vistas v
                                        INNER JOIN mod_tipo_vista t ON t.cod_tipo_vista =  v.cod_tipo_vista
                                        INNER JOIN mod_vista_sbm s ON s.id_vista = v.id_vista
                                        INNER JOIN mod_vista_persona p ON p.id_vista = v.id_vista
                                        WHERE s.id_submodulo = '".$_SESSION['SUBMODULO']."'
                                        AND p.cod_persona = '".$_SESSION['COD_PERSONA']."'
                                        AND v.cod_ubicacion = '1'
                                        AND v.vigente = '1';");
		}
		function obtener_vista_cabecera_full()
		{
			return $this->db->query("SELECT v.id_vista,ruta,ruta_mvc,nom_vista,cod_tipo_ventana,ancho,alto,jscript,imagen,capa
                                        FROM mod_vistas v
                                        INNER JOIN mod_tipo_vista t ON t.cod_tipo_vista =  v.cod_tipo_vista
                                        INNER JOIN mod_vista_sbm s ON s.id_vista = v.id_vista
                                        WHERE s.id_submodulo = '".$_SESSION['SUBMODULO']."'
                                        AND v.cod_ubicacion = '1';");
		}
		function es_full_menu()
		{
			$tmp = $this->db->query("SELECT * FROM mod_vista_persona 
									WHERE cod_menu = '".$_SESSION['SUBMODULO']."'
                                    AND cod_persona = '".$_SESSION['COD_PERSONA']."'
									AND es_full = '1';");
			if(isset($tmp['0']))
				return '1';
			else
				return '0';
		}
		function nueva_mod_vista_persona($id_menu_funcion,$cod_persona)
		{
			if($this->existe_mod_vista_persona($id_menu_funcion,$cod_persona)==0)
			{
				$this->db->query("INSERT INTO mod_vista_persona (id_menu_funcion,cod_persona,cod_usuario,registro) 
									VALUES ('$id_menu_funcion','$cod_persona','".$_SESSION['COD_PERSONA']."',NOW());");
				return true;
			}
			else
				return false;
		}
		function elimina_mod_vista_persona($id_mod_vista_persona)
		{
		  return $this->db->query("DELETE FROM mod_vista_persona
							   WHERE id_mod_vista_persona='$id_mod_vista_persona';");
		}
  }
?>
