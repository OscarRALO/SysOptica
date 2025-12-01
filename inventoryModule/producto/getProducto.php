<?php
session_start();

// Validar que el usuario tenga acceso o que venga de una acción válida
$botonEnlace = isset($_POST["botonEnlace"]);
$accion = isset($_POST["accion"]) ? $_POST["accion"] : "";

if ($botonEnlace || !empty($accion)) {
    include_once("controllerProducto.php");
    $controllerProducto = new controllerProducto();
    // Delegamos toda la orquestación al controlador
    $controllerProducto->procesarSolicitud();

} else {
    // Si no viene del panel ni tiene acción definida, acceso denegado
    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
    $objMensaje = new pantallaMensaje();
    $objMensaje->mensajeShow(
        1,
        "ERROR 01 - ACCESO DENEGADO",
        "<a href='../../securityModule/pantallaPanelControl.php'>Volver al panel</a>"
    );
}
?>