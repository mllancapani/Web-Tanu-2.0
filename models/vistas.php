<?php
	include("db/cnt_localhost.php");
	class vistas
	{
		private $db = null;
		function __construct()
		{
			$this->db = CBaseDatos::get_instancia();
		}
		function listado_vistas($id_vista,$cod_tipo_vista,$cod_ubicacion,$vigente,$cod_usuario,$texto)
		{
			$query = "";
			if($id_vista!='-99')
				$query .= " AND v.id_vista IN (".$id_vista.")";
			if($vigente!='-99')
				$query .= " AND v.vigente = '$vigente'";
			if($cod_tipo_vista!='-99')
				$query .= " AND v.cod_tipo_vista IN (".$cod_tipo_vista.")";
			if($cod_ubicacion!='-99')
				$query .= " AND v.cod_ubicacion IN (".$cod_ubicacion.")";
			if($cod_usuario!='-99')
				$query .= " AND v.cod_usuario IN (".$cod_usuario.")";
			return $this->db->query("SELECT v.id_vista,nom_vista,t.cod_tipo_vista,nom_tipo_vista,ruta,v.cod_ubicacion, u.nom_ubicacion,v.vigente,jscript,
										DATE_FORMAT(v.registro,'%d/%m/%Y') AS FECHA_C, apellidos,nombre
									FROM mod_vistas v
									INNER JOIN mod_tipo_vista t ON t.cod_tipo_vista = v.cod_tipo_vista
									INNER JOIN mod_vista_ubicacion u ON u.cod_ubicacion = v.cod_ubicacion
									INNER JOIN personas p ON p.cod_persona = v.cod_usuario
									WHERE 1=1
									".$query.";");
		}
		function listado_vistas_activas()
		{
			return $this->db->query("SELECT *
									FROM mod_vistas;");
		}
		function listado_vistas_base_activas()
		{
			return $this->db->query("SELECT *
									FROM mod_vistas
									WHERE cod_tipo_vista = '8';");
		}
		function listado_vistas_base_disp($id_submodulo)
		{
			return $this->db->query("SELECT *
									FROM mod_vistas
									WHERE cod_tipo_vista = '8'
									AND vigente = '1'
									AND id_vista NOT IN (SELECT id_vista FROM mod_vista_sbm WHERE id_submodulo = '$id_submodulo');");
		}
		function listado_vistas_disponibles($id_submodulo)
		{
			return $this->db->query("SELECT *
										FROM mod_vistas v
										INNER JOIN mod_tipo_vista t ON t.cod_tipo_vista = v.cod_tipo_vista
										WHERE id_vista NOT IN (SELECT id_vista FROM mod_vista_sbm WHERE id_submodulo = '$id_submodulo')
										AND v.vigente = '1'
										ORDER BY ruta;");
		}
		function ingresar_vista($cod_tipo_vista,$cod_ubicacion,$nom_vista,$ruta,$jscript,$imagen,$vigente)
		{
			return $this->db->query("INSERT INTO mod_vistas (cod_tipo_vista,cod_ubicacion,nom_vista,ruta,jscript,imagen,vigente,cod_usuario,registro)
				VALUES ('$cod_tipo_vista','$cod_ubicacion','".$nom_vista."','".$ruta."','".$jscript."','$imagen','$vigente','".$_SESSION['COD_PERSONA']."',NOW());");
		}
		function modificar_vista($id_vista,$cod_tipo_vista,$cod_ubicacion,$nom_vista,$ruta,$jscript,$imagen,$vigente)
		{
			return $this->db->query("UPDATE mod_vistas
									SET cod_ubicacion = '$cod_ubicacion',
										cod_tipo_vista = '$cod_tipo_vista',
										ruta = '".$ruta."',
										jscript = '".$jscript."',
										nom_vista = '".$nom_vista."',
										imagen = '".$imagen."',
										vigente = '$vigente'
									WHERE id_vista = '$id_vista';");
		}
		function select_vista($id_vista)
		{
			return $this->db->query("SELECT *
										FROM mod_vistas 
										WHERE id_vista = '$id_vista';");
		}
		function select_vista_sbm($id_vista_sbm)
		{
			return $this->db->query("SELECT *
										FROM mod_vista_sbm
										WHERE id_vista_sbm = '$id_vista_sbm';");
		}
		function eliminar_vista($id_vista)
		{
		  return $this->db->query("DELETE FROM mod_vistas
							   WHERE id_vista = '$id_vista';");
		}
		function inactivar_vista($id_vista)
		{
			$this->db->query("UPDATE mod_vistas SET vigente = '0'
							   WHERE id_vista = '$id_vista';");
		}
		function vista_tiene_sbm($id_vista)
		{
			$tmp = $this->db->query("SELECT * FROM mod_vista_sbm WHERE id_vista = '$id_vista';");
			if(isset($tmp['0']))
				return '1';
			else
				return '0';
		}
		function listado_tipo_vistas_activas()
		{
			return $this->db->query("SELECT * FROM mod_tipo_vista WHERE vigente = '1';");
		}
		function listado_tipo_ventanas_activas()
		{
			return $this->db->query("SELECT * FROM mod_tipo_ventana WHERE vigente = '1';");
		}
		function nuevo_tipo_vista($nom_tipo_vista,$imagen)
		{
			return $this->db->query("INSERT INTO mod_tipo_vista VALUES ('".$nom_tipo_vista."','1','".$imagen."','".$_SESSION['COD_PERSONA']."',NOW());");
		}
		function modificar_tipo_vista($cod_tipo_vista,$nom_funcion,$vigente,$imagen)
		{
			return $this->db->query("UPDATE mod_tipo_vista 
								SET nom_tipo_vista = '".$nom_tipo_vista."',
								vigente='$vigente',
								imagen='".$imagen."'
								WHERE cod_tipo_vista = '$cod_tipo_vista'; ");
		}
		function datos_tipo_vista($cod_tipo_vista)
		{
		  return $this->db->query("SELECT * FROM mod_tipo_vista WHERE cod_tipo_vista = '$cod_tipo_vista';");
		}
		function elimina_tipo_vista($cod_tipo_vista)
		{
		  return $this->db->query("DELETE FROM mod_tipo_vista WHERE cod_tipo_vista = '$cod_tipo_vista';");
		}
		function esta_vista($id_submodulo,$cod_tipo_vista)
		{
			$tmp = $this->db->query("SELECT * FROM mod_vistas 
										WHERE id_submodulo = '$id_submodulo'
										AND cod_funcion = '$cod_tipo_vista';");
			if(isset($tmp['0']))
				return '1';
			else
				return '0';
		}
		function eliminar_vista_persona($cod_persona,$id_submodulo)
		{
			$this->db->query("DELETE FROM mod_vista_persona  
										WHERE id_vista IN (SELECT DISTINCT v.id_vista 
															FROM mod_vistas v
															INNER JOIN mod_vista_sbm l ON l.id_vista = v.id_vista 
															WHERE l.id_submodulo = '$id_submodulo')
										AND cod_persona = '$cod_persona';");
		}
		function nueva_vista_persona($id_vista,$cod_persona)
		{
			$this->db->query("INSERT INTO mod_vista_persona (id_vista,cod_persona,cod_usuario,registro) 
								VALUES ('$id_vista','$cod_persona','".$_SESSION['COD_PERSONA']."',NOW());");
		}
		function listado_ubicaciones()
		{
			return $this->db->query("SELECT * FROM mod_vista_ubicacion WHERE vigente='1';");
		}
		function listado_vistas_sbm($id_vista,$id_modulo,$id_submodulo,$cod_tipo_vista,$vigente,$texto)
		{
			$query = "";
			if($id_vista!='-99')
				$query .= " AND v.id_vista IN (".$id_vista.")";
			if($vigente!='-99')
				$query .= " AND vs.vigente = '$vigente'";
			if($cod_tipo_vista!='-99')
				$query .= " AND v.cod_tipo_vista IN (".$cod_tipo_vista.")";
			if($id_modulo!='-99')
				$query .= " AND m.id_modulo IN (".$id_modulo.")";
			if($id_submodulo!='-99')
				$query .= " AND s.id_submodulo IN (".$id_submodulo.")";
			return $this->db->query("SELECT id_vista_sbm, m.id_modulo, nom_modulo, s.id_submodulo, nom_submodulo, v.id_vista, nom_vista, t.cod_tipo_vista, nom_tipo_vista, vs.vigente
							FROM mod_vista_sbm vs
							INNER JOIN mod_vistas v ON v.id_vista = vs.id_vista
							INNER JOIN mod_submodulos s ON s.id_submodulo = vs.id_submodulo
							INNER JOIN modulos m ON m.id_modulo = s.id_modulo
							INNER JOIN mod_tipo_vista t ON t.cod_tipo_vista = v.cod_tipo_vista
							WHERE 1 = 1
							".$query.";");
		}
		function esta_vista_sbm($id_submodulo,$id_vista)
		{
			$tmp = $this->db->query("SELECT * FROM mod_vista_sbm
								WHERE id_submodulo = '$id_submodulo'
								AND id_vista = '$id_vista';");
			if(isset($tmp['0']))
				return '1';
			else
				return '0';
		}
		function ingresar_vista_sbm($id_submodulo,$id_vista,$id_vista_padre,$capa,$cod_tipo_ventana,$js_destino,$auto_dimension,$ancho,$alto,$vigente)
		{
			$this->db->query("INSERT INTO mod_vista_sbm(id_submodulo,id_vista,id_vista_padre,capa,cod_tipo_ventana,js_destino,auto_dimension,ancho,alto,vigente,cod_usuario,registro)
				VALUES ('$id_submodulo','$id_vista','$id_vista_padre','$capa','$cod_tipo_ventana','$js_destino','$auto_dimension','$ancho','$alto','$vigente','".$_SESSION['COD_PERSONA']."',NOW());");
		}
		function modificar_vista_sbm($id_vista_sbm,$id_submodulo,$id_vista,$id_vista_padre,$capa,$cod_tipo_ventana,$js_destino,$auto_dimension,$ancho,$alto,$vigente)
		{
			$this->db->query("UPDATE mod_vista_sbm 
								SET id_submodulo = '$id_submodulo',
								id_vista = '$id_vista',
								id_vista_padre = '$id_vista_padre',
								capa = '$capa',
								cod_tipo_ventana = '$cod_tipo_ventana',
								js_destino = '$js_destino',
								auto_dimension = '$auto_dimension',
								ancho = '$ancho',
								alto = '$alto',
								vigente = '$vigente',
								cod_usuario = '".$_SESSION['COD_PERSONA']."',
								registro = NOW()
				WHERE id_vista_sbm = '$id_vista_sbm';");
		}
		function eliminar_vista_sbm($id_vista_sbm)
		{
			return $this->db->query("DELETE FROM mod_vista_sbm
							   WHERE id_vista_sbm = '$id_vista_sbm';");
		}
	} 
?> 
