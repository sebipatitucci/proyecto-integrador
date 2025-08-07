<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/login.css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
    <!-- <link rel="stylesheet" href="css/all.min.css"> -->
    <!-- <link rel="stylesheet" href="css/fontawesome.min.css"> -->
    <link href="https://tresplazas.com/web/img/big_punto_de_venta.png" rel="shortcut icon">
    <title>Registro de usuario</title>
</head>

<body>
    <img class="wave" src="img/wave.png">
    <div class="container">
        <div class="img">
            <img src="img/bg.svg">
        </div>
        <div class="login-content">
            <form method="post" action="">
                <h2 class="title">REGISTRATE</h2>
                <?php
                include 'conexion/conexion.php';
                include 'controlador/controlador_registro.php';
                ?>
                <div class="input-div ">
                    <div class="i">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="form-floating">
                        <input type="text" class="form-control" id="floatingNombre" placeholder="Nombre" name="nombre">
                    </div>
                </div>
                <div class="input-div ">
                    <div class="i">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="form-floating">
                        <input type="text" class="form-control" id="floatingApellido" placeholder="Apellido" name="apellido">
                    </div>
                </div>
                <div class="input-div ">
                    <div class="i">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="form-floating">
                        <input type="text" class="form-control" id="floatingUsuario" placeholder="Usuario" name="usuario">
                    </div>
                </div>
                <div class="input-div ">
                    <div class="i">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="form-floating">
                        <input type="password" class="form-control" id="floatingPassword" placeholder="Contraseña" name="clave">
                    </div>
                </div>
                <div class="view">
                    <div class="fas fa-eye verPassword" onclick="vista()" id="verPassword"></div>
                </div>

                <div class="text-center">
                    <a class="font-italic isai5" href="login.php">Ya tienes cuenta?</a>
                </div>
                <input name="registro" class="btn" type="submit" value="REGISTRARSE">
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

</html>