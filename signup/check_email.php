<?php
include '../config.php';
$query = new Database();

if (isset($_POST['email'])) {
    $rows = $query->fetchPrepared("SELECT id FROM accounts WHERE email = ?", "s", (string) $_POST['email']);
    echo $rows ? 'exists' : '';
}
