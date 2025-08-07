<?php
session_start();
if (!isset($_SESSION['id'])) {
    die("Acceso denegado");
}

$conn = new mysqli("localhost", "root", "", "trabajo");
$id = $_SESSION['id'];

// Obtener datos del formulario
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$usuario = $_POST['usuario'];
$clave = $_POST['clave'];

// Validar que no estén vacíos
if (empty($nombre) || empty($apellido) || empty($usuario)) {
    die("Campos obligatorios incompletos.");
}

if (!empty($clave)) {
    // Si se ingresó una nueva clave, actualizar también la clave (hasheada)
    $clave_hash = md5($clave);
    $stmt = $conn->prepare("UPDATE usuario SET nombre=?, apellido=?, usuario=?, clave=? WHERE id_usuario=?");
    $stmt->bind_param("ssssi", $nombre, $apellido, $usuario, $clave_hash, $id);
} else {
    // Si no se ingresó clave, no actualizar ese campo
    $stmt = $conn->prepare("UPDATE usuario SET nombre=?, apellido=?, usuario=? WHERE id_usuario=?");
    $stmt->bind_param("sssi", $nombre, $apellido, $usuario, $id);
}

if ($stmt->execute()) {
    header("Location: ../index.php");
    exit();
} else {
    echo "Error al actualizar perfil.";
}

$stmt->close();
$conn->close();
