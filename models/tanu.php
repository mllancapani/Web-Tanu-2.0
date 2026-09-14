<?php
	include("db/cnt_localhost.php");

	class Tanu
	{
		private $DataBase = null;
		function __construct()
		{
			$this->DataBase = CBaseDatos::get_instancia();
		}
		function lista_clases()
		{
			return $this->DataBase->query("SELECT 	bc.id_cls,
													bc.nom_clase,
													bc.id_data_yaml,
													bc.vigente,
													bc.ruta_imagen
											FROM base_clases bc
											");
		}
		function lista_detecciones()
		{
			return $this->DataBase->query("SELECT 	d.id_det,
													d.id_clase_txt,
													bc.nom_clase,
													d.coordenada1,
													d.coordenada2,
													d.coordenada3,
													d.coordenada4,
													d.confianza,
													d.ancho,
													d.alto,
													d.distancia,
													d.altura_suelo,
													d.img_deteccion,
													d.img_bruta
													
											FROM detecciones d 
											INNER JOIN base_clases bc ON bc.id_data_yaml = d.id_clase_txt");
		}
		function lista_tanus()
		{
			$qry = "SELECT 	bt.tanu_id,
							bt.cod_tanu,
							bt.nombre_tanu,
							bt.lat,
							bt.lng,
							bt.altura_camara,
							bt.marca_camara,
							bt.modelo_camara,
							bt.active
							FROM base_tanu bt
											";
			return $this->DataBase->query($qry);
		}
	}
?>