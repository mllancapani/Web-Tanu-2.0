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

function abrir_modal_nuevo_modulo()
{
	$('#wait-indicator').show();
	$('#modal_modulo_contenido').load("ModulesController/agregar_modulo", {}, function () {
		$('#wait-indicator').hide();
		$('#modal_modulo').removeClass('hidden').addClass('flex');
		previsualizar_icono();
	});
}

function abrir_modal_editar_modulo(module_id)
{
	$('#wait-indicator').show();
	$('#modal_modulo_contenido').load("ModulesController/editar_modulo", { module_id: module_id }, function () {
		$('#wait-indicator').hide();
		$('#modal_modulo').removeClass('hidden').addClass('flex');
		previsualizar_icono();
	});
}

function cerrar_modal_modulo()
{
	$('#modal_modulo').addClass('hidden').removeClass('flex');
	$('#modal_modulo_contenido').empty();
}

function previsualizar_icono()
{
	var archivo = $('#f_image_file').val();

	if (archivo) {
		$('#f_icono_preview').attr('src', 'assets/images/module_images/' + archivo);
		$('#f_icono_preview_generico').addClass('hidden');
	} else {
		$('#f_icono_preview').removeClass('hidden').attr('src', '');
		$('#f_icono_preview').addClass('hidden');
		$('#f_icono_preview_generico').removeClass('hidden');
	}
}

function guardar_modulo(event)
{
	event.preventDefault();

	$('#wait-indicator').show();

	$.ajax({
		url: 'ModulesController/guardar_modulo',
		method: 'POST',
		data: $('#form_modulo').serialize(),
		dataType: 'json',
		success: function (resp) {
			$('#wait-indicator').hide();
			if (resp.status == 1) {
				cerrar_modal_modulo();
				load_list_modules();
				Swal.fire({ icon: 'success', title: resp.message, timer: 1800, showConfirmButton: false });
			} else {
				Swal.fire({ icon: 'error', title: 'No se pudo guardar', text: resp.message });
			}
		},
		error: function () {
			$('#wait-indicator').hide();
			Swal.fire({ icon: 'error', title: 'Error inesperado', text: 'No se pudo comunicar con el servidor.' });
		}
	});

	return false;
}

function cambiar_estado_modulo(module_id, estado)
{
	var titulo = estado == '1' ? '¿Activar este módulo?' : '¿Desactivar este módulo?';

	Swal.fire({
		icon: 'question',
		title: titulo,
		showCancelButton: true,
		confirmButtonText: 'Sí, continuar',
		cancelButtonText: 'Cancelar'
	}).then(function (result) {
		if (!result.isConfirmed) return;

		$('#wait-indicator').show();
		$.ajax({
			url: 'ModulesController/cambiar_estado_modulo',
			method: 'POST',
			data: { module_id: module_id, estado: estado },
			dataType: 'json',
			success: function (resp) {
				$('#wait-indicator').hide();
				if (resp.status == 1) {
					load_list_modules();
					Swal.fire({ icon: 'success', title: resp.message, timer: 1500, showConfirmButton: false });
				} else {
					Swal.fire({ icon: 'error', title: 'No se pudo actualizar', text: resp.message });
				}
			}
		});
	});
}

function eliminar_modulo(module_id)
{
	Swal.fire({
		icon: 'warning',
		title: '¿Eliminar este módulo?',
		text: 'Se eliminará también su menú y las asignaciones a usuarios. Esta acción no se puede deshacer.',
		showCancelButton: true,
		confirmButtonText: 'Sí, eliminar',
		cancelButtonText: 'Cancelar',
		confirmButtonColor: '#e11d48'
	}).then(function (result) {
		if (!result.isConfirmed) return;

		$('#wait-indicator').show();
		$.ajax({
			url: 'ModulesController/eliminar_modulo',
			method: 'POST',
			data: { module_id: module_id },
			dataType: 'json',
			success: function (resp) {
				$('#wait-indicator').hide();
				if (resp.status == 1) {
					load_list_modules();
					Swal.fire({ icon: 'success', title: resp.message, timer: 1500, showConfirmButton: false });
				} else {
					Swal.fire({ icon: 'error', title: 'No se pudo eliminar', text: resp.message });
				}
			}
		});
	});
}