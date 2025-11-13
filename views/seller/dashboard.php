<?php
$pageTitle = 'Seller Dashboard';
include 'views/layouts/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2><i class="fas fa-tachometer-alt me-2"></i>Seller Dashboard</h2>
            <p class="text-muted">Kelola mobil yang Anda jual</p>
            
            <!-- Success/Error Messages -->
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success_message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error_message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error_message']); ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-5">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4><?php echo count($cars); ?></h4>
                            <p class="mb-0">Total Mobil</p>
                        </div>
                        <i class="fas fa-car fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4><?php echo count(array_filter($cars, function($car) { return $car['is_approved'] == 1; })); ?></h4>
                            <p class="mb-0">Disetujui</p>
                        </div>
                        <i class="fas fa-check-circle fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4><?php echo count(array_filter($cars, function($car) { return $car['is_approved'] == 0; })); ?></h4>
                            <p class="mb-0">Menunggu Persetujuan</p>
                        </div>
                        <i class="fas fa-clock fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4><?php echo count(array_filter($cars, function($car) { return $car['is_sold'] == 1; })); ?></h4>
                            <p class="mb-0">Terjual</p>
                        </div>
                        <i class="fas fa-handshake fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="index.php?page=seller/add-car" class="btn btn-outline-primary w-100">
                                <i class="fas fa-plus me-2"></i>Tambah Mobil
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="index.php?page=seller/offers" class="btn btn-outline-success w-100">
                                <i class="fas fa-handshake me-2"></i>Kelola Penawaran
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="index.php?page=cars" class="btn btn-outline-info w-100">
                                <i class="fas fa-eye me-2"></i>Lihat Semua Mobil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- My Cars -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-car me-2"></i>Mobil Saya</h5>
                    <a href="index.php?page=seller/add-car" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i>Tambah Mobil
                    </a>
                </div>
                <div class="card-body">
                    <?php if (empty($cars)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-car fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum ada mobil</h5>
                            <p class="text-muted">Mulai jual mobil Anda dengan menambahkan mobil pertama</p>
                            <a href="index.php?page=seller/add-car" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Tambah Mobil Pertama
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Gambar</th>
                                        <th>Nama Mobil</th>
                                        <th>Brand</th>
                                        <th>Tahun</th>
                                        <th>Harga</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cars as $car): ?>
                                        <tr>
                                            <td>
                                                <?php if (!empty($car['primary_image'])): ?>
                                                    <img src="<?php echo htmlspecialchars($car['primary_image']); ?>" 
                                                         alt="<?php echo htmlspecialchars($car['name']); ?>" 
                                                         class="img-thumbnail" style="width: 60px; height: 45px; object-fit: cover;">
                                                <?php else: ?>
                                                    <div class="bg-light d-flex align-items-center justify-content-center" 
                                                         style="width: 60px; height: 45px;">
                                                        <i class="fas fa-car text-muted"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($car['name']); ?></strong>
                                            </td>
                                            <td><?php echo htmlspecialchars($car['brand']); ?></td>
                                            <td><?php echo $car['year']; ?></td>
                                            <td>
                                                <strong class="text-success">
                                                    Rp <?php echo number_format($car['price'], 0, ',', '.'); ?>
                                                </strong>
                                            </td>
                                            <td>
                                                <?php if ($car['is_sold']): ?>
                                                    <span class="badge bg-success">Terjual</span>
                                                <?php elseif ($car['is_approved']): ?>
                                                    <span class="badge bg-primary">Aktif</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning">Pending</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="index.php?page=cars/show&id=<?php echo $car['id']; ?>" 
                                                       class="btn btn-outline-info" title="Lihat">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <?php if (!$car['is_sold']): ?>
                                                        <a href="index.php?page=seller/edit-car&id=<?php echo $car['id']; ?>" 
                                                           class="btn btn-outline-warning" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href="index.php?page=seller/mark-sold&id=<?php echo $car['id']; ?>" 
                                                           class="btn btn-outline-success" title="Tandai Terjual"
                                                           onclick="return confirm('Apakah Anda yakin ingin menandai mobil ini sebagai terjual?')">
                                                            <i class="fas fa-check"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    <a href="index.php?page=seller/delete-car&id=<?php echo $car['id']; ?>" 
                                                       class="btn btn-outline-danger" title="Hapus"
                                                       onclick="return confirm('Apakah Anda yakin ingin menghapus mobil ini? Tindakan ini tidak dapat dibatalkan.')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
