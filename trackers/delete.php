<?php
// delete.php — Delete an Expense Record
// Deletes the expense matching the given ID, ensuring it
// belongs to the currently logged-in user (ownership check).
// Then redirects back to the dashboard with a flash message.

session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$pdo    = getConnection();
$userId = (int) $_SESSION['user_id'];
$id     = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    // Only delete if the record belongs to this user (prevents unauthorized deletion)
    $stmt = $pdo->prepare('DELETE FROM expenses WHERE id = :id AND user_id = :uid');
    $stmt->execute([':id' => $id, ':uid' => $userId]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['flash'] = ['type' => 'success', 'msg' => '✓ Expense deleted successfully.'];
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Expense not found or could not be deleted.'];
    }
} else {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Invalid expense ID.'];
}

header('Location: index.php');
exit;
