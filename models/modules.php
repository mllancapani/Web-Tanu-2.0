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
													bm.image_file,
													bm.active
											FROM base_modules bm");
		}
		function get_module($module_id)
		{
			$module_id = $this->DataBase->formatear($module_id);
			return $this->DataBase->query("SELECT 	bm.module_id,
													bm.module_name,
													bm.module_description,
													bm.mvc_route,
													bm.image_file,
													bm.active
											FROM base_modules bm
											WHERE bm.module_id = '".$module_id."'");
		}
		function create_module($module_name, $module_description, $mvc_route, $image_file, $active)
		{
			$module_name 		= $this->DataBase->formatear(trim($module_name));
			$module_description = $this->DataBase->formatear(trim($module_description));
			$mvc_route 			= $this->DataBase->formatear(trim($mvc_route));
			$image_file 		= $this->DataBase->formatear(trim($image_file));
			$active 			= $this->DataBase->formatear($active);

			return $this->DataBase->query("INSERT INTO base_modules (module_name, module_description, mvc_route, image_file, active)
											VALUES ('".$module_name."', '".$module_description."', '".$mvc_route."', '".$image_file."', '".$active."');");
		}
		function update_module($module_id, $module_name, $module_description, $mvc_route, $image_file, $active)
		{
			$module_id 			= $this->DataBase->formatear($module_id);
			$module_name 		= $this->DataBase->formatear(trim($module_name));
			$module_description = $this->DataBase->formatear(trim($module_description));
			$mvc_route 			= $this->DataBase->formatear(trim($mvc_route));
			$image_file 		= $this->DataBase->formatear(trim($image_file));
			$active 			= $this->DataBase->formatear($active);

			$this->DataBase->query("UPDATE base_modules
										SET module_name = '".$module_name."',
											module_description = '".$module_description."',
											mvc_route = '".$mvc_route."',
											image_file = '".$image_file."',
											active = '".$active."'
										WHERE module_id = '".$module_id."';");
			return 1;
		}
		function set_module_active($module_id, $active)
		{
			$module_id = $this->DataBase->formatear($module_id);
			$active = $this->DataBase->formatear($active);
			$this->DataBase->query("UPDATE base_modules SET active = '".$active."' WHERE module_id = '".$module_id."';");
			return 1;
		}
		function delete_module($module_id)
		{
			$module_id = $this->DataBase->formatear($module_id);
			$this->DataBase->query("DELETE FROM users_modules WHERE module_id = '".$module_id."';");
			$this->DataBase->query("DELETE FROM module_menus WHERE module_id = '".$module_id."';");
			$this->DataBase->query("DELETE FROM base_modules WHERE module_id = '".$module_id."';");
			return 1;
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