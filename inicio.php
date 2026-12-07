<?php
require_once __DIR__ . "/config/conexion.php";

// Obtener categorías y productos destacados desde la base de datos
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY id ASC")->fetchAll();
$destacados = $pdo->query("SELECT p.*, c.nombre AS categoria_nombre FROM productos p INNER JOIN categorias c ON p.categoria_id = c.id ORDER BY p.destacado DESC, p.id ASC")->fetchAll();

// Obtener IDs de favoritos si el usuario inició sesión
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
    <title>SPORT WEAR — Inicio</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-frame">
    <header class="app-header">
        <a href="inicio.php" class="header-brand">
            <div class="header-logo">
                <img src="img/logo-sport-wear.png" alt="SW" onerror="this.style.display='none'; this.parentElement.textContent='SW';">
            </div>
            <div>
                <div style="font-size:13px; font-weight:900; color:var(--verde-oscuro);">SPORT WEAR</div>
                <div style="font-size:10px; color:var(--texto-muted);">
                    <?= usuario_logueado() ? 'Hola, ' . esc(explode(' ', $_SESSION['usuario_nombre'])[0]) : 'Pasión en cada jugada' ?>
                </div>
            </div>
        </a>

        <div class="header-actions">
            <a href="carrito.php" class="icon-btn" title="Carrito">
                🛒
                <?php if (cantidad_carrito() > 0): ?>
                    <span class="cart-badge"><?= cantidad_carrito() ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= usuario_logueado() ? 'perfil.php' : 'login.php' ?>" class="icon-btn" title="Mi cuenta">👤</a>
        </div>
    </header>

    <div class="section-pad">
        <!-- Buscador rápido -->
        <form action="buscar.php" method="GET" style="display:flex; gap:8px; margin-bottom:16px;">
            <input type="text" name="q" class="form-control" placeholder="🔍 Buscar camisetas, chimpunes, balones..." style="background:var(--blanco);">
            <button type="submit" class="btn btn-primary btn-sm">Ir</button>
        </form>

        <!-- Banner principal -->
        <div class="banner-card">
            <span class="pill-badge pill-lima">✦ 100% TEMPORADA</span>
            <h2>NUEVA COLECCIÓN FÚTBOL 2026</h2>
            <p>Indumentaria oficial, calzado de élite y equipamiento profesional para cada partido.</p>
            <a href="buscar.php" class="btn btn-lima btn-sm">EXPLORAR →</a>
        </div>

        <!-- Categorías -->
        <div class="section-head">
            <h3 class="section-title">Categorías</h3>
            <a href="buscar.php" class="link-green">Ver todas</a>
        </div>

        <div class="cat-scroll">
            <?php
            $iconosCat = [
                'camisetas' => '👕',
                'chimpunes' => '👟',
                'balones-accesorios' => '⚽',
                'packs-deportivos' => '🎒'
            ];
            foreach ($categorias as $cat):
                $icono = $iconosCat[$cat['slug']] ?? '🏅';
            ?>
                <a href="categoria.php?slug=<?= esc($cat['slug']) ?>" class="cat-item">
                    <div class="cat-circle">
                        <img src="img/<?= esc($cat['imagen']) ?>" alt="<?= esc($cat['nombre']) ?>" onerror="this.style.display='none'; this.parentElement.textContent='<?= $icono ?>';">
                    </div>
                    <span><?= esc($cat['nombre']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Destacados de la semana -->
        <div class="section-head">
            <h3 class="section-title">Destacados de la semana ✦</h3>
            <a href="buscar.php" class="link-green">Ver todo ›</a>
        </div>

        <div class="products-grid">
            <?php foreach ($destacados as $prod):
                $esFav = in_array((int)$prod['id'], $favIds, true);
            ?>
                <div class="product-card">
                    <div>
                        <div class="row-between" style="margin-bottom:6px;">
                            <span class="pill-badge" style="background:var(--lima-suave); color:var(--verde-primario); font-size:9px; padding:3px 8px;">
                                <?= esc($prod['categoria_nombre']) ?>
                            </span>
                            <a href="favoritos.php?toggle=<?= (int)$prod['id'] ?>" style="text-decoration:none; font-size:15px;" title="Favorito">
                                <?= $esFav ? '💚' : '🤍' ?>
                            </a>
                        </div>

                        <a href="producto.php?id=<?= (int)$prod['id'] ?>" class="product-img-wrap">
                            <img src="img/<?= esc($prod['imagen']) ?>" alt="<?= esc($prod['nombre']) ?>" onerror="this.style.display='none'; this.parentElement.innerHTML='<span style=&quot;font-size:34px;&quot;>⚽</span>';">
                        </a>

                        <a href="producto.php?id=<?= (int)$prod['id'] ?>" class="product-name">
                            <?= esc($prod['nombre']) ?>
                        </a>
                        <div class="muted" style="font-size:11px;">Stock: <?= (int)$prod['stock'] ?> und.</div>
                    </div>

                    <div class="card-footer-row">
                        <span class="product-price"><?= formatear_soles($prod['precio']) ?></span>
                        <a href="carrito.php?add=<?= (int)$prod['id'] ?>" class="btn btn-primary btn-sm" style="padding:6px 10px;">+</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Banner Envíos -->
        <div class="surface-card" style="margin-top:16px; background:#edf5f0; border-color:#cbe3d4; display:flex; align-items:center; gap:12px;">
            <div style="width:38px; height:38px; border-radius:10px; background:var(--verde-primario); color:var(--lima); display:flex; align-items:center; justify-content:center; font-size:18px;">🚚</div>
            <div>
                <div style="font-size:12px; font-weight:800; color:var(--verde-oscuro);">Envíos Rápidos a Todo el Perú</div>
                <div class="muted" style="font-size:11px;">Entrega en 24-48 horas a Lima y provincias</div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . "/includes/nav.php"; ?>
</div>
</body>
</html>