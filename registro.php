<?php
require_once __DIR__ . "/config/conexion.php";

if (usuario_logueado()) {
    header("Location: inicio.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre   = trim($_POST["nombre"] ?? "");
    $correo   = trim($_POST["correo"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $pass     = $_POST["password"] ?? "";
    $terminos = isset($_POST["terminos"]);

    if ($nombre === "" || $correo === "" || $pass === "") {
        $error = "Completa todos los campos obligatorios.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = "Ingresa un correo electrónico válido.";
    } elseif (strlen($pass) < 8) {
        $error = "La contraseña debe tener al menos 8 caracteres.";
    } elseif (!$terminos) {
        $error = "Debes aceptar los términos y condiciones.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ? LIMIT 1");
        $stmt->execute([$correo]);

        if ($stmt->fetch()) {
            $error = "Ese correo electrónico ya está registrado. Inicia sesión.";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $telCompleto = $telefono !== "" ? "+51 " . preg_replace('/^\+?51\s*/', '', $telefono) : null;

            $insert = $pdo->prepare("INSERT INTO usuarios (nombre, correo, password_hash, telefono) VALUES (?, ?, ?, ?)");
            $insert->execute([$nombre, $correo, $hash, $telCompleto]);

            $_SESSION["usuario_id"]     = (int)$pdo->lastInsertId();
            $_SESSION["usuario_nombre"] = $nombre;
            $_SESSION["usuario_correo"] = $correo;

            header("Location: inicio.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPORT WEAR — Crear cuenta</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-frame no-nav">
    <div class="auth-screen">
        <div class="auth-header">
            <a href="bienvenida.php" class="btn-back">‹</a>
            <span class="pill-badge" style="background:var(--lima-suave); color:var(--verde-primario);">● TEMPORADA 24/25</span>
        </div>

        <h1 class="auth-title">Crear cuenta</h1>
        <p class="auth-sub">Únete a la comunidad futbolera SPORT WEAR</p>

        <div class="surface-card" style="background:#f8faf9; display:flex; align-items:center; justify-content:space-between; gap:10px;">
            <div>
                <div style="font-size:12px; font-weight:800; color:var(--verde-primario);">⚽ Pase de Temporada</div>
                <div class="muted" style="font-size:11px;">Acceso a preventas y lanzamientos exclusivos</div>
            </div>
            <span class="pill-badge pill-lima">GRATIS</span>
        </div>

        <?php if ($error !== ""): ?>
            <div class="alert alert-error"><?= esc($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="registro.php">
            <div class="form-group">
                <label class="form-label" for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Ej. Paolo Guerrero" value="<?= esc($_POST['nombre'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" class="form-control" placeholder="tu.correo@ejemplo.com" value="<?= esc($_POST['correo'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="telefono">Teléfono celular (+51)</label>
                <input type="text" id="telefono" name="telefono" class="form-control" placeholder="+51 987 654 321" value="<?= esc($_POST['telefono'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Contraseña</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Mínimo 8 caracteres" required>
                <small class="muted" style="font-size:11px;">Debe incluir letras, números y al menos 8 caracteres.</small>
            </div>

            <div class="form-group" style="display:flex; align-items:flex-start; gap:8px;">
                <input type="checkbox" id="terminos" name="terminos" checked style="margin-top:3px; accent-color:var(--verde-primario);">
                <label for="terminos" style="font-size:12px; color:var(--texto-muted);">
                    Acepto los <strong style="color:var(--verde-primario);">términos y condiciones</strong> y las <strong style="color:var(--verde-primario);">políticas de privacidad</strong> de SPORT WEAR.
                </label>
            </div>

            <button type="submit" class="btn btn-primary">REGISTRARME ⚽</button>
        </form>

        <p style="text-align:center; font-size:11px; color:var(--texto-muted); margin:12px 0;">
            🔒 TUS DATOS ESTÁN PROTEGIDOS Y CIFRADOS
        </p>

        <div class="surface-card" style="background:#f3f6f4; text-align:center;">
            <div style="font-size:11px; font-weight:800; color:var(--verde-primario);">COMUNIDAD SPORT WEAR</div>
            <div style="font-size:13px; font-weight:700; margin:2px 0;">Más de 50,000 hinchas ya equipados</div>
            <div class="muted" style="font-size:11px;">⭐⭐⭐⭐⭐ 4.9 / 5 estrellas en Lima y provincias</div>
        </div>

        <p style="text-align:center; font-size:13px; margin-top:14px;">
            ¿Ya tienes una cuenta? <a href="login.php" class="link-green">Inicia sesión</a>
        </p>
    </div>
</div>
</body>
</html>