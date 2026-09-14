function load_list_modules()
{
	$('#wait-indicator').show();
	$('#listado_modulos').load("ModulesController/load_list_modules", {}, function (){ 
		$('#wait-indicator').hide();
	});
}
function load_list_menus()
{
	$('#wait-indicator').show();
	$('#listado_menus').load("ModulesController/load_list_menus", {}, function (){ 
		$('#wait-indicator').hide();
	});
}