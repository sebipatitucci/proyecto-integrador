<?php

    // function obtenerRows($sql){
    //     $user = 'root';
    //     $pass = '';
    //     $dbname = 'trabajo';
    //     $host = 'localhost';

    //     try {
    //         $conexionPDO = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    //         $consulta = $conexionPDO->prepare($sql);
    //         $consulta->execute();
    //         $rows = $consulta->fetchAll(PDO::FETCH_ASSOC);
    //         return $rows;
    
    //     } catch (PDOException $e) {
    //         echo( "Error: " . $e->getMessage() . "<br/>");
    //     }
    // }

    // function insertarRow($sql){
    //     echo('Guardando datos');
    // }

    $conexion = new mysqli('localhost', 'root', '', 'trabajo');
    $conexion->set_charset("utf8");
?>