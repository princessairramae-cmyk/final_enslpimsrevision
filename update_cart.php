<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $index = isset($_POST['index']) 
        ? (int) $_POST['index'] 
        : -1;

    $qty = isset($_POST['qty']) 
        ? (int) $_POST['qty'] 
        : 1;

    if (isset($_SESSION['cart'][$index])) {

        if ($qty <= 0) {

            unset($_SESSION['cart'][$index]);

            $_SESSION['cart'] = array_values($_SESSION['cart']);

        } else {

            $_SESSION['cart'][$index]['qty'] = $qty;

        }

    }

}

header("Location: client_cart.php");
exit();
?>