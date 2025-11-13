<?php
$pageTitle = 'Admin Dashboard';
include 'views/layouts/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
            </h2>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title"><?php echo $stats['total_cars'] ?? 0; ?></h4>
                            <p class="card-text">Total Mobil</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-car fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title"><?php echo $stats['approved_cars'] ?? 0; ?></h4>
                            <p class="card-text">Disetujui</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title"><?php echo $stats['pending_cars'] ?? 0; ?></h4>
                            <p class="card-text">Menunggu</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title"><?php echo $stats['sold_cars'] ?? 0; ?></h4>
                            <p class="card-text">Terjual</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-handshake fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Cars -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-clock me-2"></i>Mobil Menunggu Persetujuan
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($pendingCars)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle text-success mb-3" style="font-size: 3rem;"></i>
                            <h5 class="text-muted">Tidak ada mobil yang menunggu persetujuan</h5>
                            <p class="text-muted">Semua iklan mobil sudah diproses</p>
                        </div>
                    <?php else: ?>
                        <div class="row g-4">
                            <?php foreach ($pendingCars as $car): ?>
                                <div class="col-lg-6">
                                    <div class="card border-warning">
                                        <div class="row g-0">
                                            <div class="col-md-4">
                                                <?php if ($car['primary_image']): ?>
                                                    <img src="<?php echo htmlspecialchars($car['primary_image']); ?>" 
                                                         class="img-fluid rounded-start h-100" style="object-fit: cover;" 
                                                         alt="<?php echo htmlspecialchars($car['name']); ?>">
                                                <?php else: ?>
                                                    <div class="bg-light d-flex align-items-center justify-content-center h-100">
                                                        <i class="fas fa-car text-muted" style="font-size: 2rem;"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="card-body">
                                                    <h6 class="card-title"><?php echo htmlspecialchars($car['name']); ?></h6>
                                                    <p class="card-text small text-muted">
                                                        <i class="fas fa-tag me-1"></i><?php echo htmlspecialchars($car['brand']); ?> • 
                                                        <i class="fas fa-calendar me-1"></i><?php echo $car['year']; ?><br>
                                                        <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($car['seller_name']); ?><br>
                                                        <i class="fas fa-clock me-1"></i><?php echo date('d/m/Y H:i', strtotime($car['created_at'])); ?>
                                                    </p>
                                                    <h6 class="text-primary mb-2">
                                                        Rp <?php echo number_format($car['price'], 0, ',', '.'); ?>
                                                    </h6>
                                                    <div class="d-flex gap-2">
                                                        <a href="index.php?page=car-detail&id=<?php echo $car['id']; ?>" 
                                                           class="btn btn-outline-primary btn-sm">
                                                            <i class="fas fa-eye me-1"></i>Lihat Detail
                                                        </a>
                                                        <a href="index.php?page=car-approve&id=<?php echo $car['id']; ?>" 
                                                           class="btn btn-success btn-sm"
                                                           onclick="return confirm('Setujui iklan mobil ini?')">
                                                            <i class="fas fa-check me-1"></i>Setujui
                                                        </a>
                                                        <a href="index.php?page=car-reject&id=<?php echo $car['id']; ?>" 
                                                           class="btn btn-danger btn-sm"
                                                           onclick="return confirm('Tolak iklan mobil ini?')">
                                                            <i class="fas fa-times me-1"></i>Tolak
                                                        </a>
                                                    </div>
                                                </div>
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
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>