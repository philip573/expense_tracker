<?php
include 'includes/db_connect.php';
include 'includes/ml_helper.php';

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
                        <label for="category">Category * <span id="ai-badge" style="display:none; font-size:11px; background:#00b4cc; color:white; padding:2px 6px; border-radius:3px; margin-left:6px;">🤖 AI Suggested</span></label>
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
                        <div id="ai-suggestion" style="margin-top: 8px; font-size: 12px; color: #00b4cc; display: none;"></div>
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

    <script>
        // Deep Learning AI Category Prediction
        const descriptionInput = document.getElementById('description');
        const categorySelect = document.getElementById('category');
        const aiSuggestion = document.getElementById('ai-suggestion');
        const aiBadge = document.getElementById('ai-badge');
        
        let predictionTimer;
        
        descriptionInput.addEventListener('input', function() {
            clearTimeout(predictionTimer);
            const description = this.value.trim();
            
            // Only predict if description has at least 5 characters
            if (description.length >= 5) {
                // Debounce the prediction
                predictionTimer = setTimeout(() => {
                    predictCategory(description);
                }, 500);
            } else {
                aiSuggestion.innerHTML = '';
                aiSuggestion.style.display = 'none';
                aiBadge.style.display = 'none';
                categorySelect.style.borderColor = 'rgba(0,0,0,0.06)';
            }
        });
        
        async function predictCategory(description) {
            try {
                const response = await fetch('http://127.0.0.1:5000/api/predict', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ description: description })
                });
                
                if (!response.ok) {
                    throw new Error('Prediction failed');
                }
                
                const data = await response.json();
                
                if (data.success && data.category) {
                    const confidence = (data.confidence * 100).toFixed(0);
                    
                    // Show suggestion
                    aiSuggestion.innerHTML = `<strong>🤖 AI Suggestion:</strong> ${data.category} (${confidence}% confident)`;
                    aiSuggestion.style.display = 'block';
                    aiBadge.style.display = 'inline-block';
                    
                    // Highlight the category if confidence is high enough
                    if (data.confidence >= 0.7) {
                        categorySelect.value = data.category;
                        categorySelect.style.borderColor = '#00b4cc';
                        categorySelect.style.boxShadow = '0 10px 20px rgba(0,180,204,0.1)';
                    }
                }
            } catch (error) {
                console.log('AI prediction unavailable:', error);
                aiSuggestion.innerHTML = '';
                aiSuggestion.style.display = 'none';
            }
        }
    </script>
</body>
</html>
