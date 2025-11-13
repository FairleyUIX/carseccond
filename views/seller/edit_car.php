<?php
$pageTitle = 'Edit Mobil';
include 'views/layouts/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Mobil</h4>
                </div>
                <div class="card-body p-4">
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
                    <form action="index.php?page=seller/edit-car-action" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $car['id']; ?>">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nama Mobil <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?php echo htmlspecialchars($car['name']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="brand" class="form-label">Brand <span class="text-danger">*</span></label>
                                <select class="form-select" id="brand" name="brand" required>
                                    <option value="">Pilih Brand</option>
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
                                            $selected = ($car['brand'] === $__b) ? 'selected' : '';
                                            echo '<option value="' . htmlspecialchars($__b) . '" ' . $selected . '>' . htmlspecialchars($__b) . '</option>';
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="year" class="form-label">Tahun <span class="text-danger">*</span></label>
                                <select class="form-select" id="year" name="year" required>
                                    <option value="">Pilih Tahun</option>
                                    <?php for ($year = date('Y'); $year >= 1990; $year--): ?>
                                        <option value="<?php echo $year; ?>" 
                                                <?php echo $car['year'] == $year ? 'selected' : ''; ?>>
                                            <?php echo $year; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="price" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="price" name="price" 
                                       value="<?php echo $car['price']; ?>" min="0" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="fuel_type" class="form-label">Jenis Bahan Bakar <span class="text-danger">*</span></label>
                                <select class="form-select" id="fuel_type" name="fuel_type" required>
                                    <option value="">Pilih Bahan Bakar</option>
                                    <option value="Bensin" <?php echo ($car['fuel_type'] ?? '') === 'Bensin' ? 'selected' : ''; ?>>Bensin</option>
                                    <option value="Solar" <?php echo ($car['fuel_type'] ?? '') === 'Solar' ? 'selected' : ''; ?>>Solar</option>
                                    <option value="Listrik" <?php echo ($car['fuel_type'] ?? '') === 'Listrik' ? 'selected' : ''; ?>>Listrik</option>
                                    <option value="Hybird" <?php echo ($car['fuel_type'] ?? '') === 'Hybird' ? 'selected' : ''; ?>>Hybird</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="mileage" class="form-label">Kilometer <span class="text-danger">*</span></label>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="number" class="form-control" id="mileage" name="mileage" 
                                           value="<?php echo $car['mileage'] ?? 0; ?>" min="0" required>
                                    <div class="form-check form-check-inline" style="white-space: nowrap;">
                                        <input class="form-check-input" type="checkbox" id="installment_available" name="installment_available" value="1"
                                               <?php echo ($car['installment_available'] ?? false) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="installment_available">Kredit</label>
                                    </div>
                                </div>
                                <div id="tenor_container" class="mt-2" style="display: <?php echo ($car['installment_available'] ?? false) ? 'block' : 'none'; ?>;">
                                    <select class="form-select form-select-sm w-auto" id="installment_tenor" name="installment_tenor">
                                        <option value="">Tenor</option>
                                        <option value="12" <?php echo ($car['installment_tenor'] ?? '') == 12 ? 'selected' : ''; ?>>12 Bulan</option>
                                        <option value="24" <?php echo ($car['installment_tenor'] ?? '') == 24 ? 'selected' : ''; ?>>24 Bulan</option>
                                        <option value="36" <?php echo ($car['installment_tenor'] ?? '') == 36 ? 'selected' : ''; ?>>36 Bulan</option>
                                        <option value="48" <?php echo ($car['installment_tenor'] ?? '') == 48 ? 'selected' : ''; ?>>48 Bulan</option>
                                        <option value="60" <?php echo ($car['installment_tenor'] ?? '') == 60 ? 'selected' : ''; ?>>60 Bulan</option>
                                    </select>
                                    <div class="small text-muted mt-1" id="installment_preview" style="display: none;">
                                        <i class="fas fa-credit-card me-1"></i><span id="monthly_amount">Rp 0</span>/bulan
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="car_type" class="form-label">Jenis Mobil <span class="text-danger">*</span></label>
                                <select class="form-select" id="car_type" name="car_type" required>
                                    <option value="">Pilih Jenis Mobil</option>
                                    <option value="Sedan" <?php echo ($car['car_type'] ?? '') === 'Sedan' ? 'selected' : ''; ?>>Sedan</option>
                                    <option value="SUV" <?php echo ($car['car_type'] ?? '') === 'SUV' ? 'selected' : ''; ?>>SUV</option>
                                    <option value="Hatchback" <?php echo ($car['car_type'] ?? '') === 'Hatchback' ? 'selected' : ''; ?>>Hatchback</option>
                                    <option value="MPV" <?php echo ($car['car_type'] ?? '') === 'MPV' ? 'selected' : ''; ?>>MPV</option>
                                    <option value="Pickup" <?php echo ($car['car_type'] ?? '') === 'Pickup' ? 'selected' : ''; ?>>Pickup</option>
                                    <option value="Truck" <?php echo ($car['car_type'] ?? '') === 'Truck' ? 'selected' : ''; ?>>Truck</option>
                                    <option value="Sport" <?php echo ($car['car_type'] ?? '') === 'Sport' ? 'selected' : ''; ?>>Sport</option>
                                    <option value="Convertible" <?php echo ($car['car_type'] ?? '') === 'Convertible' ? 'selected' : ''; ?>>Convertible</option>
                                    <option value="Wagon" <?php echo ($car['car_type'] ?? '') === 'Wagon' ? 'selected' : ''; ?>>Wagon</option>
                                    <option value="Coupe" <?php echo ($car['car_type'] ?? '') === 'Coupe' ? 'selected' : ''; ?>>Coupe</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="car_condition" class="form-label">Kondisi Mobil <span class="text-danger">*</span></label>
                                <select class="form-select" id="car_condition" name="car_condition" required>
                                    <option value="second_hand" <?php echo ($car['car_condition'] ?? 'second_hand') === 'second_hand' ? 'selected' : ''; ?>>Bekas (Second Hand)</option>
                                    <option value="new" <?php echo ($car['car_condition'] ?? '') === 'new' ? 'selected' : ''; ?>>Baru (New)</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="transmission" class="form-label">Transmisi <span class="text-danger">*</span></label>
                                <select class="form-select" id="transmission" name="transmission" required>
                                    <option value="">Pilih Transmisi</option>
                                    <option value="Manual" <?php echo ($car['transmission'] ?? '') === 'Manual' ? 'selected' : ''; ?>>Manual</option>
                                    <option value="Otomatis" <?php echo ($car['transmission'] ?? '') === 'Otomatis' ? 'selected' : ''; ?>>Otomatis</option>
                                    <option value="CVT" <?php echo ($car['transmission'] ?? '') === 'CVT' ? 'selected' : ''; ?>>CVT</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="drive_type" class="form-label">Tipe Penggerak <span class="text-danger">*</span></label>
                                <select class="form-select" id="drive_type" name="drive_type" required>
                                    <option value="">Pilih Tipe Penggerak</option>
                                    <option value="FWD" <?php echo ($car['drive_type'] ?? '') === 'FWD' ? 'selected' : ''; ?>>FWD (Penggerak Depan)</option>
                                    <option value="RWD" <?php echo ($car['drive_type'] ?? '') === 'RWD' ? 'selected' : ''; ?>>RWD (Penggerak Belakang)</option>
                                    <option value="AWD" <?php echo ($car['drive_type'] ?? '') === 'AWD' ? 'selected' : ''; ?>>AWD (All Wheel Drive)</option>
                                    <option value="4WD" <?php echo ($car['drive_type'] ?? '') === '4WD' ? 'selected' : ''; ?>>4WD (Four Wheel Drive)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="description" name="description" rows="4" required><?php echo htmlspecialchars($car['description']); ?></textarea>
                        </div>

                        <!-- Location Picker -->
                        <div class="mb-3">
                            <label class="form-label">Lokasi Mobil</label>
                            <div class="row g-2">
                                <div class="col-md-8">
                                    <input type="text" class="form-control" id="location_text" name="location_text" value="<?php echo htmlspecialchars($car['location_text'] ?? ''); ?>" placeholder="Cth: Jakarta Selatan, DKI Jakarta">
                                </div>
                                <div class="col-md-4 d-grid d-md-block">
                                    <button type="button" id="useMyLocationEdit" class="btn btn-outline-primary w-100"><i class="fas fa-location-arrow me-1"></i>Gunakan Lokasi Saya</button>
                                </div>
                            </div>
                            <div id="mapEdit" style="height: 300px; border-radius: 8px;" class="mt-2"></div>
                            <input type="hidden" id="latitude" name="latitude" value="<?php echo htmlspecialchars($car['latitude'] ?? ''); ?>">
                            <input type="hidden" id="longitude" name="longitude" value="<?php echo htmlspecialchars($car['longitude'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="whatsapp_number" class="form-label">Nomor WhatsApp <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="whatsapp_number" name="whatsapp_number" 
                                   value="<?php echo htmlspecialchars($car['whatsapp_number']); ?>" required>
                            <div class="form-text">Nomor WhatsApp untuk menerima penawaran dari pembeli</div>
                        </div>

                        <!-- Opsi Cicilan dipindah ke samping field Kilometer -->
                        
                        <!-- Current Images -->
                        <?php if (!empty($images)): ?>
                            <div class="mb-3">
                                <label class="form-label">Gambar Saat Ini</label>
                                <div class="row g-2">
                                    <?php foreach ($images as $image): ?>
                                        <div class="col-md-3">
                                            <div class="position-relative">
                                                <img src="<?php echo htmlspecialchars($image['image_path']); ?>" 
                                                     class="img-thumbnail" style="width: 100%; height: 100px; object-fit: cover;">
                                                <?php if ($image['is_primary']): ?>
                                                    <span class="position-absolute top-0 start-0 badge bg-primary">Primary</span>
                                                <?php endif; ?>
                                                <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1" 
                                                        onclick="deleteImage(<?php echo $image['id']; ?>, <?php echo $car['id']; ?>)"
                                                        title="Hapus Foto">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mb-4">
                            <label for="images" class="form-label">Tambah Gambar Baru (Opsional)</label>
                            <input type="file" class="form-control" id="images" name="images[]" 
                                   accept="image/*" multiple>
                            <div class="form-text">Upload gambar tambahan (maksimal 5 foto, format JPG/PNG)</div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="index.php?page=seller/dashboard" class="btn btn-secondary me-md-2">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-2"></i>Update Mobil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Format price input
