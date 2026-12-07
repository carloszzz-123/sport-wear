<?php
require_once __DIR__ . "/config/conexion.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPORT WEAR — Bienvenida</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-frame no-nav">
    <div class="onboarding-screen">
        <div class="top-bar-dark">
            <span class="pill-badge pill-dark">● SPORT WEAR ✦</span>
            <span class="pill-badge pill-dark">PE · S/ (PEN)</span>
        </div>

        <div class="hero-card">
            <img src="img/hero-futbol.jpg" alt="Nueva Temporada 2026" class="hero-img" onerror="this.style.display='none';">
            <div class="hero-body">
                <span class="pill-badge pill-lima">✦ NUEVA TEMPORADA 2026</span>
                <h1>Equípate como un profesional</h1>
                <p>Las mejores camisetas, chimpunes y accesorios de fútbol en un solo lugar. Rendimiento de élite para tu juego.</p>
            </div>
        </div>

        <div class="perks-row">
            <span>✓ Todo el Perú</span>
            <span>✓ 100% Original</span>
            <span>✓ Pagos Seguros</span>
        </div>

        <a href="inicio.php" class="btn btn-lima">COMENZAR AHORA →</a>
        <a href="login.php" class="btn btn-outline">Ya tengo cuenta</a>

        <p class="splash-footer" style="text-align:center;">
            Al continuar aceptas nuestros Términos de Servicio y Privacidad.
        </p>
    </div>
</div>
</body>
</html>