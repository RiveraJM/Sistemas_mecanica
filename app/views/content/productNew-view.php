<div class="container is-fluid mb-6">
    <h1 class="title has-text-primary-dark">Productos</h1>
    <h2 class="subtitle has-text-grey"><i class="fas fa-box fa-fw"></i> &nbsp; Nuevo producto</h2>
</div>

		<div class="level-right">
 					<figure class="image is-64x64 mr-4">
                    <img src="<?php echo APP_URL; ?>app/views/img/logo1.png" alt="Logo de la empresa">
                    </figure>

<div class="container pb-6 pt-6">
    <div class="box" style="box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-radius: 10px;">
        <form class="FormularioAjax" action="<?php echo APP_URL; ?>app/ajax/productoAjax.php" method="POST" autocomplete="off" enctype="multipart/form-data">

            <input type="hidden" name="modulo_producto" value="registrar">

            <!-- Primera Fila -->
            <div class="columns">
                <div class="column">
                    <label class="label">Código de barra <?php echo CAMPO_OBLIGATORIO; ?></label>
                    <div class="control has-icons-left">
                        <input class="input is-rounded" type="text" name="producto_codigo" pattern="[a-zA-Z0-9- ]{1,77}" maxlength="77" required>
                        <span class="icon is-small is-left"><i class="fas fa-barcode"></i></span>
                    </div>
                </div>
                <div class="column">
                    <label class="label">Nombre <?php echo CAMPO_OBLIGATORIO; ?></label>
                    <div class="control has-icons-left">
                        <input class="input is-rounded" type="text" name="producto_nombre" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ().,$#\-\/ ]{1,100}" maxlength="100" required>
                        <span class="icon is-small is-left"><i class="fas fa-tag"></i></span>
                    </div>
                </div>
            </div>

            <!-- Segunda Fila -->
            <div class="columns">
                <div class="column">
                    <label class="label">Precio de compra <?php echo CAMPO_OBLIGATORIO; ?></label>
                    <div class="control has-icons-left">
                        <input class="input is-rounded" type="text" name="producto_precio_compra" pattern="[0-9.]{1,25}" maxlength="25" value="0.00" required>
                        <span class="icon is-small is-left"><i class="fas fa-money-bill-wave"></i></span>
                    </div>
                </div>
                <div class="column">
                    <label class="label">Precio de venta <?php echo CAMPO_OBLIGATORIO; ?></label>
                    <div class="control has-icons-left">
                        <input class="input is-rounded" type="text" name="producto_precio_venta" pattern="[0-9.]{1,25}" maxlength="25" value="0.00" required>
                        <span class="icon is-small is-left"><i class="fas fa-dollar-sign"></i></span>
                    </div>
                </div>
                <div class="column">
                    <label class="label">Stock <?php echo CAMPO_OBLIGATORIO; ?></label>
                    <div class="control has-icons-left">
                        <input class="input is-rounded" type="text" name="producto_stock" pattern="[0-9]{1,22}" maxlength="22" required>
                        <span class="icon is-small is-left"><i class="fas fa-boxes"></i></span>
                    </div>
                </div>
            </div>

            <!-- Tercera Fila -->
            <div class="columns">
                <div class="column">
                    <label class="label">Marca</label>
                    <div class="control has-icons-left">
                        <input class="input is-rounded" type="text" name="producto_marca" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ().,#\- ]{1,30}" maxlength="30">
                        <span class="icon is-small is-left"><i class="fas fa-industry"></i></span>
                    </div>
                </div>
                <div class="column">
                    <label class="label">Modelo</label>
                    <div class="control has-icons-left">
                        <input class="input is-rounded" type="text" name="producto_modelo" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ().,#\- ]{1,30}" maxlength="30">
                        <span class="icon is-small is-left"><i class="fas fa-cogs"></i></span>
                    </div>
                </div>
                <div class="column">
                    <label class="label">Presentación <?php echo CAMPO_OBLIGATORIO; ?></label>
                    <div class="select is-rounded is-fullwidth">
                        <select name="producto_unidad">
                            <option value="" selected>Seleccione una opción</option>
                            <?php echo $insLogin->generarSelect(PRODUCTO_UNIDAD,"VACIO"); ?>
                        </select>
                    </div>
                </div>
                <div class="column">
                    <label class="label">Categoría <?php echo CAMPO_OBLIGATORIO; ?></label>
                    <div class="select is-rounded is-fullwidth">
                        <select name="producto_categoria">
                            <option value="" selected>Seleccione una opción</option>
                            <?php
                                $datos_categorias=$insLogin->seleccionarDatos("Normal","categoria","*",0);
                                $cc=1;
                                while($campos_categoria=$datos_categorias->fetch()){
                                    echo '<option value="'.$campos_categoria['categoria_id'].'">'.$cc.' - '.$campos_categoria['categoria_nombre'].'</option>';
                                    $cc++;
                                }
                            ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Imagen -->
            <div class="columns">
                <div class="column">
                    <label class="label">Imagen del producto</label>
                    <div class="file is-boxed is-info has-name is-fullwidth">
                        <label class="file-label">
                            <input class="file-input" type="file" name="producto_foto" accept=".jpg, .png, .jpeg">
                            <span class="file-cta">
                                <span class="file-icon"><i class="fas fa-upload"></i></span>
                                <span class="file-label">Subir imagen</span>
                            </span>
                            <span class="file-name">JPG, JPEG, PNG. (MAX 5MB)</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Botones -->
            <div class="has-text-centered mt-5">
                <button type="reset" class="button is-link is-light is-rounded mr-2">
                    <i class="fas fa-paint-roller"></i> &nbsp; Limpiar
                </button>
                <button type="submit" class="button is-primary is-rounded">
                    <i class="far fa-save"></i> &nbsp; Guardar
                </button>
            </div>

            <!-- Nota -->
            <p class="has-text-centered pt-5">
                <small class="has-text-grey">Los campos marcados con <?php echo CAMPO_OBLIGATORIO; ?> son obligatorios</small>
            </p>

        </form>
    </div>
</div>
