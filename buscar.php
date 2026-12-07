<?php
require_once __DIR__ . "/config/conexion.php";

$q       = trim($_GET['q'] ?? '');
$catSlug = trim($_GET['cat'] ?? '');
$orden   = $_GET['orden'] ?? 'relevancia';

$categorias = $pdo->query("SELECT * FROM categorias ORDER BY id ASC")->fetchAll();

$sql = "SELECT p.*, c.nombre AS categoria_nombre, c.slug AS categoria_slug
        FROM productos p
        INNER JOIN categorias c ON p.categoria_id = c.id
        WHERE 1=1";
$params = [];

if ($q !== '') {
    $sql .= " AND (p.nombre LIKE ? OR p.descripcion LIKE ?)";
    $params[] = "%{$q}%";
    $params[] = "%{$q}%";
}

if ($catSlug !== '') {
    $sql .= " AND c.slug = ?";
    $params[] = $catSlug;
}

if ($orden === 'precio_asc') {
    $sql .= " ORDER BY p.precio ASC";
} elseif ($orden === 'precio_desc') {
    $sql .= " ORDER BY p.precio DESC";
} else {
    $sql .= " ORDER BY p.destacado DESC, p.id ASC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$productos = $stmt->fetchAll();

$favIds = [];
if (usuario_logueado()) {
    $stmtFav = $pdo->prepare("SELECT producto_id FROM favoritos WHERE usuario_id = ?");
    $stmtFav->execute([$_SESSION['usuario_id']]);
    $favIds = array_column($stmtFav->fetchAll(), 'producto_id');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPORT WEAR — Buscar Productos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-frame">
    <header class="app-header">
        <div style="display:flex; align-items:center; gap:10px;">
            <a href="inicio.php" class="btn-back">‹</a>
            <strong style="font-size:15px;">Buscar Productos</strong>
        </div>
        <a href="carrito.php" class="icon-btn">
            🛒
            <?php if (cantidad_carrito() > 0): ?>
                <span class="cart-badge"><?= cantidad_carrito() ?></span>
            <?php endif; ?>
        </a>
    </header>

    <div class="section-pad">
        <form method="GET" action="buscar.php" style="display:flex; gap:8px; margin-bottom:12px;">
            <input type="hidden" name="cat" value="<?= esc($catSlug) ?>">
            <input type="text" name="q" class="form-control" placeholder="Ej. Chimpunes, Camiseta, Balón..." value="<?= esc($q) ?>" style="background:var(--blanco);">
            <button type="submit" class="btn btn-primary btn-sm">Buscar</button>
        </form>

        <!-- Chips de categoría -->
        <div class="chips-row">
            <a href="buscar.php?q=<?= urlencode($q) ?>" class="chip <?= $catSlug === '' ? 'active' : '' ?>">Todos</a>
            <?php foreach ($categorias as $c): ?>
                <a href="buscar.php?q=<?= urlencode($q) ?>&cat=<?= esc($c['slug']) ?>" class="chip <?= $catSlug === $c['slug'] ? 'active' : '' ?>">
                    <?= esc($c['nombre']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="row-between" style="margin-bottom:12px;">
            <span class="muted"><strong><?= count($productos) ?> productos</strong> encontrados</span>
            <form method="GET" action="buscar.php" style="display:inline;">
                <input type="hidden" name="q" value="<?= esc($q) ?>">
                <input type="hidden" name="cat" value="<?= esc($catSlug) ?>">
                <select name="orden" onchange="this.form.submit()" class="form-control" style="padding:6px 10px; font-size:12px; width:auto;">
                    <option value="relevancia" <?= $orden === 'relevancia' ? 'selected' : '' ?>>Ordenar: Relevancia</option>
                    <option value="precio_asc" <?= $orden === 'precio_asc' ? 'selected' : '' ?>>Menor precio</option>
                    <option value="precio_desc" <?= $orden === 'precio_desc' ? 'selected' : '' ?>>Mayor precio</option>
                </select>
            </form>
        </div>

        <?php if (empty($productos)): ?>
            <div class="surface-card" style="text-align:center; padding:28px 16px;">
                <div style="font-size:32px; margin-bottom:8px;">🔍</div>
                <strong>No encontramos productos</strong>
                <p class="muted" style="margin:6px 0 14px;">Prueba con otra palabra o revisa todas las categorías.</p>
                <a href="buscar.php" class="btn btn-primary btn-sm">Limpiar filtros</a>
            </div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($productos as $prod):
                    $esFav = in_array((int)$prod['id'], $favIds, true);
                ?>
                    <div class="product-card">
                        <div>
                            <div class="row-between" style="margin-bottom:6px;">
                                <span class="muted" style="font-size:10px; font-weight:700;"><?= esc($prod['categoria_nombre']) ?></span>
                                <a href="favoritos.php?toggle=<?= (int)$prod['id'] ?>" style="text-decoration:none; font-size:15px;">
                                    <?= $esFav ? '💚' : '🤍' ?>
                                </a>
                            </div>
                            <a href="producto.php?id=<?= (int)$prod['id'] ?>" class="product-img-wrap">
                                <img src="img/<?= esc($prod['imagen']) ?>" alt="<?= esc($prod['nombre']) ?>" onerror="this.style.display='none'; this.parentElement.innerHTML='<span style=&quot;font-size:34px;&quot;>⚽</span>';">
                            </a>
                            <a href="producto.php?id=<?= (int)$prod['id'] ?>" class="product-name"><?= esc($prod['nombre']) ?></a>
                        </div>
                        <div class="card-footer-row">
                            <span class="product-price"><?= formatear_soles($prod['precio']) ?></span>
                            <a href="carrito.php?add=<?= (int)$prod['id'] ?>" class="btn btn-primary btn-sm" style="padding:6px 10px;">+</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . "/includes/nav.php"; ?>
</div>
</body>
</html>