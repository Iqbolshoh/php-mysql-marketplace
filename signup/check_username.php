<?php
include '../config.php';
$query = new Database();

if (isset($_POST['username'])) {
    $rows = $query->fetchPrepared("SELECT id FROM accounts WHERE username = ?", "s", (string) $_POST['username']);
    echo $rows ? 'exists' : '';
}
