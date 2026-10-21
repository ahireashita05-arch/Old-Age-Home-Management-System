<?php
session_start();
include('../includes/dbconnection.php');
include('../includes/session.php');

if(isset($_POST['submit'])) {
    $full_name = $_POST['full_name'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $contact = $_POST['contact'];
    $emergency_name = $_POST['emergency_name'];
    $emergency_contact = $_POST['emergency_contact'];
    $admission_date = $_POST['admission_date'];
    $blood_group = $_POST['blood_group'];
    $medical_conditions = $_POST['medical_conditions'];
    $room_id = $_POST['room_id'];
    
    // Calculate age from date of birth
    $age = date_diff(date_create($dob), date_create('now'))->y;
    
    // Handle photo upload
    $photo = '';
    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['photo']['name'];
        $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if(in_array($file_ext, $allowed)) {
            $new_filename = uniqid() . '.' . $file_ext;
            $upload_path = '../uploads/' . $new_filename;
            
            if(move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
                $photo = $new_filename;
            }
        }
    }
    
    // Use prepared statement for security
    $stmt = $conn->prepare("INSERT INTO tbl_residents (full_name, date_of_birth, age, gender, contact_number, emergency_contact_name, emergency_contact_number, admission_date, blood_group, medical_conditions, room_id, photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("ssisssssssss", $full_name, $dob, $age, $gender, $contact, $emergency_name, $emergency_contact, $admission_date, $blood_group, $medical_conditions, $room_id, $photo);
    
    if($stmt->execute()) {
        // Update room status
        if($room_id) {
            mysqli_query($conn, "UPDATE tbl_rooms SET occupied_beds = occupied_beds + 1 WHERE room_id = $room_id");
            mysqli_query($conn, "UPDATE tbl_rooms SET status = 'Occupied' WHERE room_id = $room_id AND occupied_beds >= capacity");
        }
        
        echo "<script>alert('Resident added successfully'); window.location.href='manage-residents.php';</script>";
    } else {
        echo "<script>alert('Error adding resident');</script>";
    }
    $stmt->close();
}

// Fetch available rooms
$rooms_query = mysqli_query($conn, "SELECT * FROM tbl_rooms WHERE status != 'Maintenance' AND occupied_beds < capacity");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Resident - Old Age Home</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>OAH Management</h2>
            <nav>
                <a href="dashboard.php">Dashboard</a>
                <a href="manage-residents.php" class="active">Residents</a>
                <a href="manage-staff.php">Staff</a>
                <a href="manage-rooms.php">Rooms</a>
                <a href="manage-medical-records.php">Medical Records</a>
                <a href="manage-donations.php">Donations</a>
                <a href="manage-expenses.php">Expenses</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Add New Resident</h1>
                <a href="manage-residents.php" class="btn-back">← Back to Residents</a>
            </div>

            <div class="form-container">
                <form method="post" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="full_name" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Date of Birth *</label>
                            <input type="date" name="dob" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Gender *</label>
                            <select name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Contact Number</label>
                            <input type="text" name="contact" maxlength="15">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Emergency Contact Name</label>
                            <input type="text" name="emergency_name">
                        </div>
                        
                        <div class="form-group">
                            <label>Emergency Contact Number</label>
                            <input type="text" name="emergency_contact" maxlength="15">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Admission Date *</label>
                            <input type="date" name="admission_date" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Blood Group</label>
                            <select name="blood_group">
                                <option value="">Select Blood Group</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Assign Room</label>
                            <select name="room_id">
                                <option value="">No Room (Temporary)</option>
                                <?php while($room = mysqli_fetch_array($rooms_query)) { ?>
                                    <option value="<?php echo $room['room_id']; ?>">
                                        <?php echo $room['room_number'] . ' - ' . $room['room_type'] . ' (' . ($room['capacity'] - $room['occupied_beds']) . ' available)'; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Photo</label>
                            <input type="file" name="photo" accept="image/*">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Medical Conditions</label>
                        <textarea name="medical_conditions" rows="4" placeholder="Any existing medical conditions..."></textarea>
                    </div>

                    <button type="submit" name="submit" class="btn-submit">Add Resident</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
