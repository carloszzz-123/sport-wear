<?php
require_once __DIR__ . "/config/conexion.php";

// Agregar producto rápido por GET (?add=ID)
if (isset($_GET['add'])) {
    $prodId = (int)$_GET['add'];
    $stmt = $pdo->prepare("SELECT id, nombre, precio, imagen, tallas, stock FROM productos WHERE id = ? AND stock > 0 LIMIT 1");
    $stmt->execute([$prodId]);
    $prod = $stmt->fetch();

    if ($prod) {
        $tallas = array_filter(array_map('trim', explode(',', (string)$prod['tallas'])));
        $tallaDefecto = (!empty($tallas) && $tallas[0] !== 'N/A') ? $tallas[0] : 'Única';
        $clave = $prod['id'] . "_" . $tallaDefecto;

        if (isset($_SESSION['carrito'][$clave])) {
            $_SESSION['carrito'][$clave]['cantidad'] = min((int)$prod['stock'], $_SESSION['carrito'][$clave]['cantidad'] + 1);
        } else {
            $_SESSION['carrito'][$clave] = [
                'clave'       => $clave,
                'producto_id' => (int)$prod['id'],
                'nombre'      => $prod['nombre'],
                'precio'      => (float)$prod['precio'],
                'imagen'      => $prod['imagen'],
                'talla'       => $tallaDefecto,
                'cantidad'    => 1,
                'stock'       => (int)$prod['stock'],
            ];
        }
    }
    header("Location: carrito.php");
    exit;
}

// Acciones por POST (agregar con talla/cantidad, cambiar cantidad, eliminar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'agregar') {
        $prodId   = (int)($_POST['producto_id'] ?? 0);
        $talla    = trim($_POST['talla'] ?? 'Única');
        $cantidad = max(1, (int)($_POST['cantidad'] ?? 1));

        $stmt = $pdo->prepare("SELECT id, nombre, precio, imagen, stock FROM productos WHERE id = ? AND stock > 0 LIMIT 1");
        $stmt->execute([$prodId]);
        $prod = $stmt->fetch();

        if ($prod) {
            $cantidad = min($cantidad, (int)$prod['stock']);
            $clave = $prod['id'] . "_" . $talla;

            if (isset($_SESSION['carrito'][$clave])) {
                $_SESSION['carrito'][$clave]['cantidad'] = min((int)$prod['stock'], $_SESSION['carrito'][$clave]['cantidad'] + $cantidad);
            } else {
                $_SESSION['carrito'][$clave] = [
                    'clave'       => $clave,
                    'producto_id' => (int)$prod['id'],
                    'nombre'      => $prod['nombre'],
                    'precio'      => (float)$prod['precio'],
                    'imagen'      => $prod['imagen'],
                    'talla'       => $talla,
                    'cantidad'    => $cantidad,
                    'stock'       => (int)$prod['stock'],
                ];
            }
        }
        header("Location: carrito.php");
        exit;
    }

    if ($accion === 'actualizar') {
        $clave = $_POST['clave'] ?? '';
        $delta = (int)($_POST['delta'] ?? 0);

        if (isset($_SESSION['carrito'][$clave])) {
            $nuevaCant = $_SESSION['carrito'][$clave]['cantidad'] + $delta;
            if ($nuevaCant <= 0) {
                unset($_SESSION['carrito'][$clave]);
            } else {
                $_SESSION['carrito'][$clave]['cantidad'] = min($_SESSION['carrito'][$clave]['stock'], $nuevaCant);
            }
        }
        header("Location: carrito.php");
        exit;
    }

    if ($accion === 'eliminar') {
        $clave = $_POST['clave'] ?? '';
        unset($_SESSION['carrito'][$clave]);
        header("Location: carrito.php");
        exit;
    }
}

