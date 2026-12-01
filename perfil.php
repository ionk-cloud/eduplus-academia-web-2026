<?php
// Ver y editar perfil del usuario
require_once 'config/conexion.php';
requiere_rol();
$titulo_pagina = 'Mi perfil';
$uid = (int)$_SESSION['usuario_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre   = trim($_POST['nombre']);
    $telefono = trim($_POST['telefono']);

    if (strlen($nombre) < 3) {
        set_mensaje('danger', 'El nombre debe tener al menos 3 letras.');
    } else {
        $stmt = mysqli_prepare($conexion, "UPDATE usuarios SET nombre = ?, telefono = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssi", $nombre, $telefono, $uid);
        mysqli_stmt_execute($stmt);
        $_SESSION['nombre'] = $nombre;

        // Cambio de contraseña (opcional)
        if (!empty($_POST['nueva'])) {
            if (strlen($_POST['nueva']) < 6) {
                set_mensaje('warning', 'Datos guardados, pero la nueva contraseña debe tener al menos 6 caracteres.');
                redirigir('perfil.php');
            }
            $hash = password_hash($_POST['nueva'], PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conexion, "UPDATE usuarios SET password = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "si", $hash, $uid);
            mysqli_stmt_execute($stmt);
        }
        set_mensaje('success', 'Perfil actualizado correctamente.');
    }
    redirigir('perfil.php');
}

$r = mysqli_query($conexion, "SELECT * FROM usuarios WHERE id = $uid");
$u = mysqli_fetch_assoc($r);

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="avatar" style="width:70px;height:70px;font-size:2rem;background:var(--primario);color:#fff;"><?= e(mb_strtoupper(mb_substr($u['nombre'], 0, 1))) ?></span>
                    <div>
                        <h3 class="mb-0"><?= e($u['nombre']) ?></h3>
                        <span class="badge <?= $u['rol'] == 'admin' ? 'bg-danger' : 'bg-primary' ?>"><?= $u['rol'] == 'admin' ? 'Administrador' : 'Estudiante' ?></span>
                        <small class="text-muted ms-2">Miembro desde <?= fecha_corta($u['fecha_registro']) ?></small>
                    </div>
                </div>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre completo</label>
                            <input type="text" name="nombre" class="form-control" value="<?= e($u['nombre']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Correo (no se puede cambiar)</label>
                            <input type="email" class="form-control" value="<?= e($u['email']) ?>" disabled>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" class="form-control" value="<?= e($u['telefono']) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nueva contraseña (dejar vacío para no cambiar)</label>
                            <input type="password" name="nueva" class="form-control" minlength="6">
                        </div>
                    </div>
                    <button class="btn btn-primary"><i class="bi bi-save"></i> Guardar cambios</button>
                    <?php if ($u['rol'] == 'estudiante'): ?>
                        <a href="historial.php" class="btn btn-outline-warning"><i class="bi bi-award"></i> Mis certificados</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
