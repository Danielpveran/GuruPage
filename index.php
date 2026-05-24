<?php 
// Incluir archivo de seguridad
include 'php/seguridad.php';

if(isset($_SESSION['usuario'])){
    header("location: Face.php");
    exit();
}

// Generar token CSRF
$token = generarTokenCSRF();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login y Register - MagtimusPro</title>
    
    <!-- Google Fonts con SRI (Subresource Integrity) -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" 
          rel="stylesheet" 
          integrity="sha384-+5C/2q+5pDQtYVLPyVJlWJgBJkzfLDJKl+Cz/BmGlxOkAFM5BLdLcr3IVp1yQVwQR" 
          crossorigin="anonymous">

    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

        <main>

            <div class="contenedor__todo">
                <div class="caja__trasera">
                    <div class="caja__trasera-login">
                        <h3>¿Ya tienes una cuenta?</h3>
                        <p>Inicia sesión para entrar en la página</p>
                        <button id="btn__iniciar-sesion">Iniciar Sesión</button>
                    </div>
                    <div class="caja__trasera-register">
                        <h3>¿Aún no tienes una cuenta?</h3>
                        <p>Regístrate para que puedas iniciar sesión</p>
                        <button id="btn__registrarse">Regístrarse</button>
                    </div>
                </div>

                <!--Formulario de Login-->
                <div class="contenedor__login-register">
                    <!--Login-->
                    <form action="php/Login_usuario_be.php" method="POST" class="formulario__login">
                        <h2>Iniciar Sesión</h2>
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">
                        <input type="email" placeholder="Correo Electronico" name="correo" required>
                        <input type="password" placeholder="Contraseña" name="clave" required>
                        <button type="submit">Registrarse</button>
                    </form>

                    <!--Register,En el action se debe llamar al archivo php-->
                    <form action="php/registro_usuario_be.php" method="POST" class="formulario__register">
                        <h2>Regístrarse</h2>
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">
                        <input type="text" placeholder="Nombre completo" name="Nombre_completo" required>
                        <input type="email" placeholder="Correo Electronico" name="correo" required>
                        <input type="text" placeholder="Usuario" name="Usuario" required>
                        <input type="password" placeholder="Contraseña" name="clave" required>
                        <button type="submit">Registrarse</button>
                    </form>
                </div>
            </div>

        </main>

        <script src="assets/js/script.js" defer></script>
</body>
</html>