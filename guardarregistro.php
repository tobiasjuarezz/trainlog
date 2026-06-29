<?php
include 'conexion.php';

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$contrasena = password_hash($_POST['contrasena'], PASSWORD_BCRYPT);

$stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, contrasena) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nombre, $email, $contrasena);

if ($stmt->execute()) {
    header("Location: index.php");
} else {
    header("Location: registro.php?error=1");
}
?>