$subtotal = 0.0;
foreach ($_SESSION['carrito'] as $item) {
    $subtotal += ((float)$item['precio']) * ((int)$item['cantidad']);
}
$envio = ($subtotal > 0) ? ($subtotal >= 250 ? 0.00 : 10.00) : 0.00;
$total = $subtotal + $envio;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPORT WEAR — Mi Carrito</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-frame">
    <header class="app-header">
        <div style="display:flex; align-items:center; gap:10px;">
            <a href="inicio.php" class="btn-back">‹</a>
            <strong style="font-size:15px;">Shopping Cart (Mi carrito)</strong>
        </div>
        <span class="pill-badge pill-lima"><?= cantidad_carrito() ?> ítems</span>
    </header>

    <div class="section-pad">
        <?php if (empty($_SESSION['carrito'])): ?>
            <div class="surface-card" style="text-align:center; padding:32px 16px;">
                <div style="font-size:38px; margin-bottom:8px;">🛒</div>
                <strong style="font-size:16px;">Tu carrito está vacío</strong>
                <p class="muted" style="margin:6px 0 16px;">Agrega camisetas, chimpunes o balones para continuar con tu compra.</p>
                <a href="inicio.php" class="btn btn-primary">Ir a la tienda</a>
            </div>
        <?php else: ?>
            <div class="surface-card" style="background:var(--lima-suave); border-color:#c6f296; font-size:12px; color:var(--verde-oscuro); font-weight:700;">
                <?= $subtotal >= 250 ? '✓ ¡Envío GRATIS activado en tu pedido!' : '🚚 Envío gratis en compras desde S/ 250.00' ?>
            </div>

            <?php foreach ($_SESSION['carrito'] as $clave => $item):
                $lineaTotal = ((float)$item['precio']) * ((int)$item['cantidad']);
            ?>
                <div class="surface-card">
                    <div style="display:flex; gap:12px; align-items:center;">
                        <div class="product-img-wrap" style="width:74px; height:74px; flex-shrink:0; margin:0;">
                            <img src="img/<?= esc($item['imagen']) ?>" alt="<?= esc($item['nombre']) ?>" onerror="this.style.display='none'; this.parentElement.innerHTML='<span style=&quot;font-size:26px;&quot;>⚽</span>';">
                        </div>

                        <div style="flex:1; min-width:0;">
                            <div class="row-between">
                                <strong style="font-size:13px;"><?= esc($item['nombre']) ?></strong>
                                <form method="POST" action="carrito.php" style="display:inline;">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="clave" value="<?= esc($clave) ?>">
                                    <button type="submit" style="background:none; border:none; color:var(--error-txt); font-weight:700; cursor:pointer; font-size:12px;">✕</button>
                                </form>
                            </div>
                            <div class="muted" style="font-size:11px; margin:2px 0 6px;">Talla: <strong><?= esc($item['talla']) ?></strong> · Unitario: <?= formatear_soles($item['precio']) ?></div>

                            <div class="row-between">
                                <form method="POST" action="carrito.php" style="display:flex; align-items:center; gap:6px;">
                                    <input type="hidden" name="accion" value="actualizar">
                                    <input type="hidden" name="clave" value="<?= esc($clave) ?>">
                                    <button type="submit" name="delta" value="-1" class="btn-back" style="width:28px; height:28px; font-size:14px;">-</button>
                                    <span style="font-weight:800; font-size:13px; min-width:20px; text-align:center;"><?= (int)$item['cantidad'] ?></span>
                                    <button type="submit" name="delta" value="1" class="btn-back" style="width:28px; height:28px; font-size:14px;">+</button>
                                </form>

                                <span class="product-price"><?= formatear_soles($lineaTotal) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="surface-card">
                <div class="row-between" style="margin-bottom:6px; font-size:13px;">
                    <span class="muted">Subtotal</span>
                    <strong><?= formatear_soles($subtotal) ?></strong>
                </div>
                <div class="row-between" style="margin-bottom:10px; font-size:13px;">
                    <span class="muted">Envío</span>
                    <strong><?= $envio === 0.0 ? 'GRATIS' : formatear_soles($envio) ?></strong>
                </div>
                <hr style="border:none; border-top:1px solid var(--borde); margin-bottom:10px;">
                <div class="row-between" style="margin-bottom:14px;">
                    <strong style="font-size:15px;">Total a pagar</strong>
                    <span class="product-price" style="font-size:19px;"><?= formatear_soles($total) ?></span>
                </div>

                <a href="checkout.php" class="btn btn-primary">CONTINUAR COMPRA — <?= formatear_soles($total) ?> →</a>
            </div>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . "/includes/nav.php"; ?>
</div>
</body>
</html>