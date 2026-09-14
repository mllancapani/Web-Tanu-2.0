$(function()
{
	$('#loading').hide();
	if((/android/i.test(navigator.userAgent.toLowerCase())))
		var ancho = '94%';
	else
		var ancho = 'auto';
	$('#dialog1').dialog({
		autoOpen: false,
		modal: true,
		width: ancho,
		show: 'slide',
		hide: 'slide'
	});
	$('#dialog2').dialog({
		autoOpen: false,
		modal: true,
		width: ancho,
		show: 'slide',
		hide: 'slide'
	});
	$('#dialog3').dialog({
		autoOpen: false,
		modal: true,
		width: ancho,
		show: 'slide',
		hide: 'slide'
	});
	$('#dialog4').dialog({
		autoOpen: false,
		modal: true,
		width: ancho,
		show: 'slide',
		hide: 'slide'
	});
	$('#popup_funciones').dialog({
		autoOpen: false,
    	modal: true,
		width: 'auto',
		height: 'auto',
		show: 'slide',
		hide: 'slide',
		position: 'left',
		resizable: false,
        overlay: {
            backgroundColor: '#005D92',
            opacity: 0.9
        }
    });
  $('#popup_submodulo').dialog({
		autoOpen: false,
    	modal: true,
		width: 'auto',
		height: 'auto',
		show: 'fold',
		hide: 'fold',
		position: 'left',
		resizable: false,
        overlay: {
            backgroundColor: '#005D92',
            opacity: 0.9
        }
    });
});

