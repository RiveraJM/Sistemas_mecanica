<div class="container is-fluid mb-6">
    <div class="level">
        <!-- Parte izquierda con logo/imagen -->
        <div class="level-left">
            <div class="level-item">
                
            </div>
            <div>
                <h1 class="title is-3 has-text-weight-bold has-text-grey-dark">Ventas</h1>
                <h2 class="subtitle is-5 has-text-grey">
                    <span class="icon-text">
                        <span class="icon has-text-primary">
                            <i class="fas fa-cart-plus"></i>
                        </span>
                        <span>Nueva venta</span>
                    </span>
                </h2>
            </div>
        </div>
        
        <!-- Parte derecha con info de caja (se mantiene igual) -->
        <div class="level-right">
            <div class="tags has-addons">
                <span class="tag is-dark">Caja Actual</span>
                <span class="tag is-primary">
                    

                    <?php 
                    $datos_caja = $insLogin->seleccionarDatos("Normal", "caja WHERE caja_id='".$_SESSION['caja']."'", "*", 0);
                    if($datos_caja->rowCount()==1){
                        $caja = $datos_caja->fetch();
                        echo "No. ".$caja['caja_numero']." - ".$caja['caja_nombre'];
                    }
                    ?>


                </span>
                <figure class="image is-64x64 mr-4">
                    <img src="<?php echo APP_URL; ?>" alt="">
                    </figure>
            </div>
        </div>
    </div>
</div>

