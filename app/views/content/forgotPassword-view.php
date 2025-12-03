<?php include __DIR__ . "/../inc/head.php"; ?>


<div class="container">
  <?php if (!isset($_GET['token'])): ?>
    <h3 class="title">Recuperar contraseña</h3>
    <form method="POST" id="formForgot">
      <div class="field">
        <label class="label">Correo electrónico</label>
        <div class="control">
          <input class="input" type="email" name="correo" required placeholder="Tu correo registrado">
        </div>
      </div>
      <button class="button is-link">Enviar enlace de recuperación</button>
    </form>

    <script>
    document.getElementById("formForgot").addEventListener("submit", function(e) {
      e.preventDefault();
      let form = new FormData(this);

      fetch("../../../app/ajax/recuperarAjax.php", {
        method: "POST",
        body: form
      })
      .then(res => res.text())
      .then(res => {
        if (res === "ok") {
          alert("✅ Revisa tu correo. Enlace enviado.");
        } else if (res === "correo_no_existe") {
          alert("⚠️ Correo no encontrado.");
        } else if (res === "error_envio") {
          alert("❌ Error al enviar correo.");
        } else {
          alert("❌ Ocurrió un error.");
        }
      });
    });
    </script>

  <?php else: ?>
    <?php $token = $_GET['token']; ?>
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

    <script>
    document.getElementById("formReset").addEventListener("submit", function(e) {
      e.preventDefault();
      let form = new FormData(this);

      fetch("../../../app/ajax/recuperarAjax.php", {
        method: "POST",
        body: form
      })
      .then(res => res.text())
      .then(res => {
        if (res === "clave_actualizada") {
          alert("✅ Contraseña actualizada.");
          window.location.href = "../../../login-view.php";
        } else if (res === "token_invalido") {
          alert("⚠️ Token inválido o expirado.");
        } else {
          alert("❌ Ocurrió un error.");
        }
      });
    });
    </script>
  <?php endif; ?>
</div>
