<?php
session_start();
include('../includes/dbconnection.php');
include('../includes/session.php');

if(isset($_POST['submit'])) {
    $donor_name = $_POST['donor_name'];
    $donor_contact = $_POST['donor_contact'];
    $amount = $_POST['amount'];
    $donation_type = $_POST['donation_type'];
    $description = $_POST['description'];
    $donation_date = $_POST['donation_date'];
    
    $query = "INSERT INTO tbl_donations (donor_name, donor_contact, amount, donation_type, description, donation_date) VALUES ('$donor_name', '$donor_contact', '$amount', '$donation_type', '$description', '$donation_date')";
    
    if(mysqli_query($conn, $query)) {
        echo "<script>alert('Donation added successfully'); window.location.href='manage-donations.php';</script>";
    }
}

$page_title = "Add Donation";
$current_page = "donations";
?>

<?php include('includes/header.php'); ?>

<div class="header">
    <h1>Add Donation</h1>
    <a href="manage-donations.php" class="btn-back">← Back</a>
</div>

<div class="form-container">
    <form method="post">
        <div class="form-row">
            <div class="form-group">
                <label>Donor Name *</label>
                <input type="text" name="donor_name" required>
            </div>
            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" name="donor_contact" maxlength="15">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Amount *</label>
                <input type="number" name="amount" step="0.01" required>
            </div>
            <div class="form-group">
                <label>Donation Type *</label>
                <select name="donation_type" required>
                    <option value="">Select Type</option>
                    <option value="Cash">Cash</option>
                    <option value="Kind">Kind</option>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label>Donation Date *</label>
            <input type="date" name="donation_date" value="<?php echo date('Y-m-d'); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4"></textarea>
        </div>
        
        <button type="submit" name="submit" class="btn-submit">Add Donation</button>
    </form>
</div>

<?php include('includes/footer.php'); ?>
