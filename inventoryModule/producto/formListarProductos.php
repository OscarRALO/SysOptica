<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: #fff; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #333; }
        .actions { margin-bottom: 20px; display: flex; justify-content: space-between; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .btn { padding: 8px 12px; border: none; cursor: pointer; border-radius: 4px; text-decoration: none; color: white; }
        .btn-primary { background-color: #007bff; }
        .btn-warning { background-color: #ffc107; color: black; }
        .btn-danger { background-color: #dc3545; }
    </style>
</head>
<body>

<div class="container">
    <h1>Gestión de Productos</h1>

    <div class="actions">
        <form action="getProducto.php" method="POST" style="display:inline;">
            <input type="hidden" name="accion" value="nuevo">
            <button type="submit" class="btn btn-primary">+ Nuevo Producto</button>
        </form>
        
        <form action="getProducto.php" method="POST" style="display:inline;">
            <input type="hidden" name="accion" value="buscar">
            <input type="text" name="textoBusqueda" placeholder="Buscar producto..." required>
            <button type="submit" class="btn btn-primary">Buscar</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($listaProductos)): ?>
                <?php foreach ($listaProductos as $prod): ?>
                <tr>
                    <td><?php echo $prod['idProducto']; ?></td>
                    <td><?php echo $prod['nombre']; ?></td>
                    <td><?php echo $prod['precio']; ?></td>
                    <td><?php echo $prod['stock']; ?></td>
                    <td>
                        <form action="getProducto.php" method="POST" style="display:inline;">
                            <input type="hidden" name="accion" value="editar">
                            <input type="hidden" name="idProducto" value="<?php echo $prod['idProducto']; ?>">
                            <button type="submit" class="btn btn-warning">Editar</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" style="text-align:center;">No hay productos registrados.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
