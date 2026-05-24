<?php
/**
 * Configuración segura de sesiones
 * Incluir al inicio del archivo seguridad.php
 */

// Configurar antes de session_start()
ini_set('session.use_strict_mode', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.cookie_secure', 0); // Cambiar a 1 en HTTPS
ini_set('session.cache_limiter', 'nocache');
ini_set('session.entropy_file', '/dev/urandom');
ini_set('session.entropy_length', 32);
ini_set('session.hash_algo', 'sha256');
ini_set('session.use_trans_sid', 0); // Evita session fixation
ini_set('session.sid_length', 32); // Longitud del session ID
ini_set('session.name', 'GURUSESSIONID'); // Nombre personalizado

// Configurar tiempo de vida de sesión
ini_set('session.gc_maxlifetime', 1800); // 30 minutos
ini_set('session.cookie_lifetime', 0); // Cookie solo durante la sesión del navegador

?>
