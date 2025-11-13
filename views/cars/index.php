<?php
require_once 'utils/phone_utils.php';
$pageTitle = 'Beranda';
include 'views/layouts/header.php';

// Ensure $cars is defined and available to the view.
// If controller didn't provide $cars, try to load models/Car.php and fetch common list methods.
// This prevents the page from showing empty listings when $cars is not set.
if (!isset($cars) || !is_array($cars)) {
    $cars = [];
    $carModelPath = __DIR__ . '/../../models/Car.php';
    if (file_exists($carModelPath)) {
        require_once $carModelPath;
        if (class_exists('Car')) {
            $carModel = new Car();
            if (method_exists($carModel, 'getAll')) {
                $cars = $carModel->getAll();
            } elseif (method_exists($carModel, 'getList')) {
                $cars = $carModel->getList();
            } elseif (method_exists($carModel, 'getAllPublished')) {
                $cars = $carModel->getAllPublished();
            } elseif (method_exists($carModel, 'getAvailable')) {
                $cars = $carModel->getAvailable();
            }
            if (!is_array($cars)) {
                $cars = [];
            }
        }
    }
}
?>

<!-- Hero Section -->
<section class="hero-section bg-primary text-white">
<img src="assets/images/banner-seres.png" alt="KOKOGARAGE Banner" class="img-fluid">
</section>

