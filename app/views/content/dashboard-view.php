

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="container is-fluid mt-5">
    <h1 class="title has-text-centered">Home</h1>

    <div class="columns is-centered">
        <div class="column is-narrow has-text-centered">
            <figure class="image is-128x128 is-inline-block">
                <?php
                    if (is_file("./app/views/fotos/" . $_SESSION['foto'])) {
                        echo '<img class="is-rounded" src="' . APP_URL . 'app/views/fotos/' . $_SESSION['foto'] . '">';
                    } else {
                        echo '<img class="is-rounded" src="' . APP_URL . 'app/views/fotos/default.png">';
                    }
                ?>
            </figure>
            <h2 class="subtitle mt-2">¡Bienvenido <?php echo $_SESSION['nombre'] . " " . $_SESSION['apellido']; ?>!</h2>
        </div>
    </div>

    <?php
        $total_cajas = $insLogin->seleccionarDatos("Normal", "caja", "caja_id", 0);
        $total_usuarios = $insLogin->seleccionarDatos("Normal", "usuario WHERE usuario_id!='1' AND usuario_id!='" . $_SESSION['id'] . "'", "usuario_id", 0);
        $total_clientes = $insLogin->seleccionarDatos("Normal", "cliente WHERE cliente_id!='1'", "cliente_id", 0);
        $total_categorias = $insLogin->seleccionarDatos("Normal", "categoria", "categoria_id", 0);
        $total_productos = $insLogin->seleccionarDatos("Normal", "producto", "producto_id", 0);
        $total_ventas = $insLogin->seleccionarDatos("Normal", "venta", "venta_id", 0);
    ?>

    <!-- Tarjetas resumidas -->
    <div class="columns is-multiline mt-5">
        <?php
            $cards = [
                ['label' => 'Cajas', 'icon' => 'fas fa-cash-register', 'link' => 'cashierList', 'total' => $total_cajas->rowCount()],
                ['label' => 'Usuarios', 'icon' => 'fas fa-users', 'link' => 'userList', 'total' => $total_usuarios->rowCount()],
                ['label' => 'Clientes', 'icon' => 'fas fa-address-book', 'link' => 'clientList', 'total' => $total_clientes->rowCount()],
                ['label' => 'Categorías', 'icon' => 'fas fa-tags', 'link' => 'categoryList', 'total' => $total_categorias->rowCount()],
                ['label' => 'Productos', 'icon' => 'fas fa-cubes', 'link' => 'productList', 'total' => $total_productos->rowCount()],
                ['label' => 'Ventas', 'icon' => 'fas fa-shopping-cart', 'link' => 'saleList', 'total' => $total_ventas->rowCount()],
            ];

            foreach ($cards as $card) {
                echo '
                <div class="column is-one-third">
                    <a href="' . APP_URL . $card['link'] . '/">
                        <div class="box has-text-centered">
                            <span class="icon is-large has-text-primary">
                                <i class="' . $card['icon'] . ' fa-2x"></i>
                            </span>
                            <p class="heading">' . $card['label'] . '</p>
                            <p class="title">' . $card['total'] . '</p>
                        </div>
                    </a>
                </div>';
            }
        ?>
    </div>

    <!-- Gráfico (elemento faltante) -->
    <div class="columns mt-5">
        <div class="column">
            <div class="box">
                <canvas id="dashboardChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Scripts al final del body para mejor rendimiento -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- ChartJS script -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('dashboardChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Cajas', 'Usuarios', 'Clientes', 'Categorías', 'Productos', 'Ventas'],
                datasets: [{
                    label: 'Totales',
                    data: [
                        <?php echo $total_cajas->rowCount(); ?>,
                        <?php echo $total_usuarios->rowCount(); ?>,
                        <?php echo $total_clientes->rowCount(); ?>,
                        <?php echo $total_categorias->rowCount(); ?>,
                        <?php echo $total_productos->rowCount(); ?>,
                        <?php echo $total_ventas->rowCount(); ?>
                    ],
                    backgroundColor: [
                        '#00d1b2', '#3273dc', '#23d160', '#ffdd57', '#ff3860', '#b86bff'
                    ],
                    borderRadius: 10
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });

        <?php
            require_once "./app/controllers/productController.php";
            $insProducto = new productController();
            $respuesta = json_decode($insProducto->verificarStockBajoControlador(), true);

            if ($respuesta["alerta"]) {
                $nombres = array_map(function($p) {
                    return $p["producto_nombre"] . " (Stock: " . $p["producto_stock_total"] . ")";
                }, $respuesta["productos"]);

                $mensaje = implode("<br>", $nombres);

                echo "
                Swal.fire({
                    icon: 'warning',
                    title: 'Productos con poco stock',
                    html: `" . addslashes($mensaje) . "`,
                    confirmButtonText: 'Revisar'
                });";
            }
        ?>
    });
</script>