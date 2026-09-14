$(function()
{
	$('#loading').hide();
	if((/android/i.test(navigator.userAgent.toLowerCase())))
		var ancho = '94%';
	else
		var ancho = 'auto';
	$('#DialogBox').dialog({
		autoOpen: false,
		modal: true,
		width: ancho,
		show: 'fade',
		hide: 'fade'
	});
});

function abrir_dialog()
{
	//$("#dialog1").dialog("open");
	var toLoad = 'UsersController/agregar_usuario';
	$("#DialogBox").load(toLoad,{},function(){
				$('#DialogBox').dialog('option','width','600');
				$('#DialogBox').dialog('option','height','500');
				$('#DialogBox').dialog('open');
			});
}