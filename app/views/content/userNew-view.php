<?php
	use app\controllers\loginController;
	$insLogin = new loginController();
?>

<style>
	body {
		background: linear-gradient(135deg, #dceefb, #f3f4f6);
	}

	.card-modern {
		background-color: #fff;
		border-radius: 12px;
		box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
		padding: 2rem;
	}

	.title {
		color: #2c3e50;
		font-weight: 800;
	}

	label {
		font-weight: 600;
		color: #34495e;
	}

	.input, .select select, .file-input {
		border-radius: 8px;
		box-shadow: none !important;
		border: 1px solid #dcdde1;
	}

	.button.is-info {
		background-color: #00b894;
		border: none;
	}

	.button.is-link.is-light {
		background-color: #dfe6e9;
		color: #2d3436;
	}

	.button:hover {
		opacity: 0.9;
	}

	small {
		color: #636e72;
	}
</style>

<div class="container is-fluid mb-6">
	<h1 class="title">Usuarios</h1>
	<h2 class="subtitle"><i class="fas fa-user-tie fa-fw"></i> &nbsp; Nuevo usuario</h2>
</div>

<div class="container pb-6 pt-6">
	<div class="card-modern">
		<form class="FormularioAjax" action="<?php echo APP_URL; ?>app/ajax/usuarioAjax.php" method="POST" autocomplete="off" enctype="multipart/form-data" >

			<input type="hidden" name="modulo_usuario" value="registrar">

			<div class="columns">
				<div class="column">
					<div class="control">
						<label>Nombres <?php echo CAMPO_OBLIGATORIO; ?></label>
						<input class="input" type="text" name="usuario_nombre" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,40}" maxlength="40" required >
					</div>
				</div>
				<div class="column">
					<div class="control">
						<label>Apellidos <?php echo CAMPO_OBLIGATORIO; ?></label>
						<input class="input" type="text" name="usuario_apellido" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,40}" maxlength="40" required >
					</div>
				</div>
			</div>

			<div class="columns">
				<div class="column">
					<div class="control">
						<label>Usuario <?php echo CAMPO_OBLIGATORIO; ?></label>
						<input class="input" type="text" name="usuario_usuario" pattern="[a-zA-Z0-9]{4,20}" maxlength="20" required >
					</div>
				</div>
				<div class="column">
					<div class="control">
						<label>Rol del usuario <?php echo CAMPO_OBLIGATORIO; ?></label>
						<div class="select is-fullwidth">
							<select name="usuario_rol" required>
								<option value="" selected>Seleccione un rol</option>
								<?php
									$datos_roles = $insLogin->seleccionarDatos("Normal", "roles", "*", 0);
									while ($rol = $datos_roles->fetch()) {
										echo '<option value="'.$rol['roles_id'].'">'.$rol['nombre'].'</option>';
									}
								?>
							</select>
						</div>
					</div>
				</div>
				<div class="column">
					<div class="control">
						<label>Email</label>
						<input class="input" type="email" name="usuario_email" maxlength="70" >
					</div>
				</div>
			</div>

			<div class="columns">
				<div class="column">
					<div class="control">
						<label>Clave <?php echo CAMPO_OBLIGATORIO; ?></label>
						<input class="input" type="password" name="usuario_clave_1" pattern="[a-zA-Z0-9$@.-]{7,100}" maxlength="100" required >
					</div>
				</div>
				<div class="column">
					<div class="control">
						<label>Repetir clave <?php echo CAMPO_OBLIGATORIO; ?></label>
						<input class="input" type="password" name="usuario_clave_2" pattern="[a-zA-Z0-9$@.-]{7,100}" maxlength="100" required >
					</div>
				</div>
			</div>

			<div class="columns">
				<div class="column">
					<label>Foto de usuario</label>
					<div class="file has-name is-boxed">
						<label class="file-label">
							<input class="file-input" type="file" name="usuario_foto" accept=".jpg, .png, .jpeg" >
							<span class="file-cta">
								<span class="file-label">Seleccionar foto</span>
							</span>
							<span class="file-name">JPG, JPEG, PNG. (MAX 5MB)</span>
						</label>
					</div>
				</div>
				<div class="column">
					<label>Caja de ventas <?php echo CAMPO_OBLIGATORIO; ?></label>
					<div class="select is-fullwidth">
						<select name="usuario_caja">
							<option value="" selected>Seleccione una opción</option>
							<?php
								$datos_cajas=$insLogin->seleccionarDatos("Normal","caja","*",0);
								while($campos_caja=$datos_cajas->fetch()){
									echo '<option value="'.$campos_caja['caja_id'].'">Caja No.'.$campos_caja['caja_numero'].' - '.$campos_caja['caja_nombre'].'</option>';
								}
							?>
						</select>
					</div>
				</div>
			</div>

			<div class="has-text-centered mt-4">
				<button type="reset" class="button is-link is-light is-rounded mr-2">
					<i class="fas fa-paint-roller"></i> &nbsp; Limpiar
				</button>
				<button type="submit" class="button is-info is-rounded">
					<i class="far fa-save"></i> &nbsp; Guardar
				</button>
			</div>

			<p class="has-text-centered pt-5">
				<small>Los campos marcados con <?php echo CAMPO_OBLIGATORIO; ?> son obligatorios</small>
			</p>

		</form>
	</div>
</div>
