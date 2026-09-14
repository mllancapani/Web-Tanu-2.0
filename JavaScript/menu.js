function cargar_popup_submodulos(id_modulo)
{
	$('#sidebar').load("menu_controller/submodulos", {id_modulo:id_modulo});
}
function abrir_popup_submodulo()
{
	console.log("SIDE");
	$('#sidebar').toggleClass("show");
}
function cargar_popup_menu(codigo, titulo, e) {
  cerrar_menu();

  $('#normal').bind("contextmenu", function(e) {
    return false;
  });

  $('#tr_menu_' + codigo).addClass("seleccionado");

  var posX = e.clientX;
  var posY = e.clientY;

  //jAlert("X:" + posX);
  //jAlert("Y:" + posY);

  $('#accordian').load("menu_controller/menu", { codigo: codigo, titulo: titulo }, function() {
    var menuWidth = $('#accordian').outerWidth();
    var contentHeight = $('#accordian').find('.content').outerHeight(); // Ajusta '.content' según tu estructura de menú

    // Verificar si el menú se saldría de la pantalla en la parte superior
   /* if (posY - contentHeight < 0) {
      posY = 0;
    } else {
      posY -= contentHeight;
    }*/
    posY = posY - 100;

    // Verificar si el menú se saldría de la pantalla en el lado derecho
    if (posX + menuWidth > $(window).width()) {
      posX = $(window).width() - menuWidth;
    }
    //jAlert("X:" + posX);
    //jAlert("Y:" + posY);

    $('#accordian').css({
      display: "block",
      left: posX,
      top: posY,
      height: contentHeight + 'px' // Ajusta la altura del menú según el contenido
    });

    $('#accordian').toggleClass("show");
  });
}



function abrir_vista(nomvista,contenido,codigo,cod_vista)
{
	var toLoad = nomvista;
	$('#popup_funciones').dialog('close');
	$('#loading').show();
	$('#'+contenido).load(toLoad, {codigo:codigo,cod_vista:cod_vista}, function (){ 
		$('#loading').hide();
	});
}
function abrir_popup(nomvista,capa,codigo,cod_vista)
{
	var toLoad = nomvista;
	$('#tr_menu_'+codigo).removeClass("seleccionado");
	$('#loading').show();
	$("#dialog"+capa).load(toLoad, {codigo:codigo,cod_vista:cod_vista}, function(){
		$('#dialog'+capa).css('min-width','300');
		$('#popup_funciones').dialog('close');
		if(!(/android/i.test(navigator.userAgent.toLowerCase())))
			$('#dialog'+capa).dialog('option','width','auto');
		else
			$('#dialog'+capa).dialog('option','width','94%');
		$('#dialog'+capa).dialog('option','position','center');
		$('#dialog'+capa).dialog('open');
		$('#loading').hide();
	});
}
function abrir_popup_head(nomvista,ancho,alto,codigo,cod_vista)
{
	var toLoad = nomvista;
	$('#loading').show();
	$("#dialog1").load(toLoad, {codigo:codigo,cod_vista:cod_vista}, function(){
		$('#popup_funciones').dialog('close');
		$('#dialog1').css('min-width','300');
		if(!(/android/i.test(navigator.userAgent.toLowerCase())))
			$('#dialog1').dialog('option','width','auto');
		else
			$('#dialog1').dialog('option','width','94%');
		$('#dialog1').dialog('open');
		$('#loading').hide();
	});
}
function cargar_submodulo(nomvista,codigo,nom_submodulo)
{
	$('#vista_ini').val(nomvista);
	$('#id_submodulo_ini').val(codigo);
	$('#id_submodulo').html(nom_submodulo);
	$('#loading').show();
	$('#base_submodulo').load(nomvista, {codigo:codigo}, function (){ 
		$('#loading').hide();
	});
}
function recargar_submodulo()
{
	var nomvista = $('#vista_ini').val();
	var codigo = $('#id_submodulo_ini').val();
	$('#loading').show();
	$('#base_submodulo').load(nomvista, {codigo:codigo}, function (){ 
		$('#loading').hide();
	});
}
function cerrar_menu(codigo)
{
	$("[id*=tr_menu_]").each(function() 
	{
		$(this).removeClass("seleccionado");
	});
	$('#popup_funciones').dialog('close');
}
