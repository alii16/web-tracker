<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'link_tracker';

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    if ($conn->connect_error) {
        throw new Exception('Database connection failed: ' . $conn->connect_error);
    }
    $conn->set_charset("utf8");
} catch (Exception $e) {
    die('Connection Error: ' . $e->getMessage());
}

// Create tables if they don't exist
$createTrackingLinks = "
CREATE TABLE IF NOT EXISTS tracking_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(50) UNIQUE NOT NULL,
    original_url TEXT NOT NULL,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_slug (slug)
)";

$createClicks = "
CREATE TABLE IF NOT EXISTS clicks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(50) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    location VARCHAR(500),
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    device_type VARCHAR(50),
    browser VARCHAR(100),
    os VARCHAR(100),
    device_name VARCHAR(200),
    screen_resolution VARCHAR(50),
    viewport_size VARCHAR(50),
    language VARCHAR(10),
    platform VARCHAR(100),
    timezone VARCHAR(100),
    accuracy DECIMAL(10, 2),
    altitude DECIMAL(10, 2),
    altitude_accuracy DECIMAL(10, 2),
    heading DECIMAL(10, 2),
    speed DECIMAL(10, 2),
    color_depth VARCHAR(10),
    device_memory VARCHAR(20),
    connection_info TEXT,
    clicked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_clicked_at (clicked_at)
)";

$conn->query($createTrackingLinks);
$conn->query($createClicks);

function getDeviceInfo($userAgent) {
    $device = 'Unknown';
    $browser = 'Unknown';
    $os = 'Unknown';
    $deviceName = 'Unknown Device';
    
    // Detect OS with more detail
    if (preg_match('/Windows NT 10.0/i', $userAgent)) $os = 'Windows 10/11';
    elseif (preg_match('/Windows NT 6.3/i', $userAgent)) $os = 'Windows 8.1';
    elseif (preg_match('/Windows NT 6.1/i', $userAgent)) $os = 'Windows 7';
    elseif (preg_match('/Windows/i', $userAgent)) $os = 'Windows';
    elseif (preg_match('/Mac OS X 10[._](\d+)/i', $userAgent, $matches)) $os = 'macOS 10.' . $matches[1];
    elseif (preg_match('/Mac OS X/i', $userAgent)) $os = 'macOS';
    elseif (preg_match('/Android (\d+\.?\d*)/i', $userAgent, $matches)) $os = 'Android ' . $matches[1];
    elseif (preg_match('/iPhone OS (\d+_\d+)/i', $userAgent, $matches)) $os = 'iOS ' . str_replace('_', '.', $matches[1]);
    elseif (preg_match('/iPad.*OS (\d+_\d+)/i', $userAgent, $matches)) $os = 'iPadOS ' . str_replace('_', '.', $matches[1]);
    elseif (preg_match('/Linux/i', $userAgent)) $os = 'Linux';
    
    // Detect Browser with version
    if (preg_match('/Edg\/(\d+)/i', $userAgent, $matches)) $browser = 'Microsoft Edge ' . $matches[1];
    elseif (preg_match('/Chrome\/(\d+)/i', $userAgent, $matches)) $browser = 'Chrome ' . $matches[1];
    elseif (preg_match('/Firefox\/(\d+)/i', $userAgent, $matches)) $browser = 'Firefox ' . $matches[1];
    elseif (preg_match('/Safari\/(\d+)/i', $userAgent, $matches) && !preg_match('/Chrome/i', $userAgent)) $browser = 'Safari';
    elseif (preg_match('/Opera\/(\d+)/i', $userAgent, $matches)) $browser = 'Opera ' . $matches[1];
    elseif (preg_match('/OPR\/(\d+)/i', $userAgent, $matches)) $browser = 'Opera ' . $matches[1];
    
    // Detect Device Type and Name
    if (preg_match('/iPhone/i', $userAgent)) {
        $device = 'Mobile';
        if (preg_match('/iPhone OS (\d+_\d+)/i', $userAgent, $matches)) {
            $deviceName = 'iPhone (iOS ' . str_replace('_', '.', $matches[1]) . ')';
        } else {
            $deviceName = 'iPhone';
        }
    } 
    elseif (preg_match('/iPad/i', $userAgent)) {
        $device = 'Tablet';
        $deviceName = 'iPad';
    }
    elseif (preg_match('/Android.*Mobile/i', $userAgent)) {
        $device = 'Mobile';
        if (preg_match('/Android (\d+\.?\d*)/i', $userAgent, $matches)) {
            $deviceName = 'Android Phone (Android ' . $matches[1] . ')';
        } else {
            $deviceName = 'Android Phone';
        }
    }
    elseif (preg_match('/Android/i', $userAgent)) {
        $device = 'Tablet';
        if (preg_match('/Android (\d+\.?\d*)/i', $userAgent, $matches)) {
            $deviceName = 'Android Tablet (Android ' . $matches[1] . ')';
        } else {
            $deviceName = 'Android Tablet';
        }
    }
    elseif (preg_match('/Windows Phone/i', $userAgent)) {
        $device = 'Mobile';
        $deviceName = 'Windows Phone';
    }
    else {
        $device = 'Desktop';
        if (preg_match('/Windows/i', $userAgent)) $deviceName = 'Windows PC';
        elseif (preg_match('/Mac/i', $userAgent)) $deviceName = 'Mac Computer';
        elseif (preg_match('/Linux/i', $userAgent)) $deviceName = 'Linux Computer';
        else $deviceName = 'Desktop Computer';
    }
    
    return [
        'device' => $device, 
        'browser' => $browser, 
        'os' => $os,
        'device_name' => $deviceName
    ];
}
?>