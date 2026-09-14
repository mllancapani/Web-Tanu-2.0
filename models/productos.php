<?php
	include("db/cnt_localhost.php");
	class productos
	{
		private $db = null;
		function __construct()
		{
			$this->db = CBaseDatos::get_instancia();
		}
		function select_producto($id_producto)
		{
			return $this->db->query("SELECT * FROM productos WHERE id_producto='$id_producto';"); 
		}
		function listado_productos($id_producto,$cod_estado_prod,$cod_tipo_prod,$cod_grupo_prod,$cod_cond_prod,$cod_cons_prod,$cod_cal_prod,$texto)
		{
			$query = "";
			if($id_producto!='-99')
				$query .= " AND p.id_producto IN (".$id_producto.")";
			if($cod_estado_prod!='-99')
				$query .= " AND p.cod_estado_prod IN (".$cod_estado_prod.")";
			if($cod_tipo_prod!='-99')
				$query .= " AND p.cod_tipo_prod IN (".$cod_tipo_prod.")";
			if($cod_grupo_prod!='-99')
				$query .= " AND p.cod_grupo_prod IN (".$cod_grupo_prod.")";
			if($cod_cond_prod!='-99')
				$query .= " AND p.cod_cond_prod IN (".$cod_cond_prod.")";
			if($cod_cons_prod!='-99')
				$query .= " AND p.cod_cons_prod IN (".$cod_cons_prod.")";
			if($cod_cal_prod!='-99')
				$query .= " AND p.cod_cal_prod IN (".$cod_cal_prod.")";
			return $this->db->query("SELECT * FROM productos p
												INNER JOIN prod_estado e ON e.cod_estado_prod=p.cod_estado_prod
												INNER JOIN prod_tipo t ON t.cod_tipo_prod=p.cod_tipo_prod
												INNER JOIN prod_grupo g ON g.cod_grupo_prod=p.cod_grupo_prod
												INNER JOIN prod_conservacion s ON s.cod_cons_prod=p.cod_cons_prod
												INNER JOIN prod_condicion d ON d.cod_cond_prod=p.cod_cond_prod
												INNER JOIN prod_calidad c ON c.cod_cal_prod=p.cod_cal_prod
												WHERE 1=1
												".$query.";");
		}
		function listado_productos_para_venta()
		{
			return $this->db->query("SELECT * FROM productos p
												INNER JOIN prod_estado e ON e.cod_estado_prod=p.cod_estado_prod
												INNER JOIN prod_tipo t ON t.cod_tipo_prod=p.cod_tipo_prod
												INNER JOIN prod_grupo g ON g.cod_grupo_prod=p.cod_grupo_prod
												INNER JOIN prod_conservacion s ON s.cod_cons_prod=p.cod_cons_prod
												INNER JOIN prod_condicion d ON d.cod_cond_prod=p.cod_cond_prod
												INNER JOIN prod_calidad c ON c.cod_cal_prod=p.cod_cal_prod
												WHERE p.cod_estado_prod='1'
												AND t.cod_tipo_prod='1';");
		}
		function listado_tipo_prod()
		{
			return $this->db->query("SELECT * FROM prod_tipo;");
		}
		function listado_grupo_prod()
		{
			return $this->db->query("SELECT * FROM prod_grupo;");
		}
		function listado_cond_prod()
		{
			return $this->db->query("SELECT * FROM prod_condicion;");
		}
		function listado_cons_prod()
		{
			return $this->db->query("SELECT * FROM prod_conservacion;");
		}
		function listado_calidad_prod()
		{
			return $this->db->query("SELECT * FROM prod_calidad;");
		}
		function begin_tran()
		{
		  return $this->db->query("START TRANSACTION;");
		}
		function commit_tran()
		{
		  return $this->db->query("COMMIT;");
		}
		function ingresar_producto($nom_largo_prod,$nom_corto_prod,$barcode,$cod_estado_prod,$cod_tipo_prod,$cod_grupo_prod,$cod_cond_prod,$cod_cons_prod,$cod_cal_prod,$cod_marca,$cod_modelo,$nro_serie,$precio,$costo)
		{
			$this->db->query("INSERT INTO productos (nom_corto_prod,nom_largo_prod,barcode_prod,cod_estado_prod,cod_tipo_prod,cod_grupo_prod,cod_cond_prod,cod_cons_prod,cod_cal_prod,cod_marca_prod,cod_modelo_prod,nro_serie,precio,costo,cod_usuario,registro) VALUES ('".$nom_largo_prod."','".$nom_corto_prod."','".$barcode."','$cod_estado_prod','$cod_tipo_prod','$cod_grupo_prod','$cod_cond_prod','$cod_cons_prod','$cod_cal_prod','$cod_marca','$cod_modelo','".$nro_serie."','$precio','$costo','".$_SESSION['COD_PERSONA']."',NOW());");
			return mysql_insert_id();
		}
		function modificar_producto($id_producto,$nom_largo_prod,$nom_corto_prod,$barcode,$cod_estado_prod,$cod_tipo_prod,$cod_grupo_prod,$cod_cond_prod,$cod_cons_prod,$cod_cal_prod,$cod_marca,$cod_modelo,$nro_serie,$precio,$costo)
		{
			$this->db->query("UPDATE productos SET nom_largo_prod='".$nom_largo_prod."',
												nom_corto_prod='".$nom_corto_prod."',
												barcode_prod='".$barcode."',
												cod_estado_prod='$cod_estado_prod',
												cod_tipo_prod='$cod_tipo_prod',
												cod_grupo_prod='$cod_grupo_prod',
												cod_cond_prod='$cod_cond_prod',
												cod_cons_prod='$cod_cons_prod',
												cod_cal_prod='$cod_cal_prod',
												cod_marca_prod='$cod_marca',
												cod_modelo_prod='$cod_modelo',
												nro_serie='".$nro_serie."',
												precio='$precio',
												costo='$costo'
											WHERE id_producto='$id_producto';");
		}
		function eliminar_producto($id_producto)
		{
			$this->db->query("UPDATE productos SET cod_estado_prod='-1' WHERE id_producto='$id_producto';");
		}
	}
?>
