<?php
session_start();
include('../includes/dbconnection.php');
include('../includes/session.php');

if(isset($_GET['delete_id'])) {
    mysqli_query($conn, "DELETE FROM tbl_donations WHERE donation_id = " . $_GET['delete_id']);
    echo "<script>alert('Donation deleted'); window.location.href='manage-donations.php';</script>";
}

$query = mysqli_query($conn, "SELECT * FROM tbl_donations ORDER BY donation_date DESC");
$page_title = "Manage Donations";
$current_page = "donations";
?>

<?php include('includes/header.php'); ?>

<div class="header">
    <h1>Manage Donations</h1>
    <a href="add-donation.php" class="btn">+ Add Donation</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Donor Name</th>
                <th>Contact</th>
                <th>Amount</th>
                <th>Type</th>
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
                <td><?php echo $row['donor_name']; ?></td>
                <td><?php echo $row['donor_contact']; ?></td>
                <td>₹<?php echo number_format($row['amount'], 2); ?></td>
                <td><?php echo $row['donation_type']; ?></td>
                <td><?php echo date('d-m-Y', strtotime($row['donation_date'])); ?></td>
                <td><?php echo substr($row['description'], 0, 50); ?>...</td>
                <td>
                    <a href="manage-donations.php?delete_id=<?php echo $row['donation_id']; ?>" class="btn-delete" onclick="return confirm('Delete this donation?');">Delete</a>
                </td>
            </tr>
            <?php $cnt++; } ?>
            <tr style="background: #f0f0f0; font-weight: bold;">
                <td colspan="3">Total Donations</td>
                <td>₹<?php echo number_format($total, 2); ?></td>
                <td colspan="4"></td>
            </tr>
        </tbody>
    </table>
</div>

<?php include('includes/footer.php'); ?>
