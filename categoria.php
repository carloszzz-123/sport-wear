<?php
require_once __DIR__ . "/config/conexion.php";

$slug = trim($_GET['slug'] ?? 'camisetas');

$categorias = $pdo->query("SELECT * FROM categorias ORDER BY id ASC")->fetchAll();
$stmtCat = $pdo->prepare("SELECT * FROM categorias WHERE slug = ? LIMIT 1");
$stmtCat->execute([$slug]);
$categoriaActual = $stmtCat->fetch();

if (!$categoriaActual && !empty($categorias)) {
    $categoriaActual = $categorias[0];
    $slug = $categoriaActual['slug'];
}

$productos = [];
if ($categoriaActual) {
    $stmtProd = $pdo->prepare("SELECT * FROM productos WHERE categoria_id = ? ORDER BY id ASC");
    $stmtProd->execute([$categoriaActual['id']]);
    $productos = $stmtProd->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPORT WEAR — <?= esc($categoriaActual['nombre'] ?? 'Categorías') ?></title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-frame">
    <header class="app-header">
        <div style="display:flex; align-items:center; gap:10px;">
            <a href="inicio.php" class="btn-back">‹</a>
            <strong style="font-size:15px;">Explorar Categorías</strong>
        </div>
        <a href="carrito.php" class="icon-btn">
            🛒
            <?php if (cantidad_carrito() > 0): ?>
                <span class="cart-badge"><?= cantidad_carrito() ?></span>
            <?php endif; ?>
        </a>
    </header>

    <div class="section-pad">
        <div class="banner-card" style="padding:14px 16px;">
            <span class="pill-badge pill-lima">EDICIÓN LIMITADA · TEMPORADA 2026</span>
            <h2 style="font-size:18px; margin-top:8px;"><?= esc($categoriaActual['nombre'] ?? 'Categoría') ?></h2>
            <p style="margin-bottom:0;">Equipamiento oficial con tecnología transpirable y envío rápido.</p>
        </div>

        <div class="chips-row">
            <?php foreach ($categorias as $c): ?>
                <a href="categoria.php?slug=<?= esc($c['slug']) ?>" class="chip <?= $c['slug'] === $slug ? 'active' : '' ?>">
                    <?= esc($c['nombre']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="muted" style="margin-bottom:10px;">Mostrando <?= count($productos) ?> artículos</div>

        <?php foreach ($productos as $prod):
            $tallas = array_filter(array_map('trim', explode(',', (string)$prod['tallas'])));
        ?>
            <div class="surface-card">
                <a href="producto.php?id=<?= (int)$prod['id'] ?>" class="product-img-wrap" style="height:150px;">
                    <img src="img/<?= esc($prod['imagen']) ?>" alt="<?= esc($prod['nombre']) ?>" onerror="this.style.display='none'; this.parentElement.innerHTML='<span style=&quot;font-size:40px;&quot;>⚽</span>';">
                </a>

                <div class="row-between" style="margin-bottom:4px;">
                    <span class="pill-badge" style="background:var(--lima-suave); color:var(--verde-primario); font-size:10px; padding:3px 8px;">OFICIAL</span>
                    <span class="muted" style="font-size:11px;">⭐ 4.9 · Stock: <?= (int)$prod['stock'] ?></span>
                </div>

                <a href="producto.php?id=<?= (int)$prod['id'] ?>" class="product-name" style="font-size:15px;">
                    <?= esc($prod['nombre']) ?>
                </a>
                <p class="muted" style="margin-bottom:10px;"><?= esc($prod['descripcion']) ?></p>

                <form action="carrito.php" method="POST" class="row-between">
                    <input type="hidden" name="accion" value="agregar">
                    <input type="hidden" name="producto_id" value="<?= (int)$prod['id'] ?>">
                    <input type="hidden" name="cantidad" value="1">

                    <div>
                        <div class="muted" style="font-size:10px;">Precio incluye IGV</div>
                        <div class="product-price" style="font-size:17px;"><?= formatear_soles($prod['precio']) ?></div>
                    </div>

                    <div style="display:flex; align-items:center; gap:6px;">
                        <?php if (!empty($tallas) && $tallas[0] !== 'N/A'): ?>
                            <select name="talla" class="form-control" style="padding:6px 8px; font-size:12px; width:auto;">
                                <?php foreach ($tallas as $t): ?>
                                    <option value="<?= esc($t) ?>"><?= esc($t) ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <input type="hidden" name="talla" value="Única">
                        <?php endif; ?>

                        <button type="submit" class="btn btn-primary btn-sm">🛒 Agregar</button>
                    </div>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <?php include __DIR__ . "/includes/nav.php"; ?>
</div>
</body>
</html>