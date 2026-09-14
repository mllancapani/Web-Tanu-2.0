<?php
	include("db/cnt_localhost.php");
	class Modules
	{
		private $DataBase = null;
		function __construct()
		{
			$this->DataBase = CBaseDatos::get_instancia();
		}
		function user_modules($user_id)
		{
			return $this->DataBase->query("SELECT 	bm.module_id,
													bm.module_name,
													bm.module_description,
													bm.mvc_route,
													bm.image_file
											FROM base_modules bm
											INNER JOIN users_modules um ON um.module_id = bm.module_id 
											WHERE um.user_id = '$user_id' AND bm.active = '1'");
		}
		function module_data($module_id)
		{
			/*return $this->db->query("SELECT m.id_modulo, nom_modulo, descripcion, url, ruta_mvc, icono, m.vigente, ruta, id_submodulo, nom_submodulo
								FROM modulos m
								LEFT JOIN mod_submodulos s ON s.id_modulo = m.id_modulo AND s.item='1'
								LEFT JOIN mod_vistas v ON v.id_vista = s.id_vista
								WHERE m.id_modulo = '$id_modulo'
								ORDER BY item;");*/


			return $this->DataBase->query("SELECT 	bm.module_id,
													bm.module_name,
													mm.menu_name,
													mm.module_menu_id,
													mm.mvc_route
											FROM base_modules bm
											INNER JOIN module_menus mm ON mm.module_id = bm.module_id AND mm.order_number='1'
											WHERE bm.module_id = '$module_id'");
		}
		function user_menu_modules($module_id)
		{
			return $this->DataBase->query("SELECT 	mm.module_menu_id,
													mm.menu_name,
													mm.mvc_route
											FROM module_menus mm
											WHERE mm.module_id = '$module_id'");
		}
		function module_list()
		{
			return $this->DataBase->query("SELECT 	bm.module_id,
													bm.module_name,
													bm.module_description,
													bm.mvc_route,
													bm.image_file
											FROM base_modules bm");
		}
		function menus_list()
		{
			return $this->DataBase->query("SELECT 	mm.module_menu_id,
													mm.menu_name,
													mm.menu_description,
													mm.mvc_route,
													mm.order_number,
													mm.active
											FROM module_menus mm");
		}
	}
?>