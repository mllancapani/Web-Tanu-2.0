<?php
	include("db/cnt_localhost.php");
	class tanu_ia
	{
		private $db = null;
		function __construct()
		{
			$this->db = CBaseDatos::get_instancia();
		}
		function lista_aves_va_detects()
		{
			return $this->db->query("SELECT ra.id_tra,
											ra.id_clase,
											ra.coordenada_1,
											ra.coordenada_2,
											ra.coordenada_3,
											ra.coordenada_4,
											ra.fecha,
											ra.jpg_file,
											ra.txt_file
										FROM tanu_registros_aves ra");
		}
		function imagen_bool($id_tra)
		{
			return $this->db->query("SELECT img FROM tanu_registros_aves WHERE id_tra='$id_tra'");
		}
	}
?>