<div class="container pb-6 pt-6">
    <?php
        $check_empresa=$insLogin->seleccionarDatos("Normal","empresa LIMIT 1","*",0);

        if($check_empresa->rowCount()==1){
            $check_empresa=$check_empresa->fetch();
    ?>
    <div class="columns is-variable is-5">

        <!-- Columna izquierda (Productos) - Mismo funcionamiento, mejor diseño -->
        <div class="column pb-6">
            <div class="notification is-info is-light">
                <button class="delete"></button>
                <p class="has-text-centered">
                    Para agregar productos: 
                    <strong>1)</strong> Escribe el código de barras y presiona Enter 
                    <strong>2)</strong> O usa el botón <strong>Buscar producto</strong>
                </p>
            </div>

            <form class="pt-4 pb-4" id="sale-barcode-form" autocomplete="off">
                <div class="field has-addons">
                    <div class="control is-expanded">
                        <input class="input is-medium" 
                               type="text" 
                               pattern="[a-zA-Z0-9- ]{1,70}" 
                               maxlength="70"  
                               autofocus 
                               placeholder="Código de barras" 
                               id="sale-barcode-input">
                    </div>
                    <div class="control">
                        <button type="button" 
                                class="button is-medium is-info js-modal-trigger" 
                                data-target="modal-js-product">
                            <span class="icon">
                                <i class="fas fa-search"></i>
                            </span>
                            <span>Buscar</span>
                        </button>
                    </div>
                    <div class="control">
                        <button type="submit" class="button is-medium is-primary">
                            <span class="icon">
                                <i class="fas fa-plus-circle"></i>
                            </span>
                            <span>Agregar</span>
                        </button>
                    </div>
                </div>
            </form>

            <?php
                if(isset($_SESSION['alerta_producto_agregado']) && $_SESSION['alerta_producto_agregado']!=""){
                    echo '
                    <div class="notification is-success is-light">
                        <button class="delete"></button>
                        '.$_SESSION['alerta_producto_agregado'].'
                    </div>
                    ';
                    unset($_SESSION['alerta_producto_agregado']);
                }

                if(isset($_SESSION['venta_codigo_factura']) && $_SESSION['venta_codigo_factura']!=""){
            ?>
            <div class="notification is-info mb-4">
                <button class="delete"></button>
                <h4 class="has-text-centered has-text-weight-bold has-text-white">Venta realizada</h4>
                <p class="has-text-centered mb-3">La venta se realizó con éxito. ¿Qué desea hacer a continuación?</p>
                <div class="buttons is-centered">
                    <button type="button" class="button is-white" onclick="print_ticket('<?php echo APP_URL."app/pdf/ticket.php?code=".$_SESSION['venta_codigo_factura']; ?>')">
                        <span class="icon">
                            <i class="fas fa-receipt"></i>
                        </span>
                        <span>Ticket</span>
                    </button>
                    <button type="button" class="button is-white" onclick="print_invoice('<?php echo APP_URL."app/pdf/invoice.php?code=".$_SESSION['venta_codigo_factura']; ?>')">
                        <span class="icon">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </span>
                        <span>Factura</span>
                    </button>
                </div>
            </div>
            <?php
                    unset($_SESSION['venta_codigo_factura']);
                }
            ?>

            <div class="table-container box">
                <table class="table is-fullwidth is-hoverable">
                    <thead>
                        <tr class="has-background-light">
                            <th class="has-text-centered">#</th>
                            <th>Código</th>
                            <th>Producto</th>
                            <th class="has-text-centered">Cantidad</th>
                            <th class="has-text-right">Precio</th>
                            <th class="has-text-right">Subtotal</th>
                            <th class="has-text-centered">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if(isset($_SESSION['datos_producto_venta']) && count($_SESSION['datos_producto_venta'])>=1){
                                $_SESSION['venta_total']=0;
                                $cc=1;
                                foreach($_SESSION['datos_producto_venta'] as $productos){
                        ?>
                        <tr>
                            <td class="has-text-centered"><?php echo $cc; ?></td>
                            <td><?php echo $productos['producto_codigo']; ?></td>
                            <td><?php echo $productos['venta_detalle_descripcion']; ?></td>
                            <td class="has-text-centered">
                                <div class="field has-addons">
                                    <div class="control">
                                        <input class="input sale_input-cant" 
                                               value="<?php echo $productos['venta_detalle_cantidad']; ?>" 
                                               id="sale_input_<?php echo str_replace(" ", "_", $productos['producto_codigo']); ?>" 
                                               type="number" min="1" style="width: 80px;">
                                    </div>
                                    <div class="control">
                                        <button type="button" 
                                                class="button is-success" 
                                                onclick="actualizar_cantidad('#sale_input_<?php echo str_replace(" ", "_", $productos['producto_codigo']); ?>','<?php echo $productos['producto_codigo']; ?>')">
                                            <span class="icon">
                                                <i class="fas fa-sync-alt"></i>
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </td>
                            <td class="has-text-right"><?php echo MONEDA_SIMBOLO.number_format($productos['venta_detalle_precio_venta'],MONEDA_DECIMALES,MONEDA_SEPARADOR_DECIMAL,MONEDA_SEPARADOR_MILLAR); ?></td>
                            <td class="has-text-right"><?php echo MONEDA_SIMBOLO.number_format($productos['venta_detalle_total'],MONEDA_DECIMALES,MONEDA_SEPARADOR_DECIMAL,MONEDA_SEPARADOR_MILLAR); ?></td>
                            <td class="has-text-centered">
                                <form class="FormularioAjax" action="<?php echo APP_URL; ?>app/ajax/ventaAjax.php" method="POST" autocomplete="off">
                                    <input type="hidden" name="producto_codigo" value="<?php echo $productos['producto_codigo']; ?>">
                                    <input type="hidden" name="modulo_venta" value="remover_producto">
                                    <button type="submit" class="button is-danger" title="Remover producto">
                                        <span class="icon">
                                            <i class="fas fa-trash-alt"></i>
                                        </span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php
                                $cc++;
                                $_SESSION['venta_total']+=$productos['venta_detalle_total'];
                            }
                        ?>
                        <tr class="has-background-light">
                            <td colspan="4" class="has-text-right has-text-weight-bold">TOTAL:</td>
                            <td colspan="3" class="has-text-right has-text-weight-bold is-size-5">
                                <?php echo MONEDA_SIMBOLO.number_format($_SESSION['venta_total'],MONEDA_DECIMALES,MONEDA_SEPARADOR_DECIMAL,MONEDA_SEPARADOR_MILLAR); ?>
                            </td>
                        </tr>
                        <?php
                            }else{
                                    $_SESSION['venta_total']=0;
                        ?>
                        <tr>
                            <td colspan="7" class="has-text-centered py-5">
                                <div class="notification is-light">
                                    <span class="icon-text">
                                        <span class="icon">
                                            <i class="fas fa-box-open fa-2x"></i>
                                        </span>
                                        <span>No hay productos agregados</span>
                                    </span>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Columna derecha (Datos venta) - Mismo funcionamiento, mejor diseño -->
        <div class="column is-4"> 
            <div class="card">
                <div class="card-header">
                    <div class="card-header-title">
                        <span class="icon-text">
                            <span class="icon">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </span>
                            <span>Datos de la venta</span>
                        </span>
                    </div>
                </div>
                <div class="card-content">
                    <?php if($_SESSION['venta_total']>0){ ?>
                    <form class="FormularioAjax" action="<?php echo APP_URL; ?>app/ajax/ventaAjax.php" method="POST" autocomplete="off" name="formsale">
                        <input type="hidden" name="modulo_venta" value="registrar_venta">
                    <?php }else { ?>
                    <form name="formsale">
                    <?php } ?>

                        <div class="field">
                            <label class="label">Fecha</label>
                            <div class="control">
                                <input class="input" type="date" value="<?php echo date("Y-m-d"); ?>" readonly >
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Caja de ventas <?php echo CAMPO_OBLIGATORIO; ?></label>
                            <div class="control">
                                <div class="select is-fullwidth">
                                    <select name="venta_caja" class="is-medium">
                                        <?php
                                            $datos_cajas=$insLogin->seleccionarDatos("Normal","caja","*",0);
                                            while($campos_caja=$datos_cajas->fetch()){
                                                if($campos_caja['caja_id']==$_SESSION['caja']){
                                                    echo '<option value="'.$campos_caja['caja_id'].'" selected>Caja No.'.$campos_caja['caja_numero'].' - '.$campos_caja['caja_nombre'].' (Actual)</option>';
                                                }else{
                                                    echo '<option value="'.$campos_caja['caja_id'].'">Caja No.'.$campos_caja['caja_numero'].' - '.$campos_caja['caja_nombre'].'</option>';
                                                }
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Cliente</label>
                            <?php
                                if(isset($_SESSION['datos_cliente_venta']) && count($_SESSION['datos_cliente_venta'])>=1 && $_SESSION['datos_cliente_venta']['cliente_id']!=1){
                            ?>
                            <div class="field has-addons">
                                <div class="control is-expanded">
                                    <input class="input" type="text" readonly value="<?php echo $_SESSION['datos_cliente_venta']['cliente_nombre']." ".$_SESSION['datos_cliente_venta']['cliente_apellido']; ?>">
                                </div>
                                <div class="control">
                                    <button type="button" 
                                            class="button is-danger" 
                                            onclick="remover_cliente(<?php echo $_SESSION['datos_cliente_venta']['cliente_id']; ?>)">
                                        <span class="icon">
                                            <i class="fas fa-user-minus"></i>
                                        </span>
                                    </button>
                                </div>
                            </div>
                            <?php 
                                }else{
                                    $datos_cliente=$insLogin->seleccionarDatos("Normal","cliente WHERE cliente_id='1'","*",0);
                                    if($datos_cliente->rowCount()==1){
                                        $datos_cliente=$datos_cliente->fetch();
                                        $_SESSION['datos_cliente_venta']=[
                                            "cliente_id"=>$datos_cliente['cliente_id'],
                                            "cliente_tipo_documento"=>$datos_cliente['cliente_tipo_documento'],
                                            "cliente_numero_documento"=>$datos_cliente['cliente_numero_documento'],
                                            "cliente_nombre"=>$datos_cliente['cliente_nombre'],
                                            "cliente_apellido"=>$datos_cliente['cliente_apellido']
                                        ];
                                    }else{
                                        $_SESSION['datos_cliente_venta']=[
                                            "cliente_id"=>1,
                                            "cliente_tipo_documento"=>"N/A",
                                            "cliente_numero_documento"=>"N/A",
                                            "cliente_nombre"=>"Publico",
                                            "cliente_apellido"=>"General"
                                        ];
                                    }
                            ?>
                            <div class="field has-addons">
                                <div class="control is-expanded">
                                    <input class="input" type="text" readonly value="<?php echo $_SESSION['datos_cliente_venta']['cliente_nombre']." ".$_SESSION['datos_cliente_venta']['cliente_apellido']; ?>">
                                </div>
                                <div class="control">
                                    <button type="button" 
                                            class="button is-info js-modal-trigger" 
                                            data-target="modal-js-client">
                                        <span class="icon">
                                            <i class="fas fa-user-plus"></i>
                                        </span>
                                    </button>
                                </div>
                            </div>
                            <?php } ?>
                        </div>

                        <div class="field">
                            <label class="label">Método de pago <?php echo CAMPO_OBLIGATORIO; ?></label>
                            <div class="control">
                                <div class="select is-fullwidth">
                                    <select name="tipo_pago" required>
                                        <option value="" selected disabled>Seleccione</option>
                                        <option value="efectivo">Efectivo</option>
                                        <option value="yape">Yape</option>
                                         <option value="plin">Plin</option>
                                        <option value="tarjeta">Tarjeta</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Monto recibido <?php echo CAMPO_OBLIGATORIO; ?></label>
                            <div class="control">
                                <input class="input" 
                                       type="number" 
                                       name="venta_abono" 
                                       id="venta_abono" 
                                       value="0.00" 
                                       min="0" 
                                       step="0.01" 
                                       required>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Cambio</label>
                            <div class="control">
                                <input class="input" 
                                       type="text" 
                                       id="venta_cambio" 
                                       value="0.00" 
                                       readonly>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Total a pagar</label>
                            <div class="control">
                                <input class="input is-large has-text-right has-text-weight-bold" 
                                       type="text" 
                                       value="<?php echo MONEDA_SIMBOLO.number_format($_SESSION['venta_total'],MONEDA_DECIMALES,MONEDA_SEPARADOR_DECIMAL,MONEDA_SEPARADOR_MILLAR); ?>" 
                                       readonly>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Mano de obra <?php echo CAMPO_OBLIGATORIO; ?></label>
                            <div class="control">
                                <input class="input"
                                       type="number"
                                       name="mano_obra"
                                       id="mano_obra"
                                       value="0.00"
                                       min="0"
                                       step="0.01"
                                       required>
                            </div>
                        </div>

                        <?php if($_SESSION['venta_total']>0){ ?>
                        <div class="field mt-5">
                            <div class="control">
                                <button type="submit" class="button is-success is-fullwidth is-medium">
                                    <span class="icon">
                                        <i class="fas fa-check-circle"></i>
                                    </span>
                                    <span>Confirmar venta</span>
                                </button>
                            </div>
                        </div>
                        <?php } ?>

                        <p class="has-text-centered pt-3 has-text-grey">
                            <small>Los campos marcados con <?php echo CAMPO_OBLIGATORIO; ?> son obligatorios</small>
                        </p>
                        
                        <input type="hidden" value="<?php echo number_format($_SESSION['venta_total'],MONEDA_DECIMALES,MONEDA_SEPARADOR_DECIMAL,""); ?>" id="venta_total_hidden">
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php }else{ ?>
        <div class="notification is-warning">
            <button class="delete"></button>
            <div class="is-flex is-flex-direction-column is-align-items-center">
                <span class="icon mb-3">
                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                </span>
                <p class="has-text-centered">No se pudieron cargar los datos de la empresa</p>
                <a href="<?php echo APP_URL; ?>companyNew/" class="button is-warning is-small mt-3">
                    <span class="icon">
                        <i class="fas fa-building"></i>
                    </span>
                    <span>Configurar empresa</span>
                </a>
            </div>
        </div>
    <?php } ?>
</div>

<!-- Modales (idénticos funcionalmente, solo mejor diseño) -->
<div class="modal" id="modal-js-product">
    <div class="modal-background"></div>
    <div class="modal-card">
        <header class="modal-card-head">
            <p class="modal-card-title">
                <span class="icon-text">
                    <span class="icon">
                        <i class="fas fa-search"></i>
                    </span>
                    <span>Buscar producto</span>
                </span>
            </p>
            <button class="delete" aria-label="close"></button>
        </header>
        <section class="modal-card-body">
            <div class="field">
                <label class="label">Nombre, marca, modelo</label>
                <div class="control has-icons-left">
                    <input class="input" 
                           type="text" 
                           pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ ]{1,30}" 
                           name="input_codigo" 
                           id="input_codigo" 
                           maxlength="30"
                           placeholder="Buscar producto...">
                    <span class="icon is-left">
                        <i class="fas fa-box-open"></i>
                    </span>
                </div>
            </div>
            <div class="container mt-4" id="tabla_productos"></div>
            <div class="field is-grouped is-grouped-centered mt-4">
                <div class="control">
                    <button type="button" class="button is-primary" onclick="buscar_codigo()">
                        <span class="icon">
                            <i class="fas fa-search"></i>
                        </span>
                        <span>Buscar</span>
                    </button>
                </div>
            </div>
        </section>
    </div>
