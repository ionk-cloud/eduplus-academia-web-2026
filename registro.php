<?php
require_once 'config/conexion.php';
$titulo_pagina = 'Crear cuenta';

if (esta_logueado()) redirigir('index.php');

$errores = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre    = trim($_POST['nombre']);
    $email     = trim($_POST['email']);
    $telefono  = trim($_POST['telefono']);
    $password  = $_POST['password'];
    $password2 = $_POST['password2'];

    if (strlen($nombre) < 3) $errores[] = 'El nombre debe tener al menos 3 letras.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = 'El correo no es válido.';
    if (strlen($password) < 6) $errores[] = 'La contraseña debe tener al menos 6 caracteres.';
    if ($password != $password2) $errores[] = 'Las contraseñas no coinciden.';

    // Revisar si el correo ya existe
    $stmt = mysqli_prepare($conexion, "SELECT id FROM usuarios WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) > 0) $errores[] = 'Ya existe una cuenta con ese correo.';

    if (empty($errores)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conexion, "INSERT INTO usuarios (nombre, email, password, rol, telefono) VALUES (?, ?, ?, 'estudiante', ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $nombre, $email, $hash, $telefono);
        mysqli_stmt_execute($stmt);

        // Iniciar sesión automáticamente
        $_SESSION['usuario_id'] = mysqli_insert_id($conexion);
        $_SESSION['nombre']     = $nombre;
        $_SESSION['email']      = $email;
        $_SESSION['rol']        = 'estudiante';
        set_mensaje('success', 'Cuenta creada correctamente. ¡Ya puedes inscribirte en un curso!');
        redirigir('index.php#catalogo');
    }
}

include 'includes/header.php';
?>

<div class="card caja-login shadow">
    <div class="card-body p-4">
        <h3 class="text-center mb-4"><i class="bi bi-person-plus"></i> Crear cuenta de estudiante</h3>

        <?php if ($errores): ?>
            <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errores as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nombre completo</label>
                <input type="text" name="nombre" class="form-control" required value="<?= isset($_POST['nombre']) ? e($_POST['nombre']) : '' ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>
                <input type="email" name="email" class="form-control" required value="<?= isset($_POST['email']) ? e($_POST['email']) : '' ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Teléfono (opcional)</label>
                <input type="text" name="telefono" class="form-control" value="<?= isset($_POST['telefono']) ? e($_POST['telefono']) : '' ?>">
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" required minlength="6">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Repetir contraseña</label>
                    <input type="password" name="password2" class="form-control" required minlength="6">
                </div>
            </div>
            <button class="btn btn-primary w-100">Registrarme</button>
        </form>
        <p class="text-center mt-3 mb-0 small">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
