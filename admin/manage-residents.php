<?php
session_start();
include('../includes/dbconnection.php');
include('../includes/session.php');

// Handle Delete
if(isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    
    // Get room_id before deleting
    $room_query = mysqli_query($conn, "SELECT room_id FROM tbl_residents WHERE resident_id = $delete_id");
    $room_data = mysqli_fetch_array($room_query);
    
    // Delete resident
    mysqli_query($conn, "DELETE FROM tbl_residents WHERE resident_id = $delete_id");
    
    // Update room availability
    if($room_data['room_id']) {
        mysqli_query($conn, "UPDATE tbl_rooms SET occupied_beds = occupied_beds - 1 WHERE room_id = " . $room_data['room_id']);
        mysqli_query($conn, "UPDATE tbl_rooms SET status = 'Available' WHERE room_id = " . $room_data['room_id'] . " AND occupied_beds < capacity");
    }
    
    echo "<script>alert('Resident deleted successfully'); window.location.href='manage-residents.php';</script>";
}

// Fetch all residents
$query = mysqli_query($conn, "SELECT r.*, rm.room_number FROM tbl_residents r LEFT JOIN tbl_rooms rm ON r.room_id = rm.room_id ORDER BY r.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Residents - Old Age Home</title>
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
                <h1>Manage Residents</h1>
                <a href="add-resident.php" class="btn">+ Add New Resident</a>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Age</th>
                            <th>Gender</th>
                            <th>Room</th>
                            <th>Contact</th>
                            <th>Admission Date</th>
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
                            <td>
                                <?php if($row['photo']) { ?>
                                    <img src="../uploads/<?php echo $row['photo']; ?>" class="resident-photo" alt="Photo">
                                <?php } else { ?>
                                    <div class="no-photo">No Photo</div>
                                <?php } ?>
                            </td>
                            <td><?php echo $row['full_name']; ?></td>
                            <td><?php echo $row['age']; ?> yrs</td>
                            <td><?php echo $row['gender']; ?></td>
                            <td><?php echo $row['room_number'] ? $row['room_number'] : 'Not Assigned'; ?></td>
                            <td><?php echo $row['contact_number'] ? $row['contact_number'] : '-'; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row['admission_date'])); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit-resident.php?id=<?php echo $row['resident_id']; ?>" class="btn-edit">Edit</a>
                                <a href="manage-residents.php?delete_id=<?php echo $row['resident_id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this resident?');">Delete</a>
                            </td>
                        </tr>
                        <?php $cnt++; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
