<?php
include 'includes/db_connect.php';

$message = '';
$message_type = '';
$expense = null;

$pdo = get_db();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT * FROM expenses WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $expense = $stmt->fetch();
    if (!$expense) {
        header('Location: index.php');
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $category = $_POST['category'] ?? '';
    $description = $_POST['description'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $expense_date = $_POST['expense_date'] ?? '';

    if (empty($category) || empty($description) || empty($amount) || empty($expense_date)) {
        $message = "All fields are required!";
        $message_type = "error";
    } else {
        $sql = "UPDATE expenses SET category = :category, description = :description, amount = :amount, expense_date = :expense_date WHERE id = :id";
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':category' => $category,
                ':description' => $description,
                ':amount' => $amount,
                ':expense_date' => $expense_date,
                ':id' => $id,
            ]);
            $message = "Expense updated successfully!";
            $message_type = "success";
        } catch (PDOException $e) {
            error_log('Update expense error: ' . $e->getMessage());
            $message = "Database error while updating expense.";
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Expense</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="page-edit">
    <div class="container">
        <header>
            <h1>💰 Expense Tracker</h1>
            <p>Edit expense details</p>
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

        <?php if($expense): ?>
        <h2 class="page-title">Edit Expense</h2>

        <div class="form-container">
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $expense['id']; ?>">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select name="category" id="category" required>
                            <option value="Food" <?php echo $expense['category'] == 'Food' ? 'selected' : ''; ?>>🍔 Food & Dining</option>
                            <option value="Transport" <?php echo $expense['category'] == 'Transport' ? 'selected' : ''; ?>>🚌 Transport</option>
                            <option value="Bills" <?php echo $expense['category'] == 'Bills' ? 'selected' : ''; ?>>💡 Bills & Utilities</option>
                            <option value="Entertainment" <?php echo $expense['category'] == 'Entertainment' ? 'selected' : ''; ?>>🎬 Entertainment</option>
                            <option value="Shopping" <?php echo $expense['category'] == 'Shopping' ? 'selected' : ''; ?>>🛍️ Shopping</option>
                            <option value="Health" <?php echo $expense['category'] == 'Health' ? 'selected' : ''; ?>>💊 Health & Medical</option>
                            <option value="Education" <?php echo $expense['category'] == 'Education' ? 'selected' : ''; ?>>🎓 Education</option>
                            <option value="Other" <?php echo $expense['category'] == 'Other' ? 'selected' : ''; ?>>🔖 Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="amount">Amount (₹) *</label>
                        <input type="number" name="amount" id="amount" step="0.01" value="<?php echo $expense['amount']; ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="description">Description *</label>
                        <input type="text" name="description" id="description" value="<?php echo htmlspecialchars($expense['description']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="expense_date">Date *</label>
                        <input type="date" name="expense_date" id="expense_date" value="<?php echo $expense['expense_date']; ?>" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Update Expense</button>
                <a href="index.php" class="btn btn-danger" style="margin-left: 10px;">Cancel</a>
            </form>
        </div>
        <?php else: ?>
        <div class="alert alert-error show">Expense not found!</div>
        <?php endif; ?>
    </div>
    
</body>
</html>
