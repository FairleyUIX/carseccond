<?php
$pageTitle = 'Kelola Penawaran';
include 'views/layouts/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2><i class="fas fa-handshake me-2"></i>Kelola Penawaran</h2>
            <p class="text-muted">Kelola semua penawaran dari pembeli</p>
        </div>
    </div>

    <!-- Offers Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Daftar Penawaran</h5>
        </div>
        <div class="card-body">
            <?php if (empty($offers)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-handshake text-muted mb-3" style="font-size: 4rem;"></i>
                    <h4 class="text-muted">Tidak ada penawaran</h4>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Mobil</th>
                                <th>Pembeli</th>
                                <th>Penjual</th>
                                <th>Pesan</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($offers as $offer): ?>
                                <tr>
                                    <td><?php echo $offer['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($offer['car_name']); ?></strong>
                                        <br>
                                        <small class="text-muted">
                                            <?php echo htmlspecialchars($offer['brand']); ?> • 
                                            Rp <?php echo number_format($offer['price'], 0, ',', '.'); ?>
                                        </small>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($offer['buyer_name']); ?></strong>
                                        <br>
                                        <small class="text-muted"><?php echo htmlspecialchars($offer['buyer_phone']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($offer['seller_name']); ?></td>
                                    <td>
                                        <div style="max-width: 200px;">
                                            <?php echo htmlspecialchars(substr($offer['message'], 0, 100)); ?>
                                            <?php if (strlen($offer['message']) > 100): ?>...<?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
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
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <?php echo date('d/m/Y H:i', strtotime($offer['created_at'])); ?>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                                    data-bs-toggle="modal" data-bs-target="#offerModal<?php echo $offer['id']; ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                                        data-bs-toggle="dropdown">
                                                    <i class="fas fa-cog"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item" href="#" 
                                                           onclick="updateOfferStatus(<?php echo $offer['id']; ?>, 'accepted')">
                                                            <i class="fas fa-check text-success me-2"></i>Terima
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="#" 
                                                           onclick="updateOfferStatus(<?php echo $offer['id']; ?>, 'rejected')">
                                                            <i class="fas fa-times text-danger me-2"></i>Tolak
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="#" 
                                                           onclick="updateOfferStatus(<?php echo $offer['id']; ?>, 'completed')">
                                                            <i class="fas fa-handshake text-info me-2"></i>Selesai
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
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

<!-- Offer Detail Modals -->
<?php foreach ($offers as $offer): ?>
<div class="modal fade" id="offerModal<?php echo $offer['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Penawaran #<?php echo $offer['id']; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Informasi Mobil</h6>
                        <p><strong>Nama:</strong> <?php echo htmlspecialchars($offer['car_name']); ?></p>
                        <p><strong>Brand:</strong> <?php echo htmlspecialchars($offer['brand']); ?></p>
                        <p><strong>Harga:</strong> Rp <?php echo number_format($offer['price'], 0, ',', '.'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Informasi Pembeli</h6>
                        <p><strong>Nama:</strong> <?php echo htmlspecialchars($offer['buyer_name']); ?></p>
                        <p><strong>Telepon:</strong> <?php echo htmlspecialchars($offer['buyer_phone']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($offer['buyer_email']); ?></p>
                    </div>
                </div>
                <hr>
                <h6>Pesan Penawaran</h6>
                <p><?php echo nl2br(htmlspecialchars($offer['message'])); ?></p>
                <hr>
                <h6>Status</h6>
                <span class="badge <?php echo $badgeClass; ?> fs-6">
                    <?php echo ucfirst($offer['status']); ?>
                </span>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<script>
function updateOfferStatus(offerId, status) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'index.php?page=admin/update-offer-status';
    
    const idInput = document.createElement('input');
    idInput.type = 'hidden';
    idInput.name = 'id';
    idInput.value = offerId;
    
    const statusInput = document.createElement('input');
    statusInput.type = 'hidden';
    statusInput.name = 'status';
    statusInput.value = status;
    
    form.appendChild(idInput);
    form.appendChild(statusInput);
    document.body.appendChild(form);
    form.submit();
}
</script>

<?php include 'views/layouts/footer.php'; ?>





