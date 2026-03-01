<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


$action = $_POST['action'] ?? '';

switch ($action) {


    case 'add':
        $id    = (int) $_POST['product_id'];
        $name  = $_POST['name']  ?? '';
        $price = (float) ($_POST['price'] ?? 0);
        $image = $_POST['image'] ?? '';


        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty']++;
        } else {

            $_SESSION['cart'][$id] = [
                'name'  => $name,
                'price' => $price,
                'qty'   => 1,
                'image' => $image,
            ];
        }

        header('Location: index.php');
        exit;


    case 'update':
        $id  = (int) $_POST['product_id'];
        $qty = (int) ($_POST['qty'] ?? 1);

        if (isset($_SESSION['cart'][$id])) {
            if ($qty > 0) {
                $_SESSION['cart'][$id]['qty'] = $qty;
            } else {

                unset($_SESSION['cart'][$id]);
            }
        }
        header('Location: cart.php');
        exit;


    case 'remove':
        $id = (int) $_POST['product_id'];
        unset($_SESSION['cart'][$id]);

        header('Location: cart.php');
        exit;


    default:
        header('Location: index.php');
        exit;
}
