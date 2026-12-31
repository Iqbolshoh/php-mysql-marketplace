<?php include 'check.php';

$redirect = (($_GET['userrole'] ?? '') === 'seller') ? './' : './users.php';

if (isset($_GET['userId'], $_GET['newStatus'])) {
    $userId = (int) $_GET['userId'];
    $newStatus = $_GET['newStatus'];

    if (in_array($newStatus, ['active', 'blocked'], true) && $userId !== (int) $_SESSION['id']) {
        $query->executePrepared("UPDATE accounts SET status = ? WHERE id = ? AND role <> 'admin'", "si", $newStatus, $userId);
    }
}

header("Location: " . $redirect);
exit;
