<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}
include 'conexion.php';

$usuario_id = $_SESSION['usuario_id'];
$tipo = $_POST['tipo'];
$duracion = $_POST['duracion'];
$fecha = $_POST['fecha'];
$notas = $_POST['notas'];

$stmt = $conn->prepare("INSERT INTO entrenamientos (usuario_id, tipo, duracion, fecha, notas) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("isiss", $usuario_id, $tipo, $duracion, $fecha, $notas);

if ($stmt->execute()) {
    header("Location: panel.php?ok=1");
} else {
    header("Location: panel.php?error=1");
}
?>