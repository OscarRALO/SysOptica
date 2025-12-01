<?php
session_start();

function validarBoton($boton) {
    return isset($boton);
}

$boton = isset($_POST["botonEnlace"]) ? $_POST["botonEnlace"] : null;

if (validarBoton($boton)) {

    include_once("formularioCliente.php");
    $form = new FormularioCliente();
    $form->formularioClienteShow();

} else {

    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
    $objMensaje = new pantallaMensaje();
    $objMensaje->mensajeShow(
        1,
        "ERROR 01 - ACCESO DENEGADO",
        "<a href='../../securityModule/pantallaPanelControl.php'>Volver al panel</a>"
    );
}
// Este script decide qué vista mostrar inicialmente o navega entre ellas
/*session_start();
include_once("controllerProforma.php");
$objCtrl = new controllerProforma();

if(isset($_POST['accion']) && $_POST['accion'] == 'resumen') {
    // Ir al resumen
    include_once("resumenProforma.php");
    $vista = new ResumenProforma();

    // Obtener datos de receta si existen en sesion, sino null
    $receta = isset($_SESSION['receta_ram']) ? $_SESSION['receta_ram'] : null;
    $vista->resumenProformaShow($objCtrl->obtenerProformaActual(), $receta);

} elseif(isset($_SESSION['proforma_ram']['cliente'])) {
    // Si ya hay cliente seleccionado, volver al formulario principal
    include_once("formularioProforma.php");
    $vista = new FormularioProforma();
    $vista->formularioProformaShow($_SESSION['proforma_ram']['cliente'], null, $objCtrl->obtenerProformaActual());
} else {
    // Inicio: Buscar Cliente
    include_once("formularioCliente.php");
    $vista = new FormularioCliente();
    $vista->show();
}*/
?>