<?php include 'check.php';

if (isset($_GET['product_id']) && isset($_SESSION['id'])) {
    $productId = (int) $_GET['product_id'];
    $quantity = isset($_GET['quantity']) ? max(1, (int) $_GET['quantity']) : 1;
    $userId = (int) $_SESSION['id'];

    $product = $query->fetchPrepared("SELECT id FROM products WHERE id = ?", "i", $productId);
    $inCart = $query->fetchPrepared("SELECT id FROM cart WHERE product_id = ? AND user_id = ?", "ii", $productId, $userId);

    if ($product && !$inCart) {
        $query->executePrepared(
            "INSERT INTO cart (user_id, product_id, number_of_products) VALUES (?, ?, ?)",
            "iii",
            $userId,
            $productId,
            $quantity
        );
    }
}
