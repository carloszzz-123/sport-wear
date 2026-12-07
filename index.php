<?php
require_once __DIR__ . "/config/conexion.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPORT WEAR — Inicio</title>
    <link rel="stylesheet" href="css/estilos.css">
    <meta http-equiv="refresh" content="2.2;url=bienvenida.php">
</head>
<body>
<div class="app-frame no-nav">
    <div class="splash-screen">
        <div>
            <span class="pill-badge pill-dark">✦ COLECCIÓN OFICIAL 2026</span>
        </div>

        <div class="splash-center">
            <div class="logo-box">
                <img src="img/logo-sport-wear.png" alt="SPORT WEAR" onerror="this.style.display='none'; this.parentElement.innerHTML='<span style=&quot;font-size:32px;font-weight:900;color:#8ce62e;&quot;>SW</span>';">
            </div>
            <div class="brand-title">SPORT WEAR</div>
            <div class="brand-sub">— Pasión en cada jugada —</div>
            <a href="bienvenida.php" class="btn btn-lima btn-sm" style="margin-top: 8px;">Entrar ahora →</a>
        </div>

        <div class="splash-footer">
            <div class="row-between">
                <span>CARGANDO EQUIPAMIENTO...</span>
                <span>LIMA · PERÚ</span>
            </div>
            <div class="progress-track">
                <div class="progress-fill"></div>
            </div>
            <span>RENDIMIENTO PRO · LIMA, PE</span>
        </div>
    </div>
</div>
</body>
</html>