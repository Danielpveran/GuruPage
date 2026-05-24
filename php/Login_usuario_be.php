<?php

// Incluir archivo de seguridad (incluye session_start())
include 'seguridad.php';
include 'error_handler.php';
include 'conexion_be.php';

// Verificar token CSRF
if (!isset($_POST['csrf_token']) || !verificarTokenCSRF($_POST['csrf_token'])) {
    echo '<script>
        alert("Error de seguridad: token CSRF no válido");
        window.location = "../index.php";
    </script>';
    exit();
}

// Sanitizar inputs
$correo = sanitizar($_POST['correo'] ?? '');
$clave = $_POST['clave'] ?? '';

// Validar que los campos no estén vacíos
if (empty($correo) || empty($clave)) {
    echo '<script>
        alert("Correo y contraseña son requeridos");
        window.location = "../index.php";
    </script>';
    exit();
}

// Usar prepared statement para prevenir inyección SQL
$stmt = $conexion->prepare("SELECT id, Correo, Clave FROM usuario WHERE Correo = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $fila = $resultado->fetch_assoc();
    
    // Verificar contraseña con password_verify (seguro contra ataques de timing)
    if (password_verify($clave, $fila['Clave'])) {
        $_SESSION['usuario'] = $correo;
        $_SESSION['usuario_id'] = $fila['id'];
        
        // Regenerar session ID para evitar session fixation
        session_regenerate_id(true);
        
        header("Location: ../Face.php");
        exit();
    } else {
        echo '<script>
            alert("Usuario y/o contraseña incorrectos");
            window.location = "../index.php";
        </script>';
    }
} else {
    echo '<script>
        alert("Usuario y/o contraseña incorrectos");
        window.location = "../index.php";
    </script>';
}

$stmt->close();
mysqli_close($conexion);
?>