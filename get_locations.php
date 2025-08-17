<?php
include 'config.php';

header('Content-Type: application/json');

try {
    $query = "SELECT latitude, longitude, location, ip_address, device_type, browser, clicked_at 
              FROM clicks 
              WHERE latitude IS NOT NULL AND longitude IS NOT NULL 
              ORDER BY clicked_at DESC 
              LIMIT 100";
    
    $result = $conn->query($query);
    $locations = [];
    
    while ($row = $result->fetch_assoc()) {
        $locations[] = [
            'latitude' => floatval($row['latitude']),
            'longitude' => floatval($row['longitude']),
            'location' => $row['location'],
            'ip_address' => $row['ip_address'],
            'device_type' => $row['device_type'],
            'browser' => $row['browser'],
            'clicked_at' => date('d M Y H:i', strtotime($row['clicked_at']))
        ];
    }
    
    echo json_encode($locations);
} catch (Exception $e) {
    echo json_encode(['error' => 'Failed to fetch locations']);
}
?>