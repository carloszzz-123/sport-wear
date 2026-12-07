<?php
require_once __DIR__ . "/config/conexion.php";

$mensaje = "";
$error = "";

// Si se intenta marcar/desmarcar favorito
if (isset($_GET['toggle'])) {
    $prodId = (int)$_GET['toggle'];

    if (!usuario_logueado()) {
        header("Location: login.php");
        exit;
    }

    if ($prodId > 0) {
        $stmtCheck = $pdo->prepare("SELECT id FROM favoritos WHERE usuario_id = ? AND producto_id = ? LIMIT 1");
        $stmtCheck->execute([$_SESSION['usuario_id'], $prodId]);
        $existe = $stmtCheck->fetch();

        if ($existe) {
            $del = $pdo->prepare("DELETE FROM favoritos WHERE id = ? AND usuario_id = ?");
            $del->execute([$existe['id'], $_SESSION['usuario_id']]);
            $mensaje = "Producto eliminado de tus favoritos.";
        } else {
            $ins = $pdo->prepare("INSERT IGNORE INTO favoritos (usuario_id, producto_id) VALUES (?, ?)");
            $ins->execute([$_SESSION['usuario_id'], $prodId]);
            $mensaje = "Producto guardado en tus favoritos.";
        }
    }
}

$favoritos = [];
if (usuario_logueado()) {
    $stmt = $pdo->prepare("SELECT f.id AS fav_id, p.*, c.nombre AS categoria_nombre
                           FROM favoritos f
                           INNER JOIN productos p ON f.producto_id = p.id
                           INNER JOIN categorias c ON p.categoria_id = c.id
                           WHERE f.usuario_id = ?
                           ORDER BY f.creado_en DESC");
    $stmt->execute([$_SESSION['usuario_id']]);
    $favoritos = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPORT WEAR — Mis Favoritos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-frame">
    <header class="app-header">
        <div style="display:flex; align-items:center; gap:10px;">
            <a href="inicio.php" class="btn-back">‹</a>
            <strong style="font-size:15px;">Mis Favoritos 💚</strong>
        </div>
        <a href="carrito.php" class="icon-btn">
            🛒
            <?php if (cantidad_carrito() > 0): ?>
                <span class="cart-badge"><?= cantidad_carrito() ?></span>
            <?php endif; ?>
        </a>
    </header>

    <div class="section-pad">
        <?php if ($mensaje !== ""): ?>
            <div class="alert alert-ok"><?= esc($mensaje) ?></div>
        <?php endif; ?>
        <?php if ($error !== ""): ?>
            <div class="alert alert-error"><?= esc($error) ?></div>
        <?php endif; ?>

        <?php if (!usuario_logueado()): ?>
            <div class="surface-card" style="text-align:center; padding:24px 16px;">
                <div style="font-size:34px; margin-bottom:8px;">💚</div>
                <h2 style="font-size:17px; margin-bottom:6px;">Guarda tu equipamiento favorito</h2>
                <p class="muted" style="margin-bottom:14px;">Inicia sesión para guardar tus chimpunes, camisetas y balones en la base de datos.</p>
                <a href="login.php" class="btn btn-primary">Iniciar sesión</a>
            </div>
        <?php elseif (empty($favoritos)): ?>
            <div class="surface-card" style="text-align:center; padding:28px 16px;">
                <div style="font-size:34px; margin-bottom:8px;">🤍</div>
                <strong>Aún no tienes favoritos</strong>
                <p class="muted" style="margin:6px 0 14px;">Toca el corazón en cualquier producto para guardarlo aquí.</p>
                <a href="inicio.php" class="btn btn-primary btn-sm">Explorar productos</a>
            </div>
        <?php else: ?>
            <div class="muted" style="margin-bottom:10px;"><?= count($favoritos) ?> productos guardados</div>

            <?php foreach ($favoritos as $fav): ?>
                <div class="surface-card" style="display:flex; gap:12px; align-items:center;">
                    <a href="producto.php?id=<?= (int)$fav['id'] ?>" class="product-img-wrap" style="width:76px; height:76px; flex-shrink:0; margin:0;">
                        <img src="img/<?= esc($fav['imagen']) ?>" alt="<?= esc($fav['nombre']) ?>" onerror="this.style.display='none'; this.parentElement.innerHTML='<span style=&quot;font-size:26px;&quot;>⚽</span>';">
                    </a>

                    <div style="flex:1; min-width:0;">
                        <div class="muted" style="font-size:10px; font-weight:700;"><?= esc($fav['categoria_nombre']) ?></div>
                        <a href="producto.php?id=<?= (int)$fav['id'] ?>" class="product-name"><?= esc($fav['nombre']) ?></a>
                        <div class="product-price" style="margin-bottom:8px;"><?= formatear_soles($fav['precio']) ?></div>

                        <div class="row-between">
                            <a href="carrito.php?add=<?= (int)$fav['id'] ?>" class="btn btn-primary btn-sm">Mover al carrito</a>
                            <a href="favoritos.php?toggle=<?= (int)$fav['id'] ?>" class="link-green" style="color:var(--error-txt);">Quitar</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . "/includes/nav.php"; ?>
</div>
</body>
</html>