<!-- Search Section -->
<section class="py-4 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <form method="GET" class="row g-3">
                    <!-- Row 1: Search and Basic Filters -->
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control form-control-lg" 
                               placeholder="Cari mobil..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                    </div>
                    <div class="col-md-2">
                        <select name="brand" class="form-select form-select-lg">
                            <option value="">Semua Brand</option>
                            <?php 
                                $allBrands = [
                                    'Toyota','Daihatsu','Honda','Mitsubishi','Suzuki','Nissan','Isuzu','Hino','Mazda','Subaru','Lexus','Infiniti','Datsun',
                                    'Hyundai','Kia','SsangYong','BYD','Wuling','Chery','Geely','Great Wall','Haval','Tank','Ora','Denza','Aion','Neta','Jetour','Jaecoo','BAIC','DFSK','Seres','Exeed','Lynk & Co',
                                    'Mercedes-Benz','BMW','Audi','Volkswagen','Porsche','Mini','Peugeot','Citroën','Renault','Volvo','Polestar','Scania',
                                    'Ferrari','Lamborghini','Maserati','Fiat','Alfa Romeo','Iveco','Bentley','Rolls-Royce','Aston Martin','Jaguar','Land Rover','McLaren','Lotus',
                                    'Ford','Chevrolet','Dodge','Chrysler','Jeep','Tesla','GMC','Lincoln','Cadillac','VinFast',
                                    'Esemka','Fin Komodo','Timor','AMMDes','Tawon','Maleo','Perkasa','Marlip'
                                ];
                                foreach ($allBrands as $__b) {
                                    $__sel = (($_GET['brand'] ?? '') === $__b) ? 'selected' : '';
                                    echo '<option value="' . htmlspecialchars($__b) . '" ' . $__sel . '>' . htmlspecialchars($__b) . '</option>';
                                }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="year" class="form-select form-select-lg">
                            <option value="">Semua Tahun</option>
                            <?php for ($year = date('Y'); $year >= 1990; $year--): ?>
                                <option value="<?php echo $year; ?>" 
                                        <?php echo ($_GET['year'] ?? '') == $year ? 'selected' : ''; ?>>
                                    <?php echo $year; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="car_type" class="form-select form-select-lg">
                            <option value="">Semua Jenis</option>
                            <option value="Sedan" <?php echo ($_GET['car_type'] ?? '') === 'Sedan' ? 'selected' : ''; ?>>Sedan</option>
                            <option value="SUV" <?php echo ($_GET['car_type'] ?? '') === 'SUV' ? 'selected' : ''; ?>>SUV</option>
                            <option value="Hatchback" <?php echo ($_GET['car_type'] ?? '') === 'Hatchback' ? 'selected' : ''; ?>>Hatchback</option>
                            <option value="MPV" <?php echo ($_GET['car_type'] ?? '') === 'MPV' ? 'selected' : ''; ?>>MPV</option>
                            <option value="Pickup" <?php echo ($_GET['car_type'] ?? '') === 'Pickup' ? 'selected' : ''; ?>>Pickup</option>
                            <option value="Truck" <?php echo ($_GET['car_type'] ?? '') === 'Truck' ? 'selected' : ''; ?>>Truck</option>
                            <option value="Sport" <?php echo ($_GET['car_type'] ?? '') === 'Sport' ? 'selected' : ''; ?>>Sport</option>
                            <option value="Convertible" <?php echo ($_GET['car_type'] ?? '') === 'Convertible' ? 'selected' : ''; ?>>Convertible</option>
                            <option value="Wagon" <?php echo ($_GET['car_type'] ?? '') === 'Wagon' ? 'selected' : ''; ?>>Wagon</option>
                            <option value="Coupe" <?php echo ($_GET['car_type'] ?? '') === 'Coupe' ? 'selected' : ''; ?>>Coupe</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="fuel_type" class="form-select form-select-lg">
                            <option value="">Semua Bahan Bakar</option>
                            <option value="Bensin" <?php echo ($_GET['fuel_type'] ?? '') === 'Bensin' ? 'selected' : ''; ?>>Bensin</option>
                            <option value="Solar" <?php echo ($_GET['fuel_type'] ?? '') === 'Solar' ? 'selected' : ''; ?>>Solar</option>
                            <option value="Listrik" <?php echo ($_GET['fuel_type'] ?? '') === 'Listrik' ? 'selected' : ''; ?>>Listrik</option>
                            <option value="Hybird" <?php echo ($_GET['fuel_type'] ?? '') === 'Hybird' ? 'selected' : ''; ?>>Hybird</option>
                        </select>
                    </div>
                    
                    <!-- Row 2: Price, Mileage, Transmission, Drive Type Filters -->
                    <div class="col-md-3">
                        <input type="number" name="min_price" class="form-control form-control-lg" 
                               placeholder="Harga Min (Rp)" value="<?php echo htmlspecialchars($_GET['min_price'] ?? ''); ?>">
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="max_price" class="form-control form-control-lg" 
                               placeholder="Harga Max (Rp)" value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>">
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="min_mileage" class="form-control form-control-lg" 
                               placeholder="KM Min" value="<?php echo htmlspecialchars($_GET['min_mileage'] ?? ''); ?>">
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="max_mileage" class="form-control form-control-lg" 
                               placeholder="KM Max" value="<?php echo htmlspecialchars($_GET['max_mileage'] ?? ''); ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="transmission" class="form-select form-select-lg">
                            <option value="">Semua Transmisi</option>
                            <option value="Manual" <?php echo ($_GET['transmission'] ?? '') === 'Manual' ? 'selected' : ''; ?>>Manual</option>
                            <option value="Otomatis" <?php echo ($_GET['transmission'] ?? '') === 'Otomatis' ? 'selected' : ''; ?>>Otomatis</option>
                            <option value="CVT" <?php echo ($_GET['transmission'] ?? '') === 'CVT' ? 'selected' : ''; ?>>CVT</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="drive_type" class="form-select form-select-lg">
                            <option value="">Semua Penggerak</option>
                            <option value="FWD" <?php echo ($_GET['drive_type'] ?? '') === 'FWD' ? 'selected' : ''; ?>>FWD</option>
                            <option value="RWD" <?php echo ($_GET['drive_type'] ?? '') === 'RWD' ? 'selected' : ''; ?>>RWD</option>
                            <option value="AWD" <?php echo ($_GET['drive_type'] ?? '') === 'AWD' ? 'selected' : ''; ?>>AWD</option>
                            <option value="4WD" <?php echo ($_GET['drive_type'] ?? '') === '4WD' ? 'selected' : ''; ?>>4WD</option>
                        </select>
                    </div>
                    <!-- Submit Button moved to bottom -->
                    <div class="col-12 mt-2">
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-search me-2"></i>Cari Mobil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Brand Recommendations -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Brand Rekomendasi Untuk Anda</h2>
        <div class="row g-4">
            <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                <a href="index.php?brand=BMW" class="text-decoration-none text-dark">
                    <div class="brand-card text-center p-3 border rounded">
                        <img src="assets/images/brands/bmw.png" alt="BMW" class="brand-logo mb-2">
                        <h6>BMW</h6>
                    </div>
                </a>
            </div>
            <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                <a href="index.php?brand=Honda" class="text-decoration-none text-dark">
                    <div class="brand-card text-center p-3 border rounded">
                        <img src="assets/images/brands/honda.png" alt="Honda" class="brand-logo mb-2">
                        <h6>Honda</h6>
                    </div>
                </a>
            </div>
            <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                <a href="index.php?brand=Toyota" class="text-decoration-none text-dark">
                    <div class="brand-card text-center p-3 border rounded">
                        <img src="assets/images/brands/toyota.png" alt="Toyota" class="brand-logo mb-2">
                        <h6>Toyota</h6>
                    </div>
                </a>
            </div>
            <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                <a href="index.php?brand=Mercedes-Benz" class="text-decoration-none text-dark">
                    <div class="brand-card text-center p-3 border rounded">
                        <img src="assets/images/brands/mercedes.png" alt="Mercedes-Benz" class="brand-logo mb-2">
                        <h6>Mercedes</h6>
                    </div>
                </a>
            </div>
            <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                <a href="index.php?brand=Mazda" class="text-decoration-none text-dark">
                    <div class="brand-card text-center p-3 border rounded">
                        <img src="assets/images/brands/mazda.png" alt="Mazda" class="brand-logo mb-2">
                        <h6>Mazda</h6>
                    </div>
                </a>
            </div>
            <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                <a href="index.php?brand=Volkswagen" class="text-decoration-none text-dark">
                    <div class="brand-card text-center p-3 border rounded">
                        <img src="assets/images/brands/volkswagen.png" alt="Volkswagen" class="brand-logo mb-2">
                        <h6>Volkswagen</h6>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Car Listings -->
