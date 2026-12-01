<?php
// =============================================
//  Archivo de conexión y configuración general
// =============================================
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Que el navegador no guarde copias de las páginas: así, después de cerrar
// sesión, el botón "Atrás" no puede mostrar páginas de la sesión anterior.
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Datos de conexión (por defecto en XAMPP el usuario es root sin contraseña)
$servidor   = "localhost";
$usuario_bd = "root";
$clave_bd   = "";
$nombre_bd  = "academia_db";

$conexion = mysqli_connect($servidor, $usuario_bd, $clave_bd, $nombre_bd);

if (!$conexion) {
    die("<h3 style='font-family:sans-serif;color:#b91c1c'>Error de conexión a la base de datos: "
        . mysqli_connect_error()
        . "<br><small>Verifica que MySQL esté encendido en XAMPP y que importaste database/academia_db.sql</small></h3>");
}
mysqli_set_charset($conexion, "utf8mb4");

// Ruta base del proyecto (nombre de la carpeta dentro de htdocs)
define('BASE_URL', '/academia/');

// Nombre de la academia
define('NOMBRE_ACADEMIA', 'EduPlus Academia');

// Nota mínima para aprobar un examen (sobre 100)
define('NOTA_APROBATORIA', 70);

require_once __DIR__ . '/../includes/funciones.php';
