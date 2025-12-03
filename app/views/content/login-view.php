<div class="wrapper">
  <form class="login" method="POST">
    <p class="title">Inicia sesión</p>

    <div class="input-wrapper">
      <input type="text" name="login_usuario" placeholder="Usuario" required />
      <i class="fa fa-user"></i>
    </div>

    <div class="input-wrapper">
      <input type="password" name="login_clave" placeholder="Contraseña" required />
      <i class="fa fa-key"></i>
    </div>

    <a href="http://localhost/VENTAS/index.php?views=forgotPassword">¿Olvidaste tu contraseña?</a>



    <button type="submit">
      <i class="spinner"></i>
      <span class="state">Ingresar</span>
    </button>

    <?php
      if (isset($_POST['login_usuario']) && isset($_POST['login_clave'])) {
          $insLogin->iniciarSesionControlador();
      }
    ?>
  </form>

  <footer>
    <a href="#" target="_blank">Tu Empresa</a>
  </footer>
</div>
