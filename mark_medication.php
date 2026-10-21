<?php
include 'config.php';

if(isset($_POST['id'])) {
    $stmt = $pdo->prepare("UPDATE medications SET status='given', given_by='Staff', given_at=NOW() WHERE id=? AND status='pending'");
    $result = $stmt->execute([$_POST['id']]);
    
    if($result && $stmt->rowCount() > 0) {
        echo 'success';
    } else {
        echo 'No rows updated';
    }
} else {
    echo 'No ID provided';
}
?>
