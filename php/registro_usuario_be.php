<?php

//Se llama al archivo de conexion a la base de datos
include 'conexion_be.php';

//Se guardan las variables creadas en el html input en variables de php
    $Nombre_completo = $_POST['Nombre_completo'];
    $correo = $_POST['correo'];
    $Usuario = $_POST['Usuario'];
    $clave = $_POST['clave'];
    
//Se crea una query para insertar los valores,Es importante que al igresar los datos esten el el mismo orden tanto en el insert into como en el values
    $query = "INSERT INTO usuario(NombreCompleto, Correo, Usuario, Clave) 
              VALUES('$Nombre_completo', '$correo', '$Usuario', '$clave')";

//Sellama a la conexion y despues se llama a la query
    $ejecutar = mysqli_query($conexion, $query);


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

?>