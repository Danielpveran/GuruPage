# 🔒 Guía de Seguridad - GuruPage

## Medidas de Seguridad Implementadas

### 1. **Protección contra CSRF (Cross-Site Request Forgery)**
- ✅ Tokens CSRF en todos los formularios
- ✅ Verificación de tokens en el backend
- ✅ Función `verificarTokenCSRF()` en `php/seguridad.php`

### 2. **Content Security Policy (CSP)**
- ✅ Header `Content-Security-Policy` restrictivo
- ✅ Control de fuentes de scripts, estilos y otros recursos
- ✅ Previene inyección de código malicioso

### 3. **Subresource Integrity (SRI)**
- ✅ SRI en recursos externos (Google Fonts, unpkg)
- ✅ Verifica que los recursos no hayan sido modificados
- ✅ Protege contra compromisos de CDN

### 4. **Prevención de Clickjacking**
- ✅ Header `X-Frame-Options: DENY`
- ✅ Evita que la página se incruste en iframes

### 5. **Protección XSS**
- ✅ Header `X-XSS-Protection: 1; mode=block`
- ✅ Sanitización de inputs con `htmlspecialchars()`
- ✅ Escapado de datos de output

### 6. **Seguridad de Cookies**
- ✅ Flag `HttpOnly` - No accesible desde JavaScript
- ✅ Flag `SameSite=Strict` - Protege contra CSRF
- ✅ Flag `Secure` - Solo se envía por HTTPS (en producción)

### 7. **Prevención de Inyección SQL**
- ✅ Prepared Statements en todas las queries
- ✅ Parámetros parametrizados con `mysqli_prepare()`
- ✅ No concatenación de SQL directo

### 8. **Hashing Seguro de Contraseñas**
- ✅ Cambio de `hash('sha512')` a `password_hash()` con BCRYPT
- ✅ `password_verify()` para validación segura
- ✅ Resistencia a ataques de timing

### 9. **Manejo de Sesiones**
- ✅ `session_regenerate_id()` después de login
- ✅ Nombre de sesión personalizado `GURUSESSIONID`
- ✅ Session ID de 32 caracteres
- ✅ Configuración strict de sesión

### 10. **Control de Errores**
- ✅ Errores PHP no visibles en producción
- ✅ Logging de errores en servidor
- ✅ Mensajes genéricos para usuario final
- ✅ Manejador de excepciones personalizado

### 11. **Headers de Seguridad HTTP**
- ✅ `X-Content-Type-Options: nosniff` - Previene MIME type sniffing
- ✅ `Referrer-Policy` - Controla información de referencia
- ✅ `Permissions-Policy` - Restringe permisos del navegador
- ✅ `Strict-Transport-Security` - Fuerza HTTPS

### 12. **Ocultamiento de Información Sensible**
- ✅ Versión de PHP oculta
- ✅ Header `Server` removido
- ✅ Exposición de PHP deshabilitada
- ✅ No exposición de rutas internas

### 13. **Configuración de .htaccess**
- ✅ Directory listing deshabilitado
- ✅ Acceso restringido a archivos sensibles
- ✅ Headers de seguridad adicionales
- ✅ Protección de archivos de configuración

## Archivos de Seguridad

| Archivo | Propósito |
|---------|-----------|
| `php/seguridad.php` | Headers de seguridad, CSRF, funciones de sanitización |
| `php/session_config.php` | Configuración segura de sesiones |
| `php/error_handler.php` | Manejo seguro de errores sin exponer info |
| `.htaccess` | Configuración de Apache para seguridad |
| `.gitignore` | Protege archivos sensibles de versionado |

## Recomendaciones para Producción

1. **HTTPS Obligatorio**
   - Cambiar `session.cookie_secure` a `1` en `session_config.php`
   - Descomentar `mod_rewrite` en `.htaccess`

2. **Certificado SSL**
   - Obtener certificado SSL válido
   - Implementar HSTS

3. **Credenciales de Base de Datos**
   - Almacenar en variables de entorno
   - Usar archivo `.env` (agregado a `.gitignore`)

4. **Backups**
   - Realizar backups regulares de la BD
   - Almacenar backups fuera del servidor web

5. **Monitoreo**
   - Revisar logs regularmente
   - Implementar alertas de seguridad

6. **Actualizaciones**
   - Mantener PHP actualizado
   - Actualizar librerías regularmente

## Testing de Seguridad

### Ejecutar OWASP ZAP
```bash
php -S localhost:8000
# Abrir OWASP ZAP y ejecutar scan en http://localhost:8000
```

### Verificar Headers
```bash
curl -I http://localhost:8000
```

## Contacto

Para reportar vulnerabilidades, contactar al equipo de desarrollo.
