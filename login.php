<?php
require_once 'config/conexion.php';
$titulo_pagina = 'Iniciar sesión';

// Si ya inició sesión lo mandamos a su panel
if (es_admin()) redirigir('admin/index.php');
if (es_estudiante()) redirigir('mis_cursos.php');

$error = '';
$tipo  = isset($_POST['tipo']) ? $_POST['tipo'] : (isset($_GET['tipo']) ? $_GET['tipo'] : 'estudiante');
if ($tipo != 'admin') $tipo = 'estudiante';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email == '' || $password == '') {
        $error = 'Completa todos los campos.';
    } else {
        $stmt = mysqli_prepare($conexion, "SELECT id, nombre, email, password, rol FROM usuarios WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $usuario = mysqli_fetch_assoc($resultado);

        if ($usuario && password_verify($password, $usuario['password'])) {
            // Verificar que entre por el login correcto según su rol
            if ($usuario['rol'] != $tipo) {
                $error = $tipo == 'admin'
                    ? 'Esta cuenta no es de administrador. Usa el login de estudiante.'
                    : 'Esta cuenta es de administrador. Usa el login de administrador.';
            } else {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['nombre']     = $usuario['nombre'];
                $_SESSION['email']      = $usuario['email'];
                $_SESSION['rol']        = $usuario['rol'];
                set_mensaje('success', '¡Bienvenido(a), ' . $usuario['nombre'] . '!');
                if ($usuario['rol'] == 'admin') redirigir('admin/index.php');
                redirigir('mis_cursos.php');
            }
        } else {
            $error = 'Correo o contraseña incorrectos.';
        }
    }
}

include 'includes/header.php';
?>

<div class="card caja-login shadow">
    <div class="card-body p-4">
        <h3 class="text-center mb-3"><i class="bi bi-box-arrow-in-right"></i> Iniciar sesión</h3>

        <!-- Pestañas: Estudiante / Administrador -->
        <ul class="nav nav-pills nav-justified mb-4">
            <li class="nav-item">
                <a class="nav-link <?= $tipo == 'estudiante' ? 'active' : '' ?>" href="login.php?tipo=estudiante"><i class="bi bi-person"></i> Estudiante</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $tipo == 'admin' ? 'active' : '' ?>" href="login.php?tipo=admin"><i class="bi bi-shield-lock"></i> Administrador</a>
            </li>
        </ul>

        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

        <form method="POST">
            <input type="hidden" name="tipo" value="<?= e($tipo) ?>">
            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>
                <input type="email" name="email" class="form-control" required value="<?= isset($_POST['email']) ? e($_POST['email']) : '' ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100"><?= $tipo == 'admin' ? 'Entrar como administrador' : 'Entrar como estudiante' ?></button>
        </form>

        <?php if ($tipo == 'estudiante'): ?>
            <p class="text-center mt-3 mb-0 small">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
        <?php endif; ?>

        <div class="alert alert-secondary small mt-4 mb-0">
            <strong>Credenciales de prueba:</strong><br>
            <?php if ($tipo == 'admin'): ?>
                admin@academia.com / admin123
            <?php else: ?>
                estudiante@academia.com / estudiante123
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
