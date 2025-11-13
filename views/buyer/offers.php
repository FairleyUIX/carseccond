<?php
require_once 'utils/phone_utils.php';
$pageTitle = 'Penawaran Saya';
include 'views/layouts/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2><i class="fas fa-handshake me-2"></i>Penawaran Saya</h2>
            <p class="text-muted">Riwayat penawaran yang telah Anda buat</p>
        </div>
    </div>

    <!-- Offers List -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Daftar Penawaran</h5>
        </div>
        <div class="card-body">
            <?php if (empty($offers)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-handshake text-muted mb-3" style="font-size: 4rem;"></i>
                    <h4 class="text-muted">Belum ada penawaran</h4>
                    <p class="text-muted">Mulai jelajahi mobil dan buat penawaran pertama Anda</p>
                    <a href="index.php" class="btn btn-primary">
                        <i class="fas fa-car me-2"></i>Lihat Mobil
                    </a>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($offers as $offer): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($offer['car_name']); ?></h5>
                                    <p class="card-text text-muted">
                                        <i class="fas fa-tag me-1"></i><?php echo htmlspecialchars($offer['brand']); ?> • 
                                        <i class="fas fa-calendar me-1"></i><?php echo $offer['year']; ?>
                                    </p>
                                    <p class="card-text">
                                        <strong class="text-primary">
                                            Rp <?php echo number_format($offer['price'], 0, ',', '.'); ?>
                                        </strong>
                                    </p>
                                    <p class="card-text">
                                        <small class="text-muted">
                                            <i class="fas fa-user me-1"></i>Penjual: <?php echo htmlspecialchars($offer['seller_name']); ?>
                                        </small>
                                    </p>
                                    <div class="mb-3">
                                        <strong>Pesan Anda:</strong>
                                        <p class="text-muted small">
                                            <?php echo htmlspecialchars(substr($offer['message'], 0, 100)); ?>
                                            <?php if (strlen($offer['message']) > 100): ?>...<?php endif; ?>
                                        </p>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <?php
                                        $badgeClass = match($offer['status']) {
                                            'pending' => 'bg-warning',
                                            'accepted' => 'bg-success',
                                            'rejected' => 'bg-danger',
                                            'completed' => 'bg-info',
                                            default => 'bg-secondary'
                                        };
                                        ?>
                                        <span class="badge <?php echo $badgeClass; ?>">
                                            <?php echo ucfirst($offer['status']); ?>
                                        </span>
                                        <small class="text-muted">
                                            <?php echo date('d/m/Y', strtotime($offer['created_at'])); ?>
                                        </small>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <div class="d-grid gap-2">
                                        <a href="index.php?page=car-detail&id=<?php echo $offer['car_id']; ?>" 
                                           class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i>Lihat Mobil
                                        </a>
                                        <?php if ($offer['status'] === 'accepted'): ?>
                                            <a href="<?php echo generateWhatsAppLink($offer['whatsapp_number'], 'Halo, saya tertarik dengan mobil ' . $offer['car_name'] . ' (' . $offer['brand'] . ' ' . $offer['year'] . ') dengan harga Rp ' . number_format($offer['price'], 0, ',', '.') . ' di KOKOGARAGE.'); ?>" 
                                               class="btn btn-success btn-sm" target="_blank">
                                                <i class="fab fa-whatsapp me-1"></i>Chat Penjual
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>