</div>

<div class="modal" id="modal-js-client">
    <div class="modal-background"></div>
    <div class="modal-card">
        <header class="modal-card-head">
            <p class="modal-card-title">
                <span class="icon-text">
                    <span class="icon">
                        <i class="fas fa-users"></i>
                    </span>
                    <span>Buscar cliente</span>
                </span>
            </p>
            <button class="delete" aria-label="close"></button>
        </header>
        <section class="modal-card-body">
            <div class="field">
                <label class="label">Documento, Nombre, Teléfono</label>
                <div class="control has-icons-left">
                    <input class="input" 
                           type="text" 
                           pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ ]{1,30}" 
                           name="input_cliente" 
                           id="input_cliente" 
                           maxlength="30"
                           placeholder="Buscar cliente...">
                    <span class="icon is-left">
                        <i class="fas fa-user"></i>
                    </span>
                </div>
            </div>
            <div class="container mt-4" id="tabla_clientes"></div>
            <div class="field is-grouped is-grouped-centered mt-4">
                <div class="control">
                    <button type="button" class="button is-primary" onclick="buscar_cliente()">
                        <span class="icon">
                            <i class="fas fa-search"></i>
                        </span>
                        <span>Buscar</span>
                    </button>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- JavaScript (EXACTAMENTE EL MISMO QUE TENÍAS) -->
