<?php
require_once '../../functions/Autoload.php';

$id = (int) ($_GET["id"] ?? 0);
$quantity = (int) ($_GET["quantity"] ?? 1);

if ($id) {
    Cart::addItem($id, $quantity);
    header('Location: ../../index.php?page=cart');
}
