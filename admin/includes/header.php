<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Old Age Home Management'; ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>OAH Management</h2>
            <nav>
                <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard') ? 'active' : ''; ?>">Dashboard</a>
                <a href="manage-residents.php" class="<?php echo ($current_page == 'residents') ? 'active' : ''; ?>">Residents</a>
                <a href="manage-staff.php" class="<?php echo ($current_page == 'staff') ? 'active' : ''; ?>">Staff</a>
                <a href="manage-rooms.php" class="<?php echo ($current_page == 'rooms') ? 'active' : ''; ?>">Rooms</a>
                <a href="manage-medical-records.php" class="<?php echo ($current_page == 'medical') ? 'active' : ''; ?>">Medical Records</a>
                <a href="manage-donations.php" class="<?php echo ($current_page == 'donations') ? 'active' : ''; ?>">Donations</a>
                <a href="manage-expenses.php" class="<?php echo ($current_page == 'expenses') ? 'active' : ''; ?>">Expenses</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
        <div class="main-content">
