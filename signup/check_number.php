<?php
include '../config.php';
$query = new Database();

if (isset($_POST['number'])) {
    $rows = $query->fetchPrepared("SELECT id FROM accounts WHERE number = ?", "s", (string) $_POST['number']);
    echo $rows ? 'exists' : '';
}