function cargar_icono(capa,ruta)
{
	  var toLoad = 'archivo_controller/cargar_icono';
	  $("#"+capa).load(toLoad, {ruta:ruta},function (){
		  $("#"+capa).dialog('option','width','380');
		  $("#"+capa).dialog('option','height','400');
		  $("#"+capa).dialog('open');
	  });
}
function selecciona_icono(nombre_icono,ruta,capa)
{
  $("#"+capa).dialog('close');
  $("#icono").val(nombre_icono);
  $("#img_icono").attr("src","img/"+ruta+"/"+nombre_icono);
}
function cargar_popup_ver(toLoad,codigo,capa)
{
	$('#dialog'+capa).load(toLoad, {codigo:codigo}, function (){
		$('#dialog'+capa).dialog('option','width','320');
		$('#dialog'+capa).dialog('open');
	});
}
function cargar_popup_perfil(cod_persona,capa)
{
	var toLoad = "personas_controller/ver_perfil";
	$('#dialog'+capa).load(toLoad, {cod_persona:cod_persona}, function (){
		$('#dialog'+capa).dialog('open');
	});
}
function cargar_vista_modulo_home(nomvista,contenido,id_modulo)
{
	$('#loading').show();
	var flag_menu = $("#flag_menu_icon").val();
	if(flag_menu == 0)
	{
		//$('#box_servicios').show();
		$("#flag_menu_icon").val("1");
		//return;
	}
	else
	{
		//$('#box_servicios').hide();
		$("#flag_menu_icon").val("0");
		//return;
	}
	$('#'+contenido).load(nomvista,{id_modulo:id_modulo},function (){ 
          $('#loading').hide();
	});
}
function cerrar_popup(dialog)
{
	$("#dialog"+dialog).dialog('close');
}
function validar_solo_letras(e)
{
	var key=e.keyCode? e.keyCode : e.charCode;
	if((key>=65 && key<=90)||(key>=97 && key<=122)||key==8||key==9||key==32||key==209||key==241||key==225||key==233||key==237
		||key==243||key==250||key==193||key==201||key==205||key==211||key==218||key==37||key==39||key==13||key==46||key==37||key==39)
       return true;
	else{
		jAlert("Solo Letras");
	    return false;
	}
}
function validar_solo_numeros(e)
{
	var key=e.keyCode? e.keyCode : e.charCode;
	if((key>=48 && key<=57) || key==8 || key==9 || key==13 || key==46 || key==37 || key==39)
       return true;
	else{
		jAlert("Solo numeros");
	    return false;
	}
}
function validar_valor_entero(e)
{
	var key=e.keyCode? e.keyCode : e.charCode;
	if((key>=48 && key<=57) || key==8 || key==9 || key==13 || key==37 || key==39)
       return true;
	else{
		jAlert("Solo numeros enteros");
	    return false;
	}
}
function validar_casillero_ip(e,bloque)
{
	var previo = $('#b'+bloque).val();
	var key=e.keyCode? e.keyCode : e.charCode;
	var num=String.fromCharCode(key);
	var casillero=parseInt(previo+num);
	if(casillero<255)
	{
		if((key>=48 && key<=57) || key==8 || key==9 || key==13 || key==46 || key==37 || key==39)
		{
			return true;
		}
		else
		{
			jAlert("Solo numeros enteros");
			return false;
		}
	}
	else
	{
		jAlert("El valor de la ip es erroneo supero 254");
		return false;
	}
}
function validar_hora(e,variable)
{
	var hora = $('#'+variable).val();
	var key=e.keyCode? e.keyCode : e.charCode;
	var num=String.fromCharCode(key);
	var hr=parseInt(hora+num);
	if(texto.length > 2)
	{
		$('#'+variable).val();
		hr=num;
	}
	if(hr<=23)
	{
		if((key>=48 && key<=57) || key==8 || key==9 || key==13 || key==46 || key==37 || key==39)
		{
			return true;
		}
		else
		{
			jAlert("Solo numeros enteros");
			return false;
		}
	}
	else
	{
		jAlert("Formato de hora incorrecto rango: 00-23");
		return false;
	}
}
function validar_minuto(e,variable)
{
	var min = $('#'+variable).val();
	var key=e.keyCode? e.keyCode : e.charCode;
	var num=String.fromCharCode(key);
	var texto = min+num;
	var mi=parseInt(texto);
	if(texto.length > 2)
	{
		$('#'+variable).val();
		mi=num;
	}
	if(mi<=59)
	{
		if((key>=48 && key<=57) || key==8 || key==127 || key==9 || key==13 || key==46 || key==37 || key==39)
		{
			return true;
		}
		else
		{
			jAlert("Solo numeros enteros");
			return false;
		}
	}
	else
	{
		jAlert("Formato de minutos incorrecto rango: 00-59");
		return false;
	}
}
function cargar_pdf(nom_archivo)
{
	var opciones = "toolbar=no, status=no, location=no, menubar=no, scrollbars=no, resizable=no, width=900, height=500";
	window.open(nom_archivo,"",opciones);
}
function cerrar_div(div)
{
	$('#'+div).html('');
}
function descargar_excel(nom_arch,div)
{
	var tmpElemento = document.createElement('a');
	var data_type = 'data:application/vnd.ms-excel';
	var tabla_div = document.getElementById(div);
	var tabla_html = tabla_div.outerHTML.replace(/ /g, '%20');
	tmpElemento.href = data_type + ', ' + tabla_html;
	tmpElemento.download = nom_arch+'.xls';
	tmpElemento.click();
}
function cargar_archivo(nomvista,ruta,ruta_origen,codigo)
{
	var inputFile = document.getElementById("upfile");
	var file = inputFile.files[0];
	if(window.XMLHttpRequest) 
	{ 
		 var Req = new XMLHttpRequest(); 
	}
	else if(window.ActiveXObject) 
	{ 
		var Req = new ActiveXObject("Microsoft.XMLHTTP"); 
	}
	$('#loading').show();
	var data = new FormData();
	data.append('archivo',file);
	Req.open("POST", "archivo/guardar_archivo?ruta="+ruta, true);
	Req.send(data);
	Req.onload = function(Event) 
	{
		if (Req.status == 200) 
		{ 
			cargar_vista_carpeta(nomvista,ruta_origen,codigo);
		} 
		else 
		{ 
			jAlert('Error al cargar el archivo, intentelo de nuevo'); 
			return false;
		}
		$('#loading').hide();
	};
}
function cargar_popup_ver_doc(ruta)
{
	$('#dialog3').dialog('option','width','900');
	$('#dialog3').dialog('option','height','700');
	$('#dialog3').dialog('open');
	$.post("archivo/ver_doc", {ruta:ruta}, function (){
		$('#dialog3').html();
	});
}
function borrar_archivo(nomvista,ruta,ruta_origen,codigo)
{
	jConfirm("Esta seguro que quiere eliminar este archivo??",null, 
	function(r) 
	{
		if(r)
		{
			$.ajax({
				type: "POST",
				url: 'archivo/eliminar_archivo',
				data: "ruta="+ruta,
				complete: function(objeto,exito){
					cargar_vista_carpeta(nomvista,ruta_origen,codigo);
				},
				error: function(objeto, quepaso, otroobj){
					jAlert("Error al ingresar/modificar: "+quepaso);
				}
			});
		}
	});
}
function popup_opcion_archivo(filename, capa)
{
	var toLoad = "archivo_controller/popup_opcion_archivo";
	$('#dialog'+capa).load(toLoad, {filename:filename, capa:capa},function (){
		if(!(/android/i.test(navigator.userAgent.toLowerCase())))
			$('#dialog'+capa).dialog('option','width','400');
		$('#dialog'+capa).dialog('option','height','250');
		$('#dialog'+capa).dialog('open');
	});
}
function bar_servicios()
{
	if($("#val_bar_srv").val() == '1')
	{
		$("#val_bar_srv").val('0');
		$("#css_bar_srv").removeClass('cabecera_flecha_abajo');
		$("#css_bar_srv").addClass('cabecera_flecha_adelante');
		$("#id_submodulo").removeClass('class_titulo_menu2');
		$("#id_submodulo").addClass('class_titulo_menu');
		$(".scroll").animate({height:"75%"},400);
	}
	else
	{
		$("#val_bar_srv").val('1');
		$("#css_bar_srv").removeClass('cabecera_flecha_adelante');
		$("#css_bar_srv").addClass('cabecera_flecha_abajo');
		$("#id_submodulo").removeClass('class_titulo_menu');
		$("#id_submodulo").addClass('class_titulo_menu2');
		$(".scroll").animate({height:"60%"},400);
	}
	$("#box_servicios").slideToggle(400);
}
