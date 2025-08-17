<?php
include 'config.php';

header('Content-Type: application/json');

$type = $_GET['type'] ?? '';

switch ($type) {
    case 'activity':
        // Last 7 days activity
        $data = [];
        $labels = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $labels[] = date('M j', strtotime($date));
            
            $result = $conn->query("SELECT COUNT(*) as count FROM clicks WHERE DATE(clicked_at) = '$date'");
            $count = $result->fetch_assoc()['count'];
            $data[] = intval($count);
        }
        
        echo json_encode([
            'labels' => $labels,
            'values' => $data
        ]);
        break;
        
    case 'device':
        // Device type distribution
        $result = $conn->query("
            SELECT device_type, COUNT(*) as count 
            FROM clicks 
            WHERE device_type IS NOT NULL 
            GROUP BY device_type 
            ORDER BY count DESC
        ");
        
        $labels = [];
        $values = [];
        
        while ($row = $result->fetch_assoc()) {
            $labels[] = $row['device_type'] ?: 'Unknown';
            $values[] = intval($row['count']);
        }
        
        echo json_encode([
            'labels' => $labels,
            'values' => $values
        ]);
        break;
        
    case 'browser':
        // Browser distribution
        $result = $conn->query("
            SELECT browser, COUNT(*) as count 
            FROM clicks 
            WHERE browser IS NOT NULL 
            GROUP BY browser 
            ORDER BY count DESC 
            LIMIT 5
        ");
        
        $labels = [];
        $values = [];
        
        while ($row = $result->fetch_assoc()) {
            $labels[] = $row['browser'] ?: 'Unknown';
            $values[] = intval($row['count']);
        }
        
        echo json_encode([
            'labels' => $labels,
            'values' => $values
        ]);
        break;
        
    case 'hourly':
        // Hourly activity today
        $data = [];
        $labels = [];
        
        for ($hour = 0; $hour < 24; $hour++) {
            $labels[] = sprintf('%02d:00', $hour);
            
            $result = $conn->query("
                SELECT COUNT(*) as count 
                FROM clicks 
                WHERE DATE(clicked_at) = CURDATE() 
                AND HOUR(clicked_at) = $hour
            ");
            $count = $result->fetch_assoc()['count'];
            $data[] = intval($count);
        }
        
        echo json_encode([
            'labels' => $labels,
            'values' => $data
        ]);
        break;
        
    default:
        echo json_encode(['error' => 'Invalid chart type']);
}
?>