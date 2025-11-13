<?php
$pageTitle = 'Kelola Berita';
include 'views/layouts/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-question-circle me-2"></i>Kelola FAQ</h2>
                <a href="index.php?page=admin/add-news" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Tambah FAQ
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title"><?php echo $stats['total_news'] ?? 0; ?></h4>
                            <p class="card-text">Total FAQ</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-question-circle fa-2x"></i>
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
                            <h4 class="card-title"><?php echo $stats['published_news'] ?? 0; ?></h4>
                            <p class="card-text">Dipublikasi</p>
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
                            <h4 class="card-title"><?php echo $stats['draft_news'] ?? 0; ?></h4>
                            <p class="card-text">Draft</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-edit fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- News List -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Daftar FAQ</h5>
        </div>
        <div class="card-body">
            <?php if (empty($news)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-question-circle text-muted mb-3" style="font-size: 4rem;"></i>
                    <h4 class="text-muted">Belum ada FAQ</h4>
                    <p class="text-muted">Mulai buat FAQ pertama Anda</p>
                    <a href="index.php?page=admin/add-news" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah FAQ Pertama
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($news as $article): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($article['title']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($article['author_name']); ?></td>
                                    <td>
                                        <?php if ($article['is_published']): ?>
                                            <span class="badge bg-success">Dipublikasi</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">Draft</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <?php echo date('d/m/Y H:i', strtotime($article['created_at'])); ?>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="index.php?page=admin/edit-news&id=<?php echo $article['id']; ?>" 
                                               class="btn btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="index.php?page=admin/delete-news&id=<?php echo $article['id']; ?>" 
                                               class="btn btn-outline-danger" title="Hapus"
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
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
