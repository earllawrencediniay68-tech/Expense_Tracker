<?php
// add.php — Add a New Expense
// Displays a form and handles POST submission to insert a
// new expense record into the PostgreSQL database.

session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$errors = [];
$form   = [
    'title'        => '',
    'category'     => '',
    'amount'       => '',
    'expense_date' => date('Y-m-d'),
    'notes'        => '',
];

$categories = [
    'Food', 'Transport', 'Utilities', 'Education',
    'Communication', 'Entertainment', 'Personal', 'Health', 'Others'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $form['title']        = trim($_POST['title']        ?? '');
    $form['category']     = trim($_POST['category']     ?? '');
    $form['amount']       = trim($_POST['amount']       ?? '');
    $form['expense_date'] = trim($_POST['expense_date'] ?? '');
    $form['notes']        = trim($_POST['notes']        ?? '');

    // Validation
    if ($form['title'] === '')                            $errors[] = 'Expense title is required.';
    if (!in_array($form['category'], $categories))        $errors[] = 'Please select a valid category.';
    if (!is_numeric($form['amount']) || $form['amount'] <= 0) $errors[] = 'Amount must be a positive number.';
    if ($form['expense_date'] === '')                     $errors[] = 'Date is required.';

    if (empty($errors)) {
        $pdo  = getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO expenses (user_id, title, category, amount, expense_date, notes)
             VALUES (:uid, :title, :cat, :amount, :date, :notes)'
        );
        $stmt->execute([
            ':uid'    => $_SESSION['user_id'],
            ':title'  => $form['title'],
            ':cat'    => $form['category'],
            ':amount' => $form['amount'],
            ':date'   => $form['expense_date'],
            ':notes'  => $form['notes'],
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => '✓ Expense "' . $form['title'] . '" added successfully.'];
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Expense — ExpenseWise</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-page">

<nav class="navbar">
    <div class="nav-brand">
        <a href="index.php" style="text-decoration:none;display:flex;align-items:center;gap:.5rem;color:inherit">
            <span class="brand-icon-sm">₱</span>
            <span>ExpenseWise</span>
        </a>
    </div>
    <div class="nav-right">
        <a href="index.php" class="btn-ghost">← Back to Dashboard</a>
    </div>
</nav>

<div class="container container-narrow">
    <div class="form-card">
        <h2 class="form-card-title">Add New Expense</h2>
        <p class="form-card-sub">Record a new expense to your tracker.</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <strong>Please fix the following:</strong>
                <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="add.php" novalidate>

            <div class="form-group">
                <label for="title">Expense Title <span class="req">*</span></label>
                <input type="text" id="title" name="title"
                       value="<?= htmlspecialchars($form['title']) ?>"
                       placeholder="e.g. Grocery Shopping"
                       required maxlength="150">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="category">Category <span class="req">*</span></label>
                    <select id="category" name="category" required>
                        <option value="">— Select category —</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat ?>" <?= $form['category'] === $cat ? 'selected' : '' ?>>
                                <?= $cat ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="amount">Amount (₱) <span class="req">*</span></label>
                    <input type="number" id="amount" name="amount"
                           value="<?= htmlspecialchars($form['amount']) ?>"
                           placeholder="0.00" min="0.01" step="0.01" required>
                </div>
            </div>

            <div class="form-group">
                <label for="expense_date">Date <span class="req">*</span></label>
                <input type="date" id="expense_date" name="expense_date"
                       value="<?= htmlspecialchars($form['expense_date']) ?>"
                       max="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group">
                <label for="notes">Notes <span class="opt">(optional)</span></label>
                <textarea id="notes" name="notes" rows="3"
                          placeholder="Any additional details about this expense…"><?= htmlspecialchars($form['notes']) ?></textarea>
            </div>

            <div class="form-actions">
                <a href="index.php" class="btn-ghost">Cancel</a>
                <button type="submit" class="btn-primary">Save Expense</button>
            </div>
        </form>
    </div>
</div>

<footer class="page-footer">
    <p>ExpenseWise &copy; <?= date('Y') ?> — Class Project</p>
</footer>
</body>
</html>
