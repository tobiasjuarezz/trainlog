<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}
include 'conexion.php';

$usuario_id = $_SESSION['usuario_id'];
$stmt = $conn->prepare("SELECT * FROM entrenamientos WHERE usuario_id = ? ORDER BY fecha DESC");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$resultado = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TrainLog - Historial</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Arial, sans-serif; background: #1a1a1a; color: white; }
    .header { background: #2a2a2a; padding: 20px; display: flex; justify-content: space-between; align-items: center; }
    .header h1 { color: #f5c518; }
    .header a { color: #aaa; text-decoration: none; font-size: 14px; margin-left: 10px; }
    .header a:hover { color: #f5c518; }
    .contenido { max-width: 700px; margin: 40px auto; padding: 0 20px; }
    h2 { color: #f5c518; margin-bottom: 20px; }
    .tarjeta { background: #2a2a2a; padding: 20px; border-radius: 10px; margin-bottom: 15px; border-left: 4px solid #f5c518; }
    .tarjeta h3 { color: #f5c518; margin-bottom: 8px; }
    .tarjeta p { color: #aaa; font-size: 14px; margin-bottom: 4px; }
    .vacio { text-align: center; color: #aaa; margin-top: 40px; font-size: 16px; }
  </style>
</head>
<body>
  <div class="header">
    <h1>TrainLog</h1>
    <div>
      Hola, <?php echo $_SESSION['usuario_nombre']; ?>
      <a href="panel.php">Nuevo entrenamiento</a>
      <a href="logout.php">Cerrar sesión</a>
    </div>
  </div>
  <div class="contenido">
    <h2>Historial de entrenamientos</h2>
    <?php if ($resultado->num_rows === 0): ?>
      <p class="vacio">Todavía no registraste ningún entrenamiento.</p>
    <?php else: ?>
      <?php while ($fila = $resultado->fetch_assoc()): ?>
        <div class="tarjeta">
          <h3><?php echo $fila['tipo']; ?></h3>
          <p>Fecha: <?php echo $fila['fecha']; ?></p>
          <p>Duración: <?php echo $fila['duracion']; ?> minutos</p>
          <?php if ($fila['notas']): ?>
            <p>Notas: <?php echo $fila['notas']; ?></p>
          <?php endif; ?>
        </div>
      <?php endwhile; ?>
    <?php endif; ?>
  </div>
</body>
</html>