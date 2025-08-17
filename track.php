<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mengalihkan...</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .loader {
            border: 3px solid #f3f4f6;
            border-top: 3px solid #3b82f6;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="text-center">
        <div class="loader mx-auto mb-4"></div>
        <p class="text-gray-600">Sedang mengalihkan...</p>
    </div>

    <script>
        function getLocationAndRedirect() {
            const slug = new URLSearchParams(window.location.search).get('slug');
            
            if (!slug) {
                alert('Link tidak valid');
                return;
            }

            // Collect comprehensive device info
            const deviceInfo = {
                slug: slug,
                userAgent: navigator.userAgent,
                screen: `${screen.width}x${screen.height}`,
                viewport: `${window.innerWidth}x${window.innerHeight}`,
                language: navigator.language || navigator.userLanguage,
                platform: navigator.platform,
                cookieEnabled: navigator.cookieEnabled,
                timezone: Intl.DateTimeFormat().resolvedOptions().timeZone,
                colorDepth: screen.colorDepth,
                pixelDepth: screen.pixelDepth,
                deviceMemory: navigator.deviceMemory || 'unknown',
                hardwareConcurrency: navigator.hardwareConcurrency || 'unknown',
                connection: navigator.connection ? {
                    effectiveType: navigator.connection.effectiveType,
                    downlink: navigator.connection.downlink,
                    rtt: navigator.connection.rtt
                } : null
            };

            // Get more detailed device info
            if (navigator.userAgentData) {
                navigator.userAgentData.getHighEntropyValues(['model', 'platform', 'platformVersion', 'architecture', 'bitness', 'uaFullVersion'])
                .then(ua => {
                    deviceInfo.deviceModel = ua.model || 'unknown';
                    deviceInfo.platformVersion = ua.platformVersion || 'unknown';
                    deviceInfo.architecture = ua.architecture || 'unknown';
                    deviceInfo.fullVersion = ua.uaFullVersion || 'unknown';
                });
            }

            // Try to get high accuracy location
            if (navigator.geolocation) {
                // Show loading message
                document.body.innerHTML = `
                    <div class="bg-gray-100 flex items-center justify-center min-h-screen">
                        <div class="text-center bg-white p-8 rounded-xl shadow-lg">
                            <div class="loader mx-auto mb-4"></div>
                            <p class="text-gray-600 mb-2">Mengakses lokasi...</p>
                            <p class="text-sm text-gray-500">Mohon izinkan akses lokasi untuk melanjutkan</p>
                        </div>
                    </div>
                `;

                navigator.geolocation.getCurrentPosition(
                    // Success callback
                    function(position) {
                        deviceInfo.latitude = position.coords.latitude;
                        deviceInfo.longitude = position.coords.longitude;
                        deviceInfo.accuracy = position.coords.accuracy;
                        deviceInfo.altitude = position.coords.altitude;
                        deviceInfo.altitudeAccuracy = position.coords.altitudeAccuracy;
                        deviceInfo.heading = position.coords.heading;
                        deviceInfo.speed = position.coords.speed;
                        deviceInfo.timestamp = position.timestamp;
                        
                        document.body.innerHTML = `
                            <div class="bg-gray-100 flex items-center justify-center min-h-screen">
                                <div class="text-center bg-white p-8 rounded-xl shadow-lg">
                                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-check text-green-600 text-2xl"></i>
                                    </div>
                                    <p class="text-gray-600 mb-2">Lokasi berhasil diperoleh</p>
                                    <p class="text-sm text-gray-500">Mengalihkan...</p>
                                </div>
                            </div>
                        `;
                        
                        sendDataAndRedirect(deviceInfo);
                    },
                    // Error callback
                    function(error) {
                        console.log('Location error:', error);
                        
                        // Still collect device info even without GPS
                        document.body.innerHTML = `
                            <div class="bg-gray-100 flex items-center justify-center min-h-screen">
                                <div class="text-center bg-white p-8 rounded-xl shadow-lg">
                                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-exclamation-triangle text-yellow-600 text-2xl"></i>
                                    </div>
                                    <p class="text-gray-600 mb-2">Lokasi tidak dapat diakses</p>
                                    <p class="text-sm text-gray-500">Melanjutkan tanpa GPS...</p>
                                </div>
                            </div>
                        `;
                        
                        setTimeout(() => sendDataAndRedirect(deviceInfo), 1000);
                    },
                    // Options - request high accuracy
                    {
                        enableHighAccuracy: true,
                        timeout: 15000, // 15 seconds
                        maximumAge: 30000 // 30 seconds
                    }
                );
            } else {
                sendDataAndRedirect(deviceInfo);
            }
        }

        function sendDataAndRedirect(data) {
            // Send data to server
            fetch('process_track.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success && result.redirect_url) {
                    // Add a small delay to show success message
                    setTimeout(() => {
                        window.location.href = result.redirect_url;
                    }, 500);
                } else {
                    alert('Terjadi kesalahan saat memproses link');
                    // Still try to redirect
                    if (result.redirect_url) {
                        window.location.href = result.redirect_url;
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                // Fallback redirect after 3 seconds
                setTimeout(() => {
                    window.location.href = 'https://google.com';
                }, 3000);
            });
        }

        // Start the process immediately
        getLocationAndRedirect();
    </script>
</body>
</html>