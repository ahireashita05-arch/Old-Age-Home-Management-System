<?php
session_start();
include('../includes/dbconnection.php');
include('../includes/session.php');

if(isset($_POST['submit'])) {
    $resident_id = $_POST['resident_id'];
    $checkup_date = $_POST['checkup_date'];
    $doctor_name = $_POST['doctor_name'];
    $diagnosis = $_POST['diagnosis'];
    $prescription = $_POST['prescription'];
    $next_checkup = $_POST['next_checkup_date'];
    $remarks = $_POST['remarks'];
    
    $query = "INSERT INTO tbl_medical_records (resident_id, checkup_date, doctor_name, diagnosis, prescription, next_checkup_date, remarks) VALUES ('$resident_id', '$checkup_date', '$doctor_name', '$diagnosis', '$prescription', '$next_checkup', '$remarks')";
    
    if(mysqli_query($conn, $query)) {
        echo "<script>alert('Medical record added'); window.location.href='manage-medical-records.php';</script>";
    }
}

$residents = mysqli_query($conn, "SELECT resident_id, full_name FROM tbl_residents WHERE status='Active' ORDER BY full_name");
$page_title = "Add Medical Record";
$current_page = "medical";
?>

<?php include('includes/header.php'); ?>

<div class="header">
    <h1>Add Medical Record</h1>
    <a href="manage-medical-records.php" class="btn-back">← Back</a>
</div>

<div class="form-container">
    <form method="post">
        <div class="form-row">
            <div class="form-group">
                <label>Select Resident *</label>
                <select name="resident_id" required>
                    <option value="">Choose Resident</option>
                    <?php while($r = mysqli_fetch_array($residents)) { ?>
                        <option value="<?php echo $r['resident_id']; ?>"><?php echo $r['full_name']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label>Checkup Date *</label>
                <input type="date" name="checkup_date" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Doctor Name</label>
                <input type="text" name="doctor_name">
            </div>
            <div class="form-group">
                <label>Next Checkup Date</label>
                <input type="date" name="next_checkup_date">
            </div>
        </div>
        
        <div class="form-group">
            <label>Diagnosis</label>
            <textarea name="diagnosis" rows="3"></textarea>
        </div>
        
        <div class="form-group">
            <label>Prescription</label>
            <textarea name="prescription" rows="3"></textarea>
        </div>
        
        <div class="form-group">
            <label>Remarks</label>
            <textarea name="remarks" rows="2"></textarea>
        </div>
        
        <button type="submit" name="submit" class="btn-submit">Add Record</button>
    </form>
</div>

<?php include('includes/footer.php'); ?>
