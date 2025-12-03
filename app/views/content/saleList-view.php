<div class="container is-fluid mb-6">
	<h1 class="title">Ventas</h1>
	<h2 class="subtitle"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; Lista de Ventas</h2>
</div>

<div class="container pb-6 pt-6">

	<!-- ✅ Botón para generar todo el reporte 
	<div class="mb-4">
		<a href="<?php echo APP_URL; ?>app/pdf/reporteVentasPDF.php" target="_blank">
			<button class="button is-link is-rounded">
				📄 Generar Reporte de Ventas
			</button>
		</a>
	</div>-->

	<!-- ✅ Formulario para filtros -->
	<form action="" method="GET" target="_blank" class="box" style="margin-bottom: 20px;" id="filtroForm">
  <div class="field is-horizontal">
    <div class="field-label is-normal">
      <label class="label">Filtrar por:</label>
    </div>
    <div class="field-body">
      <div class="field">
        <div class="control">
          <div class="select is-fullwidth">
            <select name="tipo_filtro" id="tipo_filtro" required>
              <option value="">Seleccione una opción</option>
              <option value="mes">Mes</option>
              <option value="semana">Semana</option>
              <option value="anio">Año</option>
            </select>
          </div>
        </div>
      </div>

      <div class="field">
        <div class="control" id="campo_valor">
          <!-- Aquí se insertará dinámicamente el input correcto -->
        </div>
      </div>

      <!-- Botones para exportar -->
      <div class="field is-grouped">
        <p class="control">
          <button type="submit" formaction="<?php echo APP_URL; ?>app/pdf/reporteVentasPDF.php" class="button is-link is-light">
            📄 PDF
          </button>
        </p>
        <p class="control">
          <button type="submit" formaction="<?php echo APP_URL; ?>app/excel/reporteVentasExcel.php" class="button is-success is-light">
            📊 Excel
          </button>
        </p>
      </div>
    </div>
  </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const tipoFiltro = document.getElementById('tipo_filtro');
  const campoValor = document.getElementById('campo_valor');

  tipoFiltro.addEventListener('change', function () {
    campoValor.innerHTML = ''; // Limpiar campo

    if (this.value === 'mes') {
      campoValor.innerHTML = '<input class="input" type="month" name="valor" required>';
    } else if (this.value === 'semana') {
      campoValor.innerHTML = '<input class="input" type="date" name="valor" required>';
    } else if (this.value === 'anio') {
      campoValor.innerHTML = '<input class="input" type="number" name="valor" min="2000" max="2100" step="1" placeholder="Ej: 2025" required>';
    }
  });
});
</script>

	<!-- ✅ Lista de ventas -->
	<div class="form-rest mb-6 mt-6"></div>

	<?php
		use app\controllers\saleController;

		$insVenta = new saleController();

		if (!isset($url[1])) $url[1] = 1;
		if (!isset($url[0])) $url[0] = "saleList";

		echo $insVenta->listarVentaControlador($url[1], 15, $url[0], "");

		include "./app/views/inc/print_invoice_script.php";
	?>
</div>
