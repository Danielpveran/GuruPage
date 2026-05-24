<?php
// Incluir archivo de seguridad
include 'seguridad.php';

// Destruir la sesión de forma segura
if (isset($_SESSION['usuario'])) {
    unset($_SESSION['usuario']);
    unset($_SESSION['usuario_id']);
}

session_destroy();
header("Location: ../index.php");
exit();
?>