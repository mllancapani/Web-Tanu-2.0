function load_list_detecciones()
{
	$('#wait-indicator').show();
	$('#listado_detecciones').load("TanuController/load_list_detecciones", {}, function (){ 
		$('#wait-indicator').hide();
	});
}
function load_list_clases()
{
	$('#wait-indicator').show();
	$('#listado_clases').load("TanuController/load_list_clases", {}, function (){ 
		$('#wait-indicator').hide();
	});
}
function ver_imagen(ruta_img)
{
	var toLoad = 'TanuController/ver_imagen';
	$("#DialogBox").load(toLoad,{ruta_img:ruta_img},function(){
				$('#DialogBox').dialog('option','width','1000');
				$('#DialogBox').dialog('option','height','700');
				$('#DialogBox').dialog('open');
			});
}
function load_list_tanus()
{
	$('#wait-indicator').show();
	$('#listado_tanus').load("TanuController/load_list_tanus", {}, function (){ 
		$('#wait-indicator').hide();
	});
}