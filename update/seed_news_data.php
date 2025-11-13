<?php
/**
 * Seed News Data
 * KOKOGARAGE - Used Car Buying & Selling Platform
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/News.php';
require_once __DIR__ . '/../models/User.php';

try {
    // Get admin user for author_id
    $userModel = new User();
    $admins = $userModel->getAll('admin');
    if (empty($admins)) {
        die("Admin user not found. Please create an admin user first.\n");
    }
    $adminId = $admins[0]['id'];

    $newsModel = new News();

    // Sample news data about used cars
    $newsData = [
        [
            'title' => 'Tips Memilih Mobil Bekas yang Berkualitas',
            'content' => 'Memilih mobil bekas yang berkualitas memerlukan perhatian khusus. Berikut adalah tips penting yang perlu Anda perhatikan:

1. **Periksa Riwayat Kendaraan**: Selalu minta STNK asli dan lakukan pengecekan di Samsat untuk memastikan tidak ada masalah hukum.

2. **Lakukan Test Drive**: Uji performa mesin, rem, dan sistem kemudi di berbagai kondisi jalan.

3. **Periksa Kondisi Fisik**: Perhatikan body mobil, cat, dan interior. Hindari mobil yang pernah mengalami kecelakaan berat.

4. **Cek Riwayat Service**: Minta buku service lengkap dan tanyakan riwayat perawatan rutin.

5. **Konsultasi dengan Mekanik**: Bawa ke bengkel terpercaya untuk pemeriksaan menyeluruh sebelum membeli.

Dengan mengikuti tips ini, Anda dapat meminimalkan risiko pembelian mobil bekas yang bermasalah.',
            'is_published' => true
        ],
        [
            'title' => 'Perbedaan Mobil Bekas Resmi dan Non-Resmi',
            'content' => 'Memahami perbedaan antara mobil bekas resmi dan non-resmi sangat penting untuk menghindari penipuan. Berikut penjelasannya:

**Mobil Bekas Resmi:**
- Dijual oleh dealer resmi atau showroom authorized
- Memiliki garansi resmi dari pabrikan
- Riwayat service lengkap dan terjamin
- Kondisi mesin dan body terawat dengan baik
- Harga relatif lebih mahal namun lebih aman

**Mobil Bekas Non-Resmi:**
- Dijual oleh individu atau dealer tidak resmi
- Tidak ada garansi pabrikan
- Riwayat sulit dilacak
- Risiko kondisi mesin yang tidak diketahui
- Harga lebih murah namun berisiko

Sebaiknya prioritaskan membeli dari sumber terpercaya untuk keamanan dan kenyamanan jangka panjang.',
            'is_published' => true
        ],
        [
            'title' => 'Panduan Perawatan Mobil Bekas agar Awet',
            'content' => 'Merawat mobil bekas dengan baik dapat membuatnya awet dan nyaman digunakan. Berikut panduan lengkapnya:

**Perawatan Rutin:**
- Ganti oli mesin setiap 5.000-10.000 km
- Periksa tekanan angin ban secara berkala
- Bersihkan filter udara dan filter bahan bakar
- Periksa sistem rem dan kampas rem

**Perawatan Berkala:**
- Service tune-up setiap 20.000 km
- Ganti kampas rem sebelum aus total
- Periksa sistem kelistrikan dan aki
- Lakukan balancing dan alignment roda

**Tips Hemat Biaya:**
- Lakukan service di bengkel terpercaya
- Gunakan sparepart original atau setara
- Hindari modifikasi berlebihan
- Simpan catatan perawatan lengkap

Dengan perawatan rutin, mobil bekas Anda dapat bertahan hingga 10-15 tahun atau lebih.',
            'is_published' => true
        ],
        [
            'title' => 'Cara Menghitung Harga Mobil Bekas yang Wajar',
            'content' => 'Menentukan harga mobil bekas yang wajar memerlukan analisis mendalam. Berikut cara menghitungnya:

**Faktor yang Mempengaruhi Harga:**
- Tahun pembuatan dan kondisi mesin
- Jarak tempuh (mileage)
- Kondisi body dan interior
- Kelengkapan dokumen
- Tren harga pasar saat ini

**Rumus Perhitungan Sederhana:**
Harga Wajar = (Harga Baru × Depresiasi) - Biaya Perbaikan

**Contoh Perhitungan:**
Mobil baru Toyota Avanza 2020: Rp 200 juta
Depresiasi 5 tahun: 40%
Harga dasar: Rp 200jt × 60% = Rp 120 juta
Minus biaya perbaikan: Rp 10 juta
Harga wajar: Rp 110 juta

Selalu bandingkan dengan harga pasar dan konsultasikan dengan ahli sebelum membeli.',
            'is_published' => true
        ],
        [
            'title' => 'Tanda-tanda Mobil Bekas yang Perlu Dihindari',
            'content' => 'Ada beberapa tanda bahaya yang perlu diwaspadai saat membeli mobil bekas. Kenali tanda-tandanya:

**Tanda Bahaya Utama:**
1. **Mesin Berisik atau Bergetar**: Menandakan masalah pada mesin atau komponen
2. **Asap Knalpot Berlebihan**: Indikasi pembakaran tidak sempurna
3. **Rem Berdecit atau Kurang Responsif**: Kampas rem sudah tipis
4. **Ban Aus Tidak Merata**: Menandakan masalah alignment atau suspensi

**Tanda Penipuan:**
- Penjual terlalu memaksa atau buru-buru
- Harga terlalu murah dari pasaran
- Dokumen tidak lengkap atau mencurigakan
- Riwayat kecelakaan yang tidak jelas

**Langkah Pencegahan:**
- Selalu lakukan test drive menyeluruh
- Bawa mekanik independen untuk pemeriksaan
- Periksa riwayat di kepolisian atau Samsat
- Jangan bayar tunai sebelum semua dokumen lengkap

Kewaspadaan tinggi akan melindungi Anda dari kerugian besar.',
            'is_published' => true
        ],
        [
            'title' => 'Keuntungan Membeli Mobil Bekas di Platform Online',
            'content' => 'Membeli mobil bekas melalui platform online seperti KOKOGARAGE menawarkan banyak keuntungan. Berikut penjelasannya:

**Keuntungan Utama:**
1. **Pilihan Lebih Banyak**: Ribuan mobil dari berbagai penjual
2. **Informasi Lengkap**: Spesifikasi detail, foto berkualitas, riwayat lengkap
3. **Harga Kompetitif**: Bandingkan harga dari berbagai penjual
4. **Proses Aman**: Sistem verifikasi dan escrow payment
5. **Kemudahan Akses**: Beli dari rumah tanpa harus datang ke lokasi

**Fitur Keamanan KOKOGARAGE:**
- Verifikasi identitas penjual
- Sistem ulasan dan rating
- Garansi uang kembali
- Layanan inspeksi mobil
- Bantuan proses administrasi

**Tips Belanja Online:**
- Baca deskripsi dengan teliti
- Tanyakan detail tambahan ke penjual
- Lakukan video call untuk melihat kondisi mobil
- Gunakan jasa kurir terpercaya untuk pengiriman
- Pastikan semua dokumen lengkap sebelum transfer

Platform online memberikan kemudahan dan keamanan dalam bertransaksi mobil bekas.',
            'is_published' => true
        ]
    ];

    echo "Seeding news data...\n";

    foreach ($newsData as $news) {
        $newsModel->title = $news['title'];
        $newsModel->content = $news['content'];
        $newsModel->author_id = $adminId;
        $newsModel->is_published = $news['is_published'];

        $result = $newsModel->create();
        if ($result) {
            echo "✓ Berhasil menambah berita: {$news['title']}\n";
        } else {
            echo "✗ Gagal menambah berita: {$news['title']}\n";
        }
    }

    echo "\nSeeding completed!\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
