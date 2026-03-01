<?php
session_start();

$cart_count = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['qty'];
    }
}

$subtotal = 0;
foreach ($_SESSION['cart'] ?? [] as $item) {
    $subtotal += $item['price'] * $item['qty'];
}
$iva = $subtotal * 0.21;
$total = $subtotal + $iva;
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carret - La Meva Botiga</title>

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
                        <a href="cart.php" class="nav-link active">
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
                        <h3 class="mb-0">Carret de la compra</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="index.php">Inici</a></li>
                            <li class="breadcrumb-item active">Carret</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <?php if (empty($_SESSION['cart'])): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> El carret és buit.
                        <a href="index.php" class="alert-link">Torna a la botiga</a> per afegir productes.
                    </div>

                <?php else: ?>
                    <div class="card">
                        <div class="card-body p-0">
                            <table class="table table-bordered table-striped mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Producte</th>
                                        <th>Preu</th>
                                        <th style="width: 150px;">Quantitat</th>
                                        <th>Subtotal</th>
                                        <th style="width: 80px;">Eliminar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                                    <tr>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?= htmlspecialchars($item['image']) ?>"
                                                     alt="<?= htmlspecialchars($item['name']) ?>"
                                                     style="width: 50px; height: 50px; object-fit: cover;"
                                                     class="rounded me-2">
                                                <?= htmlspecialchars($item['name']) ?>
                                            </div>
                                        </td>


                                        <td><?= number_format($item['price'], 2) ?> &euro;</td>


                                        <td>
                                            <form method="POST" action="cart_actions.php" class="d-flex">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="product_id" value="<?= $id ?>">
                                                <input type="number" name="qty" value="<?= $item['qty'] ?>"
                                                       min="1" class="form-control form-control-sm" style="width: 70px;">
                                                <button type="submit" class="btn btn-sm btn-outline-primary ms-1">
                                                    <i class="bi bi-arrow-repeat"></i>
                                                </button>
                                            </form>
                                        </td>


                                        <td><?= number_format($item['price'] * $item['qty'], 2) ?> &euro;</td>


                                        <td>
                                            <form method="POST" action="cart_actions.php">
                                                <input type="hidden" name="action" value="remove">
                                                <input type="hidden" name="product_id" value="<?= $id ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">Subtotal (sense IVA):</td>
                                        <td colspan="2"><?= number_format($subtotal, 2) ?> &euro;</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">IVA (21%):</td>
                                        <td colspan="2"><?= number_format($iva, 2) ?> &euro;</td>
                                    </tr>
                                    <tr class="table-success">
                                        <td colspan="3" class="text-end fw-bold fs-5">Total:</td>
                                        <td colspan="2" class="fw-bold fs-5"><?= number_format($total, 2) ?> &euro;</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>


                    <div class="mt-3 d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Continuar comprant
                        </a>
                        <a href="checkout.php" class="btn btn-success btn-lg">
                            <i class="bi bi-credit-card"></i> Pagar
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
