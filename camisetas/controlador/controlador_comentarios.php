<?php
session_start();
$conexion = new mysqli("localhost", "root", "", "trabajo");
if ($conexion->connect_error) die("Error: " . $conexion->connect_error);

if (isset($_POST['producto_id'], $_POST['comentario'], $_SESSION['id'])) {
    $producto_id = intval($_POST['producto_id']);
    $usuario_id = intval($_SESSION['id']);
    $comentario = $conexion->real_escape_string(trim($_POST['comentario']));

    if (!empty($comentario)) {
        $sql = "INSERT INTO comentarios (id_productos, id_usuarios, comentario, fecha)
                VALUES ($producto_id, $usuario_id, '$comentario', NOW())";
        $conexion->query($sql);
    }

    header("Location: ../detalle.php?id=$producto_id");
} else {
    echo "Acceso no autorizado.";
}
?>
