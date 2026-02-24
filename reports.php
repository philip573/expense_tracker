<?php
include 'includes/db_connect.php';

$month_filter = isset($_GET['month']) ? $_GET['month'] : date('Y-m');

$pdo = get_db();

$stmt = $pdo->prepare("SELECT category, SUM(amount) as total FROM expenses WHERE DATE_FORMAT(expense_date, '%Y-%m') = :month GROUP BY category ORDER BY total DESC");
$stmt->execute([':month' => $month_filter]);
$rows = $stmt->fetchAll();

$totalStmt = $pdo->prepare("SELECT SUM(amount) as total FROM expenses WHERE DATE_FORMAT(expense_date, '%Y-%m') = :month");
$totalStmt->execute([':month' => $month_filter]);
$total_row = $totalStmt->fetch();
$month_total = $total_row['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Reports</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="page-reports">
    <div class="container">
        <header>
            <h1>💰 Expense Tracker</h1>
            <p>View your spending reports and statistics</p>
        </header>

        <nav class="navbar">
            <a href="index.php">View Expenses</a>
            <a href="add.php">Add New Expense</a>
            <a href="reports.php">Reports</a>
        </nav>

        <h2 class="page-title">Monthly Reports</h2>

        <div class="form-container">
            <form method="GET" style="display: flex; gap: 10px; align-items: flex-end;">
                <div class="form-group" style="margin-bottom: 0; flex: 1;">
                    <label for="month">Select Month:</label>
                    <input type="month" name="month" id="month" value="<?php echo $month_filter; ?>">
                </div>
                <button type="submit" class="btn btn-primary">View Report</button>
            </form>
        </div>

        <div class="stats-container">
            <div class="stat-box">
                <h3>Total This Month</h3>
                <div class="value">₹<?php echo number_format($month_total, 2); ?></div>
            </div>
            <div class="stat-box">
                <h3>Categories</h3>
                <div class="value"><?php echo count($rows); ?></div>
            </div>
            <div class="stat-box">
                <h3>Highest Category</h3>
                <div class="value"><?php 
                    $first = $rows[0] ?? null;
                    echo $first ? (get_category_emoji($first['category']).' '.htmlspecialchars($first['category'])) : 'N/A';
                ?></div>
            </div>
        </div>

        <h3 style="margin-top: 30px; margin-bottom: 15px;">Expenses by Category</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Total Amount</th>
                        <th>Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    foreach($rows as $row): 
                    $percentage = ($month_total > 0) ? ($row['total'] / $month_total) * 100 : 0;
                    ?>
                    <tr>
                        <td><?php echo '<span class="category-badge" data-category="'.htmlspecialchars($row['category']).'">'.get_category_emoji($row['category']).'</span> '.htmlspecialchars($row['category']); ?></td>
                        <td>₹<?php echo number_format($row['total'], 2); ?></td>
                        <td><?php echo number_format($percentage, 1); ?>%</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if(count($rows) == 0): ?>
        <div class="no-data">
            <p>No expenses found for this month.</p>
        </div>
        <?php endif; ?>
    </div>
    
</body>
</html>
