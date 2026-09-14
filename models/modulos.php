<?php
	include("db/cnt_localhost.php");
	class modulos
	{
		private $db = null;
		function __construct()
		{
			$this->db = CBaseDatos::get_instancia();
		}
		function select_modulos_usuario($cod_persona)
		{
			return $this->db->query("SELECT m.id_modulo, m.id_supermodulo, nom_supermodulo, nom_modulo, url, url_mvc, icono, descripcion, color
										FROM modulos m
										INNER JOIN mod_submodulos s ON s.id_modulo=m.id_modulo
										INNER JOIN mod_supermodulos sp ON sp.id_supermodulo = m.id_supermodulo
										INNER JOIN mod_sbm_persona p ON p.id_submodulo=s.id_submodulo
										WHERE cod_persona='$cod_persona'
										AND m.vigente='1'
										GROUP BY m.id_modulo, nom_modulo, url, icono, descripcion
										ORDER BY m.id_modulo ASC;");
		}
		function select_modulos_admin($cod_persona)
		{
			return $this->db->query("SELECT m.id_modulo, m.id_supermodulo, nom_supermodulo, nom_modulo, url, url_mvc, icono, descripcion, color
										FROM modulos m
										INNER JOIN mod_submodulos s ON s.id_modulo=m.id_modulo
										INNER JOIN mod_supermodulos sp ON sp.id_supermodulo = m.id_supermodulo
										INNER JOIN mod_sbm_persona p ON p.id_submodulo=s.id_submodulo
										WHERE cod_persona = '$cod_persona'
										GROUP BY m.id_modulo, nom_modulo, url, icono, descripcion
										ORDER BY m.id_modulo ASC;");
		}
		function listado_modulos($id_modulo,$id_supermodulo,$cod_cco,$cod_estado,$texto)
		{
			$query = "";
			if($texto!='Buscar...')
			{
				if(is_numeric($texto))
					$query = " AND m.id_modulo LIKE '".$texto."%'";
				else
					$query = " AND m.nom_modulo LIKE '%".$texto."%'";
			}
			if($id_modulo!='-99')
				$query .= " AND id_modulo IN ($id_modulo)";
			if($id_supermodulo!='-99')
				$query .= " AND m.id_supermodulo IN ($id_supermodulo)";
			if($cod_cco!='-99')
				$query .= " AND m.cod_cco IN ($cod_cco)";
			if($cod_estado!='-99')
				$query .= " AND m.vigente IN ('$cod_estado')";
			return $this->db->query("SELECT *,m.cod_cco AS COD_CCO,DATE_FORMAT(m.registro,'%d/%m/%Y') AS FECHA_C
						FROM modulos m
						INNER JOIN mod_supermodulos s ON s.id_supermodulo = m.id_supermodulo
						INNER JOIN centro_costo c ON c.cod_cco = m.cod_cco
						LEFT JOIN personas p ON p.cod_persona = m.cod_usuario
						WHERE 1 = 1
						".$query."
						ORDER BY m.id_modulo,c.cod_cco;");
		}
		function listado_modulos_activos()
		{
			return $this->db->query("SELECT *
										FROM modulos
										WHERE vigente='1';");
		}
		function buscar_modulo($texto)
		{
			$query = "";
			$limit = " LIMIT 10";
			if($texto!="Buscar...")
			{
				$limit  = "";
				if(is_numeric($texto))
					$query = " AND m.id_modulo LIKE '".$texto."%'";
				else
					$query = " AND m.nom_modulo LIKE '%".$texto."%'";
			}
			return $this->db->query("SELECT m.id_modulo, m.nom_modulo
										FROM modulos m
										WHERE m.vigente='1'
										".$query."
										".$limit.";");
		}
		function modulos_seleccionados($seleccionados)
		{
			return $this->db->query("SELECT m.id_modulo, m.nom_modulo
										FROM modulos m
										WHERE m.vigente='1'
										AND id_modulo IN (".$seleccionados.");");
		}
		function select_submodulo($id_submodulo)
		{
			return $this->db->query("SELECT *
										FROM mod_submodulos s
										INNER JOIN modulos m ON m.id_modulo = s.id_modulo
										INNER JOIN mod_vistas v ON v.id_vista = s.id_vista
										WHERE id_submodulo='$id_submodulo';");
		}
		function listado_submodulos_vigentes()
		{
			return $this->db->query("SELECT s.id_submodulo, nom_submodulo, nom_modulo
										FROM mod_submodulos s
										INNER JOIN modulos m ON m.id_modulo=s.id_modulo
										WHERE s.vigente='1'
										ORDER BY s.id_modulo,item;");
		}
		function listado_submodulos($id_submodulo,$id_modulo,$id_supermodulo,$cod_estado,$texto)
		{
			$query="";
			if($texto!='Buscar...')
			{
				if(is_numeric($texto))
					$query = " AND s.id_submodulo LIKE '".$texto."%'";
				else
					$query = " AND s.nom_submodulo LIKE '%".$texto."%'";
			}
			if($id_submodulo!='-99')
				$query .= " AND s.id_submodulo IN ($id_submodulo)";
			if($id_modulo!='-99')
				$query .= " AND m.id_modulo IN ($id_modulo)";
			if($id_supermodulo!='-99')
				$query .= " AND m.id_supermodulo IN ($id_supermodulo)";
			if($cod_estado!='-99')
				$query .= " AND s.vigente='$cod_estado'";
			return $this->db->query("SELECT s.id_submodulo,nom_submodulo,s.id_modulo,nom_modulo,sm.id_supermodulo,sm.nom_supermodulo,m.cod_cco,nom_cco,item,s.vigente,
										DATE_FORMAT(s.registro,'%d/%m/%Y') AS FECHA_C
										FROM mod_submodulos s
										INNER JOIN modulos m ON m.id_modulo = s.id_modulo
										INNER JOIN mod_supermodulos sm ON sm.id_supermodulo = m.id_supermodulo
										INNER JOIN centro_costo c ON c.cod_cco = m.cod_cco
										LEFT JOIN personas p ON p.cod_persona = s.cod_usuario
										WHERE 1=1
										".$query."
										ORDER BY s.id_modulo,item;");
		}
		function listado_submodulos_modulo($id_modulo)
		{
			return $this->db->query("SELECT *
						FROM mod_submodulos s
						INNER JOIN modulos m ON m.id_modulo = s.id_modulo
						WHERE s.id_modulo='$id_modulo';");
		}
		function listado_submodulos_activos($id_modulo,$cod_persona=null)
		{
			if($cod_persona==null)
				$cod_persona=$_SESSION['COD_PERSONA'];
			return $this->db->query("SELECT s.id_submodulo, nom_submodulo, ruta, item, ruta_mvc
										FROM mod_submodulos s
										INNER JOIN modulos m ON s.id_modulo = m.id_modulo
										INNER JOIN mod_sbm_persona sp ON sp.id_submodulo = s.id_submodulo 
										INNER JOIN mod_vistas v ON v.id_vista = s.id_vista
										WHERE cod_persona='$cod_persona'
										AND m.id_modulo='$id_modulo'
										AND s.vigente='1'
										ORDER BY item;");
		}
		function listado_todos_los_submodulos($id_modulo,$cod_persona=null)
		{
			if($cod_persona == null)
				$cod_persona = $_SESSION['COD_PERSONA'];
			return $this->db->query("SELECT s.id_submodulo, nom_submodulo, ruta, item, ruta_mvc
										FROM mod_submodulos s
										INNER JOIN modulos m ON s.id_modulo = m.id_modulo
										INNER JOIN mod_sbm_persona sp ON sp.id_submodulo = s.id_submodulo
										INNER JOIN mod_vistas v ON v.id_vista = s.id_vista
										WHERE cod_persona = '$cod_persona'
										AND m.id_modulo = '$id_modulo'
										ORDER BY item;");
		}
		function listado_submodulos_disponibles($id_modulo,$cod_persona=null)
		{
			if($cod_persona==null)
				$cod_persona=$_SESSION['COD_PERSONA'];
			return $this->db->query("SELECT CASE WHEN id_sbm_p IS NULL THEN 0 ELSE 1 END disponible, s.id_submodulo, nom_submodulo
										FROM mod_submodulos s
										INNER JOIN modulos m ON s.id_modulo = m.id_modulo
										LEFT JOIN mod_sbm_persona sp ON sp.id_submodulo = s.id_submodulo AND cod_persona = '$cod_persona'
										WHERE m.id_modulo = '$id_modulo'
										ORDER BY item;");
		}
		function obtener_sbm_principal($id_modulo)
		{
			$tmp=$this->db->query("SELECT id_submodulo FROM mod_submodulos s
									WHERE id_modulo = '$id_modulo' 
									AND item='1';");
			if (isset($tmp['0']))
				return $tmp['0']['id_submodulo'];
			else
				return false;
		}
		function datos_modulo($id_modulo)
		{
			return $this->db->query("SELECT id_modulo, m.id_supermodulo, nom_modulo, descripcion, url, icono, m.cod_cco, m.vigente, s.color, nom_supermodulo
								FROM modulos m
								INNER JOIN mod_supermodulos s ON s.id_supermodulo = m.id_supermodulo
								WHERE id_modulo = '$id_modulo';");
		}
		function info_modulo($id_modulo)
		{
			return $this->db->query("SELECT m.id_modulo, nom_modulo, descripcion, url, ruta_mvc, icono, m.vigente, ruta, id_submodulo, nom_submodulo
								FROM modulos m
								LEFT JOIN mod_submodulos s ON s.id_modulo = m.id_modulo AND s.item='1'
								LEFT JOIN mod_vistas v ON v.id_vista = s.id_vista
								WHERE m.id_modulo = '$id_modulo'
								ORDER BY item;");
		}
		function nuevo_modulo($cod_cco,$id_supermodulo,$nom_modulo,$descripcion,$url,$icono,$vigente)
		{
			$this->db->query("INSERT INTO modulos(cod_cco,id_supermodulo,nom_modulo,descripcion,url,icono,vigente,cod_usuario,registro) 
				 VALUES ('$cod_cco','$id_supermodulo','".$nom_modulo."','".$descripcion."','".$url."','".$icono."','$vigente','".$_SESSION['COD_PERSONA']."',NOW());");
		}
		function actualiza_modulo($id_modulo,$cod_cco,$id_supermodulo,$nom_modulo,$descripcion,$url,$icono,$vigente)
		{
			if ($icono == '')
				$icono = "icono = NULL";
			else
				$icono = "icono = '$icono'";
			return $this->db->query("UPDATE modulos 
								 SET nom_modulo = '".$nom_modulo."',
										descripcion = '".$descripcion."',
										 url = '$url',
										".$icono.",
										cod_cco = '$cod_cco',
										id_supermodulo = '$id_supermodulo',
										vigente='$vigente'
									 WHERE id_modulo = '$id_modulo';");
		}
		function datos_submodulo($id_submodulo)
		{
			return $this->db->query("SELECT * FROM mod_submodulos WHERE id_submodulo = '$id_submodulo';");
		}
		function nuevo_submodulo($id_modulo,$nom_submodulo,$id_vista,$vigente,$item)
		{
			$this->db->query("INSERT INTO mod_submodulos(id_modulo,nom_submodulo,id_vista,item,vigente,cod_usuario,registro) 
				 VALUES ('$id_modulo','".$nom_submodulo."','$id_vista','$item','$vigente','".$_SESSION['COD_PERSONA']."',NOW());");
		}
		function modificar_submodulo($id_submodulo,$id_modulo,$nom_submodulo,$id_vista,$vigente,$item)
		{
			$this->db->query("UPDATE mod_submodulos SET id_modulo = '$id_modulo',
								nom_submodulo = '".$nom_submodulo."',
								id_vista = '$id_vista',
								vigente = '$vigente',
								item = '$item'
								WHERE id_submodulo = '$id_submodulo';");
		}
		function lista_modulos_persona($cod_persona)
		{
			return $this->db->query("SELECT m.id_modulo, nom_modulo, icono, descripcion, CASE WHEN id_sbm_p IS NULL THEN '0' ELSE '1' END AS disponible, color
                                        FROM modulos m
                                        INNER JOIN mod_submodulos s ON s.id_modulo=m.id_modulo
                                        INNER JOIN mod_supermodulos sm ON sm.id_supermodulo = m.id_supermodulo
                                        LEFT JOIN mod_sbm_persona sp ON sp.id_submodulo = s.id_submodulo AND cod_persona='$cod_persona'
										GROUP BY m.id_modulo, nom_modulo, icono, descripcion, color
                                        ORDER BY nom_modulo;");		
		}
		function obtener_ccos()
		{
			return $this->db->query("SELECT m.cod_cco, nom_cco
		  							FROM centro_costo m
		  							WHERE vigente='1'
		  							ORDER BY nom_cco;");
		}
		function obtener_supermodulos()
		{
			return $this->db->query("SELECT id_supermodulo, nom_supermodulo
		  							FROM mod_supermodulos
		  							WHERE vigente='1'
		  							ORDER BY nom_supermodulo;");
		}
		function nuevo_submodulo_persona($id_submodulo,$cod_persona)
		{
			if($this->existe_submodulo_persona($id_submodulo,$cod_persona)==0)
			{
				$this->db->query("INSERT INTO mod_sbm_persona(id_submodulo,cod_persona,cod_usuario,registro) VALUES ('$id_submodulo','$cod_persona','".$_SESSION['COD_PERSONA']."',NOW());");
			}
		}
		function existe_submodulo_persona($id_submodulo,$cod_persona)
		{
			$tmp=$this->db->query("SELECT * FROM mod_sbm_persona 
									WHERE id_submodulo = '$id_submodulo' 
									AND cod_persona = '$cod_persona';");
			if (isset($tmp['0']))
				return 1;
			else
				return 0;
		}
		function eliminar_submodulo_persona($cod_persona,$id_modulo)
		{
			$this->db->query("DELETE FROM mod_sbm_persona  
								WHERE cod_persona='$cod_persona' 
								AND id_submodulo IN (SELECT id_submodulo FROM mod_submodulos WHERE id_modulo='$id_modulo');");
		}
		function elimina_sbm_funcion($id_vista)
		{
			$this->db->query("DELETE FROM mod_vistas WHERE id_vista = '$id_vista';");
			$this->db->query("DELETE FROM mod_vista_persona WHERE id_vista = '$id_vista';");
		}
		function siguiente_item($id_modulo)
		{
			$tmp=$this->db->query("SELECT MAX(item)+1 AS ultimo 
									FROM mod_submodulos
									WHERE id_modulo='$id_modulo';");
			if (isset($tmp['0']))
				return $tmp['0']['ultimo'];
			else
				return '1';
		}
		function icono_asociado($icono)
		{
			$tmp=$this->db->query("SELECT * FROM modulos WHERE icono = '".$icono."';");
			if (isset($tmp['0']))
				return true;
			else
				return false;
		}
		function elimina_modulo($id_modulo)
		{
			$this->begin_tran();
			$this->db->query("DELETE FROM mod_vista 
								WHERE id_submodulo IN (SELECT id_submodulo FROM mod_submodulos WHERE id_modulo='$id_modulo');");
			$this->db->query("DELETE FROM mod_vistas 
								WHERE id_submodulo IN (SELECT id_submodulo FROM mod_submodulos WHERE id_modulo='$id_modulo');");
			$this->db->query("DELETE FROM mod_submodulos
								WHERE id_modulo = '$id_modulo';");
			$this->db->query("DELETE FROM modulos 
								WHERE id_modulo = '$id_modulo';");
			$this->commit_tran();
		}
		function elimina_submodulo($id_submodulo)
		{
			$this->begin_tran();
			$this->db->query("DELETE FROM mod_vista_persona WHERE id_submodulo IN ('$id_submodulo');");
			$this->db->query("DELETE FROM mod_submodulos WHERE id_submodulo = '$id_submodulo';");
			$this->db->query("DELETE FROM mod_sbm_persona WHERE id_submodulo = '$id_submodulo';");
			$this->db->query("DELETE FROM mod_vistas WHERE id_submodulo = '$id_submodulo';");
			$this->commit_tran();
		}
		function items_no_disponibles($id_modulo)
		{
			return $this->db->query("SELECT item FROM mod_submodulos
									WHERE id_modulo='$id_modulo';");
		}
		function begin_tran()
		{
			return $this->db->query("BEGIN TRAN;");
		}
		function commit_tran()
		{
			return $this->db->query("COMMIT TRAN;");
		}
	}
?>
