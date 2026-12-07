<?php
require_once __DIR__ . "/config/conexion.php";

if (!usuario_logueado()) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT nombre, correo, telefono, direccion FROM usuarios WHERE id = ? LIMIT 1");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch();

$mensaje = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $telefono  = trim($_POST['telefono'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');

    if ($nombre === '') {
        $error = "El nombre no puede estar vacío.";
    } else {
        $upd = $pdo->prepare("UPDATE usuarios SET nombre = ?, telefono = ?, direccion = ? WHERE id = ?");
        $upd->execute([$nombre, $telefono, $direccion, $_SESSION['usuario_id']]);

        $_SESSION['usuario_nombre'] = $nombre;
        $usuario['nombre'] = $nombre;
        $usuario['telefono'] = $telefono;
        $usuario['direccion'] = $direccion;
        $mensaje = "Datos actualizados correctamente en la base de datos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPORT WEAR — Editar Perfil</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-frame">
    <header class="app-header">
        <div style="display:flex; align-items:center; gap:10px;">
            <a href="perfil.php" class="btn-back">‹</a>
            <strong style="font-size:15px;">Editar Perfil</strong>
        </div>
    </header>

    <div class="section-pad">
        <?php if ($mensaje !== ""): ?>
            <div class="alert alert-ok"><?= esc($mensaje) ?></div>
        <?php endif; ?>
        <?php if ($error !== ""): ?>
            <div class="alert alert-error"><?= esc($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="editar-perfil.php" class="surface-card">
            <div class="form-group">
                <label class="form-label" for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" class="form-control" style="background:var(--blanco);" value="<?= esc($usuario['nombre']) ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Correo electrónico</label>
                <input type="text" class="form-control" value="<?= esc($usuario['correo']) ?>" disabled>
            </div>

            <div class="form-group">
                <label class="form-label" for="telefono">Teléfono celular</label>
                <input type="text" id="telefono" name="telefono" class="form-control" style="background:var(--blanco);" value="<?= esc($usuario['telefono'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="direccion">Dirección de entrega</label>
                <input type="text" id="direccion" name="direccion" class="form-control" style="background:var(--blanco);" value="<?= esc($usuario['direccion'] ?? '') ?>">
            </div>

            <button type="submit" class="btn btn-primary">Guardar cambios</button>
        </form>
    </div>

    <?php include __DIR__ . "/includes/nav.php"; ?>
</div>
</body>
</html>