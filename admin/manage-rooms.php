<?php
session_start();
include('../includes/dbconnection.php');
include('../includes/session.php');

if(isset($_GET['delete_id'])) {
    mysqli_query($conn, "DELETE FROM tbl_rooms WHERE room_id = " . $_GET['delete_id']);
    echo "<script>alert('Room deleted'); window.location.href='manage-rooms.php';</script>";
}

$query = mysqli_query($conn, "SELECT * FROM tbl_rooms ORDER BY room_number");
$page_title = "Manage Rooms";
$current_page = "rooms";
?>

<?php include('includes/header.php'); ?>

<div class="header">
    <h1>Manage Rooms</h1>
    <a href="add-room.php" class="btn">+ Add New Room</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Room Number</th>
                <th>Room Type</th>
                <th>Capacity</th>
                <th>Occupied Beds</th>
                <th>Available Beds</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $cnt = 1;
            while($row = mysqli_fetch_array($query)) { 
                $available = $row['capacity'] - $row['occupied_beds'];
            ?>
            <tr>
                <td><?php echo $cnt; ?></td>
                <td><?php echo $row['room_number']; ?></td>
                <td><?php echo $row['room_type']; ?></td>
                <td><?php echo $row['capacity']; ?></td>
                <td><?php echo $row['occupied_beds']; ?></td>
                <td><?php echo $available; ?></td>
                <td>
                    <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
                <td>
                    <a href="edit-room.php?id=<?php echo $row['room_id']; ?>" class="btn-edit">Edit</a>
                    <a href="manage-rooms.php?delete_id=<?php echo $row['room_id']; ?>" class="btn-delete" onclick="return confirm('Delete this room?');">Delete</a>
                </td>
            </tr>
            <?php $cnt++; } ?>
        </tbody>
    </table>
</div>

<?php include('includes/footer.php'); ?>
