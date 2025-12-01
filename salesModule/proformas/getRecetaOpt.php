<?php
include_once("controllerProforma.php");
include_once(__DIR__ ."/../../shared/pantallaMensaje.php");

session_start();

if(isset($_POST['btnVerReceta'])) {
    $ctrl = new controllerProforma();
    $proforma = $ctrl->obtenerProformaActual();
    $idCliente = $proforma['cliente']['idCliente'];

    $receta = $ctrl->buscarReceta($idCliente);

    if($receta) {
        // Guardamos receta en sesión temporalmente
        $_SESSION['receta_ram'] = $receta;
        $msg = new pantallaMensaje();
        $msg->mensajeShow(3, "RECETA ENCONTRADA Y ASOCIADA: <br> OD: ".$receta['esfera_od'], "<a href='getEnlaceProforma.php'>Volver a la Proforma</a>");
    } else {
        $msg = new pantallaMensaje();
        $msg->mensajeShow(2, "NO EXISTE RECETA PARA ESTE CLIENTE", "<a href='getEnlaceProforma.php'>Volver</a>");
    }
}
?>