<?php

//Se llama al archivo de conexion a la base de datos
include 'conexion_be.php';

//Se guardan las variables creadas en el html input en variables de php
    $Nombre_completo = $_POST['Nombre_completo'];
    $correo = $_POST['correo'];
    $Usuario = $_POST['Usuario'];
    $clave = $_POST['clave'];
//Se incripta la clave
    $clave = hash('sha512', $clave);
//Se crea una query para insertar los valores,Es importante que al igresar los datos esten el el mismo orden tanto en el insert into como en el values
    $query1 = "INSERT INTO usuario(NombreCompleto, Correo, Usuario, Clave) 
              VALUES('$Nombre_completo', '$correo', '$Usuario', '$clave')";

//Verificacion de repetidos

    $verificar_correo = mysqli_query($conexion, "SELECT * FROM usuario WHERE correo='$correo' ");
    $verificar_usuario = mysqli_query($conexion, "SELECT * FROM usuario WHERE Usuario='$Usuario' ");


//Si encuentra un correo igual al que se esta ingresando se imprime un mensaje y se cierra el codigo
    if(mysqli_num_rows($verificar_correo) > 0 ){

        echo '
            <script>
                alert("Este correo ya esta registrado");
                window.location = "../index.php"
            </script>
        ';
        exit();
        mysqli_close($conexion);
    }

    if(mysqli_num_rows($verificar_usuario) > 0 ){

        echo '
            <script>
                alert("Este usuario ya esta registrado");
                window.location = "../index.php"
            </script>
        ';
        exit();
        mysqli_close($conexion);
    }



//Sellama a la conexion y despues se llama a la query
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