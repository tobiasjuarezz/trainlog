<?php
session_start();
include 'conexion.php';

$email = $_POST['email'];
$contrasena = $_POST['contrasena'];

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $usuario = $resultado->fetch_assoc();
    if (password_verify($contrasena, $usuario['contrasena'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        header("Location: panel.php");
    } else {
        header("Location: index.php?error=1");
    }
} else {
    header("Location: index.php?error=1");
}
?>