<script>
    /* Detectar cuando se envia el formulario para agregar producto */
    let sale_form_barcode = document.querySelector("#sale-barcode-form");
    sale_form_barcode.addEventListener('submit', function(event){
        event.preventDefault();
        setTimeout('agregar_producto()',100);
    });

    /* Detectar cuando escanea un codigo en formulario para agregar producto */
    let sale_input_barcode = document.querySelector("#sale-barcode-input");
    sale_input_barcode.addEventListener('paste',function(){
        setTimeout('agregar_producto()',100);
    });

    /* Agregar producto */
    function agregar_producto(){
        let codigo_producto=document.querySelector('#sale-barcode-input').value;

        codigo_producto=codigo_producto.trim();

        if(codigo_producto!=""){
            let datos = new FormData();
            datos.append("producto_codigo", codigo_producto);
            datos.append("modulo_venta", "agregar_producto");

            fetch('<?php echo APP_URL; ?>app/ajax/ventaAjax.php',{
                method: 'POST',
                body: datos
            })
            .then(respuesta => respuesta.json())
            .then(respuesta =>{
                return alertas_ajax(respuesta);
            });

        }else{
            Swal.fire({
                icon: 'error',
                title: 'Ocurrió un error inesperado',
                text: 'Debes de introducir el código del producto',
                confirmButtonText: 'Aceptar'
            });
        }
    }

    /*----------  Buscar codigo  ----------*/
    function buscar_codigo(){
        let input_codigo=document.querySelector('#input_codigo').value;

        input_codigo=input_codigo.trim();

        if(input_codigo!=""){

            let datos = new FormData();
            datos.append("buscar_codigo", input_codigo);
            datos.append("modulo_venta", "buscar_codigo");

            fetch('<?php echo APP_URL; ?>app/ajax/ventaAjax.php',{
                method: 'POST',
                body: datos
            })
            .then(respuesta => respuesta.text())
            .then(respuesta =>{
                let tabla_productos=document.querySelector('#tabla_productos');
                tabla_productos.innerHTML=respuesta;
            });

        }else{
            Swal.fire({
                icon: 'error',
                title: 'Ocurrió un error inesperado',
                text: 'Debes de introducir el Nombre, Marca o Modelo del producto',
                confirmButtonText: 'Aceptar'
            });
        }
    }

    /*----------  Agregar codigo  ----------*/
    function agregar_codigo($codigo){
        document.querySelector('#sale-barcode-input').value=$codigo;
        setTimeout('agregar_producto()',100);
    }

    /* Actualizar cantidad de producto */
    function actualizar_cantidad(id,codigo){
        let cantidad=document.querySelector(id).value;

        cantidad=cantidad.trim();
        codigo.trim();

        if(cantidad>0){

            Swal.fire({
                title: '¿Estás seguro?',
                text: "Desea actualizar la cantidad de productos",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Si, actualizar',
                cancelButtonText: 'No, cancelar'
            }).then((result) => {
                if (result.isConfirmed){

                    let datos = new FormData();
                    datos.append("producto_codigo", codigo);
                    datos.append("producto_cantidad", cantidad);
                    datos.append("modulo_venta", "actualizar_producto");

                    fetch('<?php echo APP_URL; ?>app/ajax/ventaAjax.php',{
                        method: 'POST',
                        body: datos
                    })
                    .then(respuesta => respuesta.json())
                    .then(respuesta =>{
                        return alertas_ajax(respuesta);
                    });
                }
            });
        }else{
            Swal.fire({
                icon: 'error',
                title: 'Ocurrió un error inesperado',
                text: 'Debes de introducir una cantidad mayor a 0',
                confirmButtonText: 'Aceptar'
            });
        }
    }

    /*----------  Buscar cliente  ----------*/
    function buscar_cliente(){
        let input_cliente=document.querySelector('#input_cliente').value;

        input_cliente=input_cliente.trim();

        if(input_cliente!=""){

            let datos = new FormData();
            datos.append("buscar_cliente", input_cliente);
            datos.append("modulo_venta", "buscar_cliente");

            fetch('<?php echo APP_URL; ?>app/ajax/ventaAjax.php',{
                method: 'POST',
                body: datos
            })
            .then(respuesta => respuesta.text())
            .then(respuesta =>{
                let tabla_clientes=document.querySelector('#tabla_clientes');
                tabla_clientes.innerHTML=respuesta;
            });

        }else{
            Swal.fire({
                icon: 'error',
                title: 'Ocurrió un error inesperado',
                text: 'Debes de introducir el Numero de documento, Nombre, Apellido o Teléfono del cliente',
                confirmButtonText: 'Aceptar'
            });
        }
    }

    /*----------  Agregar cliente  ----------*/
    function agregar_cliente(id){

        Swal.fire({
            title: '¿Quieres agregar este cliente?',
            text: "Se va a agregar este cliente para realizar una venta",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, agregar',
            cancelButtonText: 'No, cancelar'
        }).then((result) => {
            if (result.isConfirmed){

                let datos = new FormData();
                datos.append("cliente_id", id);
                datos.append("modulo_venta", "agregar_cliente");

                fetch('<?php echo APP_URL; ?>app/ajax/ventaAjax.php',{
                    method: 'POST',
                    body: datos
                })
                .then(respuesta => respuesta.json())
                .then(respuesta =>{
                    return alertas_ajax(respuesta);
                });

            }
        });
    }

    /*----------  Remover cliente  ----------*/
    function remover_cliente(id){

        Swal.fire({
            title: '¿Quieres remover este cliente?',
            text: "Se va a quitar el cliente seleccionado de la venta",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, remover',
            cancelButtonText: 'No, cancelar'
        }).then((result) => {
            if (result.isConfirmed){

                let datos = new FormData();
                datos.append("cliente_id", id);
                datos.append("modulo_venta", "remover_cliente");

                fetch('<?php echo APP_URL; ?>app/ajax/ventaAjax.php',{
                    method: 'POST',
                    body: datos
                })
                .then(respuesta => respuesta.json())
                .then(respuesta =>{
                    return alertas_ajax(respuesta);
                });

            }
        });
    }

    /*----------  Calcular cambio  ----------*/
    let venta_abono_input = document.querySelector("#venta_abono");
    venta_abono_input.addEventListener('keyup', function(e){
        e.preventDefault();

        let abono=document.querySelector('#venta_abono').value;
        abono=abono.trim();
        abono=parseFloat(abono);

        let total=document.querySelector('#venta_total_hidden').value;
        total=total.trim();
        total=parseFloat(total);

        if(abono>=total){
            cambio=abono-total;
            cambio=parseFloat(cambio).toFixed(<?php echo MONEDA_DECIMALES; ?>);
            document.querySelector('#venta_cambio').value=cambio;
        }else{
            document.querySelector('#venta_cambio').value="0.00";
        }
    });

    // Cerrar notificaciones
    document.querySelectorAll('.notification .delete').forEach(button => {
        button.addEventListener('click', () => {
            button.parentNode.remove();
        });
    });
</script>

<?php
    include "./app/views/inc/print_invoice_script.php";
?>