<section id="cars" class="py-5 bg-light">
    <div class="container">

        <!-- Location Controls and Map -->
        <div class="mb-3 d-flex align-items-center gap-2">
            <button id="detectLocationBtn" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-location-arrow me-1"></i>Gunakan Lokasi Saya
            </button>
            <small class="text-muted" id="locationStatus"></small>
        </div>
        <div id="osmMap" style="height: 360px; border-radius: 8px; overflow: hidden;" class="mb-4"></div>

        <h2 class="text-center mb-4">Rekomendasi Disekitar Anda</h2>

        <?php if (!empty($_GET['origin_lat']) && !empty($_GET['origin_lon'])): ?>
            <div class="alert alert-info d-flex align-items-center" role="alert">
                <i class="fas fa-location-dot me-2"></i>
                <div>Ditampilkan berdasarkan lokasi Anda (terdekat terlebih dahulu).</div>
            </div>
        <?php endif; ?>

        <?php 
        // Replace previous unconditional exclusion of 'new' cars with optional behavior.
        // Do not filter out 'new' cars by default (was causing all listings to disappear when all rows marked 'new').
        // If you still want to exclude new cars, use ?exclude_new=1 in the URL.
        if (!empty($_GET['exclude_new'])) {
            $filteredCars = array_filter($cars, function($car) {
                return ($car['car_condition'] ?? 'second_hand') !== 'new';
            });
        } else {
            $filteredCars = $cars;
        }
        ?>
        <?php if (empty($filteredCars)): ?>
            <div class="text-center py-5">
                <i class="fas fa-car text-muted mb-3" style="font-size: 4rem;"></i>
                <h4 class="text-muted">Tidak ada mobil ditemukan</h4>
                <p class="text-muted">Coba ubah kriteria pencarian Anda</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($filteredCars as $car): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 shadow-sm">
                            <?php if ($car['primary_image']): ?>
                                <img src="<?php echo htmlspecialchars($car['primary_image']); ?>" 
                                     class="card-img-top" style="height: 200px; object-fit: cover;" 
                                     alt="<?php echo htmlspecialchars($car['name']); ?>">
                            <?php else: ?>
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                     style="height: 200px;">
                                    <i class="fas fa-car text-muted" style="font-size: 3rem;"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo htmlspecialchars($car['name']); ?></h5>
                                <p class="card-text text-muted">
                                    <i class="fas fa-tag me-1"></i><?php echo htmlspecialchars($car['brand']); ?> • 
                                    <i class="fas fa-calendar me-1"></i><?php echo $car['year']; ?> •
                                    <i class="fas fa-car me-1"></i><?php echo htmlspecialchars($car['car_type'] ?? 'Sedan'); ?>
                                </p>
                                <p class="card-text text-muted small d-flex align-items-center flex-wrap gap-2">
                                    <span>
                                        <i class="fas fa-gas-pump me-1"></i><?php echo htmlspecialchars($car['fuel_type'] ?? 'Bensin'); ?>
                                    </span>
                                    <span>•</span>
                                    <span class="d-inline-flex align-items-center">
                                        <i class="fas fa-tachometer-alt me-1"></i><?php echo number_format($car['mileage'] ?? 0); ?> KM
                                    </span>
                                    <?php if ((int)($car['installment_available'] ?? 0) === 1 && (int)($car['installment_tenor'] ?? 0) > 0): ?>
                                        <span class="d-inline-flex align-items-center ms-1">
                                            <span>•</span>
                                            <span class="ms-1"><i class="fas fa-credit-card me-1"></i><?php echo (int)$car['installment_tenor']; ?> bln</span>
                                        </span>
                                    <?php endif; ?>
                                </p>
                                <p class="card-text flex-grow-1">
                                    <?php echo htmlspecialchars(substr($car['description'], 0, 100)) . '...'; ?>
                                </p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h4 class="text-primary mb-0">
                                            Rp <?php echo number_format($car['price'], 0, ',', '.'); ?>
                                        </h4>
                                        <small class="text-muted"><?php echo htmlspecialchars($car['seller_name']); ?></small>
                                    </div>
                                    
                                    <?php // Kredit info dipadatkan di baris kilometer di atas ?>
                                    
                                    <div class="d-grid gap-2">
                                        <a href="index.php?page=car-detail&id=<?php echo $car['id']; ?>" 
                                           class="btn btn-outline-primary">Lihat Detail</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php
                $currPage = isset($_GET['page_num']) ? (int)$_GET['page_num'] : 1;
                $currPage = max(1, $currPage);
                $queryParams = $_GET;
                $buildUrl = function($page) use ($queryParams) {
                    $queryParams['page_num'] = $page;
                    return 'index.php?' . http_build_query($queryParams);
                };
            ?>
            <?php if (!empty($totalPages) && $totalPages > 1): ?>
                <nav aria-label="Car pagination" class="mt-5">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?php echo $currPage <= 1 ? 'disabled' : ''; ?>">
                            <a class="page-link" href="<?php echo $currPage <= 1 ? '#' : $buildUrl($currPage - 1); ?>" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                        <?php
                            $start = max(1, $currPage - 2);
                            $end = min($totalPages, $currPage + 2);
                            for ($p = $start; $p <= $end; $p++):
                        ?>
                            <li class="page-item <?php echo $p === $currPage ? 'active' : ''; ?>">
                                <a class="page-link" href="<?php echo $buildUrl($p); ?>"><?php echo $p; ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?php echo $currPage >= $totalPages ? 'disabled' : ''; ?>">
                            <a class="page-link" href="<?php echo $currPage >= $totalPages ? '#' : $buildUrl($currPage + 1); ?>" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>


