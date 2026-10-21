<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Self-contained database connection - NO external files needed
$host = 'localhost';
$dbname = 'old_age_home_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("❌ Database Error: " . $e->getMessage());
}

// Safe statistics queries
$total_residents = (int)$pdo->query("SELECT COUNT(*) FROM tbl_residents WHERE status='Active'")->fetchColumn();
$total_staff = (int)$pdo->query("SELECT COUNT(*) FROM tbl_staff WHERE status='Active'")->fetchColumn();
$total_rooms = (int)$pdo->query("SELECT COUNT(*) FROM tbl_rooms")->fetchColumn();
$available_rooms = (int)$pdo->query("SELECT COUNT(*) FROM tbl_rooms WHERE status='Available'")->fetchColumn();

$total_donations = (float)$pdo->query("SELECT COALESCE(SUM(amount), 0) FROM tbl_donations")->fetchColumn();
$total_expenses = (float)$pdo->query("SELECT COALESCE(SUM(amount), 0) FROM tbl_expenses")->fetchColumn();

$pending_meds = (int)$pdo->query("SELECT COUNT(*) FROM medications WHERE status='pending' AND DATE(created_at)=CURDATE()")->fetchColumn();
$today_meds = (int)$pdo->query("SELECT COUNT(*) FROM medications WHERE DATE(given_at)=CURDATE()")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Old Age Home Management</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f8fafc; }
        .dashboard { display: flex; min-height: 100vh; }
        .sidebar { 
            width: 280px; background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%); 
            color: white; padding: 2rem 1.5rem; position: fixed; height: 100vh; overflow-y: auto;
        }
        .sidebar h2 { margin-bottom: 2rem; font-size: 1.4rem; font-weight: 600; }
        .sidebar nav a { 
            display: block; color: #cbd5e1; padding: 1rem; margin-bottom: 0.5rem; 
            text-decoration: none; border-radius: 8px; transition: all 0.2s;
            font-size: 0.95rem;
        }
        .sidebar nav a:hover, .sidebar nav a.active { background: #3b82f6; color: white; transform: translateX(4px); }
        .main-content { flex: 1; padding: 2rem; margin-left: 280px; }
        .header { margin-bottom: 2rem; }
        .header h1 { color: #1e293b; font-size: 2.5rem; margin-bottom: 0.5rem; }
        .header p { color: #64748b; font-size: 1rem; }
        .stats-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { 
            background: white; padding: 1.5rem; border-radius: 16px; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            text-align: center; transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 30px rgba(0,0,0,0.12); }
        .stat-card h3 { color: #64748b; font-size: 0.95rem; margin-bottom: 0.75rem; font-weight: 500; }
        .stat-number { font-size: 2.5rem; font-weight: 700; color: #1e293b; margin: 0; }
        .urgent-card { border-left: 4px solid #ef4444; animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.85; } }
        .table-container { 
            background: white; padding: 2rem; border-radius: 16px; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.08); margin-bottom: 2rem; 
        }
        .table-container h2 { color: #1e293b; font-size: 1.5rem; margin-bottom: 1.5rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #f1f5f9; }
        th { background: #f8fafc; font-weight: 600; color: #475569; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px; }
        .urgent-row { background: #fef2f2 !important; border-left: 4px solid #ef4444; }
        .btn { 
            background: #3b82f6; color: white; padding: 0.75rem 1.5rem; 
            border: none; border-radius: 8px; text-decoration: none; 
            display: inline-block; cursor: pointer; font-weight: 500;
            transition: background 0.2s;
        }
        .btn:hover { background: #2563eb; }
        .btn-submit { background: #10b981; }
        .btn-submit:hover { background: #059669; }
        .btn.loading { opacity: 0.7; cursor: not-allowed; pointer-events: none; }
        .success-message { 
            background: #dcfce7; border-left: 4px solid #10b981; 
            padding: 2rem; border-radius: 12px; text-align: center; 
        }
        @media (max-width: 768px) {
            .sidebar { width: 100%; position: relative; height: auto; }
            .main-content { margin-left: 0; }
            .stats-container { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>🏥 OAH Management</h2>
            <nav>
                <a href="dashboard.php" class="active">📊 Dashboard</a>
                <a href="manage-residents.php">👴 Residents</a>
                <a href="manage-staff.php">👩 Staff</a>
                <a href="manage-rooms.php">🏠 Rooms</a>
                <a href="manage-medical-records.php">📋 Medical Records</a>
                <a href="../medications.php">🩺 Medication Tracking</a>
                <a href="manage-donations.php">💰 Donations</a>
                <a href="manage-expenses.php">💸 Expenses</a>
                <a href="logout.php">🚪 Logout</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Dashboard</h1>
                <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?>! | <?php echo date('l, F j, Y'); ?></p>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-container">
                <div class="stat-card">
                    <h3>Total Residents</h3>
                    <p class="stat-number"><?php echo $total_residents; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Staff</h3>
                    <p class="stat-number"><?php echo $total_staff; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Available Rooms</h3>
                    <p class="stat-number"><?php echo $available_rooms; ?>/<?php echo $total_rooms; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Today's Meds Given</h3>
                    <p class="stat-number"><?php echo $today_meds; ?></p>
                </div>
                <?php if($pending_meds > 0): ?>
                <div class="stat-card urgent-card">
                    <h3>🚨 URGENT Medications</h3>
                    <p class="stat-number" style="color: #ef4444;"><?php echo $pending_meds; ?></p>
                </div>
                <?php endif; ?>
                <div class="stat-card">
                    <h3>Balance</h3>
                    <p class="stat-number">₹<?php echo number_format($total_donations - $total_expenses, 2); ?></p>
                </div>
            </div>

            <!-- LIVE MEDICATIONS TABLE -->
            <?php if($pending_meds > 0): 
                $urgent_meds = $pdo->query("
                    SELECT * FROM medications 
                    WHERE status='pending' AND DATE(created_at)=CURDATE() 
                    ORDER BY time_morning ASC LIMIT 5
                ");
            ?>
            <div class="table-container">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h2>🩺 Urgent Medications (<?php echo $pending_meds; ?> Pending)</h2>
                    <a href="../medications.php" class="btn">View All →</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Resident</th>
                            <th>Room</th>
                            <th>Medication</th>
                            <th>Time</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($med = $urgent_meds->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr class="urgent-row">
                            <td><strong><?php echo htmlspecialchars($med['resident_name']); ?></strong></td>
                            <td><span style="background: #fee2e2; color: #dc2626; padding: 0.3rem 0.75rem; border-radius: 12px; font-size: 0.85rem; font-weight: 600;"><?php echo htmlspecialchars($med['room_no']); ?></span></td>
                            <td><?php echo htmlspecialchars($med['med_name']); ?></td>
                            <td><strong><?php echo date('h:i A', strtotime($med['time_morning'])); ?></strong></td>
                            <td>
                                <button class="btn btn-submit btn-mark-given" data-id="<?php echo $med['id']; ?>">
                                    ✓ Mark Given
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="table-container success-message">
                <h2 style="color: #10b981; margin-bottom: 1rem;">✅ All Medications Given Today!</h2>
                <p style="color: #166534; font-size: 1.1rem;">Excellent work team! 👏</p>
            </div>
            <?php endif; ?>

            <!-- Quick Actions -->
            <div style="margin-top: 2rem;">
                <h2 style="color: #1e293b; margin-bottom: 1rem;">Quick Actions</h2>
                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <a href="add-resident.php" class="btn">👴 Add Resident</a>
                    <a href="add-staff.php" class="btn">👩 Add Staff</a>
                    <a href="../medications.php" class="btn btn-submit">🩺 All Medications</a>
                    <a href="add-donation.php" class="btn">💰 Add Donation</a>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.querySelectorAll('.btn-mark-given').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const btnText = this.innerHTML;
            this.classList.add('loading');
            this.innerHTML = '⏳ Saving...';
            
            fetch('../mark_medication.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'id=' + encodeURIComponent(id)
            })
            .then(response => response.text())
            .then(data => {
                if(data.trim() === 'success') {
                    this.innerHTML = '✅ Done!';
                    setTimeout(() => location.reload(), 500);
                } else {
                    this.innerHTML = btnText;
                    this.classList.remove('loading');
                    alert('❌ Error: ' + data);
                }
            })
            .catch(error => {
                this.innerHTML = btnText;
                this.classList.remove('loading');
                alert('❌ Network error. Please check your connection.');
                console.error('Error:', error);
            });
        });
    });
    </script>
</body>
</html>
