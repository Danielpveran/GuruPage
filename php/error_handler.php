<?php
/**
 * Manejador de errores seguro
 * Evita exponer información sensible del servidor
 */

// Configurar manejador de errores personalizado
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    // Log del error real en el servidor
    error_log("[ERROR] [$errno] $errstr en $errfile:$errline");
    
    // Mostrar mensaje genérico al usuario
    if (php_sapi_name() !== 'cli') {
        // No exponer detalles en navegador
        if ($errno !== E_WARNING && $errno !== E_NOTICE) {
            http_response_code(500);
            echo '<script>
                alert("Ocurrió un error. Por favor, intente más tarde.");
                window.location = "/";
            </script>';
        }
    }
    
    return true;
});

// Configurar manejador de excepciones
set_exception_handler(function($exception) {
    // Log de la excepción
    error_log("[EXCEPTION] " . $exception->getMessage() . " en " . $exception->getFile() . ":" . $exception->getLine());
    
    // Respuesta segura
    http_response_code(500);
    echo '<script>
        alert("Ocurrió un error inesperado. Por favor, intente más tarde.");
        window.location = "/";
    </script>';
});

// Configurar shutdown handler para fatal errors
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== null) {
        error_log("[FATAL] " . $error['message'] . " en " . $error['file'] . ":" . $error['line']);
    }
});

// Headers de seguridad global
header('Content-Type: text/html; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

// No exponer información del servidor
ini_set('display_errors', 0);
ini_set('expose_php', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', dirname(__DIR__) . '/logs/error.log');

// Asegurar que el directorio de logs existe
$log_dir = dirname(__DIR__) . '/logs';
if (!is_dir($log_dir)) {
    @mkdir($log_dir, 0700, true);
}
?>
