<?php
session_start();

require_once 'vendor/autoload.php';



\Stripe\Stripe::setApiKey('rk_test_51T318Z2NNnDEZCb8FKavSlKClZrfoKO2RUy0B0HjfbGrOzjiZnQQUZcpxM6pYZryQauIzhep6cPz9utHhBiOJQjj00ir0Tjh2j');


if (empty($_SESSION['cart'])) {
    header('Location: index.php');
    exit;
}



$line_items = [];
foreach ($_SESSION['cart'] as $item) {
    $line_items[] = [
        'price_data' => [
            'currency'     => 'eur',
            'product_data' => [
                'name' => $item['name'],
            ],
            'unit_amount' => (int) round($item['price'] * 100),
        ],
        'quantity' => $item['qty'],
    ];
}


$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['qty'];
}
$iva = round($subtotal * 0.21, 2);

$line_items[] = [
    'price_data' => [
        'currency'     => 'eur',
        'product_data' => [
            'name' => 'IVA (21%)',
        ],
        'unit_amount' => (int) round($iva * 100),
    ],
    'quantity' => 1,
];



$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$base_url = $protocol . '://' . $host;

$checkout_session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items'           => $line_items,
    'mode'                 => 'payment',
    'success_url'          => $base_url . '/success.php?session_id={CHECKOUT_SESSION_ID}',
    'cancel_url'           => $base_url . '/cart.php',
]);

header('Location: ' . $checkout_session->url);
exit;
