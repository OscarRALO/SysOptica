<?php
session_start();

function validarBoton($boton) {
    return isset($boton);
}

$boton = ($_POST["botonBuscarProducto"]) ;

if (validarBoton($boton)) {
    include_once("controllerProducto.php");
    $controllerProducto = new controllerProducto ();
    $controllerProducto ->mostrarproducto();

} else {

    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
    $objMensaje = new pantallaMensaje();
    $objMensaje->mensajeShow(
        1,
        "ERROR 01 - ACCESO DENEGADO",
        "<a href='../../securityModule/pantallaPanelControl.php'>Volver al panel</a>"
    );
}
?>