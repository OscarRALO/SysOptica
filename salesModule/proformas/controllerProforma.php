<?php
// Usamos SESSION para manejar la proforma en RAM (temporal)
if (session_status() == PHP_SESSION_NONE) { session_start(); }

class controllerProforma {

    // Inicia una proforma vacía en memoria
    public function nuevaProforma() {
        if(!isset($_SESSION['proforma_ram'])) {
            $_SESSION['proforma_ram'] = array(
                'cliente' => null,
                'detalles' => array(),
                'total' => 0
            );
        }
    }

    public function setCliente($cliente) {
        $this->nuevaProforma();
        $_SESSION['proforma_ram']['cliente'] = $cliente;
    }

    public function agregarProductoLista($idProducto, $nombre, $precio, $cantidad) {
        $this->nuevaProforma();

        // Calcular subtotal (Lógica de DetalleProforma en RAM)
        $subtotal = $precio * $cantidad;

        $detalle = array(
            'idProducto' => $idProducto,
            'nombre' => $nombre,
            'precio' => $precio,
            'cantidad' => $cantidad,
            'subtotal' => $subtotal
        );

        // Agregar a la lista
        $_SESSION['proforma_ram']['detalles'][] = $detalle;

        // Recalcular Total
        $this->refrescarTotal();
    }

    public function eliminarProductoLista($index) {
        if(isset($_SESSION['proforma_ram']['detalles'][$index])) {
            unset($_SESSION['proforma_ram']['detalles'][$index]);
            // Reindexar array
            $_SESSION['proforma_ram']['detalles'] = array_values($_SESSION['proforma_ram']['detalles']);
            $this->refrescarTotal();
        }
    }

    private function refrescarTotal() {
        $total = 0;
        foreach($_SESSION['proforma_ram']['detalles'] as $d) {
            $total += $d['subtotal'];
        }
        $_SESSION['proforma_ram']['total'] = $total;
    }

    public function obtenerProformaActual() {
        $this->nuevaProforma();
        return $_SESSION['proforma_ram'];
    }

    public function buscarReceta($idCliente) {
        include_once(__DIR__ . '/../../models/recetaOp.php');
        $objReceta = new RecetaOp();
        return $objReceta->buscarReceta($idCliente);
    }

    public function guardarProforma() {
        $proformaRam = $this->obtenerProformaActual();

        if(empty($proformaRam['cliente']) || empty($proformaRam['detalles'])) {
            return 0;
        }

        include_once(__DIR__ . '/../../models/proforma.php');
        $objProformaModel = new proforma();

        $idCliente = $proformaRam['cliente']['idCliente'];
        $total = $proformaRam['total'];
        $detalles = $proformaRam['detalles'];

        $idGenerado = $objProformaModel->guardarProforma($idCliente, $total, $detalles);

        if($idGenerado > 0) {
            // Limpiar RAM si se guardó con éxito
            unset($_SESSION['proforma_ram']);
        }

        return $idGenerado;
    }
}
?>