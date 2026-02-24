<?php
include 'includes/db_connect.php';

$message = '';
$message_type = '';

$pdo = get_db();

if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $delStmt = $pdo->prepare("DELETE FROM expenses WHERE id = :id");
    try {
        $delStmt->execute([':id' => $delete_id]);
        $message = "Expense deleted successfully!";
        $message_type = "success";
    } catch (PDOException $e) {
        error_log('Delete error: ' . $e->getMessage());
        $message = "Error deleting expense!";
        $message_type = "error";
    }
}

$stmt = $pdo->query("SELECT * FROM expenses ORDER BY expense_date DESC");
$rows = $stmt->fetchAll();

$totalStmt = $pdo->query("SELECT SUM(amount) as total FROM expenses");
$total_row = $totalStmt->fetch();
$total_amount = $total_row['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="page-index">
    <div class="container">
        <header>
            <h1>💰 Expense Tracker</h1>
            <p>Track your daily expenses efficiently</p>
        </header>

        <nav class="navbar">
            <a href="index.php">View Expenses</a>
            <a href="add.php">Add New Expense</a>
            <a href="reports.php">Reports</a>
        </nav>

        <?php if($message): ?>
        <div class="alert alert-<?php echo $message_type; ?> show">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <div class="stats-container">
            <div class="stat-box">
                <h3>Total Expenses</h3>
                <div class="value">₹<?php echo number_format($total_amount, 2); ?></div>
            </div>
            <div class="stat-box">
                <h3>Number of Expenses</h3>
                <div class="value"><?php echo count($rows); ?></div>
            </div>
            <div class="stat-box">
                <h3>Average Expense</h3>
                <div class="value">₹<?php echo count($rows) > 0 ? number_format($total_amount / count($rows), 2) : '0.00'; ?></div>
            </div>
        </div>

        <h2 class="page-title">All Expenses</h2>

        <?php if(count($rows) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($rows as $row): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo '<span class="category-badge" data-category="'.htmlspecialchars($row['category']).'">'.get_category_emoji($row['category']).'</span> '.htmlspecialchars($row['category']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td>₹<?php echo number_format($row['amount'], 2); ?></td>
                    <td><?php echo date('d-m-Y', strtotime($row['expense_date'])); ?></td>
                    <td>
                        <div class="action-buttons">
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">Edit</a>
                            <a href="index.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="no-data">
            <p>No expenses found. <a href="add.php">Add your first expense</a></p>
        </div>
        <?php endif; ?>
    </div>
    
</body>
</html>
