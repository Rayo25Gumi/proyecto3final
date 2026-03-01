<?php
session_start();

$products = [
    1 => [
        'name'        => 'Samarreta Clàssica',
        'price'       => 19.99,
        'image'       => 'admin/dist/pages/assets/img/prod-1.jpg',
        'description' => 'Samarreta de cotó 100%, disponible en tots els talles.',
    ],
    2 => [
        'name'        => 'Pantalons Slim',
        'price'       => 39.99,
        'image'       => 'admin/dist/pages/assets/img/prod-2.jpg',
        'description' => 'Pantalons de tall slim fit, còmodes i moderns.',
    ],
    3 => [
        'name'        => 'Jaqueta Casual',
        'price'       => 59.99,
        'image'       => 'admin/dist/pages/assets/img/prod-3.jpg',
        'description' => 'Jaqueta lleugera ideal per a mig temps.',
    ],
    4 => [
        'name'        => 'Sabatilles Sport',
        'price'       => 49.99,
        'image'       => 'admin/dist/pages/assets/img/prod-4.jpg',
        'description' => 'Sabatilles esportives amb sola de goma antilliscant.',
    ],
    5 => [
        'name'        => 'Gorra Bàsica',
        'price'       => 14.99,
        'image'       => 'admin/dist/pages/assets/img/prod-5.jpg',
        'description' => 'Gorra ajustable amb visera, estil urbà.',
    ],
];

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
    <title>La Meva Botiga</title>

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
                        <a href="index.php" class="nav-link active">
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
                        <h3 class="mb-0">Productes</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item active">Inici</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <div class="row">
                    <?php foreach ($products as $id => $product): ?>
                    <div class="col-md-4 col-lg-3 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="<?= htmlspecialchars($product['image']) ?>"
                                 class="card-img-top"
                                 alt="<?= htmlspecialchars($product['name']) ?>"
                                 style="height: 200px; object-fit: cover;">

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                                <p class="card-text text-muted small flex-grow-1">
                                    <?= htmlspecialchars($product['description']) ?>
                                </p>
                                <p class="fw-bold fs-5 text-success mb-3">
                                    <?= number_format($product['price'], 2) ?> €
                                </p>

                                <form method="POST" action="cart_actions.php">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="product_id" value="<?= $id ?>">
                                    <input type="hidden" name="name" value="<?= htmlspecialchars($product['name']) ?>">
                                    <input type="hidden" name="price" value="<?= $product['price'] ?>">
                                    <input type="hidden" name="image" value="<?= htmlspecialchars($product['image']) ?>">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-cart-plus"></i> Afegir al carret
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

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