document.getElementById('price').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    e.target.value = value;
});

// Installment functionality (compact next to mileage)
const checkboxInstallment = document.getElementById('installment_available');
const tenorContainer = document.getElementById('tenor_container');
const tenorSelect = document.getElementById('installment_tenor');
const preview = document.getElementById('installment_preview');
const monthlyEl = document.getElementById('monthly_amount');

checkboxInstallment.addEventListener('change', function(e) {
    if (e.target.checked) {
        tenorContainer.style.display = 'block';
    } else {
        tenorContainer.style.display = 'none';
        preview.style.display = 'none';
        tenorSelect.value = '';
    }
});

function recalcMonthly() {
    const price = parseFloat(document.getElementById('price').value) || 0;
    const tenor = parseInt(tenorSelect.value) || 0;
    if (checkboxInstallment.checked && price > 0 && tenor > 0) {
        const monthlyAmount = Math.floor(price / tenor);
        monthlyEl.textContent = 'Rp ' + monthlyAmount.toLocaleString('id-ID');
        preview.style.display = 'inline';
    } else {
        preview.style.display = 'none';
    }
}

tenorSelect.addEventListener('change', recalcMonthly);
document.getElementById('price').addEventListener('input', recalcMonthly);

// Initialize preview state
recalcMonthly();

