<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<style>
    .sidebar {
        width: 300px;
        background-color:rgb(5, 33, 112);
        color: white;
        min-height: 100vh;
        padding-top: 1rem;
    }

    .sidebar a {
        color: white;
        display: block;
        padding: 10px 20px;
        text-decoration: none;
        transition: background 0.3s ease;
    }

    .sidebar a:hover {
        background-color: #636e72;
    }

    .submenu {
        display: none;
        background-color: #353b48;
    }

    .submenu a {
        padding-left: 40px;
        font-size: 0.9rem;
    }

    .submenu-toggle::after {
        content: "\f107";
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        float: right;
    }

    .submenu-open .submenu-toggle::after {
        content: "\f106";
    }

    .profile-pic {
        width: 90px;
        height: 90px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid white;
    }
</style>

<aside class="sidebar">
    <div class="has-text-centered">
        <?php
        if (is_file("./app/views/fotos/" . $_SESSION['foto'])) {
            echo '<img class="profile-pic" src="' . APP_URL . 'app/views/fotos/' . $_SESSION['foto'] . '">';
        } else {
            echo '<img class="profile-pic" src="' . APP_URL . 'app/views/fotos/default.png">';
        }
        ?>
        <p class="mt-2 has-text-weight-bold"><?php echo $_SESSION['nombre']; ?></p>
        <small><?php echo $_SESSION['usuario']; ?></small>
    </div>

    <div class="mt-4">
        <a href="<?php echo APP_URL; ?>dashboard/">
            <i class="fas fa-home"></i> Inicio
        </a>

        <div class="submenu-group">
            <a class="submenu-toggle"><i class="fas fa-cash-register"></i> Cajas</a>
            <div class="submenu">
                <a href="<?php echo APP_URL; ?>cashierNew/">➤ Nueva caja</a>
                <a href="<?php echo APP_URL; ?>cashierList/">➤ Lista de cajas</a>
                <a href="<?php echo APP_URL; ?>cashierSearch/">➤ Buscar caja</a>
            </div>
        </div>

        <div class="submenu-group">
            <a class="submenu-toggle"><i class="fas fa-users"></i> Usuarios</a>
            <div class="submenu">
                <a href="<?php echo APP_URL; ?>userNew/">➤ Nuevo usuario</a>
                <a href="<?php echo APP_URL; ?>userList/">➤ Lista de usuarios</a>
                <a href="<?php echo APP_URL; ?>userSearch/">➤ Buscar usuario</a>
            </div>
        </div>

        <div class="submenu-group">
            <a class="submenu-toggle"><i class="fas fa-address-book"></i> Clientes</a>
            <div class="submenu">
                <a href="<?php echo APP_URL; ?>clientNew/">➤ Nuevo cliente</a>
                <a href="<?php echo APP_URL; ?>clientList/">➤ Lista de clientes</a>
                <a href="<?php echo APP_URL; ?>clientSearch/">➤ Buscar cliente</a>
            </div>
        </div>

        <div class="submenu-group">
            <a class="submenu-toggle"><i class="fas fa-tags"></i> Categorías</a>
            <div class="submenu">
                <a href="<?php echo APP_URL; ?>categoryNew/">➤ Nueva categoría</a>
                <a href="<?php echo APP_URL; ?>categoryList/">➤ Lista de categorías</a>
                <a href="<?php echo APP_URL; ?>categorySearch/">➤ Buscar categoría</a>
            </div>
        </div>

        <div class="submenu-group">
            <a class="submenu-toggle"><i class="fas fa-cubes"></i> Productos</a>
            <div class="submenu">
                <a href="<?php echo APP_URL; ?>productNew/">➤ Nuevo producto</a>
                <a href="<?php echo APP_URL; ?>productList/">➤ Lista de productos</a>
                <a href="<?php echo APP_URL; ?>productCategory/">➤ Por categoría</a>
                <a href="<?php echo APP_URL; ?>productSearch/">➤ Buscar producto</a>
            </div>
        </div>

        <div class="submenu-group">
            <a class="submenu-toggle"><i class="fas fa-shopping-cart"></i> Ventas</a>
            <div class="submenu">
                <a href="<?php echo APP_URL; ?>saleNew/">➤ Nueva venta</a>
                <a href="<?php echo APP_URL; ?>saleList/">➤ Lista de ventas</a>
                <a href="<?php echo APP_URL; ?>saleSearch/">➤ Buscar venta</a>
            </div>
        </div>

        <div class="submenu-group">
            <a class="submenu-toggle"><i class="fas fa-cogs"></i> Configuraciones</a>
            <div class="submenu">
                <a href="<?php echo APP_URL; ?>companyNew/">➤ Datos de empresa</a>
                <a href="<?php echo APP_URL . "userUpdate/" . $_SESSION['id'] . "/"; ?>">➤ Mi cuenta</a>
                <a href="<?php echo APP_URL . "userPhoto/" . $_SESSION['id'] . "/"; ?>">➤ Mi foto</a>
            </div>
        </div>

        <a href="<?php echo APP_URL; ?>logOut/" class="has-text-danger">
            <i class="fas fa-power-off"></i> Cerrar sesión
        </a>
    </div>
</aside>

<script>
    // JavaScript para mostrar/ocultar submenús
    document.querySelectorAll('.submenu-toggle').forEach(toggle => {
        toggle.addEventListener('click', () => {
            const parent = toggle.parentElement;
            parent.classList.toggle('submenu-open');
            const submenu = parent.querySelector('.submenu');
            submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
        });
    });
</script>
