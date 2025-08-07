<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/login.css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
    <link href="https://tresplazas.com/web/img/big_punto_de_venta.png" rel="shortcut icon">
    <title>Editar perfil</title>
</head>
<?php
session_start();
if (!isset($_SESSION['id'])) {
    die("Acceso denegado");
}

$conn = new mysqli("localhost", "root", "", "trabajo");
$id = $_SESSION['id'];

$resultado = $conn->query("SELECT nombre, apellido, usuario FROM usuario WHERE id_usuario = $id");
$usuario = $resultado->fetch_assoc();
?>

<body>
    
<img class="wave" src="img/wave.png">
    <div class="container">
        <div class="img">
            <img src="img/bg.svg">
        </div>
        <div class="login-content">
            <form method="post" action="controlador/controlador_editarperfil.php">
                <h2 class="title">EDITA TU PERFIL</h2>
                <?php
                include 'conexion/conexion.php';
                include 'controlador/controlador_registro.php';
                ?>
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <div class="input-div ">
                    <div class="i">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="form-floating">
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required><br>
                    </div>
                </div>
                <div class="input-div ">
                    <div class="i">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="form-floating">
                        <input type="text" name="apellido" value="<?php echo htmlspecialchars($usuario['apellido']); ?>" required><br>
                    </div>
                </div>
                <div class="input-div ">
                    <div class="i">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="form-floating">
                        <input type="text" name="usuario" value="<?php echo htmlspecialchars($usuario['usuario']); ?>" required><br>
                    </div>
                </div>
                <div class="input-div ">
                    <div class="i">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="form-floating">
                       <input type="password" name="clave" placeholder="Nueva clave (opcional)"><br>
                    </div>
                </div>
                <div class="view">
                    <div class="fas fa-eye verPassword" onclick="vista()" id="verPassword"></div>
                </div>
                <div class="text-center">
                    <a class="font-italic isai5" href="index.php">Volver al inicio</a>
                </div>
                <input type="submit" class="btn" value="Guardar cambios">
            </form>
        </div>
    </div>
    <script src="js/fontawesome.js"></script>
    <script src="js/main.js"></script>
    <script src="js/main2.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/bootstrap.bundle.js"></script>
</body>
