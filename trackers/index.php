<?php
// ============================================================
// index.php — Main Dashboard (Expense List + Summary)
// ============================================================
// Requires an active session. Displays all expenses for the
// logged-in user, plus a category summary.
// ============================================================

session_start();
require_once 'config/db.php';

// Guard: redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$pdo    = getConnection();
$userId = (int) $_SESSION['user_id'];

// ---- Handle flash messages from redirects ----
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// ---- Filters ----
$filterCat  = $_GET['category'] ?? '';
$filterFrom = $_GET['date_from'] ?? '';
$filterTo   = $_GET['date_to']   ?? '';

// ---- Build query with optional filters ----
$where  = ['e.user_id = :uid'];
$params = [':uid' => $userId];

if ($filterCat !== '') {
    $where[]            = 'e.category = :cat';
    $params[':cat']     = $filterCat;
}
if ($filterFrom !== '') {
    $where[]            = 'e.expense_date >= :dfrom';
    $params[':dfrom']   = $filterFrom;
}
if ($filterTo !== '') {
    $where[]            = 'e.expense_date <= :dto';
    $params[':dto']     = $filterTo;
}

$sql = 'SELECT * FROM expenses e WHERE ' . implode(' AND ', $where) . ' ORDER BY e.expense_date DESC, e.id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$expenses = $stmt->fetchAll();

// ---- Summary: total + by category ----
$summaryStmt = $pdo->prepare(
    'SELECT category, SUM(amount) AS total, COUNT(*) AS count
     FROM expenses WHERE user_id = :uid
     GROUP BY category ORDER BY total DESC'
);
$summaryStmt->execute([':uid' => $userId]);
$summaryRows = $summaryStmt->fetchAll();

$grandTotal = array_sum(array_column($summaryRows, 'total'));

// ---- All distinct categories for filter dropdown ----
$catStmt = $pdo->prepare('SELECT DISTINCT category FROM expenses WHERE user_id = :uid ORDER BY category');
$catStmt->execute([':uid' => $userId]);
$categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);

// ---- Category colour map ----
$catColors = [
    'Food'          => '#f97316',
    'Transport'     => '#3b82f6',
    'Utilities'     => '#8b5cf6',
    'Education'     => '#06b6d4',
    'Communication' => '#10b981',
    'Entertainment' => '#ec4899',
    'Personal'      => '#f59e0b',
    'Health'        => '#ef4444',
    'Others'        => '#6b7280',
];

function catColor(string $cat, array $map): string {
    return $map[$cat] ?? '#6b7280';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — ExpenseWise</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-page">

<!-- ========== NAV ========== -->
<nav class="navbar">
    <div class="nav-brand">
        <span class="brand-icon-sm">₱</span>
        <span>ExpenseWise</span>
    </div>
    <div class="nav-right">
        <span class="nav-user">👤 <?= htmlspecialchars($_SESSION['full_name']) ?></span>
        <a href="logout.php" class="btn-logout">Sign Out</a>
    </div>
</nav>

<div class="container">

    <!-- Flash message -->
    <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] ?> flash-msg">
            <?= htmlspecialchars($flash['msg']) ?>
        </div>
    <?php endif; ?>

    <!-- ========== SUMMARY CARDS ========== -->
    <section class="summary-section">
        <div class="summary-card total-card">
            <div class="summary-label">Total Expenses</div>
            <div class="summary-amount">₱<?= number_format($grandTotal, 2) ?></div>
            <div class="summary-sub"><?= count($expenses) ?> record(s) shown</div>
        </div>

        <?php foreach ($summaryRows as $row): ?>
        <div class="summary-card" style="border-top: 4px solid <?= catColor($row['category'], $catColors) ?>">
            <div class="summary-label"><?= htmlspecialchars($row['category']) ?></div>
            <div class="summary-amount" style="color:<?= catColor($row['category'], $catColors) ?>">
                ₱<?= number_format($row['total'], 2) ?>
            </div>
            <div class="summary-sub"><?= $row['count'] ?> expense(s)</div>
        </div>
        <?php endforeach; ?>
    </section>

    <!-- ========== ADD EXPENSE BUTTON ========== -->
    <div class="section-header">
        <h2 class="section-title">Expense Records</h2>
        <a href="add.php" class="btn-primary">+ Add Expense</a>
    </div>

    <!-- ========== FILTER FORM ========== -->
    <form method="GET" action="index.php" class="filter-form">
        <div class="filter-row">
            <select name="category" class="form-control">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat) ?>" <?= $filterCat === $cat ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="date" name="date_from" value="<?= htmlspecialchars($filterFrom) ?>" class="form-control" title="From date">
            <input type="date" name="date_to"   value="<?= htmlspecialchars($filterTo)   ?>" class="form-control" title="To date">

            <button type="submit" class="btn-secondary">Filter</button>
            <a href="index.php" class="btn-ghost">Clear</a>
        </div>
    </form>

    <!-- ========== EXPENSE TABLE ========== -->
    <?php if (empty($expenses)): ?>
        <div class="empty-state">
            <div class="empty-icon">📭</div>
            <p>No expenses found. <a href="add.php">Add your first one!</a></p>
        </div>
    <?php else: ?>
    <div class="table-wrap">
        <table class="expense-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Amount</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($expenses as $i => $row): ?>
                <tr>
                    <td class="td-num"><?= $i + 1 ?></td>
                    <td class="td-date"><?= date('M d, Y', strtotime($row['expense_date'])) ?></td>
                    <td class="td-title"><strong><?= htmlspecialchars($row['title']) ?></strong></td>
                    <td>
                        <span class="badge" style="background:<?= catColor($row['category'], $catColors) ?>20;color:<?= catColor($row['category'], $catColors) ?>;border:1px solid <?= catColor($row['category'], $catColors) ?>40">
                            <?= htmlspecialchars($row['category']) ?>
                        </span>
                    </td>
                    <td class="td-amount">₱<?= number_format($row['amount'], 2) ?></td>
                    <td class="td-notes" title="<?= htmlspecialchars($row['notes'] ?? '') ?>">
                        <?= htmlspecialchars(mb_strimwidth($row['notes'] ?? '—', 0, 45, '…')) ?>
                    </td>
                    <td class="td-actions">
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit" title="Edit">✏️ Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>"
                           class="btn-delete"
                           title="Delete"
                           onclick="return confirm('Delete this expense? This cannot be undone.')">
                            🗑 Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="td-foot-label">Filtered Total</td>
                    <td class="td-foot-amount">₱<?= number_format(array_sum(array_column($expenses, 'amount')), 2) ?></td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    </div>
    <?php endif; ?>

</div><!-- /container/FOOTER -->

<footer class="page-footer">
    <p>ExpenseWise &copy; <?= date('Y') ?> — Class Project | Earl Lawrence Dini-ay</p>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
