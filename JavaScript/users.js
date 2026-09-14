function load_list_users(texto, estados)
{
	if (typeof texto === 'undefined') texto = $('#usr_buscar').length ? $('#usr_buscar').val() : '';
	if (typeof estados === 'undefined') estados = $('#usr_filtro_estado').length ? $('#usr_filtro_estado').val() : '1,0';

	$('#wait-indicator').show();
	$('#listado_usuarios').load("UsersController/load_list_users", { texto: texto, estados: estados }, function () {
		$('#wait-indicator').hide();
	});
}

function buscar_usuarios()
{
	load_list_users($('#usr_buscar').val(), $('#usr_filtro_estado').val());
}

function abrir_modal_nuevo()
{
	$('#wait-indicator').show();
	$('#modal_usuario_contenido').load("UsersController/agregar_usuario", {}, function () {
		$('#wait-indicator').hide();
		$('#modal_usuario').removeClass('hidden').addClass('flex');
	});
}

function abrir_modal_editar(user_id)
{
	$('#wait-indicator').show();
	$('#modal_usuario_contenido').load("UsersController/editar_usuario", { user_id: user_id }, function () {
		$('#wait-indicator').hide();
		$('#modal_usuario').removeClass('hidden').addClass('flex');
	});
}

function cerrar_modal_usuario()
{
	$('#modal_usuario').addClass('hidden').removeClass('flex');
	$('#modal_usuario_contenido').empty();
}

function verificar_username_disponible()
{
	var username = $('#f_username').val();
	var user_id = $('#f_user_id').val();

	if (!username) {
		$('#f_username_msg').text('');
		return;
	}

	$.ajax({
		url: 'UsersController/verificar_username',
		method: 'POST',
		data: { username: username, user_id: user_id },
		dataType: 'json',
		success: function (resp) {
			if (resp.disponible == 1) {
				$('#f_username_msg').removeClass('text-rose-600').addClass('text-emerald-600').text('Nombre de usuario disponible.');
			} else {
				$('#f_username_msg').removeClass('text-emerald-600').addClass('text-rose-600').text('Ese nombre de usuario ya está en uso.');
			}
		}
	});
}

function guardar_usuario(event)
{
	event.preventDefault();

	$('#wait-indicator').show();

	$.ajax({
		url: 'UsersController/guardar_usuario',
		method: 'POST',
		data: $('#form_usuario').serialize(),
		dataType: 'json',
		success: function (resp) {
			$('#wait-indicator').hide();
			if (resp.status == 1) {
				cerrar_modal_usuario();
				buscar_usuarios();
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

function cambiar_estado(user_id, estado)
{
	var titulo = estado == '1' ? '¿Activar este usuario?' : '¿Desactivar este usuario?';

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
			url: 'UsersController/cambiar_estado_usuario',
			method: 'POST',
			data: { user_id: user_id, estado: estado },
			dataType: 'json',
			success: function (resp) {
				$('#wait-indicator').hide();
				if (resp.status == 1) {
					buscar_usuarios();
					Swal.fire({ icon: 'success', title: resp.message, timer: 1500, showConfirmButton: false });
				} else {
					Swal.fire({ icon: 'error', title: 'No se pudo actualizar', text: resp.message });
				}
			}
		});
	});
}

function eliminar_usuario(user_id)
{
	Swal.fire({
		icon: 'warning',
		title: '¿Eliminar este usuario?',
		text: 'Podrás reactivarlo después desde el filtro "Eliminados".',
		showCancelButton: true,
		confirmButtonText: 'Sí, eliminar',
		cancelButtonText: 'Cancelar',
		confirmButtonColor: '#e11d48'
	}).then(function (result) {
		if (!result.isConfirmed) return;

		$('#wait-indicator').show();
		$.ajax({
			url: 'UsersController/eliminar_usuario',
			method: 'POST',
			data: { user_id: user_id },
			dataType: 'json',
			success: function (resp) {
				$('#wait-indicator').hide();
				if (resp.status == 1) {
					buscar_usuarios();
					Swal.fire({ icon: 'success', title: resp.message, timer: 1500, showConfirmButton: false });
				} else {
					Swal.fire({ icon: 'error', title: 'No se pudo eliminar', text: resp.message });
				}
			}
		});
	});
}

function resetear_password(user_id)
{
	Swal.fire({
		icon: 'question',
		title: 'Nueva contraseña',
		input: 'password',
		inputPlaceholder: 'Mínimo 4 caracteres',
		showCancelButton: true,
		confirmButtonText: 'Guardar',
		cancelButtonText: 'Cancelar',
		inputValidator: function (value) {
			if (!value || value.length < 4) {
				return 'La contraseña debe tener al menos 4 caracteres';
			}
		}
	}).then(function (result) {
		if (!result.isConfirmed) return;

		$('#wait-indicator').show();
		$.ajax({
			url: 'UsersController/resetear_password_usuario',
			method: 'POST',
			data: { user_id: user_id, password: result.value },
			dataType: 'json',
			success: function (resp) {
				$('#wait-indicator').hide();
				if (resp.status == 1) {
					Swal.fire({ icon: 'success', title: resp.message, timer: 1500, showConfirmButton: false });
				} else {
					Swal.fire({ icon: 'error', title: 'No se pudo actualizar', text: resp.message });
				}
			}
		});
	});
}
