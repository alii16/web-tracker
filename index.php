<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Location Tracker - Generator Link</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.3s ease-out'
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-white to-cyan-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-12 animate-fade-in">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full mb-4">
                <i class="fas fa-link text-white text-2xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-800 mb-2">Location Tracker</h1>
            <p class="text-gray-600 text-lg">Buat link pelacak untuk monitoring lokasi secara real-time</p>
        </div>

        <!-- Main Content -->
        <div class="max-w-2xl mx-auto">
            <!-- Generator Form -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8 mb-8 animate-slide-up">
                <div class="flex items-center mb-6">
                    <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-plus text-indigo-600"></i>
                    </div>
                    <h2 class="text-2xl font-semibold text-gray-800">Buat Link Pelacak Baru</h2>
                </div>
                
                <form method="POST" class="space-y-6">
                    <div>
                        <label for="url" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-globe mr-2 text-indigo-600"></i>URL Tujuan
                        </label>
                        <input 
                            name="url" 
                            id="url"
                            type="url" 
                            required 
                            placeholder="https://example.com" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 bg-gray-50 hover:bg-white"
                        >
                    </div>
                    
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-tag mr-2 text-indigo-600"></i>Deskripsi (Opsional)
                        </label>
                        <input 
                            name="description" 
                            id="description"
                            type="text" 
                            placeholder="Contoh: Link untuk Instagram" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 bg-gray-50 hover:bg-white"
                        >
                    </div>
                    
                    <button 
                        type="submit" 
                        class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold px-6 py-4 rounded-xl transition-all duration-300 transform hover:scale-[1.02] hover:shadow-lg flex items-center justify-center"
                    >
                        <i class="fas fa-magic mr-2"></i>
                        Generate Link Tracker
                    </button>
                </form>
            </div>

            <?php
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $url = $conn->real_escape_string($_POST['url']);
                $description = isset($_POST['description']) ? $conn->real_escape_string($_POST['description']) : '';
                $slug = bin2hex(random_bytes(6)); // More secure than md5
                
                $stmt = $conn->prepare("INSERT INTO tracking_links (slug, original_url, description) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $slug, $url, $description);
                
                if ($stmt->execute()) {
                    $trackingUrl = "http://" . $_SERVER['HTTP_HOST'] . "/track.php?slug=" . $slug;
                    echo '
                    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8 animate-slide-up">
                        <div class="text-center mb-6">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
                                <i class="fas fa-check text-green-600 text-2xl"></i>
                            </div>
                            <h3 class="text-2xl font-semibold text-gray-800 mb-2">Link Berhasil Dibuat!</h3>
                            <p class="text-gray-600">Link tracker Anda siap digunakan</p>
                        </div>
                        
                        <div class="bg-gray-50 rounded-xl p-6 mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Link Tracker:</label>
                            <div class="flex items-center space-x-3">
                                <input 
                                    type="text" 
                                    value="' . htmlspecialchars($trackingUrl) . '" 
                                    readonly 
                                    id="trackingLink"
                                    class="flex-1 px-4 py-3 bg-white border border-gray-200 rounded-lg font-mono text-sm"
                                >
                                <button 
                                    onclick="copyToClipboard()" 
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-3 rounded-lg transition-colors duration-200 flex items-center"
                                >
                                    <i class="fas fa-copy mr-2"></i>Salin
                                </button>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <a 
                                href="dashboard.php" 
                                class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-6 py-3 rounded-xl transition-all duration-300 flex items-center justify-center"
                            >
                                <i class="fas fa-chart-line mr-2"></i>
                                Lihat Dashboard
                            </a>
                            <button 
                                onclick="location.reload()" 
                                class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-xl transition-all duration-300 flex items-center justify-center"
                            >
                                <i class="fas fa-plus mr-2"></i>
                                Buat Link Baru
                            </button>
                        </div>
                    </div>';
                }
            }
            ?>

            <!-- Quick Stats -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8 animate-slide-up">
                <h3 class="text-xl font-semibold text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-chart-bar mr-3 text-indigo-600"></i>
                    Statistik Quick View
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <?php
                    $totalLinks = $conn->query("SELECT COUNT(*) as count FROM tracking_links")->fetch_assoc()['count'];
                    $totalClicks = $conn->query("SELECT COUNT(*) as count FROM clicks")->fetch_assoc()['count'];
                    $todayClicks = $conn->query("SELECT COUNT(*) as count FROM clicks WHERE DATE(clicked_at) = CURDATE()")->fetch_assoc()['count'];
                    ?>
                    
                    <div class="text-center p-6 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl">
                        <div class="text-3xl font-bold text-blue-600 mb-2"><?php echo $totalLinks; ?></div>
                        <div class="text-gray-600 text-sm">Total Link</div>
                    </div>
                    
                    <div class="text-center p-6 bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl">
                        <div class="text-3xl font-bold text-green-600 mb-2"><?php echo $totalClicks; ?></div>
                        <div class="text-gray-600 text-sm">Total Klik</div>
                    </div>
                    
                    <div class="text-center p-6 bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl">
                        <div class="text-3xl font-bold text-purple-600 mb-2"><?php echo $todayClicks; ?></div>
                        <div class="text-gray-600 text-sm">Klik Hari Ini</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function copyToClipboard() {
            const linkInput = document.getElementById('trackingLink');
            linkInput.select();
            linkInput.setSelectionRange(0, 99999);
            
            try {
                document.execCommand('copy');
                
                // Show success feedback
                const button = event.target.closest('button');
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check mr-2"></i>Tersalin!';
                button.classList.add('bg-green-600', 'hover:bg-green-700');
                button.classList.remove('bg-indigo-600', 'hover:bg-indigo-700');
                
                setTimeout(() => {
                    button.innerHTML = originalHTML;
                    button.classList.remove('bg-green-600', 'hover:bg-green-700');
                    button.classList.add('bg-indigo-600', 'hover:bg-indigo-700');
                }, 2000);
            } catch (err) {
                alert('Gagal menyalin link. Silakan salin manual.');
            }
        }
    </script>
</body>
</html>