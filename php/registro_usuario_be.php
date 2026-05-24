<?php

//Se llama al archivo de conexion a la base de datos
include 'conexion_be.php';

//Se guardan las variables creadas en el html input en variables de php
    $Nombre_completo = mysqli_real_escape_string($conexion, trim($_POST['Nombre_completo']));
    $correo = mysqli_real_escape_string($conexion, trim($_POST['correo']));
    $Usuario = mysqli_real_escape_string($conexion, trim($_POST['Usuario']));
    $clave = trim($_POST['clave']);

    if (empty($Nombre_completo) || empty($correo) || empty($Usuario) || empty($clave)) {
        echo '
            <script>
                alert("Todos los campos son obligatorios");
                window.location = "../index.php"
            </script>
        ';
        mysqli_close($conexion);
        exit();
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo '
            <script>
                alert("Ingrese un correo electrónico válido");
                window.location = "../index.php"
            </script>
        ';
        mysqli_close($conexion);
        exit();
    }

//Se incripta la clave
    $clave = hash('sha512', $clave);

//Verificacion de repetidos
    $verificar_correo = mysqli_query($conexion, "SELECT * FROM usuario WHERE Correo='$correo'");
    $verificar_usuario = mysqli_query($conexion, "SELECT * FROM usuario WHERE Usuario='$Usuario'");

//Si encuentra un correo igual al que se esta ingresando se imprime un mensaje y se cierra el codigo
    if(mysqli_num_rows($verificar_correo) > 0 ){
        echo '
            <script>
                alert("Este correo ya está registrado");
                window.location = "../index.php"
            </script>
        ';
        mysqli_close($conexion);
        exit();
    }

    if(mysqli_num_rows($verificar_usuario) > 0 ){
        echo '
            <script>
                alert("Este usuario ya está registrado");
                window.location = "../index.php"
            </script>
        ';
        mysqli_close($conexion);
        exit();
    }

//Se crea una query para insertar los valores,Es importante que al igresar los datos esten el el mismo orden tanto en el insert into como en el values
    $query1 = "INSERT INTO usuario(NombreCompleto, Correo, Usuario, Clave) 
              VALUES('$Nombre_completo', '$correo', '$Usuario', '$clave')";

//Se llama a la conexion y despues se llama a la query
    $ejecutar = mysqli_query($conexion, $query1);

    if($ejecutar){
        echo '
            <script>
                alert("Registrado exitosamente");
                window.location = "../index.php"
            </script>
        ';
    }
    else{
        echo '
        <script>
            alert("Intente de nuevo");
            window.location = "../index.php"
        </script>
    ';
    }

    mysqli_close($conexion);
?>