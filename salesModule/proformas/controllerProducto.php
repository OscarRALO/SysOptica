<?php
class ControllerProducto {

    public function mostrarproducto() {
        include_once(__DIR__ . '/../../models/product.php');
        $objProd = new Product();
        $respuesta = $objProd->listarProducto();
         
        if ($respuesta == NULL) {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR 01 - No existe productos",
                "<form action='getEnlaceComprobante.php' method='post' style='display:inline'>
                    <input type='hidden' name='botonEnlace' value='1'>
                    <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver a intentar</button>
                 </form>"
            );

        } else {
            include_once(__DIR__ . "/../proformas/formularioProforma.php");
            $objForm = new formularioProforma();
            $objForm->formularioProformaShow($respuesta);
        }
    }

    public function nuevaBusqueda($texto) {
        include_once(__DIR__ . '/../../models/product.php');
        $objProd = new Product();
        $resultado = $objProd->buscarProducto($texto); 
        echo json_encode($resultado);
    }

    public function validarStock($idProducto) {
        include_once(__DIR__ . '/../../models/product.php');
        $objProd = new Product();
        $respuesta = $objProd->obtenerPorId($idProducto);

        if ($respuesta == NULL || $respuesta['STOCK'] <= 0) {

            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR: Producto agotado",
                "<form action='getEnlaceComprobante.php' method='post' style='display:inline'>
                    <input type='hidden' name='botonEnlace' value='1'>
                    <button type='submit' class='btn-link'>Volver</button>
                </form>"
            );

        } else {
            $lista = $objProd->listarProducto();
            include_once(__DIR__ . "/../proformas/formularioProforma.php");
            $objForm = new formularioProforma();
            $objForm->formularioProformaShow($respuesta);
        }
    }
}
?>