<!-- FAQ Section -->
<?php
require_once 'models/News.php';
$newsModel = new News();
$faqs = $newsModel->getAllPublished(6); // Get latest 6 published FAQs
?>
<?php if (!empty($faqs)): ?>
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">FAQ - Pertanyaan yang Sering Diajukan</h2>
        <div class="row g-4">
            <?php foreach ($faqs as $index => $faq): ?>
                <?php 
                // Alternating placement: even index = left, odd index = right
                $isLeft = ($index % 2 == 0);
                $colClass = $isLeft ? 'col-lg-6 col-md-12' : 'col-lg-6 col-md-12';
                $cardClass = $isLeft ? 'card h-100 shadow-sm' : 'card h-100 shadow-sm';
                $headerClass = $isLeft ? 'card-header bg-primary text-white' : 'card-header bg-success text-white';
                $iconClass = $isLeft ? 'fas fa-question-circle me-2' : 'fas fa-lightbulb me-2';
                ?>
                <div class="<?php echo $colClass; ?>">
                    <div class="<?php echo $cardClass; ?>">
                        <div class="<?php echo $headerClass; ?>">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-decoration-none text-white w-100 text-start" 
                                        type="button" data-bs-toggle="collapse" 
                                        data-bs-target="#faq<?php echo $faq['id']; ?>" 
                                        aria-expanded="false" aria-controls="faq<?php echo $faq['id']; ?>">
                                    <i class="<?php echo $iconClass; ?>"></i>
                                    <?php echo htmlspecialchars($faq['title']); ?>
                                    <i class="fas fa-chevron-down float-end"></i>
                                </button>
                            </h5>
                        </div>
                        <div class="collapse" id="faq<?php echo $faq['id']; ?>">
                            <div class="card-body">
                                <p class="card-text"><?php echo nl2br(htmlspecialchars($faq['content'])); ?></p>
                                <small class="text-muted">
                                    <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($faq['author_name']); ?> • 
                                    <i class="fas fa-calendar me-1"></i><?php echo date('d/m/Y', strtotime($faq['created_at'])); ?>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include 'views/layouts/footer.php'; ?>
