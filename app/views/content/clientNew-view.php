<div class="container is-fluid mb-6">
	<h1 class="title is-3 has-text-primary"><i class="fas fa-users"></i> Clientes</h1>
	<h2 class="subtitle is-5"><i class="fas fa-plus-circle"></i> &nbsp; Registrar nuevo cliente</h2>
</div>

<div class="container pb-6 pt-6">
	<div class="box">
		<form class="FormularioAjax" action="<?php echo APP_URL; ?>app/ajax/clienteAjax.php" method="POST" autocomplete="off">
			<input type="hidden" name="modulo_cliente" value="registrar">

			<div class="columns">
				<div class="column">
					<label class="label">Tipo de documento <?php echo CAMPO_OBLIGATORIO; ?></label>
					<div class="control has-icons-left">
						<div class="select is-fullwidth">
							<select name="cliente_tipo_documento" required>
								<option value="" selected>Seleccione una opción</option>
								<?php echo $insLogin->generarSelect(DOCUMENTOS_USUARIOS, "VACIO"); ?>
							</select>
						</div>
						<span class="icon is-small is-left"><i class="fas fa-id-card"></i></span>
					</div>
				</div>
				<div class="column">
					<label class="label">Número de documento <?php echo CAMPO_OBLIGATORIO; ?></label>
					<div class="control has-icons-left">
						<input class="input" type="text" name="cliente_numero_documento" pattern="[a-zA-Z0-9-]{7,30}" maxlength="30" required placeholder="Ej. 12345678 o ABC12345">
						<span class="icon is-small is-left"><i class="fas fa-hashtag"></i></span>
					</div>
				</div>
			</div>

			<div class="columns">
				<div class="column">
					<label class="label">Nombres <?php echo CAMPO_OBLIGATORIO; ?></label>
					<div class="control has-icons-left">
						<input class="input" type="text" name="cliente_nombre" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,40}" maxlength="40" required placeholder="Ej. Juan Carlos">
						<span class="icon is-small is-left"><i class="fas fa-user"></i></span>
					</div>
				</div>
				<div class="column">
					<label class="label">Apellidos <?php echo CAMPO_OBLIGATORIO; ?></label>
					<div class="control has-icons-left">
						<input class="input" type="text" name="cliente_apellido" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,40}" maxlength="40" required placeholder="Ej. Pérez Ramírez">
						<span class="icon is-small is-left"><i class="fas fa-user-tag"></i></span>
					</div>
				</div>
			</div>

			<div class="columns">
				<div class="column">
					<label class="label">Departamento / Provincia <?php echo CAMPO_OBLIGATORIO; ?></label>
					<div class="control">
						<input class="input" type="text" name="cliente_provincia" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{4,30}" maxlength="30" required placeholder="Ej. Lima, Cusco, etc.">
					</div>
				</div>
				<div class="column">
					<label class="label">Ciudad <?php echo CAMPO_OBLIGATORIO; ?></label>
					<div class="control">
						<input class="input" type="text" name="cliente_ciudad" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{4,30}" maxlength="30" required placeholder="Ej. Tarapoto">
					</div>
				</div>
				<div class="column">
					<label class="label">Dirección <?php echo CAMPO_OBLIGATORIO; ?></label>
					<div class="control">
						<input class="input" type="text" name="cliente_direccion" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ().,#\- ]{4,70}" maxlength="70" required placeholder="Ej. Jr. Los Andes 123">
					</div>
				</div>
			</div>

			<div class="columns">
				<div class="column">
					<label class="label">Teléfono</label>
					<div class="control has-icons-left">
						<input class="input" type="text" name="cliente_telefono" pattern="[0-9()+]{8,20}" maxlength="20" placeholder="Ej. 999999999">
						<span class="icon is-small is-left"><i class="fas fa-phone"></i></span>
					</div>
				</div>
				<div class="column">
					<label class="label">Correo electrónico</label>
					<div class="control has-icons-left">
						<input class="input" type="email" name="cliente_email" maxlength="70" placeholder="Ej. correo@ejemplo.com">
						<span class="icon is-small is-left"><i class="fas fa-envelope"></i></span>
					</div>
				</div>
			</div>

			<div class="field is-grouped is-grouped-centered mt-5">
				<p class="control">
					<button type="reset" class="button is-light is-rounded is-link">
						<i class="fas fa-paint-roller"></i>&nbsp; Limpiar
					</button>
				</p>
				<p class="control">
					<button type="submit" class="button is-info is-rounded">
						<i class="far fa-save"></i>&nbsp; Guardar
					</button>
				</p>
			</div>

			<p class="has-text-centered pt-4">
				<small class="has-text-grey-dark">Los campos marcados con <?php echo CAMPO_OBLIGATORIO; ?> son obligatorios.</small>
			</p>
		</form>
	</div>
</div>
