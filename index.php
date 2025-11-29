<?php
session_start();
require_once 'includes/db.php';

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $clave = md5($_POST['clave']);

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    $stmt->execute([$usuario]);

    if ($stmt->rowCount() == 0) {
        $mensaje = "Usuario no encontrado.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ? AND clave = ?");
        $stmt->execute([$usuario, $clave]);

        if ($stmt->rowCount() > 0) {
            $_SESSION['usuario'] = $usuario;
            header("Location: dashboard.php");
            exit();
        } else {
            $mensaje = "Contraseña incorrecta.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login | JN Wireless</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body class="login-body">
    <div class="login-box">
        <h1 class="logo">📱 JN Wireless</h1>
        <h2>Iniciar sesión</h2>
        <?php if (!empty($mensaje)) echo "<p class='error'>$mensaje</p>"; ?>
        <form method="POST">
            <div class="user-box">
                <input type="text" name="usuario" required>
                <label>Usuario</label>
            </div>
            <div class="user-box">
                <input type="password" name="clave" id="clave" required>
                <label>Contraseña</label>
                <span class="toggle-pass" onclick="mostrarClave()">👁️</span>
            </div>
            <div class="options">
                <label><input type="checkbox" name="recordar"> Recordarme</label>
            </div>
            <button type="submit" class="login-button">Entrar</button>
        </form>
    </div>
    <script src="js/script.js"></script>
</body>
</html>
