<?php
session_start();
$conexion = new mysqli("localhost", "root", "", "trabajo");
if ($conexion->connect_error) die("Error: " . $conexion->connect_error);

$id_producto = intval($_GET['id']);
$producto = $conexion->query("SELECT * FROM productos WHERE id_productos = $id_producto")->fetch_assoc();

// Obtener comentarios del producto
$sqlComentarios = "
    SELECT c.comentario, c.fecha, u.nombre AS usuario
    FROM comentarios c
    JOIN usuario u ON c.id_usuarios = u.id_usuario
    WHERE c.id_productos = $id_producto
    ORDER BY c.fecha DESC
";
$resultComentarios = $conexion->query($sqlComentarios);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $producto['tipo_de_producto']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2><?php echo $producto['tipo_de_producto']; ?></h2>
    <p><?php echo $producto['detalle']; ?></p>

    <hr>
    <h4>Comentarios:</h4>

    <?php if ($resultComentarios->num_rows > 0): ?>
        <?php while ($comentario = $resultComentarios->fetch_assoc()): ?>
            <div class="mb-3 border rounded p-3 bg-white shadow-sm">
                <strong><?php echo htmlspecialchars($comentario['usuario']); ?></strong>
                <small class="text-muted"><?php echo $comentario['fecha']; ?></small>
                <p><?php echo nl2br(htmlspecialchars($comentario['comentario'])); ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="text-muted">No hay comentarios aún.</p>
    <?php endif; ?>

    <hr>
    <h5>Agregar un comentario:</h5>

    <?php if (isset($_SESSION['id'])): ?>
        <form action="controlador/controlador_comentarios.php" method="POST">
            <input type="hidden" name="producto_id" value="<?php echo $id_producto; ?>">
            <div class="mb-3">
                <textarea name="comentario" class="form-control" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Enviar comentario</button>
        </form>
    <?php else: ?>
        <div class="alert alert-warning">Debes <a href="login.php">iniciar sesión</a> para comentar.</div>
    <?php endif; ?>

    <a href="index.php" class="btn btn-secondary mt-3">Volver al inicio</a>
</div>
</body>
</html>

<?php $conexion->close(); ?>
