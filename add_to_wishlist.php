<?php include 'check.php';

if (isset($_GET['product_id']) && isset($_SESSION['id'])) {
    $productId = (int) $_GET['product_id'];
    $userId = (int) $_SESSION['id'];

    $product = $query->fetchPrepared("SELECT id FROM products WHERE id = ?", "i", $productId);
    $inWishlist = $query->fetchPrepared("SELECT id FROM wishes WHERE product_id = ? AND user_id = ?", "ii", $productId, $userId);

    if ($product && !$inWishlist) {
        $query->executePrepared("INSERT INTO wishes (user_id, product_id) VALUES (?, ?)", "ii", $userId, $productId);
    }
}
