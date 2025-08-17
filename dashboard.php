<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Tracking - Location Monitor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .map-container { height: 400px; border-radius: 12px; overflow: hidden; }
        .pulse { animation: pulse 2s infinite; }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-map-marker-alt text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">Location Tracker Dashboard</h1>
                        <p class="text-sm text-gray-500">Real-time monitoring & analytics</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <button onclick="refreshData()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                    </button>
                    <a href="index.php" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-plus mr-2"></i>Buat Link
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <?php
            $totalClicks = $conn->query("SELECT COUNT(*) as count FROM clicks")->fetch_assoc()['count'];
            $todayClicks = $conn->query("SELECT COUNT(*) as count FROM clicks WHERE DATE(clicked_at) = CURDATE()")->fetch_assoc()['count'];
            $uniqueIPs = $conn->query("SELECT COUNT(DISTINCT ip_address) as count FROM clicks")->fetch_assoc()['count'];
            $recentClick = $conn->query("SELECT clicked_at FROM clicks ORDER BY clicked_at DESC LIMIT 1");
            $lastActivity = $recentClick->num_rows > 0 ? $recentClick->fetch_assoc()['clicked_at'] : 'Tidak ada';
            ?>
            
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Tracking</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo number_format($todayClicks); ?></p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-calendar-day text-green-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Unique Visitors</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo number_format($uniqueIPs); ?></p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-users text-purple-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Aktivitas Terakhir</p>
                        <p class="text-lg font-semibold text-gray-900" id="lastActivity">
                            <?php 
                            if ($lastActivity !== 'Tidak ada') {
                                echo date('H:i', strtotime($lastActivity));
                            } else {
                                echo $lastActivity;
                            }
                            ?>
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-clock text-orange-600 pulse"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Real-time Map -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-globe-americas mr-3 text-indigo-600"></i>
                    Peta Lokasi Real-time
                </h2>
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <span class="w-2 h-2 bg-green-400 rounded-full mr-1 pulse"></span>
                        Live
                    </span>
                </div>
            </div>
            <div id="map" class="map-container"></div>
        </div>

        <!-- Analytics Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-chart-line mr-3 text-indigo-600"></i>
                    Aktivitas 7 Hari Terakhir
                </h3>
                <canvas id="activityChartt" height="200"></canvas>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-mobile-alt mr-3 text-indigo-600"></i>
                    Device Types
                </h3>
                <canvas id="deviceChartt" height="200"></canvas>
            </div>
        </div>

        <!-- Detailed Tracking Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-table mr-3 text-indigo-600"></i>
                    Log Tracking Detail
                </h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Device Info</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Koordinat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="trackingTableBody">
                        <?php
                        $result = $conn->query("SELECT * FROM clicks ORDER BY clicked_at DESC LIMIT 50");
                        while ($row = $result->fetch_assoc()) {
                            $timeAgo = time() - strtotime($row['clicked_at']);
                            if ($timeAgo < 60) $timeDisplay = $timeAgo . 's ago';
                            elseif ($timeAgo < 3600) $timeDisplay = floor($timeAgo/60) . 'm ago';
                            elseif ($timeAgo < 86400) $timeDisplay = floor($timeAgo/3600) . 'h ago';
                            else $timeDisplay = date('d M Y', strtotime($row['clicked_at']));
                            
                            $deviceIcon = 'fa-desktop';
                            $deviceColor = 'text-gray-600';
                            if ($row['device_type'] === 'Mobile') {
                                $deviceIcon = 'fa-mobile-alt';
                                $deviceColor = 'text-green-600';
                            }
                            elseif ($row['device_type'] === 'Tablet') {
                                $deviceIcon = 'fa-tablet-alt';
                                $deviceColor = 'text-blue-600';
                            }
                            
                            $deviceName = $row['device_name'] ?: ($row['device_type'] . ' Device');
                            $hasCoords = $row['latitude'] && $row['longitude'];
                            
                            echo "<tr class='hover:bg-gray-50'>
                                <td class='px-6 py-4 whitespace-nowrap'>
                                    <div class='text-sm text-gray-900 font-medium'>" . date('H:i:s', strtotime($row['clicked_at'])) . "</div>
                                    <div class='text-xs text-gray-500'>{$timeDisplay}</div>
                                </td>
                                <td class='px-6 py-4'>
                                    <div class='text-sm text-gray-900 max-w-xs'>" . ($row['location'] ?: 'Lokasi tidak diketahui') . "</div>
                                    " . ($hasCoords ? "<div class='text-xs text-gray-500 font-mono mt-1'>" . number_format($row['latitude'], 4) . ", " . number_format($row['longitude'], 4) . "</div>" : "") . "
                                </td>
                                <td class='px-6 py-4'>
                                    <div class='flex items-center'>
                                        <i class='fas {$deviceIcon} {$deviceColor} mr-2'></i>
                                        <div>
                                            <div class='text-sm text-gray-900'>{$deviceName}</div>
                                            <div class='text-xs text-gray-500'>{$row['browser']} • {$row['os']}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class='px-6 py-4 text-sm text-gray-900 font-mono'>{$row['ip_address']}</td>
                                <td class='px-6 py-4 text-sm text-gray-900 font-mono'>";
                            
                            if ($hasCoords) {
                                echo "<span class='text-green-600'>✓ GPS</span><br>" . number_format($row['latitude'], 4) . "<br>" . number_format($row['longitude'], 4);
                                if ($row['accuracy']) {
                                    echo "<br><span class='text-xs text-gray-500'>±" . number_format($row['accuracy']) . "m</span>";
                                }
                            } else {
                                echo '<span class="text-gray-400">Tidak tersedia</span>';
                            }
                            
                            echo "</td>
                                <td class='px-6 py-4 text-sm font-medium'>
                                    " . ($hasCoords ? "<button onclick='showOnMap({$row['latitude']}, {$row['longitude']})' 
                                            class='text-indigo-600 hover:text-indigo-900 mr-3' title='Lihat di peta'>
                                        <i class='fas fa-map-marker-alt'></i>
                                    </button>" : "") . "
                                    <button onclick='showDetails({$row['id']})' 
                                            class='text-blue-600 hover:text-blue-900' title='Detail lengkap'>
                                        <i class='fas fa-info-circle'></i>
                                    </button>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Detail Modal -->
    <div id="detailModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen">
            <div class="bg-white rounded-lg max-w-2xl w-full mx-4 max-h-96 overflow-y-auto">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Detail Tracking</h3>
                        <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div id="modalContent">
                        <!-- Content will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize map
        let map = L.map('map').setView([-6.2088, 106.8456], 2);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Load markers
        loadMapMarkers();

        function loadMapMarkers() {
            fetch('get_locations.php')
                .then(response => response.json())
                .then(data => {
                    data.forEach(location => {
                        if (location.latitude && location.longitude) {
                            let marker = L.marker([location.latitude, location.longitude]).addTo(map);
                            
                            let popupContent = `
                                <div class="p-2">
                                    <strong>${location.location}</strong><br>
                                    <small>IP: ${location.ip_address}</small><br>
                                    <small>Device: ${location.device_type} • ${location.browser}</small><br>
                                    <small>Time: ${location.clicked_at}</small>
                                </div>
                            `;
                            marker.bindPopup(popupContent);
                        }
                    });
                });
        }

        function showOnMap(lat, lng) {
            if (lat && lng) {
                map.setView([lat, lng], 15);
            }
        }

        function showDetails(id) {
            fetch(`get_detail.php?id=${id}`)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('modalContent').innerHTML = data;
                    document.getElementById('detailModal').classList.remove('hidden');
                });
        }

        function closeModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }

        function refreshData() {
            location.reload();
        }

        // Initialize charts
        loadCharts();

        function loadCharts() {
            // Activity Chart
            fetch('get_chart_data.php?type=activity')
                .then(response => response.json())
                .then(data => {
                    const ctx = document.getElementById('activityChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: data.labels,
                            datasets: [{
                                label: 'Tracking Count',
                                data: data.values,
                                borderColor: 'rgb(79, 70, 229)',
                                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                                tension: 0.4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false
                        }
                    });
                });

            // Device Chart
            fetch('get_chart_data.php?type=device')
                .then(response => response.json())
                .then(data => {
                    const ctx = document.getElementById('deviceChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'doughnut',
                        data: {
                            labels: data.labels,
                            datasets: [{
                                data: data.values,
                                backgroundColor: [
                                    'rgb(79, 70, 229)',
                                    'rgb(16, 185, 129)',
                                    'rgb(245, 158, 11)',
                                    'rgb(239, 68, 68)'
                                ]
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false
                        }
                    });
                });
        }

        // Auto refresh every 30 seconds
        setInterval(() => {
            loadMapMarkers();
            // Update last activity time
            fetch('get_last_activity.php')
                .then(response => response.text())
                .then(time => {
                    document.getElementById('lastActivity').textContent = time;
                });
        }, 30000);
    </script>
</body>
</html>