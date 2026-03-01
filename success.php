<?php
session_start();
require_once 'vendor/autoload.php';

\Stripe\Stripe::setApiKey('rk_test_51T318Z2NNnDEZCb8FKavSlKClZrfoKO2RUy0B0HjfbGrOzjiZnQQUZcpxM6pYZryQauIzhep6cPz9utHhBiOJQjj00ir0Tjh2j');


$session_id = $_GET['session_id'] ?? '';


$session = null;
$payment_ok = false;

if (!empty($session_id)) {
    try {
        $session = \Stripe\Checkout\Session::retrieve($session_id);
        $payment_ok = ($session->payment_status === 'paid');
    } catch (Exception $e) {
        $payment_ok = false;
    }
}


if ($payment_ok && !empty($_SESSION['cart'])) {

    if (!isset($_SESSION['orders'])) {
        $_SESSION['orders'] = [];
    }


    $order_subtotal = 0;
    $order_items = [];
    foreach ($_SESSION['cart'] as $id => $item) {
        $order_subtotal += $item['price'] * $item['qty'];
        $order_items[] = [
            'product_id' => $id,
            'name'       => $item['name'],
            'price'      => $item['price'],
            'qty'        => $item['qty'],
            'image'      => $item['image'],
        ];
    }
    $order_iva = round($order_subtotal * 0.21, 2);
    $order_total = round($order_subtotal + $order_iva, 2);


    $_SESSION['orders'][] = [
        'date'      => date('Y-m-d H:i:s'),
        'items'     => $order_items,
        'subtotal'  => $order_subtotal,
        'iva'       => $order_iva,
        'total'     => $order_total,
        'stripe_id' => $session->payment_intent,
    ];


    $_SESSION['cart'] = [];
}


$cart_count = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['qty'];
    }
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmació - La Meva Botiga</title>

    <link rel="stylesheet" href="admin/dist/pages/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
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
                            <p>Carret</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="admin_dashboard.php" class="nav-link">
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
                        <h3 class="mb-0">Confirmació</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="index.php">Inici</a></li>
                            <li class="breadcrumb-item active">Confirmació</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <?php if ($payment_ok): ?>

                    <div class="alert alert-success text-center">
                        <h4><i class="bi bi-check-circle-fill"></i> Pagament completat!</h4>
                        <p>La teva comanda s'ha processat correctament.</p>
                        <p class="mb-0">
                            <strong>ID de pagament:</strong> <?= htmlspecialchars($session->payment_intent) ?>
                        </p>
                    </div>
                    <div class="text-center">
                        <a href="index.php" class="btn btn-primary">
                            <i class="bi bi-house-fill"></i> Tornar a la botiga
                        </a>
                    </div>
                <?php else: ?>

                    <div class="alert alert-danger text-center">
                        <h4><i class="bi bi-x-circle-fill"></i> Error en el pagament</h4>
                        <p>No s'ha pogut verificar el pagament. Torna-ho a intentar.</p>
                    </div>
                    <div class="text-center">
                        <a href="cart.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Tornar al carret
                        </a>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </main>


    <footer class="app-footer">
        <strong>La Meva Botiga</strong> &copy; <?= date('Y') ?>
    </footer>

</div>

<script src="admin/dist/pages/js/adminlte.min.js"></script>

</body>
</html>
