function open_menu_module()
{
	$('#sidebar').toggleClass("show");
}
function load_menus_module(module_id)
{
	$('#sidebar').load("MenuController/menu_list", {module_id:module_id});
}

function load_menu(mvc_route,menu_name,module_menu_id)
{
	$('#wait-indicator').show();
	$('#menu_name').html("Menú ("+menu_name+")");
	$("#sidebar").removeClass('show');
	$('#head_module_menu').load(mvc_route, {module_menu_id:module_menu_id}, function (){ 
		$('#wait-indicator').hide();
	});
}