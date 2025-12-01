<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($producto) ? 'Editar Producto' : 'Nuevo Producto'; ?></title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; background: #fff; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #333; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 8px; box-sizing: border-box; }
        .btn { padding: 10px 15px; border: none; cursor: pointer; border-radius: 4px; color: white; width: 100%; margin-top: 10px; }
        .btn-primary { background-color: #007bff; }
        .btn-secondary { background-color: #6c757d; }
    </style>
</head>
<body>

<div class="container">
    <h1><?php echo isset($producto) ? 'Editar Producto' : 'Nuevo Producto'; ?></h1>
    
    <form action="getProducto.php" method="POST">
        <input type="hidden" name="accion" value="guardar">
        <input type="hidden" name="idProducto" value="<?php echo isset($producto['idProducto']) ? $producto['idProducto'] : ''; ?>">
        
        <div class="form-group">
            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?php echo isset($producto['nombre']) ? $producto['nombre'] : ''; ?>" required>
        </div>
        <div class="form-group">
            <label>Precio:</label>
            <input type="number" step="0.01" name="precio" value="<?php echo isset($producto['precio']) ? $producto['precio'] : ''; ?>" required>
        </div>
        <div class="form-group">
            <label>Stock:</label>
            <input type="number" name="stock" value="<?php echo isset($producto['stock']) ? $producto['stock'] : ''; ?>" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>

    <form action="getProducto.php" method="POST" style="margin-top: 10px;">
        <!-- Al cancelar, volvemos a listar (acción vacía o por defecto) -->
        <button type="submit" class="btn btn-secondary">Cancelar</button>
    </form>
</div>

</body>
</html>
