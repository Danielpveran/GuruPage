<?php
/**
 * Archivo centralizado de seguridad
 * Se debe incluir al inicio de cada página PHP
 */

// Incluir configuración de sesión segura
include __DIR__ . '/session_config.php';

// Iniciar sesión con nombre personalizado y opciones seguras
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Headers de seguridad
header('X-Content-Type-Options: nosniff'); // Evita MIME type sniffing
header('X-Frame-Options: DENY'); // Evita Clickjacking
header('X-XSS-Protection: 1; mode=block'); // Protección XSS
header('Referrer-Policy: strict-origin-when-cross-origin'); // Controla información de referencia
header('Permissions-Policy: geolocation=(), microphone=(), camera=(), payment=()'); // Restringe permisos

// Content Security Policy (CSP) mejorado - MUY RESTRICTIVO
header("Content-Security-Policy: default-src 'self'; script-src 'self' https://unpkg.com https://fonts.googleapis.com; style-src 'self' 'nonce-" . bin2hex(random_bytes(16)) . "' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com https://fonts.googleapis.com; img-src 'self' data: https:; connect-src 'self'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'; upgrade-insecure-requests");

// Protección adicional
header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload'); // HSTS
header('X-Permitted-Cross-Domain-Policies: none'); // Flash policy

// Ocultar versión de PHP
header('Server: ');
ini_set('expose_php', 'off');

// Desabilitar errores visibles en producción
ini_set('display_errors', '0');
ini_set('log_errors', '1');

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
