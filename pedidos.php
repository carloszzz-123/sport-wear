<?php
require_once __DIR__ . "/config/conexion.php";

$estadoFiltro = trim($_GET['estado'] ?? 'Todos');
$pedidos = [];

if (usuario_logueado()) {
    $sql = "SELECT p.*, (SELECT COUNT(*) FROM detalle_pedido d WHERE d.pedido_id = p.id) AS total_items
            FROM pedidos p
            WHERE p.usuario_id = ?";
    $params = [$_SESSION['usuario_id']];

    if ($estadoFiltro !== '' && $estadoFiltro !== 'Todos') {
        $sql .= " AND p.estado = ?";
        $params[] = $estadoFiltro;
    }

    $sql .= " ORDER BY p.fecha_pedido DESC, p.id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $pedidos = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPORT WEAR — Mis Pedidos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-frame">
    <header class="app-header">
        <div style="display:flex; align-items:center; gap:10px;">
            <a href="inicio.php" class="btn-back">‹</a>
            <strong style="font-size:15px;">Mis Pedidos</strong>
        </div>
        <a href="carrito.php" class="icon-btn">
            🛒
            <?php if (cantidad_carrito() > 0): ?>
                <span class="cart-badge"><?= cantidad_carrito() ?></span>
            <?php endif; ?>
        </a>
    </header>

    <div class="section-pad">
        <?php if (!usuario_logueado()): ?>
            <div class="surface-card" style="text-align:center; padding:26px 16px;">
                <div style="font-size:34px; margin-bottom:8px;">📦</div>
                <h2 style="font-size:17px; margin-bottom:6px;">Consulta tus pedidos</h2>
                <p class="muted" style="margin-bottom:14px;">Inicia sesión para ver el historial y estado de tus compras.</p>
                <a href="login.php" class="btn btn-primary">Iniciar sesión</a>
            </div>
        <?php else: ?>
            <div class="chips-row">
                <?php foreach (['Todos', 'Confirmado', 'En camino', 'Entregado'] as $est): ?>
                    <a href="pedidos.php?estado=<?= urlencode($est) ?>" class="chip <?= $estadoFiltro === $est ? 'active' : '' ?>">
                        <?= esc($est) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if (empty($pedidos)): ?>
                <div class="surface-card" style="text-align:center; padding:28px 16px;">
                    <strong>No tienes pedidos en este estado</strong>
                    <p class="muted" style="margin:6px 0 14px;">Explora la colección y realiza tu primer pedido.</p>
                    <a href="inicio.php" class="btn btn-primary btn-sm">Ir a comprar</a>
                </div>
            <?php else: ?>
                <?php foreach ($pedidos as $ped): ?>
                    <div class="surface-card">
                        <div class="row-between" style="margin-bottom:6px;">
                            <strong style="font-size:14px;">Pedido #<?= esc($ped['codigo_pedido']) ?></strong>
                            <span class="pill-badge pill-lima"><?= esc($ped['estado']) ?></span>
                        </div>
                        <div class="muted" style="font-size:11px; margin-bottom:8px;">
                            <?= esc($ped['fecha_pedido']) ?> · <?= (int)$ped['total_items'] ?> artículo(s) · <?= esc($ped['metodo_pago']) ?>
                        </div>
                        <div class="muted" style="font-size:12px; margin-bottom:10px;">
                            📍 <?= esc($ped['direccion_envio']) ?>
                        </div>
                        <div class="row-between">
                            <span class="product-price" style="font-size:16px;"><?= formatear_soles($ped['total']) ?></span>
                            <a href="detalle-pedido.php?id=<?= (int)$ped['id'] ?>" class="btn btn-outline-dark btn-sm">Ver detalle →</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . "/includes/nav.php"; ?>
</div>
</body>
</html>