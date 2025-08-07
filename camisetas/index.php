<?php

    require_once('conexion/conexion.php');
    require_once('partes/header.php');

    include_once('buscador.php');

    $sql = "SELECT * FROM `productos`";
    $result = $conexion->query($sql);
    $rows = $result->fetch_all(MYSQLI_ASSOC);

    
    echo('<h1 class="text-center title"> PRODUCTOS </h1>');
    echo('<div class="row">');
    
    for ($i=0; $i < count($rows) ; $i++) {
        echo('<div class="card text-center col-md-3 col-sm-2 ">');
            echo('<div class="card-body">');
                echo('<h4  class="card-title text-center">' . $rows[$i]['tipo_de_producto'] . '</h4>'   );
                echo('<img class="img-fluid" src="'.  $rows[$i]['foto_url'] .'">');
                echo('<p class="precio">'.'$' . $rows[$i]['precio'] . '</p>' );
                echo('<a class="btn btn-info detalles" href="detalle.php?id=' .  $rows[$i]['id_productos'] .'"> Detalles </a>' );
            echo('</div>');
        echo('</div>');
    }
    echo('</div >');



    require_once('partes/footer.php');
?>