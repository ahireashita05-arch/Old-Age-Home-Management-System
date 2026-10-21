<?php
session_start();
include('includes/dbconnection.php');

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    
    $query = mysqli_query($conn, "SELECT admin_id, full_name FROM tbl_admin WHERE username='$username' AND password='$password'");
    $result = mysqli_fetch_array($query);
    
    if($result > 0) {
        $_SESSION['admin_id'] = $result['admin_id'];
        $_SESSION['admin_name'] = $result['full_name'];
        header('location:admin/dashboard.php');
    } else {
        echo "<script>alert('Invalid credentials');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Old Age Home - Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>Old Age Home Management System</h2>
            <h3>Admin Login</h3>
            <form method="post">
                <div class="input-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" name="login" class="btn-login">Login</button>
            </form>
            <p class="hint">Default: username: <strong>admin</strong> | password: <strong>admin123</strong></p>
        </div>
    </div>
</body>
</html>
