<?php
include 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data || !isset($data['slug'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid data']);
    exit;
}

$slug = $data['slug'];

// Get the original URL
$stmt = $conn->prepare("SELECT original_url FROM tracking_links WHERE slug = ?");
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Link not found']);
    exit;
}

$linkData = $result->fetch_assoc();
$originalUrl = $linkData['original_url'];

// Collect tracking data
$ip = $_SERVER['REMOTE_ADDR'];
$userAgent = $data['userAgent'] ?? $_SERVER['HTTP_USER_AGENT'] ?? '';
$deviceInfo = getDeviceInfo($userAgent);

// Location data
$latitude = $data['latitude'] ?? null;
$longitude = $data['longitude'] ?? null;
$accuracy = $data['accuracy'] ?? null;

// Additional device info from JavaScript
$screen = $data['screen'] ?? '';
$viewport = $data['viewport'] ?? '';
$language = $data['language'] ?? '';
$platform = $data['platform'] ?? '';
$timezone = $data['timezone'] ?? '';
$colorDepth = $data['colorDepth'] ?? '';
$deviceMemory = $data['deviceMemory'] ?? '';
$connection = isset($data['connection']) ? json_encode($data['connection']) : '';

// GPS data with more details
$altitude = $data['altitude'] ?? null;
$altitudeAccuracy = $data['altitudeAccuracy'] ?? null;
$heading = $data['heading'] ?? null;
$speed = $data['speed'] ?? null;

// Get location info from IP with more detailed API
$location = '';
$country = '';
$region = '';
$city = '';

try {
    // Try multiple geolocation APIs for better accuracy
    $apis = [
        "http://ip-api.com/json/{$ip}?fields=status,country,regionName,city,lat,lon,isp,org,as,query",
        "https://ipapi.co/{$ip}/json/",
        "https://ipinfo.io/{$ip}/json"
    ];
    
    foreach ($apis as $geoAPI) {
        $geoData = @file_get_contents($geoAPI);
        
        if ($geoData) {
            $geo = json_decode($geoData, true);
            
            // Handle ip-api.com response
            if (isset($geo['status']) && $geo['status'] === 'success') {
                $country = $geo['country'] ?? '';
                $region = $geo['regionName'] ?? '';
                $city = $geo['city'] ?? '';
                $isp = $geo['isp'] ?? '';
                
                $locationParts = array_filter([$city, $region, $country]);
                $location = implode(', ', $locationParts);
                
                if ($isp) {
                    $location .= " (via {$isp})";
                }
                
                // Use IP location as fallback if GPS not available
                if (!$latitude && !$longitude) {
                    $latitude = $geo['lat'] ?? null;
                    $longitude = $geo['lon'] ?? null;
                }
                break;
            }
            
            // Handle ipapi.co response
            elseif (isset($geo['city']) && !isset($geo['error'])) {
                $country = $geo['country_name'] ?? '';
                $region = $geo['region'] ?? '';
                $city = $geo['city'] ?? '';
                
                $locationParts = array_filter([$city, $region, $country]);
                $location = implode(', ', $locationParts);
                
                if (!$latitude && !$longitude) {
                    $latitude = $geo['latitude'] ?? null;
                    $longitude = $geo['longitude'] ?? null;
                }
                break;
            }
            
            // Handle ipinfo.io response
            elseif (isset($geo['city']) && !isset($geo['bogon'])) {
                $country = $geo['country'] ?? '';
                $region = $geo['region'] ?? '';
                $city = $geo['city'] ?? '';
                
                $locationParts = array_filter([$city, $region, $country]);
                $location = implode(', ', $locationParts);
                
                if (!$latitude && !$longitude && isset($geo['loc'])) {
                    $coords = explode(',', $geo['loc']);
                    $latitude = floatval($coords[0] ?? 0);
                    $longitude = floatval($coords[1] ?? 0);
                }
                break;
            }
        }
    }
} catch (Exception $e) {
    // Ignore geolocation errors
}

// More detailed location if GPS available
if ($latitude && $longitude) {
    try {
        // Try multiple reverse geocoding APIs
        $reverseAPIs = [
            "https://api.bigdatacloud.net/data/reverse-geocode-client?latitude={$latitude}&longitude={$longitude}&localityLanguage=id",
            "https://nominatim.openstreetmap.org/reverse?format=json&lat={$latitude}&lon={$longitude}&accept-language=id",
            "https://api.opencagedata.com/geocode/v1/json?q={$latitude}+{$longitude}&key=YOUR_API_KEY&language=id"
        ];
        
        foreach ($reverseAPIs as $reverseGeoAPI) {
            $reverseGeoData = @file_get_contents($reverseGeoAPI);
            
            if ($reverseGeoData) {
                $reverseGeo = json_decode($reverseGeoData, true);
                
                // Handle BigDataCloud API
                if (isset($reverseGeo['locality']) || isset($reverseGeo['city'])) {
                    $detailedLocation = [];
                    
                    // Add specific address components
                    if (!empty($reverseGeo['locality'])) $detailedLocation[] = $reverseGeo['locality'];
                    if (!empty($reverseGeo['city']) && $reverseGeo['city'] !== $reverseGeo['locality']) $detailedLocation[] = $reverseGeo['city'];
                    if (!empty($reverseGeo['principalSubdivision'])) $detailedLocation[] = $reverseGeo['principalSubdivision'];
                    if (!empty($reverseGeo['countryName'])) $detailedLocation[] = $reverseGeo['countryName'];
                    
                    if (!empty($detailedLocation)) {
                        $location = implode(', ', $detailedLocation);
                        
                        // Add more specific details if available
                        $addressDetails = [];
                        if (!empty($reverseGeo['locality'])) $addressDetails[] = $reverseGeo['locality'];
                        if (!empty($reverseGeo['localityInfo']['administrative'][2]['name'])) {
                            $addressDetails[] = $reverseGeo['localityInfo']['administrative'][2]['name'];
                        }
                        if (!empty($addressDetails)) {
                            $location = implode(', ', $addressDetails) . ' - ' . $location;
                        }
                    }
                    break;
                }
                
                // Handle Nominatim API
                elseif (isset($reverseGeo['display_name'])) {
                    $location = $reverseGeo['display_name'];
                    break;
                }
            }
        }
    } catch (Exception $e) {
        // Use IP-based location as fallback
    }
}

// Insert tracking data
$stmt = $conn->prepare("
    INSERT INTO clicks (
        slug, ip_address, user_agent, location, latitude, longitude, 
        device_type, browser, os, device_name, screen_resolution, viewport_size, 
        language, platform, timezone, accuracy, altitude, altitude_accuracy, 
        heading, speed, color_depth, device_memory, connection_info
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "ssssddsssssssssdddddsss", 
    $slug, $ip, $userAgent, $location, $latitude, $longitude,
    $deviceInfo['device'], $deviceInfo['browser'], $deviceInfo['os'], $deviceInfo['device_name'],
    $screen, $viewport, $language, $platform, $timezone, $accuracy,
    $altitude, $altitudeAccuracy, $heading, $speed, $colorDepth, $deviceMemory, $connection
);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true, 
        'redirect_url' => $originalUrl,
        'tracking_id' => $conn->insert_id
    ]);
} else {
    echo json_encode([
        'success' => false, 
        'error' => 'Failed to save tracking data',
        'redirect_url' => $originalUrl // Still redirect
    ]);
}
?>