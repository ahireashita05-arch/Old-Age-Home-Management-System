<?php 
include 'config.php';  // Same folder as config.php, medications.php, mark_medication.php
$stmt = $pdo->query("SELECT * FROM medications WHERE DATE(created_at) = CURDATE() ORDER BY time_morning");
$meds = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Medication Tracking - Old Age Home</title>
    <style>
        .urgent-row { background: #fef2f2; border-left: 4px solid #ef4444; }
        .status-urgent { background: #fecaca; color: #dc2626; padding: 0.4rem 0.8rem; border-radius: 4px; }
        .status-active { background: #dcfce7; color: #166534; padding: 0.4rem 0.8rem; border-radius: 4px; }
        .status-given { background: #dbeafe; color: #1e40af; padding: 0.4rem 0.8rem; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #1e293b; color: white; font-weight: 600; }
        .btn { 
            background: #10b981; color: white; border: none; 
            padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer; 
            font-weight: 500; transition: all 0.2s;
        }
        .btn:hover { background: #059669; }
        .btn.loading { opacity: 0.7; cursor: not-allowed; }
        .back-link { 
            display: inline-flex; align-items: center; 
            background: #3b82f6; color: white; padding: 0.75rem 1.5rem; 
            border-radius: 8px; text-decoration: none; margin-bottom: 1rem;
        }
        .back-link:hover { background: #2563eb; }
        .no-data { text-align: center; color: #6b7280; padding: 3rem; font-style: italic; }
    </style>
</head>
<body style="background: #f8fafc; padding: 2rem; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <a href="admin/includes/dashboard.php" class="back-link">← Back to Dashboard</a>
        
        <h1 style="color: #1e293b; margin: 1rem 0;">🩺 Today's Medications (<?php echo date('M d, Y'); ?>)</h1>
        
        <div style="background: white; padding: 2rem; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
            <?php if(empty($meds)): ?>
                <div class="no-data">
                    ✅ All medications up to date for today!
                </div>
            <?php else: ?>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <span style="color: #6b7280; font-size: 0.95rem;">
                        Showing <?php echo count($meds); ?> medication(s) for today
                    </span>
                </div>
                
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Resident</th>
                                <th>Room</th>
                                <th>Medication</th>
                                <th>Dosage</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($meds as $med): ?>
                            <tr class="<?php echo $med['status'] == 'pending' ? 'urgent-row' : ''; ?>">
                                <td><strong><?php echo htmlspecialchars($med['resident_name']); ?></strong></td>
                                <td><span style="background: #e2e8f0; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.9rem; font-weight: 500;"><?php echo htmlspecialchars($med['room_no']); ?></span></td>
                                <td><?php echo htmlspecialchars($med['med_name']); ?></td>
                                <td><strong style="color: #059669;"><?php echo htmlspecialchars($med['dosage']); ?></strong></td>
                                <td><?php echo date('H:i', strtotime($med['time_morning'] ?? '00:00')); ?></td>
                                <td>
                                    <span class="status-badge 
                                        <?php echo $med['status'] == 'pending' ? 'status-urgent' : 
                                                ($med['status'] == 'given' ? 'status-given' : 'status-active'); ?>">
                                        <?php echo ucfirst(htmlspecialchars($med['status'] ?? 'pending')); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if(($med['status'] ?? '') == 'pending'): ?>
                                    <button class="btn btn-mark-given" data-id="<?php echo $med['id']; ?>">
                                        ✓ Mark Given
                                    </button>
                                    <?php else: ?>
                                    <span style="color: #10b981; font-weight: 600;">✓ Completed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
    document.querySelectorAll('.btn-mark-given').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            this.classList.add('loading');
            this.textContent = '✓ Marking...';
            
            fetch('mark_medication.php', {  // Same folder
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'id=' + encodeURIComponent(id)
            })
            .then(response => response.text())
            .then(data => {
                const result = data.trim();
                if(result === 'success') {
                    location.reload();
                } else {
                    this.classList.remove('loading');
                    this.textContent = '✓ Mark Given';
                    alert('Error: ' + result);
                }
            })
            .catch(error => {
                this.classList.remove('loading');
                this.textContent = '✓ Mark Given';
                alert('Network error. Please try again.');
                console.error('Fetch error:', error);
            });
        });
    });
    </script>
</body>
</html>
