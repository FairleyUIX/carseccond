<?php
require_once __DIR__ . '/../config/database.php';

try {
    $conn = getDB();

    // Clear existing FAQ data
    $query = "DELETE FROM news";
    $conn->exec($query);
    echo "OK: Cleared existing FAQ data\n";

    // Get admin user ID
    $query = "SELECT id FROM users WHERE role = 'admin' LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $admin = $stmt->fetch();
    
    if (!$admin) {
        echo "Error: No admin user found. Please create admin user first.\n";
        exit;
    }
    
    $adminId = $admin['id'];

    // Clean FAQ data without \n\n• formatting
    $faqs = [
        [
            'title' => 'Bagaimana cara membeli mobil di KOKOGARAGE?',
            'content' => 'Untuk membeli mobil di KOKOGARAGE, Anda dapat: 1. Jelajahi katalog mobil yang tersedia 2. Gunakan filter untuk menemukan mobil sesuai kebutuhan 3. Klik "Lihat Detail" pada mobil yang diminati 4. Hubungi penjual melalui WhatsApp 5. Lakukan negosiasi dan transaksi langsung dengan penjual. Semua transaksi dilakukan langsung antara pembeli dan penjual. KOKOGARAGE hanya menyediakan platform untuk mempertemukan keduanya.'
        ],
        [
            'title' => 'Apakah ada biaya tambahan untuk menggunakan KOKOGARAGE?',
            'content' => 'Tidak ada biaya tambahan untuk menggunakan platform KOKOGARAGE. Kami menyediakan layanan gratis untuk: Mencari dan melihat daftar mobil, Menghubungi penjual, Membuat akun dan profil, Menggunakan fitur filter dan pencarian. Semua transaksi pembelian mobil dilakukan langsung antara pembeli dan penjual tanpa melibatkan KOKOGARAGE.'
        ],
        [
            'title' => 'Bagaimana cara menjual mobil di KOKOGARAGE?',
            'content' => 'Untuk menjual mobil di KOKOGARAGE: 1. Daftar sebagai penjual (seller) 2. Login ke dashboard penjual 3. Klik "Tambah Mobil" untuk membuat listing 4. Isi detail mobil (merk, tahun, harga, dll) 5. Upload foto mobil 6. Set lokasi mobil 7. Submit untuk review admin 8. Setelah disetujui, mobil akan muncul di homepage. Listing mobil akan ditinjau oleh admin sebelum dipublikasikan untuk memastikan kualitas dan keaslian informasi.'
        ],
        [
            'title' => 'Bagaimana sistem keamanan di KOKOGARAGE?',
            'content' => 'KOKOGARAGE menerapkan beberapa sistem keamanan: Verifikasi identitas penjual, Review admin untuk setiap listing mobil, Sistem rating dan review, Enkripsi data pengguna, Perlindungan informasi pribadi. Kami juga menyarankan untuk: Bertemu di tempat umum saat transaksi, Membawa teman atau keluarga, Memeriksa dokumen kendaraan dengan teliti, Melakukan test drive sebelum membeli'
        ],
        [
            'title' => 'Apakah ada garansi untuk mobil yang dibeli?',
            'content' => 'KOKOGARAGE tidak menyediakan garansi resmi karena kami hanya platform perantara. Garansi bergantung pada: Kesepakatan antara pembeli dan penjual, Kondisi mobil saat transaksi, Dokumen kendaraan yang sah. Kami menyarankan untuk: Meminta service book dan dokumen lengkap, Melakukan inspeksi menyeluruh, Bertanya tentang riwayat servis, Meminta test drive sebelum finalisasi pembelian. Pastikan semua aspek mobil sudah dicek sebelum melakukan pembayaran.'
        ],
        [
            'title' => 'Bagaimana cara menghubungi customer service?',
            'content' => 'Anda dapat menghubungi customer service KOKOGARAGE melalui: Telepon: (021) 1234-5678, Email: support@kokogarage.com, WhatsApp: +62 812-3456-7890, Website: www.kokogarage.com. Jam operasional: Senin - Jumat: 08:00 - 17:00 WIB, Sabtu: 08:00 - 15:00 WIB, Minggu: Tutup. Untuk pertanyaan mendesak, Anda dapat menggunakan fitur chat langsung di website atau mengirim pesan WhatsApp.'
        ]
    ];

    // Insert clean FAQ data
    $query = "INSERT INTO news (title, content, author_id, is_published, created_at) VALUES (?, ?, ?, 1, NOW())";
    $stmt = $conn->prepare($query);

    foreach ($faqs as $faq) {
        $stmt->bindParam(1, $faq['title']);
        $stmt->bindParam(2, $faq['content']);
        $stmt->bindParam(3, $adminId);
        
        if ($stmt->execute()) {
            echo "OK: Clean FAQ added - " . $faq['title'] . "\n";
        } else {
            echo "ERR: Failed to add FAQ - " . $faq['title'] . "\n";
        }
    }

    echo "Done. Clean FAQ data updated successfully.\n";
} catch (Throwable $e) {
    echo 'Fatal: ' . $e->getMessage() . "\n";
}
?>

