<?php
session_start();

if(!isset($_SESSION['client_id'])){
    header("Location: client_login.php");
    exit();
}

$product = $_POST['product'];
$price = $_POST['price'];

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

$found = false;

foreach($_SESSION['cart'] as $index => $item){

    if($item['product'] == $product){

        $_SESSION['cart'][$index]['qty'] += 1;

        $found = true;
        break;
    }
}

if(!$found){

    $_SESSION['cart'][] = [
        'product' => $product,
        'price' => $price,
        'qty' => 1
    ];
}

header("Location: client_products.php");
exit();
?>