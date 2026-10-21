<?php
// setup.php - Friend runs this ONCE: localhost/old_age_home/setup.php
$host = 'localhost';
$user = 'root';
$pass = '';
$db_name = 'old_age_home_db';

echo "<h1>🚀 Old Age Home - Auto Setup</h1>";

// Create database
$conn = mysqli_connect($host, $user, $pass);
if(!$conn) die("❌ MySQL not running! Start XAMPP.");

echo "✅ MySQL connected!<br>";

// Create database
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $db_name");
echo "✅ Database created: $db_name<br>";

// Select database
mysqli_select_db($conn, $db_name);

// Import tables
$sql_file = file_get_contents('old_age_home_db.sql');
$queries = explode(';', $sql_file);

foreach($queries as $query) {
    if(trim($query)) {
        mysqli_query($conn, $query);
    }
}

echo "✅ Tables imported!<br>";
echo "✅ Sample data added!<br>";
echo "<hr>";
echo "<h2>🎉 SETUP COMPLETE!</h2>";
echo "<a href='dashboard.php' style='background:#10b981;color:white;padding:1rem 2rem;text-decoration:none;border-radius:10px;'>
        Open Dashboard →
      </a>";
echo "<p>Login: <strong>admin</strong> / Password: <strong>admin</strong></p>";
?>
