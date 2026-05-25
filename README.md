# Restaurant POS PHP - Updated (Diskon, Pajak, Meja, QR Order, Export, Thermal)
Versi update menambahkan fitur:
- Diskon (% / nominal) per transaksi
- Pajak (persentase) dan service charge
- Kategori / daftar meja (pilih meja saat transaksi)
- QR Order per meja (customer bisa scan & pesan)
- Export laporan ke Excel (CSV) + opsi .xlsx jika ingin pasang PhpSpreadsheet
- Cetak struk ke printer thermal (ESC/POS) — fallback: buat file teks dan gunakan aplikasi yang mengirim ke printer

## Instalasi singkat
1. Buat database `restaurant_pos`.
2. Import `database.sql`.
3. Edit `config.php` untuk koneksi DB.
4. Tempatkan folder di server lokal lalu buka `login.php`.

## Catatan
- Untuk export `.xlsx` dan cetak ke printer thermal via PHP secara langsung, Anda perlu menginstall library pihak ketiga (PhpSpreadsheet, escpos-php).
- QR Order menggunakan Google Chart API untuk menghasilkan QR sederhana.

Admin: admin / 123456

Kasir: kasir / 123456