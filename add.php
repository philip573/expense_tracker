<?php
include 'includes/db_connect.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category = $_POST['category'] ?? '';
    $description = $_POST['description'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $expense_date = $_POST['expense_date'] ?? '';

    if (empty($category) || empty($description) || empty($amount) || empty($expense_date)) {
        $message = "All fields are required!";
        $message_type = "error";
    } else if (!is_numeric($amount) || $amount <= 0) {
        $message = "Amount must be a positive number!";
        $message_type = "error";
    } else {
        $pdo = get_db();
        $sql = "INSERT INTO expenses (category, description, amount, expense_date) VALUES (:category, :description, :amount, :expense_date)";
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':category' => $category,
                ':description' => $description,
                ':amount' => $amount,
                ':expense_date' => $expense_date,
            ]);
            $message = "Expense added successfully!";
            $message_type = "success";
            $_POST = array();
        } catch (PDOException $e) {
            error_log('Add expense error: ' . $e->getMessage());
            $message = "Database error while adding expense.";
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
    <title>Add Expense</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="page-add">
    <div class="container">
        <header>
            <h1>💰 Expense Tracker</h1>
            <p>Add a new expense</p>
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

        <h2 class="page-title">Add New Expense</h2>

        <div class="form-container">
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select name="category" id="category" required>
                            <option value="">-- Select Category --</option>
                            <option value="Food">🍔 Food & Dining</option>
                            <option value="Transport">🚌 Transport</option>
                            <option value="Bills">💡 Bills & Utilities</option>
                            <option value="Entertainment">🎬 Entertainment</option>
                            <option value="Shopping">🛍️ Shopping</option>
                            <option value="Health">💊 Health & Medical</option>
                            <option value="Education">🎓 Education</option>
                            <option value="Other">🔖 Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="amount">Amount (₹) *</label>
                        <input type="number" name="amount" id="amount" step="0.01" placeholder="Enter amount" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="description">Description *</label>
                        <input type="text" name="description" id="description" placeholder="What did you spend on?" required>
                    </div>
                    <div class="form-group">
                        <label for="expense_date">Date *</label>
                        <input type="date" name="expense_date" id="expense_date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Add Expense</button>
                <a href="index.php" class="btn btn-danger" style="margin-left: 10px;">Cancel</a>
            </form>
        </div>
    </div>
    
</body>
</html>
