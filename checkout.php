<?php
require_once __DIR__ . "/config/conexion.php";

if (!usuario_logueado()) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['carrito'])) {
    header("Location: carrito.php");
    exit;
}

$stmtUser = $pdo->prepare("SELECT nombre, correo, telefono, direccion FROM usuarios WHERE id = ? LIMIT 1");
$stmtUser->execute([$_SESSION['usuario_id']]);
$usuario = $stmtUser->fetch();

$subtotal = 0.0;
foreach ($_SESSION['carrito'] as $item) {
    $subtotal += ((float)$item['precio']) * ((int)$item['cantidad']);
}
$envio = ($subtotal >= 250) ? 0.00 : 10.00;
$total = $subtotal + $envio;

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $direccion   = trim($_POST['direccion'] ?? '');
    $telefono    = trim($_POST['telefono'] ?? '');
    $metodoPago  = trim($_POST['metodo_pago'] ?? 'Yape / Plin');
    $tipoEntrega = "Delivery a domicilio";

    if ($direccion === "") {
        $error = "Ingresa tu dirección de entrega.";
    } else {
        try {
            $pdo->beginTransaction();

            $codigoPedido = "SW-" . date("ymd") . "-" . rand(1000, 9999);
            $direccionCompleta = $direccion . " (" . $tipoEntrega . ")";

            $insPedido = $pdo->prepare("INSERT INTO pedidos (usuario_id, codigo_pedido, total, metodo_pago, direccion_envio, estado) VALUES (?, ?, ?, ?, ?, 'Confirmado')");
            $insPedido->execute([
                $_SESSION['usuario_id'],
                $codigoPedido,
                $total,
                $metodoPago,
                $direccionCompleta
            ]);
            $pedidoId = (int)$pdo->lastInsertId();

            $insDetalle = $pdo->prepare("INSERT INTO detalle_pedido (pedido_id, producto_id, talla, cantidad, precio_unitario) VALUES (?, ?, ?, ?, ?)");
            $updStock = $pdo->prepare("UPDATE productos SET stock = GREATEST(0, stock - ?) WHERE id = ?");

            foreach ($_SESSION['carrito'] as $item) {
                $insDetalle->execute([
                    $pedidoId,
                    (int)$item['producto_id'],
                    $item['talla'],
                    (int)$item['cantidad'],
                    (float)$item['precio']
                ]);
                $updStock->execute([
                    (int)$item['cantidad'],
                    (int)$item['producto_id']
                ]);
            }

            if ($telefono !== "") {
                $updUser = $pdo->prepare("UPDATE usuarios SET telefono = ?, direccion = ? WHERE id = ?");
                $updUser->execute([$telefono, $direccion, $_SESSION['usuario_id']]);
            }

            $pdo->commit();
            $_SESSION['carrito'] = [];

            header("Location: pedido-confirmado.php?codigo=" . urlencode($codigoPedido));
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "No se pudo registrar el pedido: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPORT WEAR — Checkout y Pago</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-frame">
    <header class="app-header">
        <div style="display:flex; align-items:center; gap:10px;">
            <a href="carrito.php" class="btn-back">‹</a>
            <strong style="font-size:15px;">Checkout & Payment</strong>
        </div>
        <span class="pill-badge pill-lima">Paso final</span>
    </header>

    <div class="section-pad">
        <?php if ($error !== ""): ?>
            <div class="alert alert-error"><?= esc($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="checkout.php">
            <input type="hidden" name="tipo_entrega" value="Delivery a domicilio">

            <div class="surface-card" style="background:var(--lima-suave); border-color:#c6f296;">
                <div class="row-between">
                    <div>
                        <strong style="font-size:14px; color:var(--verde-oscuro); display:block;">🚚 Delivery a domicilio (24-48h)</strong>
                        <span style="font-size:12px; color:var(--verde-primario);">Envío directo a tu dirección en Lima y provincias</span>
                    </div>
                    <span class="pill-badge pill-lima"><?= $envio === 0.0 ? 'GRATIS' : formatear_soles($envio) ?></span>
                </div>
            </div>

            <div class="surface-card">
                <strong style="font-size:14px; display:block; margin-bottom:10px;">📍 Dirección de entrega</strong>
                <div class="form-group">
                    <label class="form-label" for="direccion">Dirección completa</label>
                    <input type="text" id="direccion" name="direccion" class="form-control" style="background:var(--blanco);" placeholder="Av. / Calle, número, distrito, Lima" value="<?= esc($_POST['direccion'] ?? ($usuario['direccion'] ?? '')) ?>" required>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" for="telefono">Teléfono de contacto</label>
                    <input type="text" id="telefono" name="telefono" class="form-control" style="background:var(--blanco);" placeholder="+51 987 654 321" value="<?= esc($_POST['telefono'] ?? ($usuario['telefono'] ?? '')) ?>">
                </div>
            </div>

            <div class="surface-card">
                <strong style="font-size:14px; display:block; margin-bottom:10px;">💳 Método de pago</strong>
                <select name="metodo_pago" class="form-control" style="background:var(--blanco);">
                    <option value="Yape / Plin">Yape / Plin</option>
                    <option value="Tarjeta de Débito / Crédito">Tarjeta de Débito / Crédito</option>
                    <option value="Pago contra entrega">Pago contra entrega</option>
                </select>
            </div>

            <div class="surface-card">
                <strong style="font-size:14px; display:block; margin-bottom:10px;">📋 Resumen del pedido</strong>
                <?php foreach ($_SESSION['carrito'] as $item): ?>
                    <div class="row-between" style="font-size:12px; margin-bottom:6px;">
                        <span><?= (int)$item['cantidad'] ?>x <?= esc($item['nombre']) ?> (<?= esc($item['talla']) ?>)</span>
                        <strong><?= formatear_soles(((float)$item['precio']) * ((int)$item['cantidad'])) ?></strong>
                    </div>
                <?php endforeach; ?>
                <hr style="border:none; border-top:1px solid var(--borde); margin:8px 0;">
                <div class="row-between" style="font-size:12px; margin-bottom:6px;">
                    <span class="muted">Envío</span>
                    <strong><?= $envio === 0.0 ? 'GRATIS' : formatear_soles($envio) ?></strong>
                </div>
                <div class="row-between">
                    <strong>Total a pagar</strong>
                    <span class="product-price" style="font-size:18px;"><?= formatear_soles($total) ?></span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">🔒 CONFIRMAR PEDIDO — <?= formatear_soles($total) ?></button>
        </form>
    </div>

    <?php include __DIR__ . "/includes/nav.php"; ?>
</div>
</body>
</html>