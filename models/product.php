include_once("conexion.php");

class Product {

private $id;
private $nombre;
private $precio;
private $stock;

public function registrar($nombre, $precio, $stock) {
$objConexion = new conexion();
$link = $objConexion->conectarBD();

$nombre = $link->real_escape_string($nombre);
$precio = floatval($precio);
$stock = intval($stock);

$sql = "INSERT INTO productos (nombre, precio, stock, estado)
VALUES ('$nombre', '$precio', '$stock', 1)";

$resultado = $link->query($sql);

$objConexion->desConectarBD($link);

return $resultado;
}

public function modificar($id, $nombre, $precio, $stock) {
$objConexion = new conexion();
$link = $objConexion->conectarBD();

$id = intval($id);
$nombre = $link->real_escape_string($nombre);
$precio = floatval($precio);
$stock = intval($stock);

$sql = "UPDATE productos
SET nombre = '$nombre', precio = '$precio', stock = '$stock'
WHERE idProducto = $id";

$resultado = $link->query($sql);

$objConexion->desConectarBD($link);

return $resultado;
}

public function obtenerPorId($id) {
$objConexion = new conexion();
$link = $objConexion->conectarBD();

$id = intval($id);
$sql = "SELECT idProducto, nombre, precio, stock
FROM productos
WHERE idProducto = $id LIMIT 1";

$resultado = $link->query($sql);

$respuesta = $resultado ? $resultado->fetch_assoc() : null;

$objConexion->desConectarBD($link);

return $respuesta;
}

public function buscarProducto($texto) {
$objConexion = new conexion();
$link = $objConexion->conectarBD();

$texto = $link->real_escape_string($texto);

$sql = "SELECT idProducto, nombre, precio, stock
FROM productos
WHERE nombre LIKE '%$texto%' AND estado = 1
LIMIT 10";

$result = $link->query($sql);

$respuesta = [];
if ($result) {
while ($row = $result->fetch_assoc()) {
$respuesta[] = $row;
}
}

$objConexion->desConectarBD($link);

return $respuesta;
}

public function listarProducto() {
$objConexion = new conexion();
$link = $objConexion->conectarBD();

$sql = "SELECT idProducto, nombre, precio, stock
FROM productos
WHERE estado = 1";

$resultado = $link->query($sql);

$respuesta = [];
if ($resultado) {
while ($fila = $resultado->fetch_assoc()) {
$respuesta[] = $fila;
}
}

$objConexion->desConectarBD($link);

return $respuesta;
}
}
