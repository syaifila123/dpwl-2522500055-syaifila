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

## B. Analisis Kebutuhan Laporan Lanjutan dan Pencetakan

### B.1. Kebutuhan Laporan Lanjutan
Pengembangan P15 melanjutkan fitur Laporan Sewa P14 dengan mempertahankan penyaringan berdasarkan periode.
Informasi yang disajikan meliputi:
1. Periode laporan.
2. Rincian transaksi penyewaan.
3. Jumlah transaksi.
4. Total pembayaran sewa.
5. Total denda.

### B.2. Kebutuhan Keluaran Cetak
Keluaran cetak dikembangkan dengan ketentuan:
1. Menggunakan parameter periode yang sama dengan laporan pada layar.
2. Menampilkan rincian dan rekapitulasi laporan.
3. Menggunakan CSS `@media print`.
4. Menggunakan JavaScript `window.print()`.
5. Menyembunyikan elemen antarmuka yang tidak diperlukan.
6. Mempertahankan pengendalian akses admin.

### B.3. Pemetaan Kebutuhan ke Komponen MVC
| Komponen   | Tanggung Jawab |
| ---------- | -------------- |
| Model      | Mengambil dan mengolah data Laporan Sewa. |
| Controller | Mengelola akses, parameter, data, dan alur penyajian. |
| View       | Menampilkan laporan dan keluaran siap cetak. |

### B.4. Komponen yang Digunakan
| Komponen   | File/Method | Rencana Penggunaan |
| ---------- | ----------- | ------------------ |
| Model      | `Dasbor_model::getLaporanTransaksi()` | Digunakan kembali. |
| Controller | `Laporan_controller::sewa()` | Dipertahankan dan disesuaikan jika diperlukan. |
| Controller | `Laporan_controller::cetakSewa()` | Menangani keluaran cetak. |
| Controller | `Laporan_controller::ambilDataLaporanSewa()` | Menyiapkan data laporan dan rekapitulasi. |
| View       | `admin/laporan_sewa.php` | Menampilkan laporan dan tombol cetak. |
| View       | `admin/laporan_sewa_cetak.php` | Menampilkan keluaran siap cetak. |
| Route      | `admin/laporan/sewa/cetak` | Mengakses method keluaran cetak. |

### B.5. Ketentuan Pengembangan
- Menggunakan kembali Model laporan P14.
- Mempertahankan fitur P1–P14 yang masih digunakan.
- Menggunakan parameter dan kriteria laporan yang konsisten.
- Mempertahankan pengendalian akses admin.
- Tidak menambahkan fitur laporan lain di luar ruang lingkup P15.
- Tidak mengubah struktur basis data tanpa kebutuhan yang terbukti.

**Catatan:** Implementasi dan hasil pengujian akan dicatat pada bagian berikutnya sesuai tahapan pengembangan P15.

## C. Pengolahan Data Laporan untuk Keluaran Cetak

### C.1. Model yang Digunakan
Model pengolahan laporan menggunakan berkas:
`application/models/Dasbor_model.php`

Method yang digunakan:
`getLaporanTransaksi($tanggalMulai, $tanggalSelesai)`

Method tersebut digunakan kembali untuk memperoleh data laporan Sewa berdasarkan periode transaksi.

### C.2. Teknik Pengolahan Data
Pengolahan data laporan menerapkan:
1. MySQLi untuk koneksi dan interaksi dengan basis data.
2. Prepared statement untuk pemrosesan parameter periode.
3. INNER JOIN untuk menghubungkan transaksi dengan data penyewa.
4. Subquery untuk menghitung jumlah kendaraan, pembayaran valid, dan denda.
5. COUNT() dan SUM() untuk penghitungan data.
6. Filtering berdasarkan tanggal mulai transaksi.

### C.3. Hasil Pemeriksaan
- Periode yang diperiksa: 01-12-2026 s.d. 23-12-2026.
- Kondisi data: data tersedia.
- Kesesuaian data transaksi: sesuai dengan data pada tabel `t_sewa` dan `t_penyewa`.
- Kesesuaian jumlah kendaraan: sesuai dengan hasil perhitungan tabel `t_pilih`.
- Kesesuaian pembayaran dan denda: sesuai dengan pembayaran berstatus `valid` pada `t_bayar` dan denda pada `t_denda`.
- Temuan atau perbaikan: Tidak ada.

### C.4. Kesimpulan
Model laporan Sewa dapat digunakan kembali untuk menyediakan data pada halaman laporan dan keluaran cetak.

## D. Pengembangan Controller Laporan dan Keluaran Cetak 
 
### D.1. Berkas dan Method 
 
Berkas yang dikembangkan: 
 
`application/controllers/Laporan_controller.php` 
 
Method yang digunakan: 
 - `sewa()` untuk menampilkan halaman laporan. - `cetakSewa()` untuk menampilkan keluaran siap cetak. - `ambilDataLaporanSewa()` untuk menyiapkan filter, data, dan rekapitulasi. - `validasiTanggal()` untuk memvalidasi parameter tanggal. - `wajibMetode()` untuk membatasi metode HTTP. 
 
### D.2. Pengendalian Permintaan 
 
Controller menerapkan: 
 - Pemeriksaan hak akses admin. - Pembatasan metode HTTP GET. - Validasi format dan validitas tanggal. - Pemeriksaan urutan tanggal mulai dan tanggal selesai. - Penanganan kesalahan pengambilan data laporan. 
 
