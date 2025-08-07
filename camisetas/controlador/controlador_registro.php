<?php
if (!empty($_POST['registro'])) {
    if(empty($_POST['nombre']) || empty($_POST['apellido']) || empty($_POST['usuario']) || empty($_POST['clave'])) {
        echo "<div class='alert alert-danger'>Por favor, completa todos los campos.</div>";
    } else {
        $nombre = trim($_POST['nombre']);
        $apellido = trim($_POST['apellido']);
        $usuario = trim($_POST['usuario']);
        $clave = md5(trim($_POST['clave']));
        $sql = "INSERT INTO usuario (nombre, apellido, usuario, clave) VALUES ('$nombre', '$apellido', '$usuario', '$clave')";
        $result = mysqli_query($conexion, $sql);
        if ($result) {
            echo "<div class='alert alert-success'>Registro exitoso.</div>";
        } else {
            echo "<div class='alert alert-danger'>Error al registrar. Por favor, intenta de nuevo.</div>";
        }
    }
}
?>