<?php
	include("db/cnt_localhost.php");
	class ventas
	{
		private $db = null;
		function __construct()
		{
			$this->db = CBaseDatos::get_instancia();
		}
		function info_venta($id_venta)
		{
			return $this->db->query("SELECT * FROM venta WHERE id_venta='$id_venta';"); 
		}
		function lista_detalle_venta($id_venta)
		{
			return $this->db->query("SELECT * FROM venta v
										LEFT JOIN venta_detalle d ON d.id_venta=v.id_venta
										LEFT JOIN productos p ON p.id_producto=d.id_producto
										WHERE id_venta='$id_venta';");
		}
		function listado_pre_venta($id_venta)
		{
			return $this->db->query("SELECT d.id_producto, nom_corto_prod, 
										SUM(cantidad) AS CANTIDAD,
										SUM(cantidad*precio) AS PRECIO
                                        FROM venta_pre_detalle d
                                        INNER JOIN venta v ON v.id_venta=d.id_venta
                                        INNER JOIN productos p ON p.id_producto=d.id_producto
                                        WHERE d.id_venta='$id_venta'
                                        AND cod_estado_venta='1'
                                        GROUP BY d.id_producto,nom_corto_prod
                                        HAVING CANTIDAD > 0;");
		}
		function ultima_pre_venta_vigente()
		{
			$tmp = $this->db->query("SELECT CASE WHEN MAX(id_venta) IS NULL THEN '0' ELSE MAX(id_venta) END AS id_venta_actual 
										FROM venta 
										WHERE cod_usuario='".$_SESSION['COD_PERSONA']."'
										AND cod_estado_venta = '1';");
			if(isset($tmp['0']))
				return $tmp['0']['id_venta_actual'];
			else
				return '0';
		}
		function ultimo_folio_vigente()
		{
			$tmp = $this->db->query("SELECT MAX(nro_folio) AS folio
										FROM venta 
										WHERE cod_estado_venta = '2';");
			if(isset($tmp['0']))
				return $tmp['0']['folio'];
			else
				return '1';
		}
		function crear_pre_venta()
		{
			$this->db->query("INSERT INTO venta (cod_estado_venta,fecha,cod_usuario,registro) 
									VALUES ('1',NOW(),'".$_SESSION['COD_PERSONA']."',NOW());");
			return mysql_insert_id();
		}
		function modificar_venta($id_venta,$cod_tipo_doc,$cod_tipo_pago)
		{
			$this->db->query("INSERT INTO venta_historico (id_venta,cod_tipo_doc,nro_folio,nro_folio_sii,cod_estado_venta,fecha,cod_tipo_pago,valor,cod_usuario,registro)
									SELECT * FROM venta WHERE id_venta='$id_venta';");
			$nro_folio = $this->ultimo_folio_vigente();
			$this->db->query("UPDATE venta SET nro_folio='$nro_folio',
										cod_tipo_doc='$cod_tipo_doc',
										cod_estado_venta='2',
										fecha=NOW(),
										cod_tipo_pago='$cod_tipo_pago',
										cod_usuario='".$_SESSION['COD_PERSONA']."',
										registro=NOW()
										WHERE id_venta='$id_venta';");
			return mysql_insert_id();
		}
		function ingresar_detalle_pre_venta($id_venta,$id_producto,$cantidad)
		{
			$this->db->query("INSERT INTO venta_pre_detalle VALUES('$id_venta','$id_producto','$cantidad','1','".$_SESSION['COD_PERSONA']."',NOW());");
		}
		function eliminar_detalle_pre_venta()
		{
			$this->db->query("UPDATE venta_pre_detalle SET vigente='0' WHERE registro = MAX(registro);");
		}
	}
?>
