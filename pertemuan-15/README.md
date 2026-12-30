# pertemuan-15
# P15 - Laporan Lanjutan, Pencetakan, dan Penguatan Arsitektur MVC 
 
## A. Validasi Baseline P14 
 
| Komponen                  | Hasil Pemeriksaan | Status | 
| ------------------------- | ----------------- | ------ | 
| Sumber artefak P14        | Artefak P14 dari folder `dpwl-nim-nama\pertemuan-14\` tersedia lengkap dan merupakan hasil akhir P14 yang telah ditetapkan. | Sesuai | 
| Workspace dan konfigurasi | Seluruh isi artefak P14 telah disalin ke workspace `dpwl-nim\`. Layanan Apache dan MySQL di Laragon aktif, serta `base_url` pada `application\config\config.php` telah disesuaikan menjadi `http://localhost/dpwl-nim/`. | Sesuai | 
| Struktur aplikasi dan MVC | Direktori `application\`, `system\`, `assets\`, `uploads\`, `index.php`, serta komponen MVC (Model, View, Controller, config, helper, templat) tersedia lengkap sesuai struktur proyek. | Sesuai | 
| Koneksi basis data        | Konfigurasi `application\config\database.php` menggunakan MySQLi, terhubung ke basis data dengan baik, serta tabel dan data untuk Laporan Sewa tersedia sesuai kondisi P14. | Sesuai | 
| Route Laporan Sewa        | Pada `application\config\routes.php`, route `$route['admin/laporan/sewa'] = 'Laporan_controller/sewa';` tersedia dan mengarah ke controller yang benar. | Sesuai | 
| Controller Laporan Sewa   | Berkas `application\controllers\Laporan_controller.php` tersedia dengan method `sewa()` yang terhubung ke `Dasbor_model`. | Sesuai | 
| Model pengolahan laporan  | Berkas `application\models\Dasbor_model.php` tersedia lengkap beserta fungsi pengambilan data laporan (`getLaporanTransaksi()`). | Sesuai | 
| View Laporan Sewa         | Berkas `application\views\admin\laporan_sewa.php` tersedia dan mampu menampilkan halaman Laporan Sewa. | Sesuai | 
| Fitur P1–P14              | Dasbor analitik, manajemen admin dan kendaraan, katalog, transaksi penyewaan, pembayaran, penyerahan, pengembalian, denda, dan riwayat transaksi penyewa tetap tersedia dan berfungsi. | Sesuai | 
| Pengujian kondisi awal    | Login admin berhasil, halaman dasbor dan Laporan Sewa dapat diakses, filter tanggal mulai dan tanggal selesai berjalan, serta ringkasan dan rincian transaksi sesuai dengan data pada basis data. | Sesuai | 
 
**Temuan dan perbaikan:** 
- Tidak ada. 
 
**Status Baseline P14:** Siap Digunakan 
 
**Catatan:** 
- Tidak ada perubahan kode aplikasi maupun struktur basis data yang dilakukan pada tahap ini; seluruh komponen P14 siap digunakan sebagai dasar pengembangan laporan lanjutan dan keluaran cetak pada P15.
