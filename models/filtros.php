<?php
	include("db/cnt_localhost.php");
	class filtros
	{
		private $db = null;
		function __construct()
		{
			$this->db = CBaseDatos::get_instancia();
		}
		function obtener_cco($cod_cco)
		{
			$query = "";
			if($cod_cco!='0')
				$query = "WHERE cod_cco IN ($cod_cco)";
			return $this->db->query("SELECT m.cod_cco, nom_cco,CASE WHEN c.cod_cco IS NULL THEN '0' ELSE '1' END AS habilitado
		  							FROM centro_costo m
		  							LEFT JOIN (SELECT cod_cco FROM centro_costo 
		  										".$query.") AS c ON c.cod_cco=m.cod_cco
		  							ORDER BY nom_cco;");
		}
		function obtener_modulos($id_modulo)
		{
			$query = "";
			if($id_modulo!='0')
				$query = " WHERE id_modulo IN ($id_modulo)";
			return $this->db->query("SELECT m.id_modulo, nom_modulo,CASE WHEN c.id_modulo IS NULL THEN '0' ELSE '1' END AS habilitado
		  							FROM modulos m
		  							LEFT JOIN (SELECT id_modulo FROM modulos
		  										".$query.") AS c ON c.id_modulo=m.id_modulo
		  							WHERE vigente='1'
		  							ORDER BY nom_modulo;");
		}
		function obtener_cargos($cod_cargo)
		{
			$query = "";
			if($cod_cargo!='0')
				$query = " WHERE cod_cargo IN ($cod_cargo)";
			return $this->db->query("SELECT c.cod_cargo, nom_cargo,CASE WHEN s.cod_cargo IS NULL THEN '0' ELSE '1' END AS habilitado
		  							FROM prs_cargo c
		  							LEFT JOIN (SELECT cod_cargo FROM prs_cargo 
		  										".$query.") AS s ON s.cod_cargo=c.cod_cargo
		  							WHERE c.vigente='1'
		  							ORDER BY nom_cargo;");
		}
		function obtener_funciones($cod_funcion)
		{
			$query = "";
			if($cod_funcion!='0')
				$query = " WHERE cod_funcion IN ($cod_funcion)";
			return $this->db->query("SELECT f.cod_funcion, nom_funcion,CASE WHEN s.cod_funcion IS NULL THEN '0' ELSE '1' END AS habilitado
		  							FROM funciones f
		  							LEFT JOIN (SELECT cod_funcion FROM funciones 
		  										".$query.") AS s ON s.cod_funcion=f.cod_funcion
		  							ORDER BY nom_funcion;");
		}
		function obtener_prs_calidad($cod_prs_calidad)
		{
			$query = "";
			if($cod_prs_calidad!='-99')
				$query = " WHERE cod_prs_calidad IN ($cod_prs_calidad)";
			return $this->db->query("SELECT c.cod_prs_calidad, nom_prs_calidad, CASE WHEN s.cod_prs_calidad IS NULL THEN '0' ELSE '1' END AS habilitado
										FROM prs_calidad c
										LEFT JOIN (SELECT cod_prs_calidad FROM prs_calidad ".$query.") AS s ON s.cod_prs_calidad=c.cod_prs_calidad 
										WHERE vigente='1';");
		}
		function buscar_servicio($texto)
		{
			$query = "";
			$limit = " LIMIT 10";
			if($texto!="Buscar...")
			{
				$limit  = "";
				if(is_numeric($texto))
					$query = " AND id_servicio LIKE '".$texto."%'";
				else
					$query = " AND nom_servicio LIKE '%".$texto."%'";
			}
			return $this->db->query("SELECT id_servicio, nom_servicio
										FROM mod_servicios s
										WHERE vigente='1'
										".$query."
										".$limit.";");
		}
		function servicios_seleccionados($seleccionados)
		{
			return $this->db->query("SELECT id_servicio, nom_servicio
										FROM mod_servicios s
										WHERE vigente='1'
										AND id_servicio IN (".$seleccionados.");");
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
