<?php
session_start();


$cart_count = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['qty'];
    }
}


$orders = $_SESSION['orders'] ?? [];


$product_sales = [];
foreach ($orders as $order) {
    foreach ($order['items'] as $item) {
        $name = $item['name'];
        if (!isset($product_sales[$name])) {
            $product_sales[$name] = ['name' => $name, 'units' => 0, 'revenue' => 0];
        }
        $product_sales[$name]['units'] += $item['qty'];
        $product_sales[$name]['revenue'] += $item['price'] * $item['qty'];
    }
}
$product_sales = array_values($product_sales);

$sales_by_date = [];
foreach ($orders as $order) {
    $date = date('d/m', strtotime($order['date']));
    if (!isset($sales_by_date[$date])) {
        $sales_by_date[$date] = 0;
    }
    $sales_by_date[$date] += $order['total'];
}
$chart_labels = array_keys($sales_by_date);
$chart_data = array_values($sales_by_date);

$prediction_labels = [];
$prediction_data = [];
if (count($chart_data) > 0) {
    $average = array_sum($chart_data) / count($chart_data);
    $prediction_labels = ['Pred. 1', 'Pred. 2', 'Pred. 3'];
    $prediction_data = [
        round($average * 1.05, 2),
        round($average * 1.08, 2),
        round($average * 1.12, 2),
    ];
}

$total_revenue = 0;
foreach ($orders as $order) {
    $total_revenue += $order['total'];
}
$total_orders = count($orders);
$avg_order = $total_orders > 0 ? round($total_revenue / $total_orders, 2) : 0;
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - La Meva Botiga</title>

    <link rel="stylesheet" href="admin/dist/pages/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css">
</head>
<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">

<div class="app-wrapper">

    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>
            <a href="index.php" class="navbar-brand ms-2 fw-bold">
                <i class="bi bi-shop"></i> La Meva Botiga
            </a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="cart.php">
                        <i class="bi bi-cart-fill fs-5"></i>
                        <?php if ($cart_count > 0): ?>
                            <span class="badge text-bg-danger rounded-pill"><?= $cart_count ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="index.php" class="brand-link">
                <span class="brand-text fw-bold">La Meva Botiga</span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link">
                            <i class="nav-icon bi bi-house-fill"></i>
                            <p>Inici</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="cart.php" class="nav-link">
                            <i class="nav-icon bi bi-cart-fill"></i>
                            <p>
                                Carret
                                <?php if ($cart_count > 0): ?>
                                    <span class="badge text-bg-danger ms-1"><?= $cart_count ?></span>
                                <?php endif; ?>
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="admin_dashboard.php" class="nav-link active">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Admin Dashboard</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Dashboard d'Administració</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="index.php">Inici</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <div class="row mb-4">
                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-primary">
                            <div class="inner">
                                <h3><?= number_format($total_revenue, 2) ?> &euro;</h3>
                                <p>Ingressos totals</p>
                            </div>
                            <i class="bi bi-currency-euro small-box-icon"></i>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-success">
                            <div class="inner">
                                <h3><?= $total_orders ?></h3>
                                <p>Comandes</p>
                            </div>
                            <i class="bi bi-bag-check-fill small-box-icon"></i>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-warning">
                            <div class="inner">
                                <h3><?= array_sum(array_column($product_sales, 'units')) ?></h3>
                                <p>Productes venuts</p>
                            </div>
                            <i class="bi bi-box-seam-fill small-box-icon"></i>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-danger">
                            <div class="inner">
                                <h3><?= number_format($avg_order, 2) ?> &euro;</h3>
                                <p>Comanda mitjana</p>
                            </div>
                            <i class="bi bi-receipt small-box-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-graph-up"></i> Vendes mensuals i predicció
                                </h3>
                            </div>
                            <div class="card-body">
                                <div id="chart-sales"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-pie-chart-fill"></i> Vendes per producte
                                </h3>
                            </div>
                            <div class="card-body">
                                <div id="chart-products"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-table"></i> Informe de vendes per producte
                        </h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered table-striped mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Producte</th>
                                    <th>Unitats venudes</th>
                                    <th>Ingressos</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($product_sales)): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Encara no hi ha vendes registrades.</td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($product_sales as $ps): ?>
                                <tr>
                                    <td><?= htmlspecialchars($ps['name']) ?></td>
                                    <td><?= $ps['units'] ?></td>
                                    <td><?= number_format($ps['revenue'], 2) ?> &euro;</td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                            <tfoot>
                                <tr class="table-success fw-bold">
                                    <td>Total</td>
                                    <td><?= array_sum(array_column($product_sales, 'units')) ?></td>
                                    <td><?= number_format(array_sum(array_column($product_sales, 'revenue')), 2) ?> &euro;</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <footer class="app-footer">
        <strong>La Meva Botiga</strong> &copy; <?= date('Y') ?>
    </footer>

</div>

<script src="admin/dist/pages/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"></script>

<script>
    <?php
    $all_labels = array_merge($chart_labels, $prediction_labels);

    $real_series = $chart_data;
    foreach ($prediction_labels as $p) {
        $real_series[] = null;
    }

    $pred_series = [];
    for ($i = 0; $i < count($chart_data) - 1; $i++) {
        $pred_series[] = null;
    }
    if (count($chart_data) > 0) {
        $pred_series[] = end($chart_data); 
    }
    foreach ($prediction_data as $p) {
        $pred_series[] = $p;
    }
    ?>

    <?php if (count($chart_data) > 0): ?>
    var salesChart = new ApexCharts(document.querySelector('#chart-sales'), {
        series: [
            {
                name: 'Vendes reals',
                data: <?= json_encode($real_series) ?>
            },
            {
                name: 'Predicció',
                data: <?= json_encode($pred_series) ?>
            }
        ],
        chart: {
            type: 'line',
            height: 350
        },
        stroke: {
            width: [3, 3],
            dashArray: [0, 5]
        },
        colors: ['#0d6efd', '#198754'],
        xaxis: {
            categories: <?= json_encode($all_labels) ?>
        },
        yaxis: {
            title: { text: 'Euros (€)' },
            labels: {
                formatter: function(val) {
                    if (val === null) return '';
                    return val.toFixed(2) + ' €';
                }
            }
        },
        legend: {
            position: 'top'
        }
    });
    salesChart.render();
    <?php else: ?>
    document.querySelector('#chart-sales').innerHTML = '<p class="text-muted text-center p-4">Encara no hi ha vendes. Fes una compra per veure el gràfic.</p>';
    <?php endif; ?>

    <?php if (count($product_sales) > 0): ?>
    var productsChart = new ApexCharts(document.querySelector('#chart-products'), {
        series: <?= json_encode(array_column($product_sales, 'revenue')) ?>,
        chart: {
            type: 'donut',
            height: 350
        },
        labels: <?= json_encode(array_column($product_sales, 'name')) ?>,
        colors: ['#0d6efd', '#198754', '#ffc107', '#dc3545', '#6f42c1']
    });
    productsChart.render();
    <?php else: ?>
    document.querySelector('#chart-products').innerHTML = '<p class="text-muted text-center p-4">Sense dades.</p>';
    <?php endif; ?>
</script>

</body>
</html>
