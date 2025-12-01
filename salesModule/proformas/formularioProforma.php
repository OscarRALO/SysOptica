<?php
include_once(__DIR__ . "/../../shared/formulario.php");

class formularioProforma extends formulario
{
    public function formularioProformaShow($respuesta)
    {
        // 1) Si es lista JSON (autocomplete) — cuando controller le pasa un array de productos
        if (is_array($respuesta) && isset($respuesta[0]) && isset($respuesta[0]['NOMBRE'])) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($respuesta);
            exit();
        }
          
         //  2) SI ES UN CLIENTE (viene desde validarCliente)
        $esCliente = (is_array($respuesta) && isset($respuesta["dni"]));
        $dniCliente    = $esCliente ? htmlspecialchars($respuesta["dni"]) : "";
        $nombreCliente = $esCliente ? htmlspecialchars($respuesta["nombres"]) : "";
        // 3) SI ES PRODUCTO (viene desde validarStock)
        $stock = isset($respuesta["STOCK"]) ? $respuesta["STOCK"] : "";
        $nombreProd = isset($respuesta["NOMBRE"]) ? $respuesta["NOMBRE"] : "";
        $precioProd = isset($respuesta["PRECIO"]) ? $respuesta["PRECIO"] : "";
        $idProd     = isset($respuesta["ID"]) ? $respuesta["ID"] : "";

        $this->cabeceraShow(2);

        
        echo "
        <div style='width:90%; margin:20px auto;'>

            <h2 style='text-align:center;'>Generar proforma</h2>

            <!-- DATOS DEL CLIENTE -->
            <div style='margin: 15px 0; padding:10px; background:#eef; width:60%; border-left:4px solid #55f;'>
                 <label><b>Cliente:</b></label>
                <span style='padding:8px; border:1px solid #ccc; border-radius:4px; background:#fafafa;'>
                    $nombreCliente
                </span>

                <label style='margin-left:20px;'><b>DNI:</b></label>
                <span style='padding:8px; border:1px solid #ccc; border-radius:4px; background:#fafafa;'>
                    $dniCliente
                </span>
            </div>

            <!-- BUSQUEDA -->
            <div style='position:relative; width:60%;'>
                <label><b>Producto:</b></label><br>

                <input id='productoBuscar' name='productoBuscar' type='text' autocomplete='off'
                       placeholder='Escribe el nombre del producto...' 
                       style='width:70%; padding:6px;'>

                <!-- LISTA -->
                <div id='listaProductos' 
                    style='position:absolute; top:60px; left:0; background:white; 
                    border:1px solid #ccc; width:70%; display:none; z-index:10; max-height:240px; overflow:auto;'>
                </div>
            </div>

            <br><br>

            <!-- TABLA -->
            <table id='tablaProforma' border='1' cellspacing='0' cellpadding='5' 
                   style='width:100%; border-collapse:collapse; text-align:center;'>
                <tr style='background:#f4f4f4; font-weight:bold;'>
                    <td>Producto</td>
                    <td>Stock</td>
                    <td>Cantidad</td>
                    <td>P/u</td>
                    <td>Subtotal</td>
                    <td>Descuento %</td>
                    <td>Total</td>
                    <td>Quitar</td>
                </tr>
        ";

        //4) SI VINO UN PRODUCTO DESDE validarStock → AGREGAMOS UNA FILA INICIAL (server-side)
        if ($nombreProd != "") {
            // calculos por defecto: cantidad=1, descuento=0
            $subtotal = (float)$precioProd * 1;
            $total = $subtotal; // sin descuento
            echo "
            <tr>
                <td>" . htmlspecialchars($nombreProd) . "</td>
                <td>" . htmlspecialchars($stock) . "</td>
                <td><input type='number' value='1' min='1' class='cantidad' style='width:60px;'></td>
                <td class='pu'>" . htmlspecialchars($precioProd) . "</td>
                <td class='subtotal'>" . number_format($subtotal, 2, '.', '') . "</td>
                <td><input type='number' value='0' min='0' max='100' class='descuento' style='width:80px;'></td>
                <td class='total'>" . number_format($total, 2, '.', '') . "</td>
                <td><button class='btnQuitar' type='button'>X</button></td>
            </tr>
            ";
        }

