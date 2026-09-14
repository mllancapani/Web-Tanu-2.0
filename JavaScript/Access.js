$(function () {
	$("#wait-indicator").hide();
});
function cerrar_programa() {
	window.close();
}
function validar_usuario() {
	var usuario = $("#usuario").val();
	var passwd = $("#passwd").val();;
	$('#wait-indicator').show();
	if (usuario == '' || usuario == 'Ingresa tu usuario') {
		jAlert("No se ingreso nombre de usuario");
		$('#wait-indicator').hide();
		return false;
	}
	if (passwd == '') {
		jAlert("No se ingreso contraseña");
		$('#wait-indicator').hide();
		return false;
	}
	$.ajax({
		type: "POST",
		url: "AccessController/validar_datos",
		data: { usuario: usuario, passwd: passwd },
		dataType: "json", // Indica que esperas JSON
		complete: function (objeto, exito) {
		},
		success: function (response) {
			/*var temp = data.split("salida=");
			var salida = parseInt(temp[1]);
			switch (salida)
			{
				case 1	:	cargar_home(0);
							break;
				case 2	:	jAlert("Cuenta inactiva, contactese con el administrador del sistema");
							$('#loading_index').hide();
							return false;
				case 3	:	jAlert("Usuario/contraseña incorrectos, después de varios intentos, se desactivará la cuenta");
							$('#loading_index').hide();
							return false;
				case 4	:	jAlert("Usuario/contraseña incorrectos");
							$('#loading_index').hide();
							return false;
				default	:	jAlert("Usuario/contraseña incorrectos");
							$('#loading_index').hide();
							return false;
			}*/
			$('#wait-indicator').hide();
			switch (response.status) {
				case 1:
					load_home(0);
					break;
				case 2:
					jAlert(response.message);
					break;
				case 3:
					jAlert(response.message);
					break;
				case 4:
					jAlert(response.message);
					break;
				default:
					jAlert("Error desconocido");
			}
		},
		error: function (objeto, quepaso, otroobj) {
			jAlert("ERROR - Description: " + quepaso);
		}
	});
}
function recargar_sesion(id_modulo) {
	$.ajax({
		type: "POST",
		url: "AccessController/sesion_activa",
		complete: function (objeto, exito) {
		},
		success: function (data) {
			var temp = data.split("activa=");
			var activa = parseInt(temp[1]);
			if (activa == 1)
				load_home(id_modulo);
			else
				cargar_login();
		},
		error: function (objeto, quepaso, otroobj) {
			jAlert("Error al ingresar/modificar: " + quepaso);
		}
	});

}

