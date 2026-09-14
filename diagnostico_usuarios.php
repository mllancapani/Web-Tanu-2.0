<?php
// diagnostico_usuarios.php — herramienta de diagnóstico temporal para el módulo Usuarios.
// Solo lee (DESCRIBE / SELECT), no modifica nada. Bórralo cuando terminemos.
include("models/db/cnt_localhost.php");

header('Content-Type: text/plain; charset=utf-8');

$conn = mysqli_connect(TFW_DB_SERVER, TFW_DB_USER, TFW_DB_PASSWORD);
if (!$conn) {
	die("No se pudo conectar al servidor MySQL: " . mysqli_connect_error());
}
if (!mysqli_select_db($conn, TFW_DB_NAME)) {
	die("No se pudo seleccionar la base '" . TFW_DB_NAME . "': " . mysqli_error($conn));
}

echo "Conectado a la base: " . TFW_DB_NAME . "\n\n";

function describe($conn, $tabla)
{
	echo "=== Estructura de $tabla ===\n";
	$r = mysqli_query($conn, "DESCRIBE `$tabla`");
	if (!$r) {
		echo "ERROR: " . mysqli_error($conn) . "\n\n";
		return;
	}
	while ($f = mysqli_fetch_assoc($r)) {
		echo $f['Field'] . " (" . $f['Type'] . ")" . ($f['Key'] == 'PRI' ? ' [PK]' : '') . "\n";
	}
	echo "\n";
}

describe($conn, 'base_users');
describe($conn, 'user_data');

echo "=== Conteo de filas ===\n";
foreach (['base_users', 'user_data'] as $t) {
	$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM `$t`");
	if ($r) {
		$row = mysqli_fetch_assoc($r);
		echo "$t: " . $row['c'] . " filas\n";
	} else {
		echo "$t: ERROR " . mysqli_error($conn) . "\n";
	}
}
echo "\n";

echo "=== Contenido crudo de base_users (primeras 20 filas) ===\n";
$r = mysqli_query($conn, "SELECT * FROM base_users LIMIT 20");
if (!$r) {
	echo "ERROR: " . mysqli_error($conn) . "\n";
} else {
	while ($row = mysqli_fetch_assoc($r)) {
		print_r($row);
	}
}
echo "\n";

echo "=== Contenido crudo de user_data (primeras 20 filas) ===\n";
$r = mysqli_query($conn, "SELECT * FROM user_data LIMIT 20");
if (!$r) {
	echo "ERROR: " . mysqli_error($conn) . "\n";
} else {
	while ($row = mysqli_fetch_assoc($r)) {
		print_r($row);
	}
}
echo "\n";

echo "=== Probando la consulta real de Users::users_list() ===\n";
$sql = "SELECT 	bu.user_id,
					bu.username,
					bu.active_account,
					bu.master,
					ud.rut,
					ud.nombres,
					ud.apellido_paterno,
					ud.apellido_materno
			FROM user_data ud
			INNER JOIN base_users bu ON bu.user_id = ud.user_id
			WHERE 1 = 1
			 AND bu.active_account IN ('1','0')
			ORDER BY bu.active_account DESC, ud.nombres, ud.apellido_paterno;";
$r = mysqli_query($conn, $sql);
if (!$r) {
	echo "ERROR EN LA CONSULTA: " . mysqli_error($conn) . "\n";
	echo "SQL:\n$sql\n";
} else {
	echo "OK, filas devueltas: " . mysqli_num_rows($r) . "\n";
	while ($row = mysqli_fetch_assoc($r)) {
		print_r($row);
	}
}

mysqli_close($conn);
?>