// Delete image function
function deleteImage(imageId, carId) {
    Swal.fire({
        title: 'Hapus Foto?',
        text: 'Foto ini akan dihapus secara permanen',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('index.php?page=seller/delete-image', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `image_id=${imageId}&car_id=${carId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Foto berhasil dihapus',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.message || 'Terjadi kesalahan saat menghapus foto',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'Terjadi kesalahan saat menghapus foto',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            });
        }
    });
}

// Preview new images
document.getElementById('images').addEventListener('change', function(e) {
    const files = e.target.files;
    const previewContainer = document.getElementById('imagePreview');
    
    if (previewContainer) {
        previewContainer.remove();
    }
    
    if (files.length > 0) {
        const container = document.createElement('div');
        container.id = 'imagePreview';
        container.className = 'mt-3';
        container.innerHTML = '<h6>Preview Gambar Baru:</h6><div class="row"></div>';
        
        const row = container.querySelector('.row');
        
        Array.from(files).forEach((file, index) => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const col = document.createElement('div');
                    col.className = 'col-md-3 mb-2';
                    col.innerHTML = `
                        <div class="card">
                            <img src="${e.target.result}" class="card-img-top" style="height: 100px; object-fit: cover;">
                            <div class="card-body p-2">
                                <small class="text-muted">Gambar Baru ${index + 1}</small>
                            </div>
                        </div>
                    `;
                    row.appendChild(col);
                };
                reader.readAsDataURL(file);
            }
        });
        
        document.getElementById('images').parentNode.appendChild(container);
    }
});
</script>

<?php include 'views/layouts/footer.php'; ?>

<script>
(function(){
    // Leaflet map for Edit form
    const map = L.map('mapEdit');
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(map);
    const curLat = parseFloat('<?php echo isset($car['latitude']) ? $car['latitude'] : 'NaN'; ?>');
    const curLon = parseFloat('<?php echo isset($car['longitude']) ? $car['longitude'] : 'NaN'; ?>');
    let marker;
    if (!isNaN(curLat) && !isNaN(curLon)) {
        map.setView([curLat, curLon], 13);
        marker = L.marker([curLat, curLon], {draggable:true}).addTo(map);
    } else {
        map.setView([-6.200, 106.816], 11);
    }

    function setLatLng(lat, lon){
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lon;
        if (marker) marker.setLatLng([lat, lon]); else marker = L.marker([lat, lon], {draggable:true}).addTo(map);
        marker.on('dragend', function(){
            const ll = marker.getLatLng();
            document.getElementById('latitude').value = ll.lat.toFixed(6);
            document.getElementById('longitude').value = ll.lng.toFixed(6);
        });
    }

    map.on('click', function(e){
        setLatLng(e.latlng.lat.toFixed(6), e.latlng.lng.toFixed(6));
    });

    document.getElementById('useMyLocationEdit')?.addEventListener('click', function(){
        if (!navigator.geolocation) {
            Swal.fire('Lokasi tidak didukung', 'Browser Anda tidak mendukung geolocation.', 'warning');
            return;
        }
        navigator.geolocation.getCurrentPosition(function(pos){
            const lat = pos.coords.latitude.toFixed(6);
            const lon = pos.coords.longitude.toFixed(6);
            setLatLng(lat, lon);
            map.setView([lat, lon], 13);
        }, function(){
            Swal.fire('Izin diperlukan', 'Aktifkan lokasi untuk memilih titik secara otomatis.', 'warning');
        }, { enableHighAccuracy:true, timeout: 10000 });
    });
})();
</script>