### D.3. Pengolahan dan Penyajian Data 
 
Data laporan diperoleh melalui: 
 
`Dasbor_model::getLaporanTransaksi()` 
 
Rekapitulasi yang disiapkan Controller meliputi: 
 - Total pembayaran sewa. - Total denda. 
 
Data yang sama digunakan untuk halaman laporan dan keluaran cetak. 
 
### D.4. Hasil Pengujian 
 - Halaman Laporan Sewa: berhasil. - Filter periode: berhasil. - Validasi tanggal: berhasil. - Periode tanpa transaksi: berhasil. - Pengendalian akses halaman laporan: berhasil. - Kesesuaian data dan rekapitulasi: berhasil 
 
Pengujian route dan keluaran cetak dilanjutkan pada Bagian E dan F. 
 
Temuan atau perbaikan: 
Tidak ada perbaikan
 
### D.5. Kesimpulan 
 
Controller telah [berhasil/belum berhasil] mengelola permintaan laporan dan keluaran cetak dengan 
menggunakan sumber data serta parameter periode yang sama. 

## E. Integrasi Route untuk Keluaran Cetak

### E.1. Pemetaan Route
Route baru yang ditambahkan pada `application/config/routes.php`:
`$route['admin/laporan/sewa/cetak'] = 'Laporan_controller/cetakSewa';`

### E.3. Pemeriksaan Route dan Navigasi
Pemeriksaan dilakukan untuk memastikan route laporan telah diarahkan ke Controller yang sesuai dan navigasi P15 telah terintegrasi dengan struktur menu aplikasi.

| No. | Aspek Pemeriksaan | Hasil Aktual | Status |
| --- | ----------------- | ------------ | ------ |
| 1 | Pemetaan route laporan | Route `admin/laporan/sewa` diarahkan ke `Laporan_controller/sewa` dan route `admin/laporan/sewa/cetak` diarahkan ke `Laporan_controller/cetakSewa`. | Sesuai |
| 2 | Pemanggilan method `sewa()` | URL `admin/laporan/sewa` berhasil memanggil method `sewa()` pada `Laporan_controller`. | Sesuai |
| 3 | Tautan menu Laporan | Menu Laporan pada sidebar admin memiliki tautan menuju route `admin/laporan/sewa`. | Sesuai |
| 4 | Tautan menu Dasbor Analitik | Menu Dasbor Analitik memiliki tautan menuju route dashboard (`admin`). | Sesuai |
| 5 | Keberlanjutan route dan menu P1–P14 | Seluruh route dan menu administrasi dari P1–P14 tetap tersedia dan tidak terhapus. | Sesuai |
| 6 | Pengendalian akses admin | Akses ke route laporan dan cetak tetap melalui pemeriksaan autentikasi admin (`require_admin_login()`). | Sesuai |

**Catatan temuan dan perbaikan:**
- Tidak ada kendala. Route keluaran cetak berhasil diintegrasikan tanpa mengganggu route P1–P14.

**Status Pemeriksaan E.3:** Sesuai

## F. Pengembangan View Laporan dan Keluaran Cetak

### F.1. Perubahan View Laporan

Berkas yang diperbarui:

`application/views/admin/laporan_sewa.php`

Perubahan:
- Menambahkan tombol Cetak Laporan.
- Meneruskan parameter tanggal mulai dan tanggal selesai ke route cetak.
- Membuka keluaran cetak pada tab baru.

### F.2. View Keluaran Cetak

Berkas baru:

`application/views/admin/laporan_sewa_cetak.php`

Informasi yang disajikan:
- Judul dan periode laporan.
- Total pembayaran sewa valid.
- Total denda.
- Jumlah transaksi.
- Rincian transaksi penyewaan.

Teknik pencetakan:
- CSS @page untuk ukuran dan orientasi kertas.
- CSS @media print untuk mengatur elemen yang dicetak.
- window.print() untuk membuka fasilitas pencetakan browser.

### F.3. Hasil Pengujian
- Tombol Cetak Laporan: berhasil.
- Penerusan parameter periode: berhasil.
- Kesesuaian rekapitulasi: berhasil.
- Kesesuaian rincian transaksi: berhasil.
- Penanganan data kosong: berhasil.
- Tampilan pratinjau cetak: berhasil.
- Penyimpanan PDF: berhasil.
- Pengendalian akses route cetak: berhasil.

Temuan atau perbaikan:
Tidak ada.

### F.4. Kesimpulan

View laporan dan keluaran cetak telah berhasil menyajikan data berdasarkan periode yang dipilih dengan rekapitulasi dan rincian transaksi yang konsisten.

## Penguatan Arsitektur MVC
## Alur Pemrosesan Aplikasi 
Jelaskan alur permintaan mulai dari Front Controller, Router, Controller, Model, basis data, hingga 
View. 
### Pemisahan Tanggung Jawab 
Jelaskan tanggung jawab Front Controller, Router, Controller, Model, dan View berdasarkan 
implementasi P15. 
### Pemetaan Homemade MVC dengan Framework Web 
Dokumentasikan pemetaan komponen Homemade MVC dengan CodeIgniter 3 secara konseptual. 
### Kesimpulan 
Jelaskan hasil penguatan pemahaman arsitektur MVC dan relevansinya sebagai persiapan mempelajari 
framework web. 