<script>
// Leaflet map init
(function(){
    const mapEl = document.getElementById('osmMap');
    if (!mapEl) return;
    const map = L.map('osmMap');
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    // Try center to user location if provided in URL or via geolocation
    const url = new URL(window.location.href);
    const urlLat = parseFloat(url.searchParams.get('origin_lat'));
    const urlLon = parseFloat(url.searchParams.get('origin_lon'));
    if (!isNaN(urlLat) && !isNaN(urlLon)) {
        map.setView([urlLat, urlLon], 12);
        L.marker([urlLat, urlLon]).addTo(map).bindPopup('Lokasi Anda');
    } else {
        map.setView([-6.200, 106.816], 11); // Default Jakarta
    }

    // Add car markers (if lat/lon available)
    const cars = <?php echo json_encode($cars ?? []); ?>;
    cars.forEach(function(car){
        if (car.latitude && car.longitude) {
            const m = L.marker([parseFloat(car.latitude), parseFloat(car.longitude)]).addTo(map);
            const name = (car.name || '').toString();
            const price = new Intl.NumberFormat('id-ID').format(car.price || 0);
            const brand = (car.brand || '').toString();
            const html = `<strong>${name}</strong><br/>${brand} • Rp ${price}<br/><a href="index.php?page=car-detail&id=${car.id}">Lihat</a>`;
            m.bindPopup(html);
        }
    });

    // Detect location button
    const btn = document.getElementById('detectLocationBtn');
    const status = document.getElementById('locationStatus');
    btn?.addEventListener('click', function(e){
        e.preventDefault();
        if (!navigator.geolocation) {
            status.textContent = 'Geolocation tidak didukung oleh browser.';
            return;
        }
        status.textContent = 'Meminta izin lokasi...';
        navigator.geolocation.getCurrentPosition(function(pos){
            const lat = pos.coords.latitude.toFixed(6);
            const lon = pos.coords.longitude.toFixed(6);
            map.setView([lat, lon], 12);
            L.marker([lat, lon]).addTo(map).bindPopup('Lokasi Anda').openPopup();
            status.textContent = 'Lokasi terdeteksi. Menyusun ulang berdasarkan terdekat...';
            const u = new URL(window.location.href);
            u.searchParams.set('origin_lat', lat);
            u.searchParams.set('origin_lon', lon);
            window.location.href = u.toString();
        }, function(err){
            status.textContent = 'Izin lokasi ditolak atau gagal.';
            Swal.fire('Lokasi diperlukan', 'Aktifkan lokasi agar kami bisa menampilkan mobil terdekat.', 'warning');
        }, { enableHighAccuracy: true, timeout: 10000 });
    });
})();
</script>
