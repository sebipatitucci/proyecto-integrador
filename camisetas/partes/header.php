<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.3/dist/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light   ">
        <a class="navbar-brand" href="index.php">
            <div class="logo-place mr-3"><a href="index.php"><img src="img/nba-store.png" width="100px"></a></div>
            <div class="options-place">
        </a>
        <button class="navbar-toggler " data-target="#my-nav" data-toggle="collapse" aria-controls="my-nav"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="my-nav" class="collapse navbar-collapse  ">
            <ul class="navbar-nav  ">
                <li class="nav-item active  ">
                    <a class="nav-link text p-4 texto " id="inicio" href="index.php">Inicio<span class="sr-only"></span></a>
                </li>
            </ul>
            <div class="dropdown">
                <button class="btn btn-secondary btn-info dropdown-toggle px-3 texto" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Categorias
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    <a class="dropdown-item" href="gorras.php">Gorras</a>
                    <a class="dropdown-item" href="camisetas.php">Camisetas</a>
                </div>
            </div>
            <div class="d-flex  perfil">
                <ul class="navbar-nav sesion ">
                    <li class="nav-item active">
                        <a href="perfil.php"><p class="mb-0 pr-3 texto" id="perfil">Perfil</p></a>
                    </li>
                </ul>
                <ul class="navbar-nav sesion ">
                    <li class="nav-item active">
                        <a href="controlador/controlador_cerrarsesion.php" class="logout texto">Cerrar sesión</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <br />
    <br />