<?php
require_once __DIR__ . "/config/conexion.php";

if (!usuario_logueado()) {
    header("Location: login.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = ? AND usuario_id = ? LIMIT 1");
$stmt->execute([$id, $_SESSION['usuario_id']]);
$pedido = $stmt->fetch();

if (!$pedido) {
    header("Location: pedidos.php");
    exit;
}

$stmtDet = $pdo->prepare("SELECT d.*, p.nombre, p.imagen
                        FROM detalle_pedido d
                        INNER JOIN productos p ON d.producto_id = p.id
                        WHERE d.pedido_id = ?");
$stmtDet->execute([$pedido['id']]);
$detalles = $stmtDet->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPORT WEAR — Detalle de Pedido</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-frame">
    <header class="app-header">
        <div style="display:flex; align-items:center; gap:10px;">
            <a href="pedidos.php" class="btn-back">‹</a>
            <strong style="font-size:15px;">Detalle #<?= esc($pedido['codigo_pedido']) ?></strong>
        </div>
        <span class="pill-badge pill-lima"><?= esc($pedido['estado']) ?></span>
    </header>

    <div class="section-pad">
        <div class="surface-card">
            <div class="muted" style="font-size:11px;">Fecha: <?= esc($pedido['fecha_pedido']) ?></div>
            <div style="font-size:13px; font-weight:700; margin:6px 0;">📍 <?= esc($pedido['direccion_envio']) ?></div>
            <div class="row-between" style="margin-top:8px;">
                <span class="muted">Pago: <?= esc($pedido['metodo_pago']) ?></span>
                <span class="product-price" style="font-size:17px;"><?= formatear_soles($pedido['total']) ?></span>
            </div>
        </div>

        <div class="surface-card">
            <strong style="font-size:13px; display:block; margin-bottom:10px;">Artículos del pedido</strong>
            <?php foreach ($detalles as $d): ?>
                <div style="display:flex; gap:10px; align-items:center; padding:8px 0; border-bottom:1px solid var(--borde);">
                    <div class="product-img-wrap" style="width:56px; height:56px; flex-shrink:0; margin:0;">
                        <img src="img/<?= esc($d['imagen']) ?>" alt="<?= esc($d['nombre']) ?>" onerror="this.style.display='none'; this.parentElement.innerHTML='⚽';">
                    </div>
                    <div style="flex:1;">
                        <strong style="font-size:13px;"><?= esc($d['nombre']) ?></strong>
                        <div class="muted" style="font-size:11px;">Talla: <?= esc($d['talla']) ?> · Cant: <?= (int)$d['cantidad'] ?></div>
                    </div>
                    <strong style="font-size:13px;"><?= formatear_soles(((float)$d['precio_unitario']) * ((int)$d['cantidad'])) ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php include __DIR__ . "/includes/nav.php"; ?>
</div>
</body>
</html>