        echo "
            </table>

            <br><br>

            <label><b>Establecer fecha de entrega:</b></label>
            <input type='date' value='" . date('Y-m-d') . "'>

            <br><br>

            <button id='btnSiguiente' style='padding:10px 20px; background:#b6ed9d; border:1px solid #000;
                           border-radius:6px; cursor:pointer;'>Siguiente</button>

            <button id='btnCancelar' style='padding:10px 20px;background:#ed9d9d;border:1px solid #000;
                            border-radius:6px; cursor:pointer; margin-left:8px;'>Cancelar</button>

        </div>
        ";

        // ===================== JAVASCRIPT =====================
        echo "
<script>
(function(){
    var input = document.getElementById('productoBuscar');
    var lista = document.getElementById('listaProductos');
    var tabla = document.getElementById('tablaProforma');

    // FUNCION: pedir primeros 5 productos (lista completa)
    function pedirProductos() {
        var datos = new FormData();
        datos.append('botonBuscarProducto', 1);

        fetch('getProducto.php', { method: 'POST', body: datos })
        .then(function(res){ return res.json(); })
        .then(function(data){ mostrarLista(data); })
        .catch(function(err){ console.error('getProducto error', err); mostrarError(); });
    }

    // FUNCION: buscar mientras escribe (LIKE)
    function buscarPorTexto() {
        var texto = input.value.trim();
        // si vacío, mostramos los 5 primeros (comportamiento opcional)
        if (texto.length === 0) {
            pedirProductos();
            return;
        }
        var datos = new FormData();
        datos.append('textoBuscar', texto);

        fetch('getBuscarProducto.php', { method: 'POST', body: datos })
        .then(function(res){ return res.json(); })
        .then(function(data){ mostrarLista(data); })
        .catch(function(err){ console.error('getBuscarProducto error', err); mostrarError(); });
    }

    // FUNCION: mostrar sugerencias en lista
    function mostrarLista(data) {
        lista.innerHTML = '';
        if (!data || data.length === 0) {
            lista.innerHTML = '<div style=\"padding:6px;\">Sin resultados</div>';
            lista.style.display = 'block';
            return;
        }

        data.forEach(function(item){
            var div = document.createElement('div');
            div.textContent = item.NOMBRE;
            div.style.padding = '6px';
            div.style.cursor = 'pointer';

            // click en sugerencia -> agregar fila usando info del item (ID, NOMBRE, PRECIO, STOCK)
            div.addEventListener('click', function(){
                // agregar fila con los datos del item
                agregarFila(item);

                // limpiar buscador y ocultar lista
                input.value = '';
                lista.style.display = 'none';
            });

            div.addEventListener('mouseover', function(){ div.style.background = '#f4f4f4'; });
            div.addEventListener('mouseout', function(){ div.style.background = 'white'; });

            lista.appendChild(div);
        });

        lista.style.display = 'block';
    }

    function mostrarError() {
        lista.innerHTML = '<div style=\"padding:6px;\">Error al cargar productos</div>';
        lista.style.display = 'block';
    }

    // FUNCION: agrega una fila nueva debajo (no reemplaza)
    function agregarFila(item) {
        // item debe traer: ID, NOMBRE, PRECIO, STOCK
        var nombre = item.NOMBRE !== undefined ? item.NOMBRE : '';
        var precio = (item.PRECIO !== undefined && item.PRECIO !== null) ? parseFloat(item.PRECIO) : 0;
        var stock  = (item.STOCK !== undefined && item.STOCK !== null) ? item.STOCK : '';

        var fila = document.createElement('tr');

        // subtotal inicial = cantidad(1) * precio
        var subtotal = (1 * precio);
        var total = subtotal; // descuento por defecto 0%

        // construir fila: P/U, Subtotal y Total son elementos de texto (no inputs)
        var html = '';
        html += '<td>' + escapeHtml(nombre) + '</td>';
        html += '<td>' + escapeHtml(String(stock)) + '</td>';
        html += \"<td><input type='number' value='1' min='1' class='cantidad' style='width:60px;'></td>\";
        html += \"<td class='pu'>\" + formatMoney(precio) + \"</td>\";
        html += \"<td class='subtotal'>\" + formatMoney(subtotal) + \"</td>\";
        html += \"<td><input type='number' value='0' min='0' max='100' class='descuento' style='width:80px;'></td>\";
        html += \"<td class='total'>\" + formatMoney(total) + \"</td>\";
        html += \"<td><button class='btnQuitar' type='button'>X</button></td>\";

        fila.innerHTML = html;

        // append fila al final de la tabla
        tabla.appendChild(fila);

        // BIND handlers a esta fila (misma funcion que usaremos para filas ya existentes)
        bindRow(fila);
    }

    // Bindea los listeners de una fila dada (cantidad, descuento, quitar)
    function bindRow(row) {
        if (!row) return;

        var btn = row.querySelector('.btnQuitar');
        if (btn) {
            // remover cualquier handler previo (por seguridad)
            btn.onclick = null;
            btn.addEventListener('click', function(){
                row.remove();
            });
        }

        var inputCantidad = row.querySelector('.cantidad');
        var inputDescuento = row.querySelector('.descuento');
        var nodoPu = row.querySelector('.pu');
        var nodoSubtotal = row.querySelector('.subtotal');
        var nodoTotal = row.querySelector('.total');

        // obtener precio desde la celda .pu (puede venir formateado)
        var precio = 0;
        if (nodoPu) {
            var puText = nodoPu.textContent.replace(/,/g, '').trim();
            precio = parseFloat(puText);
            if (isNaN(precio)) precio = 0;
        }

        function recalcular() {
            var cant = 1;
            if (inputCantidad) {
                cant = parseFloat(inputCantidad.value);
                if (isNaN(cant) || cant < 1) cant = 1;
            }
            var desc = 0;
            if (inputDescuento) {
                desc = parseFloat(inputDescuento.value);
                if (isNaN(desc) || desc < 0) desc = 0;
                if (desc > 100) desc = 100;
            }

            var sub = cant * precio;
            var descuentoAplicado = sub * (desc / 100);
            var tot = sub - descuentoAplicado;

            if (nodoSubtotal) nodoSubtotal.textContent = formatMoney(sub);
            if (nodoTotal) nodoTotal.textContent = formatMoney(tot);
        }

        // asignar listeners (y recalcular inicialmente)
        if (inputCantidad) {
            inputCantidad.oninput = null;
            inputCantidad.addEventListener('input', recalcular);
        }
        if (inputDescuento) {
            inputDescuento.oninput = null;
            inputDescuento.addEventListener('input', recalcular);
        }

        // recalculamos una vez al bindear para sincronizar valores iniciales
        recalcular();
    }

    // util: formatea número a 2 decimales (como string)
    function formatMoney(n) {
        n = Number(n);
        if (isNaN(n)) n = 0;
        return n.toFixed(2);
    }

    // util: escapar html simple para evitar inyección en texto
    function escapeHtml(text) {
        if (!text && text !== 0) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/\"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // Al cargar: bindeamos todas las filas existentes (incluida la generada server-side)
    function bindExistingRows() {
        var filas = tabla.querySelectorAll('tr');
        // fila 0 = header, empezamos desde 1
        for (var i = 1; i < filas.length; i++) {
            bindRow(filas[i]);
        }
    }

    // eventos
    input.addEventListener('click', pedirProductos);
    input.addEventListener('focus', pedirProductos);
    input.addEventListener('keyup', function(e){
        // si se presiona Escape, ocultar lista
        if (e.key === 'Escape') {
            lista.style.display = 'none';
            return;
        }
        buscarPorTexto();
    });

    // ocultar lista al click fuera
    document.addEventListener('click', function(e){
        if (!lista.contains(e.target) && e.target !== input) {
            lista.style.display = 'none';
        }
    });

    // bind inicial
    bindExistingRows();

})();
</script>
        ";

        $this->piePaginaShow();
    }
}
?>
