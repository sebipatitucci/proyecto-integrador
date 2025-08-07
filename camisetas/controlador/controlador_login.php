<?php
session_start();

if(isset($_POST['btningresar'])) {
    if(!empty($_POST['usuario']) && !empty($_POST['password'])) {
        $usuario = $_POST['usuario'];
        $password = md5($_POST['password']);
        $sql = "SELECT * FROM usuario WHERE usuario = '$usuario' AND clave = '$password'";

        $result = $conexion->query($sql);
        if($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $_SESSION['id'] = $user['id_usuario'];
            $_SESSION['nombre'] = $user['nombre'];
            $_SESSION['apellido'] = $user['apellido'];
            $_SESSION['usuario'] = $user['usuario'];
            header("Location: index.php");
        } else {
            echo "<p class='alert alert-danger'>Usuario o contraseña incorrectos.</p>";
        }

    } else {
        echo "<p class='alert alert-danger'>Por favor, complete todos los campos.</p>";
    }
}

?>