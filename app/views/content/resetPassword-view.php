<?php
if (!isset($_GET['token'])) {
  echo "Token inválido.";
  exit();
}
$token = $_GET['token'];
?>

<?php include "../../inc/head.php"; ?>

<div class="container">
  <h3 class="title">Restablecer contraseña</h3>
  <form method="POST" id="formReset">
    <input type="hidden" name="token" value="<?= $token ?>">
    <div class="field">
      <label class="label">Nueva contraseña</label>
      <div class="control">
        <input class="input" type="password" name="nueva_clave" required placeholder="Nueva contraseña">
      </div>
    </div>
    <button class="button is-success">Guardar nueva contraseña</button>
  </form>
</div>

<script>
document.getElementById("formReset").addEventListener("submit", function(e) {
  e.preventDefault();
  let form = new FormData(this);

  fetch(".../../../ajax/recuperarAjax.php", {
    method: "POST",
    body: form
  })
  .then(res => res.text())
  .then(res => {
    if (res === "clave_actualizada") {
      alert("Contraseña actualizada con éxito.");
      window.location.href = "<?php echo APP_URL; ?>index.php?views=login";

    } else if (res === "token_invalido") {
      alert("El token ya expiró o no es válido.");
    } else {
      alert("Ocurrió un error.");
    }
  });
});
</script>
