<?php
require_once __DIR__ . "/config/conexion.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: inicio.php");
    exit;
}

$stmt = $pdo->prepare("SELECT p.*, c.nombre AS categoria_nombre, c.slug AS categoria_slug
                       FROM productos p
                       INNER JOIN categorias c ON p.categoria_id = c.id
                       WHERE p.id = ? LIMIT 1");
$stmt->execute([$id]);
$producto = $stmt->fetch();

if (!$producto) {
    header("Location: inicio.php");
    exit;
}

$esFav = false;
if (usuario_logueado()) {
    $stmtFav = $pdo->prepare("SELECT id FROM favoritos WHERE usuario_id = ? AND producto_id = ? LIMIT 1");
    $stmtFav->execute([$_SESSION['usuario_id'], $id]);
    $esFav = (bool)$stmtFav->fetch();
}

$tallas = array_filter(array_map('trim', explode(',', (string)$producto['tallas'])));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPORT WEAR — <?= esc($producto['nombre']) ?></title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-frame">
    <header class="app-header">
        <div style="display:flex; align-items:center; gap:10px;">
            <a href="categoria.php?slug=<?= esc($producto['categoria_slug']) ?>" class="btn-back">‹</a>
            <strong style="font-size:14px;">Detalle del producto</strong>
        </div>
        <div class="header-actions">
            <a href="favoritos.php?toggle=<?= (int)$producto['id'] ?>" class="icon-btn" title="Favorito">
                <?= $esFav ? '💚' : '🤍' ?>
            </a>
            <a href="carrito.php" class="icon-btn" title="Carrito">
                🛒
                <?php if (cantidad_carrito() > 0): ?>
                    <span class="cart-badge"><?= cantidad_carrito() ?></span>
                <?php endif; ?>
            </a>
        </div>
    </header>

    <div class="section-pad">
        <div class="surface-card" style="padding:12px;">
            <div class="row-between" style="margin-bottom:8px;">
                <span class="pill-badge pill-lima"><?= esc($producto['categoria_nombre']) ?></span>
                <span class="pill-badge" style="background:#ecfdf5; color:#047857;">
                    <?= (int)$producto['stock'] > 0 ? '✓ En stock (' . (int)$producto['stock'] . ')' : 'Agotado' ?>
                </span>
            </div>

            <div class="product-img-wrap" style="height:220px; margin-bottom:12px;">
                <img src="img/<?= esc($producto['imagen']) ?>" alt="<?= esc($producto['nombre']) ?>" onerror="this.style.display='none'; this.parentElement.innerHTML='<span style=&quot;font-size:52px;&quot;>⚽</span>';">
            </div>

            <div class="muted" style="font-size:11px; font-weight:700;">SPORT WEAR PERFORMANCE · TEMPORADA 2026</div>
            <h1 style="font-size:20px; font-weight:900; margin:4px 0 8px;"><?= esc($producto['nombre']) ?></h1>

            <div class="row-between" style="margin-bottom:12px;">
                <div>
                    <div class="product-price" style="font-size:22px;"><?= formatear_soles($producto['precio']) ?></div>
                    <div class="muted" style="font-size:11px;">⭐ 4.9 (120+ reseñas verificadas)</div>
                </div>
                <span class="pill-badge" style="background:var(--lima-suave); color:var(--verde-primario);">100% ORIGINAL</span>
            </div>

            <p style="font-size:13px; color:#374151; line-height:1.5; margin-bottom:14px;">
                <?= esc($producto['descripcion']) ?>
            </p>

            <form action="carrito.php" method="POST">
                <input type="hidden" name="accion" value="agregar">
                <input type="hidden" name="producto_id" value="<?= (int)$producto['id'] ?>">

                <?php if (!empty($tallas) && $tallas[0] !== 'N/A'): ?>
                    <div class="form-group">
                        <label class="form-label" for="talla">Selecciona tu talla</label>
                        <select name="talla" id="talla" class="form-control" style="background:var(--blanco);">
                            <?php foreach ($tallas as $t): ?>
                                <option value="<?= esc($t) ?>"><?= esc($t) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php else: ?>
                    <input type="hidden" name="talla" value="Única">
                <?php endif; ?>

                <div class="form-group">
                    <label class="form-label" for="cantidad">Cantidad</label>
                    <input type="number" name="cantidad" id="cantidad" class="form-control" value="1" min="1" max="<?= max(1, (int)$producto['stock']) ?>" style="background:var(--blanco);">
                </div>

                <button type="submit" class="btn btn-primary" <?= (int)$producto['stock'] <= 0 ? 'disabled' : '' ?>>
                    🛒 AGREGAR — <?= formatear_soles($producto['precio']) ?>
                </button>
            </form>
        </div>

        <div class="surface-card" style="background:#f8faf9;">
            <div style="font-size:12px; font-weight:800; color:var(--verde-primario); margin-bottom:6px;">✓ Garantía Oficial SPORT WEAR</div>
            <div class="muted" style="font-size:12px;">Cambios y devoluciones hasta 7 días calendario · Envío a todo el Perú.</div>
        </div>
    </div>

    <?php include __DIR__ . "/includes/nav.php"; ?>
</div>
</body>
</html>