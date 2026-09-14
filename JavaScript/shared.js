let xhrDashboard = null;
let cpuIntervalId;
let flag_dash = document.getElementById('flag_dash').value;
//export let flag_dash = 0;

function load_module(mvc_route, contenido, module_id) //cargar_vista_modulo_home
{
	load_dashboard(1)
	$('#wait-indicator').show();
	show_menu_modules();
	var flag_menu = $("#flag_menu_icon").val();
	$("#flag_dash").val("0");
	flag_dash = 0;
	if (flag_menu == 0) {
		$("#flag_menu_icon").val("1");
		//return;
	}
	else {
		//$('#box_servicios').hide();
		$("#flag_menu_icon").val("0");
		//return;
	}
	//console.log(module_id);
	$('#' + contenido).load(mvc_route, { module_id: module_id }, function () {
		$('#wait-indicator').hide();
	});

}
function show_menu_modules() {
	var flag_menu = $("#flag_menu_icon").val();
	//$("#box_servicios").toggleClass("visible");

	if (flag_menu == 0) {
		$('#box_servicios').show();
		$("#flag_menu_icon").val("1");
		return;
	}
	else {
		$('#box_servicios').hide();
		$("#flag_menu_icon").val("0");
		return;
	}

}
function load_dashboard() //0 = home; 1 = modulo
{
	$('#wait-indicator').show();
	var tanus = $("#hidden_lista_tanus").val();

	var id_tanu_lista = $("#id_tanu_lista").val();

	var sel_lista_tanus = $("#lista_tanus").val();

	xhrDashboard = $.ajax({
		url: "AccessController/dashboard",
		data: { id_tanu_lista: id_tanu_lista, sel_lista_tanus: sel_lista_tanus, tanus: tanus },
		method: "GET",
		success: function (data) {
			$('#dashboard_inicial').html(data);
			// Iniciar conexión
			//connectWebSocket(sel_lista_tanus);
			get_stream();
		},
		complete: function () {
			$('#wait-indicator').hide();
			xhrDashboard = null;
		}
	});
}
/*function load_menu(mvc_route)
{

}*/
/*function bar_servicios()
{
	if($("#val_bar_srv").val() == '1')
	{
		$("#val_bar_srv").val('0');
		//$("#css_bar_srv").removeClass('cabecera_flecha_abajo');
		//$("#css_bar_srv").addClass('cabecera_flecha_adelante');
		//$("#id_submodulo").removeClass('class_titulo_menu2');
		//$("#id_submodulo").addClass('class_titulo_menu');
		$(".scroll").animate({height:"75%"},400);
	}
	else
	{
		$("#val_bar_srv").val('1');
		//$("#css_bar_srv").removeClass('cabecera_flecha_adelante');
		//$("#css_bar_srv").addClass('cabecera_flecha_abajo');
		//$("#id_submodulo").removeClass('class_titulo_menu');
		//$("#id_submodulo").addClass('class_titulo_menu2');
		$(".scroll").animate({height:"60%"},400);
	}
	//$("#box_servicios").slideToggle(400);
}*/