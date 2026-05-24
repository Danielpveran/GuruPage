<?php

// Incluir archivo de seguridad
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

// Sanitizar y validar inputs
$Nombre_completo = sanitizar($_POST['Nombre_completo'] ?? '');
$correo = sanitizar($_POST['correo'] ?? '');
$Usuario = sanitizar($_POST['Usuario'] ?? '');
$clave = $_POST['clave'] ?? '';

// Validar que todos los campos estén llenos
if (empty($Nombre_completo) || empty($correo) || empty($Usuario) || empty($clave)) {
    echo '<script>
        alert("Todos los campos son obligatorios");
        window.location = "../index.php";
    </script>';
    exit();
}

// Validar formato de correo
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    echo '<script>
        alert("Ingrese un correo electrónico válido");
        window.location = "../index.php";
    </script>';
    exit();
}

// Validar longitud de contraseña (mínimo 8 caracteres)
if (strlen($clave) < 8) {
    echo '<script>
        alert("La contraseña debe tener mínimo 8 caracteres");
        window.location = "../index.php";
    </script>';
    exit();
}

// Encriptar contraseña con algoritmo más seguro
$clave_hash = password_hash($clave, PASSWORD_BCRYPT);

// Usar prepared statements para prevenir inyección SQL
// Verificar correo duplicado
$stmt = $conexion->prepare("SELECT id FROM usuario WHERE Correo = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    echo '<script>
        alert("Este correo ya está registrado");
        window.location = "../index.php";
    </script>';
    $stmt->close();
    exit();
}
$stmt->close();

// Verificar usuario duplicado
$stmt = $conexion->prepare("SELECT id FROM usuario WHERE Usuario = ?");
$stmt->bind_param("s", $Usuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    echo '<script>
        alert("Este usuario ya está registrado");
        window.location = "../index.php";
    </script>';
    $stmt->close();
    exit();
}
$stmt->close();

// Insertar nuevo usuario con prepared statement
$stmt = $conexion->prepare("INSERT INTO usuario(NombreCompleto, Correo, Usuario, Clave) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $Nombre_completo, $correo, $Usuario, $clave_hash);

if ($stmt->execute()) {
    echo '<script>
        alert("Registrado exitosamente");
        window.location = "../index.php";
    </script>';
} else {
    // No exponer detalles de la BD en producción
    error_log("Error al registrar usuario: " . $stmt->error);
    echo '<script>
        alert("Error al procesar el registro. Intente más tarde.");
        window.location = "../index.php";
    </script>';
}

$stmt->close();
mysqli_close($conexion);
?>
        <script>
            alert("Intente de nuevo");
            window.location = "../index.php"
        </script>
    ';
    }

    mysqli_close($conexion);
?>