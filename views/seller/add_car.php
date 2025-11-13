<?php
$pageTitle = 'Tambah Mobil';
include 'views/layouts/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-plus me-2"></i>Tambah Mobil Baru</h4>
                </div>
                <div class="card-body p-4">
                    <form action="index.php?page=seller/add-car-action" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nama Mobil <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" required>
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
                                            $__sel = (($_POST['brand'] ?? '') === $__b) ? 'selected' : '';
                                            echo '<option value="' . htmlspecialchars($__b) . '" ' . $__sel . '>' . htmlspecialchars($__b) . '</option>';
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
                                        <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="price" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="price" name="price" min="0" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="fuel_type" class="form-label">Jenis Bahan Bakar <span class="text-danger">*</span></label>
                                <select class="form-select" id="fuel_type" name="fuel_type" required>
                                    <option value="">Pilih Bahan Bakar</option>
                                    <option value="Bensin">Bensin</option>
                                    <option value="Solar">Solar</option>
                                    <option value="Listrik">Listrik</option>
                                    <option value="Hybrid">Hybird</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="mileage" class="form-label">Kilometer <span class="text-danger">*</span></label>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="number" class="form-control" id="mileage" name="mileage" min="0" placeholder="Contoh: 50000" required
                                           value="<?php echo htmlspecialchars($_POST['mileage'] ?? ''); ?>">
                                    <div class="form-check form-check-inline" style="white-space:nowrap;">
                                        <input class="form-check-input" type="checkbox" id="installment_available" name="installment_available" value="1"
                                            <?php echo !empty($_POST['installment_available']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="installment_available">Kredit</label>
                                    </div>
                                </div>
                                <div id="tenor_container" class="mt-2" style="display: <?php echo !empty($_POST['installment_available']) ? 'block' : 'none'; ?>;">
                                    <select class="form-select form-select-sm w-auto" id="installment_tenor" name="installment_tenor">
                                        <option value="">Tenor (bulan)</option>
                                        <option value="6" <?php echo (($_POST['installment_tenor'] ?? '') == '6') ? 'selected' : ''; ?>>6</option>
                                        <option value="12" <?php echo (($_POST['installment_tenor'] ?? '') == '12') ? 'selected' : ''; ?>>12</option>
                                        <option value="24" <?php echo (($_POST['installment_tenor'] ?? '') == '24') ? 'selected' : ''; ?>>24</option>
                                        <option value="36" <?php echo (($_POST['installment_tenor'] ?? '') == '36') ? 'selected' : ''; ?>>36</option>
                                        <option value="48" <?php echo (($_POST['installment_tenor'] ?? '') == '48') ? 'selected' : ''; ?>>48</option>
                                        <option value="60" <?php echo (($_POST['installment_tenor'] ?? '') == '60') ? 'selected' : ''; ?>>60</option>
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
                                    <option value="Sedan">Sedan</option>
                                    <option value="SUV">SUV</option>
                                    <option value="Hatchback">Hatchback</option>
                                    <option value="MPV">MPV</option>
                                    <option value="Pickup">Pickup</option>
                                    <option value="Truck">Truck</option>
                                    <option value="Sport">Sport</option>
                                    <option value="Convertible">Convertible</option>
                                    <option value="Wagon">Wagon</option>
                                    <option value="Coupe">Coupe</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="car_condition" class="form-label">Kondisi Mobil <span class="text-danger">*</span></label>
                                <select class="form-select" id="car_condition" name="car_condition" required>
                                    <option value="second_hand" <?php echo (($_POST['car_condition'] ?? '') === 'second_hand' || !isset($_POST['car_condition'])) ? 'selected' : ''; ?>>Bekas (Second Hand)</option>
                                    <option value="new" <?php echo (($_POST['car_condition'] ?? '') === 'new') ? 'selected' : ''; ?>>Baru (New)</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="transmission" class="form-label">Transmisi <span class="text-danger">*</span></label>
                                <select class="form-select" id="transmission" name="transmission" required>
                                    <option value="">Pilih Transmisi</option>
                                    <option value="Manual" <?php echo (($_POST['transmission'] ?? '') === 'Manual') ? 'selected' : ''; ?>>Manual</option>
                                    <option value="Otomatis" <?php echo (($_POST['transmission'] ?? '') === 'Otomatis') ? 'selected' : ''; ?>>Otomatis</option>
                                    <option value="CVT" <?php echo (($_POST['transmission'] ?? '') === 'CVT') ? 'selected' : ''; ?>>CVT</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="drive_type" class="form-label">Tipe Penggerak <span class="text-danger">*</span></label>
                                <select class="form-select" id="drive_type" name="drive_type" required>
                                    <option value="">Pilih Tipe Penggerak</option>
                                    <option value="FWD" <?php echo (($_POST['drive_type'] ?? '') === 'FWD') ? 'selected' : ''; ?>>FWD (Penggerak Depan)</option>
                                    <option value="RWD" <?php echo (($_POST['drive_type'] ?? '') === 'RWD') ? 'selected' : ''; ?>>RWD (Penggerak Belakang)</option>
                                    <option value="AWD" <?php echo (($_POST['drive_type'] ?? '') === 'AWD') ? 'selected' : ''; ?>>AWD (All Wheel Drive)</option>
                                    <option value="4WD" <?php echo (($_POST['drive_type'] ?? '') === '4WD') ? 'selected' : ''; ?>>4WD (Four Wheel Drive)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="description" name="description" rows="4" 
                                      placeholder="Deskripsikan kondisi mobil, riwayat servis, dan informasi penting lainnya..." required></textarea>
                        </div>

                        <!-- Location Picker -->
                        <div class="mb-3">
                            <label class="form-label">Lokasi Mobil</label>
                            <div class="row g-2">
                                <div class="col-md-8">
                                    <input type="text" class="form-control" id="location_text" name="location_text" placeholder="Cth: Jakarta Selatan, DKI Jakarta">
                                </div>
                                <div class="col-md-4 d-grid d-md-block">
                                    <button type="button" id="useMyLocationAdd" class="btn btn-outline-primary w-100"><i class="fas fa-location-arrow me-1"></i>Gunakan Lokasi Saya</button>
                                </div>
                            </div>
                            <div id="mapAdd" style="height: 300px; border-radius: 8px;" class="mt-2"></div>
                            <input type="hidden" id="latitude" name="latitude">
                            <input type="hidden" id="longitude" name="longitude">
                        </div>
                        
                        <div class="mb-3">
                            <label for="whatsapp_number" class="form-label">Nomor WhatsApp <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="whatsapp_number" name="whatsapp_number" 
                                   placeholder="081234567890" required>
                            <div class="form-text">Nomor WhatsApp untuk menerima penawaran dari pembeli</div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="images" class="form-label">Foto Mobil <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" id="images" name="images[]" 
                                   accept="image/*" multiple required>
                            <div class="form-text">Upload minimal 1 foto mobil (maksimal 5 foto, format JPG/PNG)</div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="index.php?page=seller/dashboard" class="btn btn-secondary me-md-2">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Mobil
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

// Preview images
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
        container.innerHTML = '<h6>Preview Gambar:</h6><div class="row"></div>';
        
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
                                <small class="text-muted">Gambar ${index + 1}</small>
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

<script>
// Installment (Kredit) UI + preview (same behavior as edit page)
(function(){
    const checkbox = document.getElementById('installment_available');
    const tenorContainer = document.getElementById('tenor_container');
    const tenorSelect = document.getElementById('installment_tenor');
    const preview = document.getElementById('installment_preview');
    const monthlyEl = document.getElementById('monthly_amount');
    const priceInput = document.getElementById('price');

    if (!priceInput) return;

    function recalc() {
        const price = parseFloat(priceInput.value) || 0;
        const tenor = parseInt(tenorSelect?.value) || 0;
        if (checkbox && checkbox.checked && price > 0 && tenor > 0) {
            const monthly = Math.floor(price / tenor);
            monthlyEl.textContent = 'Rp ' + monthly.toLocaleString('id-ID');
            preview.style.display = 'inline';
        } else {
            preview.style.display = 'none';
        }
    }

    checkbox?.addEventListener('change', function(e){
        if (e.target.checked) {
            tenorContainer.style.display = 'block';
        } else {
            tenorContainer.style.display = 'none';
            preview.style.display = 'none';
            if (tenorSelect) tenorSelect.value = '';
        }
        recalc();
    });

    tenorSelect?.addEventListener('change', recalc);
    priceInput.addEventListener('input', recalc);

    // init on load
    recalc();
})();
</script>

<?php include 'views/layouts/footer.php'; ?>

<script>
(function(){
    // Leaflet map for Add form
    const map = L.map('mapAdd');
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(map);
    map.setView([-6.200, 106.816], 11);
    let marker;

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

    document.getElementById('useMyLocationAdd')?.addEventListener('click', function(){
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