function cargar_login() {
	$('#base_inedex').load("AccessController/login");
}
function salir_del_home() {
	jConfirm("Esta seguro que desea salir de TANU S.G.??", null,
		function (r) {
			if (r) {
				$('#wait-indicator').show();
				$.ajax({
					type: "POST",
					url: "AccessController/romper_sesion",
					complete: function (objeto, exito) {
					},
					success: function (data) {
						cargar_login();
					},
					error: function (objeto, quepaso, otroobj) {
						jAlert("Error al ingresar/modificar: " + quepaso);
					}
				});
			}
		});
}
function out() {
	Swal.fire({
		title: '¿Estás seguro que deseas salir de la aplicacion T.A.N.U.?',
		text: 'Saldrá de la aplicación.',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonText: 'Sí, salir.',
		cancelButtonText: 'Cancelar'
	}).then((result) => {
		if (result.isConfirmed) {

			$.ajax({
				type: "POST",
				url: "AccessController/romper_sesion",
				complete: function (objeto, exito) {
				},
				success: function (data) {
					Swal.fire('Adios!', 'Vuelve pronto.', 'success');
					cargar_login();
				},
				error: function (objeto, quepaso, otroobj) {
					jAlert("Error al ingresar/modificar: " + quepaso);
				}
			});
		}
		else {
			setTimeout(() => {
				Swal.fire('¡No ha salido!', 'No saldrá.', 'success');
			});
		}
	});
}
function salir_del_home_sweet_alert() {
	// Icono de éxito
	/*Swal.fire({
		title: '¡Éxito!',
		text: 'Tu operación se realizó correctamente.',
		icon: 'success',
		confirmButtonText: 'Perfecto'
	});

	// Icono de advertencia
	Swal.fire({
		title: 'Advertencia',
		text: '¿Estás seguro de continuar?',
		icon: 'warning',
		confirmButtonText: 'Sí',
		cancelButtonText: 'No',
		showCancelButton: true
	});

	// Icono de error
	Swal.fire({
		title: 'Error',
		text: 'Ocurrió un problema inesperado.',
		icon: 'error',
		confirmButtonText: 'Reintentar'
	});

	// Icono de pregunta
	Swal.fire({
		title: '¿Estás seguro?',
		text: 'Esto no se puede deshacer.',
		icon: 'question',
		confirmButtonText: 'Sí, adelante',
		cancelButtonText: 'Cancelar',
		showCancelButton: true
	});

	//Con entrada de datos
	Swal.fire({
		title: 'Introduce tu nombre',
		input: 'text',
		inputPlaceholder: 'Escribe aquí...',
		confirmButtonText: 'Guardar',
		showCancelButton: true
	}).then((result) => {
		if (result.isConfirmed) {
			Swal.fire(`¡Hola, ${result.value}!`);
		}
	});

	//Con temporizador
	Swal.fire({
		title: 'Cargando...',
		text: 'Esta alerta se cerrará automáticamente.',
		timer: 3000, // Tiempo en milisegundos
		timerProgressBar: true,
		showConfirmButton: false
	});*/

	//Con resultado
	/*Swal.fire({
		title: '¿Qué quieres hacer?',
		showDenyButton: true,
		showCancelButton: true,
		confirmButtonText: 'Aceptar',
		denyButtonText: 'Rechazar',
		cancelButtonText: 'Cancelar'
	}).then((result) => {
		if (result.isConfirmed) {
			Swal.fire('Aceptaste', '', 'success');
		} else if (result.isDenied) {
			Swal.fire('Rechazaste', '', 'info');
		}
	});*/

	//Confirmacion
	Swal.fire({
		title: '¿Estás seguro?',
		text: 'No podrás revertir esto.',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonText: 'Sí, eliminar',
		cancelButtonText: 'Cancelar'
	}).then((result) => {
		if (result.isConfirmed) {
			Swal.fire('¡Eliminado!', 'Tu archivo ha sido eliminado.', 'success');
		}
	});


	/*//Con loader mientras se resueve
	Swal.fire({
		title: 'Cargando...',
		text: 'Por favor, espera.',
		allowOutsideClick: false,
		didOpen: () => {
			Swal.showLoading();
		}
	});

	// Simular operación con un temporizador
	setTimeout(() => {
		Swal.fire('¡Listo!', 'La operación se completó con éxito.', 'success');
	}, 3000);*/

	/**********************************
	 * jConfirm("Esta seguro que desea salir de smart place??",null, 
	function(r) 
	{
		if(r)
		{
			$('#loading').show();
			$.ajax({
				type: "POST",
				url: "acceso_controller/romper_sesion",
				complete: function(objeto,exito){
				},
				success: function(data)
				{
					cargar_login();
				},
				error: function(objeto, quepaso, otroobj){
					jAlert("Error al ingresar/modificar: "+quepaso);
				}
			});
		}
	});
	************************************/



}
function salir_directo() {
	$('#wait-indicator').show();
	$.ajax({
		type: "POST",
		url: "AccessController/romper_sesion",
		complete: function (objeto, exito) {
		},
		success: function (data) {
			cargar_login();
		},
		error: function (objeto, quepaso, otroobj) {
			jAlert("Error al ingresar/modificar: " + quepaso);
		}
	});
}
function cargar_ayuda_app() {
	$("#dialog_ayuda_app").load('AccessController/ayuda_app', function () {
		$('#dialog_ayuda_app').dialog({ open });
	});
}
function cargar_popup_ayuda_app() {
	$('#dialog_ayuda_app').dialog({ close });
}

/* ----------------------COGNI------------------------*/

function load_home(id_modulo) {
	flag_dash = 1;
	$('#wait-indicator').show();
	$('#base_inedex').addClass('body2');

	$('#base_inedex').load("AccessController/home", { id_modulo: id_modulo }, function () {
		$('#wait-indicator').hide();
		$('#box_servicios').hide();
	});
}

function ventana_vivo() {
	var toLoad = 'AccessController/ventana_vivo';
	$("#DialogBox").load(toLoad, {}, function () {
		$('#DialogBox').dialog('option', 'width', '1200');
		$('#DialogBox').dialog('option', 'height', '800');
		$('#DialogBox').dialog('open');
	});
}