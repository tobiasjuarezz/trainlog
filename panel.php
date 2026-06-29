<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TrainLog - Panel</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Arial, sans-serif; background: #1a1a1a; color: white; }
    .header { background: #2a2a2a; padding: 20px; display: flex; justify-content: space-between; align-items: center; }
    .header h1 { color: #f5c518; }
    .header a { color: #aaa; text-decoration: none; font-size: 14px; }
    .header a:hover { color: #f5c518; }
    .contenido { max-width: 600px; margin: 40px auto; padding: 0 20px; }
    h2 { color: #f5c518; margin-bottom: 20px; }
    .formulario { background: #2a2a2a; padding: 30px; border-radius: 10px; }
    select, input, textarea { width: 100%; padding: 12px; margin-bottom: 15px; border: none; border-radius: 6px; background: #3a3a3a; color: white; font-size: 15px; }
    button { width: 100%; padding: 12px; background: #f5c518; border: none; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer; }
    button:hover { background: #e0b015; }
    .ok { color: #44ff44; text-align: center; margin-bottom: 15px; font-size: 14px; }
  </style>
</head>
<body>
  <div class="header">
    <h1>TrainLog</h1>
    <span>Hola, <?php echo $_SESSION['usuario_nombre']; ?> | <a href="logout.php">Cerrar sesión</a> | <a href="historial.php">Ver historial</a></span>
  </div>
  <div class="contenido">
    <h2>Registrar entrenamiento</h2>
    <?php if (isset($_GET['ok'])) echo '<p class="ok">Entrenamiento guardado!</p>'; ?>
    <div class="formulario">
      <form action="guardarentrenamiento.php" method="POST">
        <select name="tipo">
          <option value="MMA">MMA</option>
          <option value="Kickboxing">Kickboxing</option>
          <option value="Funcional">Funcional</option>
          <option value="Otro">Otro</option>
        </select>
        <input type="number" name="duracion" placeholder="Duración en minutos" required>
        <input type="date" name="fecha" required>
        <textarea name="notas" placeholder="Notas (opcional)" rows="4"></textarea>
        <button type="submit">Guardar</button>
      </form>
    </div>
  </div>
</body>
</html>