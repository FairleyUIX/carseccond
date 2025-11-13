<?php
$pageTitle = 'Kelola Mobil';
include 'views/layouts/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-car me-2"></i>Kelola Mobil</h2>
            </div>
        </div>
    </div>

    <!-- Cars Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Daftar Mobil</h5>
        </div>
        <div class="card-body">
            <?php if (empty($cars)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-car text-muted mb-3" style="font-size: 4rem;"></i>
                    <h4 class="text-muted">Tidak ada mobil</h4>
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
                                <th>Penjual</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cars as $car): ?>
                                <tr>
                                    <td>
                                        <?php if ($car['primary_image']): ?>
                                            <img src="<?php echo htmlspecialchars($car['primary_image']); ?>" 
                                                 class="rounded" style="width: 50px; height: 50px; object-fit: cover;" 
                                                 alt="<?php echo htmlspecialchars($car['name']); ?>">
                                        <?php else: ?>
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                 style="width: 50px; height: 50px;">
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
                                        <strong class="text-primary">
                                            Rp <?php echo number_format($car['price'], 0, ',', '.'); ?>
                                        </strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($car['seller_name']); ?></td>
                                    <td>
                                        <?php if ($car['is_sold']): ?>
                                            <span class="badge bg-success">Terjual</span>
                                        <?php elseif ($car['is_approved']): ?>
                                            <span class="badge bg-primary">Disetujui</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <?php echo date('d/m/Y', strtotime($car['created_at'])); ?>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="index.php?page=car-detail&id=<?php echo $car['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary" title="Lihat">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if (!$car['is_approved']): ?>
                                                <a href="index.php?page=admin/approve-car&id=<?php echo $car['id']; ?>" 
                                                   class="btn btn-sm btn-outline-success" title="Setujui"
                                                   onclick="return confirm('Setujui mobil ini?')">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="index.php?page=admin/delete-car&id=<?php echo $car['id']; ?>" 
                                               class="btn btn-sm btn-outline-danger" title="Hapus"
                                               onclick="return confirm('Yakin ingin menghapus mobil ini?')">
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

<?php include 'views/layouts/footer.php'; ?>




