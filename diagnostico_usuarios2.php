<?php
// diagnostico_usuarios2.php — segunda pasada: prueba las MISMAS clases que usa la app
// (CBaseDatos + Users), no mysqli directo, para aislar si el problema está en el
// wrapper/framework en vez de en la base de datos. Solo lectura. Bórralo después.

session_start();

header('Content-Type: text/plain; charset=utf-8');

echo "=== Sesión actual ===\n";
echo "USER_ID en sesión: " . (isset($_SESSION['USER_ID']) ? $_SESSION['USER_ID'] : '(no está seteado)') . "\n\n";

include("models/db/cnt_localhost.php");
include("models/users.php");

$objUsu = new Users();

echo "=== Users::users_list('', '1,0') a través de CBaseDatos ===\n";
$resultado = $objUsu->users_list('', '1,0');
echo "Tipo de dato devuelto: " . gettype($resultado) . "\n";
echo "var_dump completo:\n";
var_dump($resultado);
echo "\n";

echo "=== Users::users_list() con estados vacío (sin filtro) ===\n";
$resultado2 = $objUsu->users_list('', '');
echo "Tipo de dato devuelto: " . gettype($resultado2) . "\n";
var_dump($resultado2);
echo "\n";

echo "=== is_master del usuario en sesión (si hay) ===\n";
if (isset($_SESSION['USER_ID'])) {
	echo "is_master: " . $objUsu->is_master($_SESSION['USER_ID']) . "\n";
} else {
	echo "(no aplica, no hay sesión activa)\n";
}
?>
