<?php
session_start();
include('../includes/dbconnection.php');
include('../includes/session.php');

if(isset($_GET['delete_id'])) {
    mysqli_query($conn, "DELETE FROM tbl_expenses WHERE expense_id = " . $_GET['delete_id']);
    echo "<script>alert('Expense deleted'); window.location.href='manage-expenses.php';</script>";
}

$query = mysqli_query($conn, "SELECT * FROM tbl_expenses ORDER BY expense_date DESC");
$page_title = "Manage Expenses";
$current_page = "expenses";
?>

<?php include('includes/header.php'); ?>

<div class="header">
    <h1>Manage Expenses</h1>
    <a href="add-expense.php" class="btn">+ Add Expense</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Category</th>
                <th>Amount</th>
                <th>Paid To</th>
                <th>Date</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $cnt = 1;
            $total = 0;
            while($row = mysqli_fetch_array($query)) { 
                $total += $row['amount'];
            ?>
            <tr>
                <td><?php echo $cnt; ?></td>
                <td><?php echo $row['expense_category']; ?></td>
                <td>₹<?php echo number_format($row['amount'], 2); ?></td>
                <td><?php echo $row['paid_to']; ?></td>
                <td><?php echo date('d-m-Y', strtotime($row['expense_date'])); ?></td>
                <td><?php echo substr($row['description'], 0, 50); ?>...</td>
                <td>
                    <a href="manage-expenses.php?delete_id=<?php echo $row['expense_id']; ?>" class="btn-delete" onclick="return confirm('Delete this expense?');">Delete</a>
                </td>
            </tr>
            <?php $cnt++; } ?>
            <tr style="background: #f0f0f0; font-weight: bold;">
                <td colspan="2">Total Expenses</td>
                <td>₹<?php echo number_format($total, 2); ?></td>
                <td colspan="4"></td>
            </tr>
        </tbody>
    </table>
</div>

<?php include('includes/footer.php'); ?>
