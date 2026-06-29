<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TrainLog - Registro</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Arial, sans-serif; background: #1a1a1a; display: flex; justify-content: center; align-items: center; height: 100vh; }
    .caja { background: #2a2a2a; padding: 40px; border-radius: 10px; width: 350px; }
    h1 { color: #f5c518; text-align: center; margin-bottom: 30px; }
    input { width: 100%; padding: 12px; margin-bottom: 15px; border: none; border-radius: 6px; background: #3a3a3a; color: white; font-size: 15px; }
    button { width: 100%; padding: 12px; background: #f5c518; border: none; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer; }
    button:hover { background: #e0b015; }
    .link { text-align: center; margin-top: 15px; color: #aaa; font-size: 14px; }
    .link a { color: #f5c518; text-decoration: none; }
    .error { color: #ff4444; text-align: center; margin-bottom: 15px; font-size: 14px; }
  </style>
</head>
<body>
  <div class="caja">
    <h1>Registrarse</h1>
    <?php if (isset($_GET['error'])) echo '<p class="error">El email ya está registrado</p>'; ?>
    <form action="guardarregistro.php" method="POST">
      <input type="text" name="nombre" placeholder="Nombre" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="contrasena" placeholder="Contraseña" required>
      <button type="submit">Crear cuenta</button>
    </form>
    <div class="link">
      ¿Ya tenés cuenta? <a href="index.php">Iniciá sesión</a>
    </div>
  </div>
</body>
</html>