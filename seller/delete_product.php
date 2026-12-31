<?php
include 'check.php';

if (isset($_GET['product_id']) && isset($_SESSION['id'])) {
    $productId = (int) $_GET['product_id'];
    $sellerId = (int) $_SESSION['id'];

    $owned = $query->fetchPrepared("SELECT id FROM products WHERE id = ? AND seller_id = ?", "ii", $productId, $sellerId);
    if ($owned) {
        $productImages = $query->fetchPrepared("SELECT image_url FROM product_images WHERE product_id = ?", "i", $productId);
        foreach ($productImages as $image) {
            $imageFilePath = '../src/images/products/' . basename($image['image_url']);
            if (file_exists($imageFilePath)) {
                unlink($imageFilePath);
            }
        }
        $query->executePrepared("DELETE FROM products WHERE id = ? AND seller_id = ?", "ii", $productId, $sellerId);
    }

    header("Location: ./");
    exit();
}
