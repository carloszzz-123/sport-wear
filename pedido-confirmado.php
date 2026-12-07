<?php
require_once __DIR__ . "/config/conexion.php";

if (!usuario_logueado()) {
    header("Location: login.php");
    exit;
}

$codigo = trim($_GET['codigo'] ?? '');

$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE codigo_pedido = ? AND usuario_id = ? LIMIT 1");
$stmt->execute([$codigo, $_SESSION['usuario_id']]);
$pedido = $stmt->fetch();

if (!$pedido) {
    $stmtUlt = $pdo->prepare("SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY id DESC LIMIT 1");
    $stmtUlt->execute([$_SESSION['usuario_id']]);
    $pedido = $stmtUlt->fetch();
}

$detalles = [];
if ($pedido) {
    $stmtDet = $pdo->prepare("SELECT d.*, p.nombre, p.imagen
                             FROM detalle_pedido d
                             INNER JOIN productos p ON d.producto_id = p.id
                             WHERE d.pedido_id = ?");
    $stmtDet->execute([$pedido['id']]);
    $detalles = $stmtDet->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPORT WEAR — Pedido Confirmado</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-frame">
    <header class="app-header">
        <div style="display:flex; align-items:center; gap:10px;">
            <a href="inicio.php" class="btn-back">‹</a>
            <strong style="font-size:15px;">Order Confirmation & Tracking</strong>
        </div>
        <span class="pill-badge pill-lima">✓ Listo</span>
    </header>

    <div class="section-pad">
        <?php if (!$pedido): ?>
            <div class="surface-card" style="text-align:center; padding:24px;">
                <p class="muted">No hay pedidos recientes para mostrar.</p>
                <a href="inicio.php" class="btn btn-primary btn-sm" style="margin-top:10px;">Ir a la tienda</a>
            </div>
        <?php else: ?>
            <div class="banner-card" style="text-align:center;">
                <div style="width:52px; height:52px; border-radius:50%; background:var(--lima); color:var(--verde-oscuro); font-size:24px; font-weight:900; display:flex; align-items:center; justify-content:center; margin:0 auto 10px;">✓</div>
                <span class="pill-badge pill-lima">DESPACHO PREPARADO</span>
                <h1 style="font-size:21px; margin:8px 0 4px;">¡Pedido confirmado con éxito!</h1>
                <p style="margin-bottom:10px;">Gracias por confiar en SPORT WEAR.</p>
                <div class="pill-badge pill-dark">Código: <?= esc($pedido['codigo_pedido']) ?> · <?= esc($pedido['estado']) ?></div>
            </div>

            <div class="surface-card">
                <div class="row-between" style="margin-bottom:8px;">
                    <span class="muted">Total pagado</span>
                    <span class="product-price" style="font-size:18px;"><?= formatear_soles($pedido['total']) ?></span>
                </div>
                <div class="row-between" style="margin-bottom:8px; font-size:12px;">
                    <span class="muted">Método de pago</span>
                    <strong><?= esc($pedido['metodo_pago']) ?></strong>
                </div>
                <div style="font-size:12px;">
                    <span class="muted">Dirección de entrega:</span>
                    <div style="font-weight:700; margin-top:2px;"><?= esc($pedido['direccion_envio']) ?></div>
                </div>
            </div>

            <div class="surface-card">
                <strong style="font-size:13px; display:block; margin-bottom:10px;">📦 Rastreo de envío</strong>
                <div style="font-size:12px; display:flex; flex-direction:column; gap:8px;">
                    <div><strong>✓ Pedido confirmado:</strong> Registrado en sistema SPORT WEAR.</div>
                    <div><strong>● En preparación:</strong> Verificando stock y empaque oficial.</div>
                    <div class="muted">○ En camino con repartidor: Asignación de ruta activa.</div>
                </div>
            </div>

            <div class="surface-card">
                <strong style="font-size:13px; display:block; margin-bottom:10px;">Productos incluidos (<?= count($detalles) ?>)</strong>
                <?php foreach ($detalles as $d): ?>
                    <div class="row-between" style="font-size:12px; padding:6px 0; border-bottom:1px solid var(--borde);">
                        <div>
                            <strong><?= esc($d['nombre']) ?></strong>
                            <div class="muted">Talla: <?= esc($d['talla']) ?> · Cant: <?= (int)$d['cantidad'] ?></div>
                        </div>
                        <strong><?= formatear_soles(((float)$d['precio_unitario']) * ((int)$d['cantidad'])) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>

            <a href="pedidos.php" class="btn btn-primary" style="margin-bottom:10px;">VER MIS PEDIDOS</a>
            <a href="inicio.php" class="btn btn-outline-dark">SEGUIR COMPRANDO</a>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . "/includes/nav.php"; ?>
</div>
</body>
</html>