<?php
include 'conexion/conexion.php';
?>


<form class="row g-3 buscador" action="" method="GET">
    <div class="col-auto">
    <input type="text" name="busqueda" placeholder="Busca tu producto" class="form-control input-busqueda" required>
    </div>
    <div class="col-auto">
    <input class="btn btn-primary buscador-boton" type="submit" name="enviar" value="Buscar">
    </div>
</form>

<?php
if (isset($_GET['enviar'])) {
    $busqueda = $_GET['busqueda'];

    // Evitar inyección SQL
    $busqueda = $conexion->real_escape_string($busqueda);

    $sql = "SELECT * FROM productos WHERE tipo_de_producto LIKE '%$busqueda%' OR detalle LIKE '%$busqueda%'";
    $result = $conexion->query($sql);

    echo('<h1 class="text-center title"> RESULTADOS PARA: ' . htmlspecialchars($busqueda) . ' </h1>');
    if ($result->num_rows > 0) {
        echo('<div class="row">');
        while ($row = $result->fetch_assoc()) {
            echo('<div class="card text-center col-md-3 col-sm-2 ">');
            echo('<div class="card-body">');
            echo "<h4 class=\"card-title text-center\">" . htmlspecialchars($row['tipo_de_producto']) . "</h4>";
            echo "<img src='" . htmlspecialchars($row['foto_url']) . "' class=\"img-fluid\" alt='" . htmlspecialchars($row['tipo_de_producto']) . "' width='100'>";
            echo "<p class=\"precio\">$" . htmlspecialchars($row['precio']) . "</p>";
            echo('<a class="btn btn-info detalles" href="detalle.php?id=' .  $row['id_productos'] .'"> Detalles </a>' );
            echo('</div>');
            echo('</div>');
        }
        echo('</div>');
    } else {
        echo "No se encontraron resultados para '" . htmlspecialchars($busqueda) . "'";
    }
}
?>
