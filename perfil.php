<?php
require_once __DIR__ . "/config/conexion.php";

if (!usuario_logueado()) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT id, nombre, correo, telefono, direccion, fecha_registro FROM usuarios WHERE id = ? LIMIT 1");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch();

$stmtPedidos = $pdo->prepare("SELECT COUNT(*) AS total_pedidos, COALESCE(SUM(total), 0) AS gastado FROM pedidos WHERE usuario_id = ?");
$stmtPedidos->execute([$_SESSION['usuario_id']]);
$statsPedidos = $stmtPedidos->fetch();

$stmtFavs = $pdo->prepare("SELECT COUNT(*) AS total_favs FROM favoritos WHERE usuario_id = ?");
$stmtFavs->execute([$_SESSION['usuario_id']]);
$statsFavs = $stmtFavs->fetch();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPORT WEAR — Mi Perfil</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-frame">
    <header class="app-header">
        <div style="display:flex; align-items:center; gap:10px;">
            <a href="inicio.php" class="btn-back">‹</a>
            <strong style="font-size:15px;">User Profile (Mi cuenta)</strong>
        </div>
        <a href="editar-perfil.php" class="link-green">Editar</a>
    </header>

    <div class="section-pad">
        <div class="banner-card" style="padding:16px;">
            <div class="row-between">
                <div>
                    <span class="pill-badge pill-lima">★ CLIENTE PRO</span>
                    <h1 style="font-size:19px; margin-top:8px;"><?= esc($usuario['nombre']) ?></h1>
                    <p style="margin:0;"><?= esc($usuario['correo']) ?></p>
                    <?php if (!empty($usuario['telefono'])): ?>
                        <p style="margin:2px 0 0; font-size:11px;"><?= esc($usuario['telefono']) ?></p>
                    <?php endif; ?>
                </div>
                <div style="width:52px; height:52px; border-radius:50%; background:var(--lima); color:var(--verde-oscuro); font-weight:900; font-size:20px; display:flex; align-items:center; justify-content:center;">
                    <?= strtoupper(substr($usuario['nombre'], 0, 1)) ?>
                </div>
            </div>

            <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:8px; margin-top:14px; text-align:center;">
                <div style="background:rgba(255,255,255,0.1); border-radius:12px; padding:8px;">
                    <div style="font-size:16px; font-weight:900; color:var(--lima);"><?= (int)$statsPedidos['total_pedidos'] ?></div>
                    <div style="font-size:10px;">Pedidos</div>
                </div>
                <div style="background:rgba(255,255,255,0.1); border-radius:12px; padding:8px;">
                    <div style="font-size:16px; font-weight:900; color:var(--lima);"><?= (int)$statsFavs['total_favs'] ?></div>
                    <div style="font-size:10px;">Favoritos</div>
                </div>
                <div style="background:rgba(255,255,255,0.1); border-radius:12px; padding:8px;">
                    <div style="font-size:13px; font-weight:900; color:var(--lima);"><?= formatear_soles($statsPedidos['gastado']) ?></div>
                    <div style="font-size:10px;">Compras</div>
                </div>
            </div>
        </div>

        <div class="surface-card">
            <div style="font-size:12px; font-weight:800; color:var(--verde-primario); margin-bottom:4px;">📍 Dirección registrada</div>
            <div style="font-size:13px;"><?= !empty($usuario['direccion']) ? esc($usuario['direccion']) : '<span class="muted">Aún no registras una dirección de envío.</span>' ?></div>
        </div>

        <div class="surface-card" style="display:flex; flex-direction:column; gap:10px;">
            <a href="pedidos.php" class="row-between" style="text-decoration:none; color:var(--texto); padding:6px 0; border-bottom:1px solid var(--borde);">
                <span style="font-size:13px; font-weight:700;">📦 Mis pedidos</span>
                <span>›</span>
            </a>
            <a href="favoritos.php" class="row-between" style="text-decoration:none; color:var(--texto); padding:6px 0; border-bottom:1px solid var(--borde);">
                <span style="font-size:13px; font-weight:700;">💚 Mis favoritos</span>
                <span>›</span>
            </a>
            <a href="editar-perfil.php" class="row-between" style="text-decoration:none; color:var(--texto); padding:6px 0; border-bottom:1px solid var(--borde);">
                <span style="font-size:13px; font-weight:700;">✏️ Editar datos y dirección</span>
                <span>›</span>
            </a>
            <a href="logout.php" class="row-between" style="text-decoration:none; color:var(--error-txt); padding:6px 0;">
                <span style="font-size:13px; font-weight:800;">🚪 Cerrar sesión</span>
                <span>›</span>
            </a>
        </div>
    </div>

    <?php include __DIR__ . "/includes/nav.php"; ?>
</div>
</body>
</html>