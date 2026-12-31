<?php include 'check.php';

if (isset($_GET['remove_item']) && !empty($_GET['remove_item'])) {
    $productId = (int) $_GET['remove_item'];

    $query->executePrepared("DELETE FROM cart WHERE product_id = ? AND user_id = ?", "ii", $productId, (int) $_SESSION['id']);
    header("Location: ./shoping-cart.php");
    exit;
}
