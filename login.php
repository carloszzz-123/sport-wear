<?php
require_once __DIR__ . "/config/conexion.php";

if (usuario_logueado()) {
    header("Location: inicio.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = trim($_POST["correo"] ?? "");
    $pass   = $_POST["password"] ?? "";

    if ($correo === "" || $pass === "") {
        $error = "Ingresa tu correo y contraseña.";
    } else {
        $stmt = $pdo->prepare("SELECT id, nombre, correo, password_hash FROM usuarios WHERE correo = ? LIMIT 1");
        $stmt->execute([$correo]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($pass, $usuario["password_hash"])) {
            $_SESSION["usuario_id"]     = (int)$usuario["id"];
            $_SESSION["usuario_nombre"] = $usuario["nombre"];
            $_SESSION["usuario_correo"] = $usuario["correo"];

            header("Location: inicio.php");
            exit;
        } else {
            $error = "Correo electrónico o contraseña incorrectos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPORT WEAR — Iniciar sesión</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-frame no-nav">
    <div class="auth-screen">
        <div class="auth-header">
            <a href="bienvenida.php" class="btn-back">‹</a>
            <span class="pill-badge" style="background:var(--lima-suave); color:var(--verde-primario);">⚽ PASIÓN EN CADA JUGADA</span>
            <span style="width:36px;"></span>
        </div>

        <div style="text-align:center; margin-bottom:18px;">
            <h1 class="auth-title">Bienvenido de nuevo</h1>
            <p class="auth-sub">Ingresa a tu cuenta para ver tus pedidos y ofertas</p>
        </div>

        <?php if ($error !== ""): ?>
            <div class="alert alert-error"><?= esc($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label class="form-label" for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" class="form-control" placeholder="tu.correo@ejemplo.com" value="<?= esc($_POST['correo'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <div class="row-between" style="margin-bottom:6px;">
                    <label class="form-label" for="password" style="margin:0;">Contraseña</label>
                    <a href="registro.php" class="link-green" style="font-size:11px;">¿Olvidaste tu contraseña?</a>
                </div>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top:6px;">INICIAR SESIÓN →</button>
        </form>

        <div style="text-align:center; font-size:11px; color:var(--texto-muted); margin:16px 0 12px;">
            O CONTINÚA CON
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:16px;">
            <a href="inicio.php" class="btn btn-outline-dark btn-sm" style="width:100%; justify-content:center;">G Google</a>
            <a href="inicio.php" class="btn btn-outline-dark btn-sm" style="width:100%; justify-content:center;">f Facebook</a>
        </div>

        <div class="surface-card" style="background:var(--lima-suave); border-color:#c6f296; display:flex; align-items:center; gap:12px;">
            <div style="width:38px; height:38px; border-radius:10px; background:var(--lima); color:var(--verde-oscuro); display:flex; align-items:center; justify-content:center; font-weight:900;">⚡</div>
            <div>
                <div style="font-size:12px; font-weight:800; color:var(--verde-oscuro);">SPORT WEAR Club Pro</div>
                <div style="font-size:11px; color:var(--verde-primario);">Acumula puntos en cada compra de indumentaria</div>
            </div>
        </div>

        <p style="text-align:center; font-size:13px; margin-top:16px;">
            ¿No tienes una cuenta? <a href="registro.php" class="link-green">Regístrate aquí</a>
        </p>
    </div>
</div>
</body>
</html>