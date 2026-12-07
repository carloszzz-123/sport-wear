<?php
$paginaActual = basename($_SERVER['PHP_SELF']);
?>
<nav class="bottom-nav">
    <a href="inicio.php" class="nav-link <?= $paginaActual === 'inicio.php' ? 'active' : '' ?>">
        <span>🏠</span>
        <span>Inicio</span>
    </a>
    <a href="favoritos.php" class="nav-link <?= $paginaActual === 'favoritos.php' ? 'active' : '' ?>">
        <span>🤍</span>
        <span>Favoritos</span>
    </a>
    <a href="pedidos.php" class="nav-link <?= $paginaActual === 'pedidos.php' ? 'active' : '' ?>">
        <span>📦</span>
        <span>Pedidos</span>
    </a>
    <a href="perfil.php" class="nav-link <?= ($paginaActual === 'perfil.php' || $paginaActual === 'editar-perfil.php') ? 'active' : '' ?>">
        <span>👤</span>
        <span>Perfil</span>
    </a>
</nav>