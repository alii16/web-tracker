<?php
include 'config.php';

$result = $conn->query("SELECT clicked_at FROM clicks ORDER BY clicked_at DESC LIMIT 1");

if ($result->num_rows > 0) {
    $lastActivity = $result->fetch_assoc()['clicked_at'];
    echo date('H:i:s', strtotime($lastActivity));
} else {
    echo 'Tidak ada';
}
?>