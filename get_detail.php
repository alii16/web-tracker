<?php
include 'config.php';

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo '<p class="text-red-600">Invalid ID</p>';
    exit;
}

$stmt = $conn->prepare("SELECT * FROM clicks WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo '<p class="text-red-600">Data tidak ditemukan</p>';
    exit;
}

$data = $result->fetch_assoc();
?>

<div class="space-y-4">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Waktu Akses</label>
            <p class="text-sm text-gray-900"><?php echo date('d M Y H:i:s', strtotime($data['clicked_at'])); ?></p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Nama Device</label>
            <p class="text-sm text-gray-900"><?php echo htmlspecialchars($data['device_name'] ?: 'Unknown Device'); ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">IP Address</label>
            <p class="text-sm text-gray-900 font-mono"><?php echo htmlspecialchars($data['ip_address']); ?></p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Platform</label>
            <p class="text-sm text-gray-900"><?php echo htmlspecialchars($data['platform'] ?: 'Unknown'); ?></p>
        </div>
    </div>>
            <label class="block text-sm font-medium text-gray-700">Nama Device</label>
            <p class="text-sm text-gray-900"><?php echo htmlspecialchars($data['device_name'] ?: 'Unknown Device'); ?></p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">IP Address</label>
            <p class="text-sm text-gray-900 font-mono"><?php echo htmlspecialchars($data['ip_address']); ?></p>
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Lokasi Lengkap</label>
        <p class="text-sm text-gray-900"><?php echo htmlspecialchars($data['location'] ?: 'Tidak diketahui'); ?></p>
    </div>

    <?php if ($data['latitude'] && $data['longitude']): ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Latitude</label>
            <p class="text-sm text-gray-900 font-mono"><?php echo number_format($data['latitude'], 6); ?></p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Longitude</label>
            <p class="text-sm text-gray-900 font-mono"><?php echo number_format($data['longitude'], 6); ?></p>
        </div>
    </div>

    <?php if ($data['accuracy']): ?>
    <div>
        <label class="block text-sm font-medium text-gray-700">Akurasi GPS</label>
        <p class="text-sm text-gray-900"><?php echo number_format($data['accuracy']); ?> meter</p>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Tipe Device</label>
            <p class="text-sm text-gray-900"><?php echo htmlspecialchars($data['device_type'] ?: 'Unknown'); ?></p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Browser</label>
            <p class="text-sm text-gray-900"><?php echo htmlspecialchars($data['browser'] ?: 'Unknown'); ?></p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">OS</label>
            <p class="text-sm text-gray-900"><?php echo htmlspecialchars($data['os'] ?: 'Unknown'); ?></p>
        </div>
    </div>

    <?php if ($data['screen_resolution'] || $data['viewport_size']): ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <?php if ($data['screen_resolution']): ?>
        <div>
            <label class="block text-sm font-medium text-gray-700">Resolusi Layar</label>
            <p class="text-sm text-gray-900 font-mono"><?php echo htmlspecialchars($data['screen_resolution']); ?></p>
        </div>
        <?php endif; ?>
        <?php if ($data['viewport_size']): ?>
        <div>
            <label class="block text-sm font-medium text-gray-700">Ukuran Viewport</label>
            <p class="text-sm text-gray-900 font-mono"><?php echo htmlspecialchars($data['viewport_size']); ?></p>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php if ($data['language'] || $data['timezone']): ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <?php if ($data['language']): ?>
        <div>
            <label class="block text-sm font-medium text-gray-700">Bahasa</label>
            <p class="text-sm text-gray-900"><?php echo htmlspecialchars($data['language']); ?></p>
        </div>
        <?php endif; ?>
        <?php if ($data['timezone']): ?>
        <div>
            <label class="block text-sm font-medium text-gray-700">Timezone</label>
            <p class="text-sm text-gray-900"><?php echo htmlspecialchars($data['timezone']); ?></p>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <div>
        <label class="block text-sm font-medium text-gray-700">User Agent</label>
        <p class="text-xs text-gray-900 break-all bg-gray-50 p-2 rounded"><?php echo htmlspecialchars($data['user_agent']); ?></p>
    </div>

    <?php if ($data['latitude'] && $data['longitude']): ?>
    <div class="pt-4 border-t">
        <button onclick="window.open('https://www.google.com/maps?q=<?php echo $data['latitude']; ?>,<?php echo $data['longitude']; ?>', '_blank')" 
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
            <i class="fas fa-external-link-alt mr-2"></i>Lihat di Google Maps
        </button>
    </div>
    <?php endif; ?>
</div>