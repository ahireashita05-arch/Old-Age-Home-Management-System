<?php
session_start();
include('../includes/dbconnection.php');
include('../includes/session.php');

if(isset($_POST['submit'])) {
    $full_name = $_POST['full_name'];
    $designation = $_POST['designation'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $joining_date = $_POST['joining_date'];
    $salary = $_POST['salary'];
    
    $query = "INSERT INTO tbl_staff (full_name, designation, contact_number, email, address, joining_date, salary) VALUES ('$full_name', '$designation', '$contact', '$email', '$address', '$joining_date', '$salary')";
    
    if(mysqli_query($conn, $query)) {
        echo "<script>alert('Staff added successfully'); window.location.href='manage-staff.php';</script>";
    }
}

$page_title = "Add Staff";
$current_page = "staff";
?>

<?php include('includes/header.php'); ?>

<div class="header">
    <h1>Add New Staff</h1>
    <a href="manage-staff.php" class="btn-back">← Back</a>
</div>

<div class="form-container">
    <form method="post">
        <div class="form-row">
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="full_name" required>
            </div>
            <div class="form-group">
                <label>Designation *</label>
                <select name="designation" required>
                    <option value="">Select Designation</option>
                    <option value="Nurse">Nurse</option>
                    <option value="Caretaker">Caretaker</option>
                    <option value="Doctor">Doctor</option>
                    <option value="Cook">Cook</option>
                    <option value="Security">Security</option>
                    <option value="Manager">Manager</option>
                    <option value="Other">Other</option>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" name="contact" maxlength="15">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Joining Date *</label>
                <input type="date" name="joining_date" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div class="form-group">
                <label>Salary</label>
                <input type="number" name="salary" step="0.01">
            </div>
        </div>
        
        <div class="form-group">
            <label>Address</label>
            <textarea name="address" rows="3"></textarea>
        </div>
        
        <button type="submit" name="submit" class="btn-submit">Add Staff</button>
    </form>
</div>

<?php include('includes/footer.php'); ?>
