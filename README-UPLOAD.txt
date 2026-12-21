PANDUAN UPLOAD KE arasseo.my.id
=================================
Isi paket ZIP:
1. index.html              -> Aplikasi ArasseoPay Multi-Cabang & PPOB (dengan fitur HPP)
2. kasirpro-sync.php       -> Endpoint sinkronisasi data JSON (GET/POST)
3. portalpulsa-proxy.php   -> Proxy API H2H PortalPulsa
4. .htaccess               -> Proteksi file JSON database

Langkah upload:
1. Upload semua file ke folder public_html (atau direktori target arasseo.my.id).
2. Pastikan permission folder dapat ditulis PHP (agar kasirpro_db.json tersimpan otomatis).
3. Buka https://arasseo.my.id/ di browser.
