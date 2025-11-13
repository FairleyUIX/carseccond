<?php
require_once 'utils/phone_utils.php';
$pageTitle = 'Detail Mobil - ' . htmlspecialchars($car['name']);
include 'views/layouts/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <!-- Car Images -->
            <div class="card mb-4">
                <div class="card-body p-0">
                    <?php if (!empty($images)): ?>
                        <div id="carImageCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <?php foreach ($images as $index => $image): ?>
                                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                        <img src="<?php echo htmlspecialchars($image['image_path']); ?>" 
                                             class="d-block w-100" style="height: 400px; object-fit: cover;" 
                                             alt="<?php echo htmlspecialchars($car['name']); ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <?php if (count($images) > 1): ?>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carImageCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carImageCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon"></span>
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 400px;">
                            <i class="fas fa-car text-muted" style="font-size: 4rem;"></i>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Car Details -->
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title"><?php echo htmlspecialchars($car['name']); ?></h2>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <i class="fas fa-tag text-primary me-2"></i>
                                <strong>Brand:</strong> <?php echo htmlspecialchars($car['brand']); ?>
                            </p>
                            <p class="mb-2">
                                <i class="fas fa-calendar text-primary me-2"></i>
                                <strong>Tahun:</strong> <?php echo $car['year']; ?>
                            </p>
                            <?php if (!empty($car['transmission'])): ?>
                            <p class="mb-2">
                                <i class="fas fa-cogs text-primary me-2"></i>
                                <strong>Transmisi:</strong> <?php echo htmlspecialchars($car['transmission']); ?>
                            </p>
                            <?php endif; ?>
                            <?php if (!empty($car['drive_type'])): ?>
                            <p class="mb-2">
                                <i class="fas fa-traffic-light text-primary me-2"></i>
                                <strong>Tipe Penggerak:</strong> <?php echo htmlspecialchars($car['drive_type']); ?>
                            </p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <i class="fas fa-user text-primary me-2"></i>
                                <strong>Penjual:</strong> <?php echo htmlspecialchars($car['seller_name']); ?>
                            </p>
                            <p class="mb-2">
                                <i class="fas fa-phone text-primary me-2"></i>
                                <strong>WhatsApp:</strong> <?php echo formatPhoneDisplay($car['whatsapp_number']); ?>
                            </p>
                            <?php if ((int)($car['installment_available'] ?? 0) === 1 && (int)($car['installment_tenor'] ?? 0) > 0): ?>
                                <?php 
                                    $__tenor = (int)($car['installment_tenor'] ?? 0);
                                    $__monthly = $car['installment_monthly'] ?? null;
                                    if (empty($__monthly) && $__tenor > 0) {
                                        $__monthly = ($car['price'] ?? 0) / $__tenor;
                                    }
                                ?>
                                <p class="mb-2">
                                    <i class="fas fa-credit-card text-success me-2"></i>
                                    <strong>Cicilan:</strong> Rp <?php echo number_format($__monthly, 0, ',', '.'); ?>/bulan
                                    <small class="text-muted">(<?php echo $__tenor; ?> bulan)</small>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <h5>Deskripsi</h5>
                    <p class="text-muted"><?php echo nl2br(htmlspecialchars($car['description'])); ?></p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Price Card -->
            <div class="card mb-4">
                <div class="card-body text-center">
                    <h3 class="text-primary mb-3">
                        Rp <?php echo number_format($car['price'], 0, ',', '.'); ?>
                    </h3>
                    <p class="text-muted small">*Harga on-the-road DKI Jakarta</p>
                    
                    <?php // Box opsi cicilan dihapus sesuai permintaan ?>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- Make Offer Form -->
                        <form id="offerForm" class="mt-4">
                            <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
                            <div class="mb-3">
                                <label for="message" class="form-label">Pesan Penawaran</label>
                                <textarea class="form-control" id="message" name="message" rows="3" 
                                          placeholder="Tulis pesan penawaran Anda..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-success btn-lg w-100">
                                <i class="fab fa-whatsapp me-2"></i>Buat Penawaran
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="mt-4">
                            <p class="text-muted mb-3">Untuk membuat penawaran, silakan login terlebih dahulu</p>
                            <a href="index.php?page=login" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Seller Info -->
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-user me-2"></i>Informasi Penjual
                    </h5>
                    <div class="mb-3">
                        <strong>Nama:</strong><br>
                        <?php echo htmlspecialchars($car['seller_name']); ?>
                    </div>
                    <div class="mb-3">
                        <strong>WhatsApp:</strong><br>
                        <a href="<?php echo generateWhatsAppLink($car['whatsapp_number']); ?>" 
                           class="text-decoration-none" target="_blank">
                            <?php echo formatPhoneDisplay($car['whatsapp_number']); ?>
                        </a>
                    </div>
                    <div class="d-grid">
                        <a href="<?php echo generateWhatsAppLink($car['whatsapp_number'], 'Halo, saya tertarik dengan mobil ' . $car['name'] . ' (' . $car['brand'] . ' ' . $car['year'] . ') dengan harga Rp ' . number_format($car['price'], 0, ',', '.') . ' di KOKOGARAGE.'); ?>" 
                           class="btn btn-success" target="_blank">
                            <i class="fab fa-whatsapp me-2"></i>Chat WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <!-- Car Location -->
            <div class="card mt-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-location-dot me-2"></i>Lokasi Mobil
                    </h5>
                    <?php if (!empty($car['latitude']) && !empty($car['longitude'])): ?>
                        <?php if (!empty($car['location_text'])): ?>
                            <p class="mb-2"><strong>Area:</strong> <?php echo htmlspecialchars($car['location_text']); ?></p>
                        <?php endif; ?>
                        <div id="carLocationMap" style="height: 260px; border-radius: 8px;"></div>
                        <div class="mt-2 d-flex gap-2">
                            <a class="btn btn-outline-primary btn-sm" target="_blank"
                               href="https://www.openstreetmap.org/directions?from=&to=<?php echo $car['latitude']; ?>,%20<?php echo $car['longitude']; ?>">
                                <i class="fas fa-route me-1"></i>Rute
                            </a>
                            <a class="btn btn-outline-secondary btn-sm" target="_blank"
                               href="https://www.google.com/maps?q=<?php echo $car['latitude']; ?>,<?php echo $car['longitude']; ?>">
                                Buka di Google Maps
                            </a>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-0">Lokasi tidak tersedia.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('offerForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('index.php?page=ajax/make-offer', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                title: 'Berhasil!',
                text: data.message,
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                if (data.data && data.data.whatsapp_url) {
                    window.open(data.data.whatsapp_url, '_blank');
                }
            });
        } else {
            Swal.fire({
                title: 'Error!',
                text: data.message,
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            title: 'Error!',
            text: 'Terjadi kesalahan saat mengirim penawaran',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    });
});
</script>

<script>
(function(){
    // Initialize map on detail if lat/lon available
    const lat = parseFloat('<?php echo isset($car['latitude']) ? $car['latitude'] : 'NaN'; ?>');
    const lon = parseFloat('<?php echo isset($car['longitude']) ? $car['longitude'] : 'NaN'; ?>');
    if (!isNaN(lat) && !isNaN(lon)) {
        const map = L.map('carLocationMap');
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(map);
        map.setView([lat, lon], 14);
        const marker = L.marker([lat, lon]).addTo(map);
        const title = <?php echo json_encode($car['name']); ?>;
        marker.bindPopup(title).openPopup();
    }
})();
</script>

<?php include 'views/layouts/footer.php'; ?>

