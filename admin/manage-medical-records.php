<?php
session_start();
include('../includes/dbconnection.php');
include('../includes/session.php');

if(isset($_GET['delete_id'])) {
    mysqli_query($conn, "DELETE FROM tbl_medical_records WHERE record_id = " . $_GET['delete_id']);
    echo "<script>alert('Record deleted'); window.location.href='manage-medical-records.php';</script>";
}

$query = mysqli_query($conn, "SELECT m.*, r.full_name FROM tbl_medical_records m JOIN tbl_residents r ON m.resident_id = r.resident_id ORDER BY m.checkup_date DESC");
$page_title = "Manage Medical Records";
$current_page = "medical";
?>

<?php include('includes/header.php'); ?>

<div class="header">
    <h1>Medical Records</h1>
    <a href="add-medical-record.php" class="btn">+ Add Medical Record</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Resident Name</th>
                <th>Checkup Date</th>
                <th>Doctor</th>
                <th>Diagnosis</th>
                <th>Next Checkup</th>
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
                <td><?php echo date('d-m-Y', strtotime($row['checkup_date'])); ?></td>
                <td><?php echo $row['doctor_name']; ?></td>
                <td><?php echo substr($row['diagnosis'], 0, 40); ?>...</td>
                <td><?php echo $row['next_checkup_date'] ? date('d-m-Y', strtotime($row['next_checkup_date'])) : 'N/A'; ?></td>
                <td>
                    <a href="manage-medical-records.php?delete_id=<?php echo $row['record_id']; ?>" class="btn-delete" onclick="return confirm('Delete this record?');">Delete</a>
                </td>
            </tr>
            <?php $cnt++; } ?>
        </tbody>
    </table>
</div>

<?php include('includes/footer.php'); ?>
