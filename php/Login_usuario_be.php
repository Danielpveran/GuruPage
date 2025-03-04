<?php
    //Se indica que se trabajara con sesiones
    session_start();

include 'conexion_be.php';

    $correo = $_POST['correo'];
    $clave = $_POST['clave'];
    $clave = hash('sha512', $clave);


    $validar_login = mysqli_query($conexion, "SELECT * FROM usuario WHERE correo='$correo' and clave='$clave'");


    if (mysqli_num_rows($validar_login) > 0){

        //Con esto se guarda el correo registrado en el cach
        $_SESSION['usuario'] = $correo;
        header("location:../Face.php"); //Si encuentra los datos de registro en la base se le envia a esta pagina!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
        exit();

    }else{
        echo'
        <script>
            alert("Usuario y/o correo equivocados");
            window.location = "../index.php"
        </script>
        ';
        exit();
    }
?>