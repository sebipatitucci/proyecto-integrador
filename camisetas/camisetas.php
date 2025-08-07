<?php
 require_once('conexion/conexion.php');
 require_once('partes/header.php');
 
        $user = 'root';
        $pass = '';
        $dbname = 'trabajo';
        $host = 'localhost';

        $sql = "SELECT *

        FROM productos

        WHERE categoria = 1";

       $result = mysqli_query($conexion, $sql);
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

        if (count($rows) == 0) {
            echo('<div class="alert alert-danger">No hay productos disponibles</div>');
            require_once('partes/footer.php');
            exit();}

        echo('<h1 class="text-center py-3">Camisetas</h1>');

        echo('<div class="row row-cols-1 row-cols-md-3 justify-content-center text-center py-5">') ;
        for ($i=0; $i < count($rows) ; $i++) {
            echo('<div class="card col-md-3 m-2" >');
            echo('<div class="card-body">');
            echo('<h3 class="card-title" >' . $rows[$i]['tipo_de_producto'] . '</h3>' );
            echo('<img class="img-fluid" src="' . $rows[$i]['foto_url'] .'" >');
            echo('<p class="card-text text-center mt-2 precio" >$' . $rows[$i]['precio'] . '</p>' );
            echo('<a class="btn btn-info detalles" href="detalle.php?id=' . $rows[$i]['id_productos'] . '"> Detalles </a>' );

            echo('</div>');
            echo('</div>');
        }
        echo('</div>');
        require_once('partes/footer.php');
?>