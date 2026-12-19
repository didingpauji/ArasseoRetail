# 🏪 KasirPro Multi-Cabang (POS & Manajemen Stok)

Aplikasi web **Kasir (POS)**, **Manajemen Stok Multi-Cabang**, **Laporan Shift Kasir**, dan **Integrasi API OkeConnect (Order Kuota)** yang berjalan langsung di browser tanpa perlu instalasi server atau database rumit.

---

## ✨ Fitur Utama

* **Multi-Cabang**: Kelola stok, penjualan, pembelian, dan transfer stok antar cabang (`BUBBLECO CEMPAKA`, `BUBBLECO KELAPA7`, `SURGACELL SRIBASUKI`, atau tambah cabang baru).
* **Dashboard Admin**: Pantau total aset stok, omzet per cabang, barang terjual terbanyak, dan karyawan dengan penjualan terbanyak.
* **Kasir (POS)**: Keranjang belanja cepat, input manual barang & harga, metode pembayaran (Tunai, QRIS, Transfer), serta bagikan/cetak struk (WhatsApp, Salin Teks, Print).
* **Manajemen Stok & Excel Per Cabang**: Impor & ekspor Excel (`.xlsx`) khusus 1 cabang per file dengan kolom bersih (`SKU | Nama Produk | Kategori | Harga Modal | Harga Jual | Satuan | Stok Min | Stok`).
* **Laporan Lengkap & Shift Kasir**: Laporan Penjualan, Stok, Pembelian, dan Shift Kasir (saldo awal, jam buka/tutup, selisih laci). Akun kasir terisolasi sehingga tidak bisa melihat riwayat kasir lain.
* **Hak Akses Karyawan**: Admin dapat mengaktifkan/menonaktifkan (ON/OFF) fitur tertentu untuk setiap akun kasir.
* **Integrasi OkeConnect (Order Kuota)**: Tersedia Mode Simulasi (Demo) dan form konfigurasi Live API sesuai menu *Transaksi IP* OkeConnect.
* **Backup & Restore**: Unduh/pulihkan database penuh via file `.json` atau kirim cadangan ke Email.

---

## 🔐 Akun Demo Default

| Role | Username | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` | `admin123` | Akses penuh semua cabang, tidak perlu input saldo awal |
| **Kasir 1** | `kasir1` | `123456` | Terkunci di cabang *BUBBLECO CEMPAKA*, wajib input saldo awal |

---

## 🚀 Cara Upload & Online di GitHub Pages

1. **Buat Repository Baru** di GitHub (contoh: `kasirpro-pos`).
2. **Rename file** `kasir-pos-stok.html` menjadi **`index.html`**.
3. **Upload file** ke repository GitHub Anda:
   * `index.html` *(dari `kasir-pos-stok.html`)*
   * `README.md`
   * `manifest.json`
   * `.gitignore`
4. Masuk ke menu **Settings** → **Pages** di repository GitHub Anda.
5. Pada bagian **Build and deployment** → **Branch**, pilih **`main`** lalu klik **Save**.
6. Tunggu 1–2 menit, aplikasi Anda akan langsung online di alamat: `https://<username-anda>.github.io/kasirpro-pos/`

---

## 📁 Struktur File Repository

```text
kasirpro-pos/
├── index.html      # File utama aplikasi (hasil rename dari kasir-pos-stok.html)
├── manifest.json   # Konfigurasi PWA (agar bisa dipasang di layar HP)
├── README.md       # Dokumentasi & panduan penggunaan
└── .gitignore      # Mengabaikan file sementara
```

---

## ⚠️ Catatan Penting

1. **Penyimpanan Data (`localStorage`)**: Data disimpan secara lokal di masing-masing browser/perangkat. Gunakan fitur **Backup JSON / Email** di menu *Pengaturan Stok* secara berkala agar data tidak hilang saat cache browser dibersihkan.
2. **API OkeConnect Live**: GitHub Pages hanya menghosting file statis (tanpa backend). Untuk transaksi sungguhan (*Live API*), Anda memerlukan server/hosting ber-IP statis sebagai proxy agar tidak terblokir CORS browser, lalu daftarkan IP tersebut di menu *Transaksi IP* OkeConnect.

---

## 📄 Lisensi

Bebas digunakan dan dikembangkan untuk kebutuhan toko/UMKM Anda.