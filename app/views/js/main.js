document.addEventListener("DOMContentLoaded", function () {

  // 👉 Menú lateral (solo se ejecuta si existen)
  let btn_menu = document.getElementById('btn-menu');
  let navLateral = document.getElementById('navLateral');
  let pageContent = document.getElementById('pageContent');

  if (btn_menu && navLateral && pageContent) {
    btn_menu.addEventListener("click", function (e) {
      e.preventDefault();
      navLateral.classList.toggle('navLateral-change');
      pageContent.classList.toggle('pageContent-change');
    });
  }

  // 👉 Botones para cerrar alertas de error
  let btn_closes = document.querySelectorAll(".btn-exit-system");
  if (btn_closes.length > 0) {
    btn_closes.forEach(function (btn) {
      btn.addEventListener("click", function (e) {
        e.preventDefault();
        let url = btn.getAttribute("href");
        Swal.fire({
          title: "¿Deseas cerrar sesión?",
          text: "Se cerrará la sesión actual",
          icon: "warning",
          showCancelButton: true,
          confirmButtonColor: "#3085d6",
          cancelButtonColor: "#d33",
          confirmButtonText: "Sí, salir",
          cancelButtonText: "Cancelar"
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.href = url;
          }
        });
      });
    });
  }

  // 👉 Manejo de botones para eliminar registros (si existieran en esta vista)
  let form_delete = document.querySelectorAll(".FormularioAjaxDelete");
  if (form_delete.length > 0) {
    form_delete.forEach(function (form) {
      form.addEventListener("submit", function (e) {
        e.preventDefault();
        Swal.fire({
          title: "¿Estás seguro?",
          text: "Esta acción no se puede deshacer.",
          icon: "warning",
          showCancelButton: true,
          confirmButtonText: "Sí, eliminar",
          cancelButtonText: "Cancelar"
        }).then((result) => {
          if (result.isConfirmed) {
            form.submit();
          }
        });
      });
    });
  }

  // ✅ Puedes seguir añadiendo más funcionalidades aquí con validaciones if (...)

});
