<?php
session_start();
include('../includes/dbconnection.php');
include('../includes/session.php');

if(isset($_POST['submit'])) {
    $category = $_POST['expense_category'];
    $amount = $_POST['amount'];
    $paid_to = $_POST['paid_to'];
    $description = $_POST['description'];
    $expense_date = $_POST['expense_date'];
    
    $query = "INSERT INTO tbl_expenses (expense_category, amount, paid_to, description, expense_date) VALUES ('$category', '$amount', '$paid_to', '$description', '$expense_date')";
    
    if(mysqli_query($conn, $query)) {
        echo "<script>alert('Expense added successfully'); window.location.href='manage-expenses.php';</script>";
    }
}

$page_title = "Add Expense";
$current_page = "expenses";
?>

<?php include('includes/header.php'); ?>

<div class="header">
    <h1>Add Expense</h1>
    <a href="manage-expenses.php" class="btn-back">← Back</a>
</div>

<div class="form-container">
    <form method="post">
        <div class="form-row">
            <div class="form-group">
                <label>Expense Category *</label>
                <select name="expense_category" required>
                    <option value="">Select Category</option>
                    <option value="Food">Food</option>
                    <option value="Medicine">Medicine</option>
                    <option value="Maintenance">Maintenance</option>
                    <option value="Salary">Salary</option>
                    <option value="Utilities">Utilities</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="form-group">
                <label>Amount *</label>
                <input type="number" name="amount" step="0.01" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Paid To</label>
                <input type="text" name="paid_to">
            </div>
            <div class="form-group">
                <label>Expense Date *</label>
                <input type="date" name="expense_date" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
        </div>
        
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4"></textarea>
        </div>
        
        <button type="submit" name="submit" class="btn-submit">Add Expense</button>
    </form>
</div>

<?php include('includes/footer.php'); ?>
