<?php
include 'check.php';

if (isset($_POST['item_id']) && isset($_POST['quantity'])) {
    $productId = (int) $_POST['item_id'];
    $quantity = max(1, (int) $_POST['quantity']);

    $query->executePrepared(
        "UPDATE cart SET number_of_products = ? WHERE product_id = ? AND user_id = ?",
        "iii",
        $quantity,
        $productId,
        (int) $_SESSION['id']
    );
}
