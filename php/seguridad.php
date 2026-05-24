<?php
/**
 * Archivo centralizado de seguridad
 * Se debe incluir al inicio de cada página PHP
 */

// Iniciar sesión con nombre personalizado y opciones seguras
if (session_status() === PHP_SESSION_NONE) {
    session_name('GURUSESSIONID');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => false, // Cambiar a true en HTTPS
        'httponly' => true, // Evita acceso desde JavaScript
        'samesite' => 'Strict' // Protege contra CSRF
    ]);
    session_start();
}

// Headers de seguridad
header('X-Content-Type-Options: nosniff'); // Evita MIME type sniffing
header('X-Frame-Options: DENY'); // Evita Clickjacking
header('X-XSS-Protection: 1; mode=block'); // Protección XSS
header('Referrer-Policy: strict-origin-when-cross-origin'); // Controla información de referencia
header('Permissions-Policy: geolocation=(), microphone=(), camera=()'); // Restringe permisos

// Content Security Policy (CSP)
header("Content-Security-Policy: default-src 'self'; script-src 'self' https://fonts.googleapis.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: https:; connect-src 'self'");

// Ocultar versión de PHP
header('Server: ');
ini_set('expose_php', 'off');

/**
 * Función para generar token CSRF
 */
function generarTokenCSRF() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Función para verificar token CSRF
 */
function verificarTokenCSRF($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Función para sanitizar inputs
 */
function sanitizar($entrada) {
    return htmlspecialchars(trim($entrada), ENT_QUOTES, 'UTF-8');
}
?>
