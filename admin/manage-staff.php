<?php
session_start();
include('../includes/dbconnection.php');
include('../includes/session.php');

if(isset($_GET['delete_id'])) {
    mysqli_query($conn, "DELETE FROM tbl_staff WHERE staff_id = " . $_GET['delete_id']);
    echo "<script>alert('Staff deleted'); window.location.href='manage-staff.php';</script>";
}

$query = mysqli_query($conn, "SELECT * FROM tbl_staff ORDER BY created_at DESC");
$page_title = "Manage Staff";
$current_page = "staff";
?>

<?php include('includes/header.php'); ?>

<div class="header">
    <h1>Manage Staff</h1>
    <a href="add-staff.php" class="btn">+ Add New Staff</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Designation</th>
                <th>Contact</th>
                <th>Email</th>
                <th>Joining Date</th>
                <th>Salary</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $cnt = 1;
            while($row = mysqli_fetch_array($query)) { 
            ?>
            <tr>
                <td><?php echo $cnt; ?></td>
                <td><?php echo $row['full_name']; ?></td>
                <td><?php echo $row['designation']; ?></td>
                <td><?php echo $row['contact_number']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo date('d-m-Y', strtotime($row['joining_date'])); ?></td>
                <td>₹<?php echo number_format($row['salary'], 2); ?></td>
                <td>
                    <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
                <td>
                    <a href="edit-staff.php?id=<?php echo $row['staff_id']; ?>" class="btn-edit">Edit</a>
                    <a href="manage-staff.php?delete_id=<?php echo $row['staff_id']; ?>" class="btn-delete" onclick="return confirm('Delete this staff?');">Delete</a>
                </td>
            </tr>
            <?php $cnt++; } ?>
        </tbody>
    </table>
</div>

<?php include('includes/footer.php'); ?>
