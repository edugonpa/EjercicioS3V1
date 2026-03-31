<?php

require_once '../models/Producto.php';

$productos = Producto::listar();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
</head>
<body>
    <h2>Nuevo Producto</h2>
    
    <form action="../controllers/ProductoController.php" method="POST">
        <input type="text" name="nombre" required>
        <button type="submit">Guardar</button>
    </form>

    <h2>Listado</h2>
    <ul>
        <?php foreach ($productos as $p): ?>
            <li><?= htmlspecialchars($p["nombre"]) ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>