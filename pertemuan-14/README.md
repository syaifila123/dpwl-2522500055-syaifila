# pertemuan-14
# P14 - Dasbor Analitik dan Laporan Transaksi Berbasis MVC

## A. Validasi Baseline P13

| Komponen | Hasil Pemeriksaan | Status |
| :--- | :--- | :--- |
| Sumber artefak P13 | Kode sumber dan file proyek P13 ditemukan lengkap, versi sesuai, dan tidak ada file yang rusak atau hilang. | Valid |
| Workspace dan konfigurasi | Direktori proyek, konfigurasi environment (`.env`), dependensi, serta pengaturan server lokal berjalan sesuai standar tanpa error. | Valid |
| Struktur aplikasi dan MVC | Pemisahan folder *Model*, *View*, dan *Controller* serta konfigurasi *routing* rapi dan konsisten sesuai arsitektur MVC. | Valid |
| Koneksi basis data | Aplikasi berhasil terhubung ke server basis data menggunakan kredensial yang sesuai tanpa pesan kesalahan (*connection refused* / *timeout*). | Valid |
| Tabel dan relasi basis data | Seluruh tabel, kolom, *primary key*, dan *foreign key* sesuai dengan skema database serta relasi antar tabel berfungsi dengan baik. | Valid |
| Fitur P1–P13 | Seluruh fungsionalitas utama (autentikasi, manajemen data/CRUD, dan alur transaksi dasar) telah diuji dan berjalan normal tanpa *bug* kritis. | Valid |

**Temuan dan perbaikan:**
- Tidak ditemukan kendala, *error*, maupun ketidaksesuaian pada seluruh komponen *baseline* P13, tetapi saya mengubah/menukar sidebar serah terima dan pelunasan transaksi

**Status Baseline P13:** **Siap Digunakan**

**Catatan:** Seluruh fondasi aplikasi dari P13 sudah stabil dan terverifikasi sehingga siap dilanjutkan ke tahap pengembangan dasbor analitik dan laporan transaksi pada P14.

## B. Analisis Kebutuhan Dasbor Analitik dan Laporan Transaksi 
### B.1. Kebutuhan Dasbor 
Dasbor menyajikan enam indikator utama: 
1. Total transaksi penyewaan. 
2. Total kendaraan yang disewa. 
3. Total pembayaran terverifikasi. 
4. Total nominal pembayaran terverifikasi. 
5. Total transaksi selesai. 
6. Total denda tercatat. 
Visualisasi menggunakan **Doughnut Chart** untuk menampilkan jumlah transaksi berdasarkan status. 
### B.2. Kebutuhan Pengolahan Data

Pengolahan data menggunakan tabel transaksi, penyewa, kendaraan, pembayaran, pengembalian, dan denda 
sesuai relasi basis data aplikasi. 
 
Dasar periode disesuaikan dengan jenis informasi: 
 - Transaksi dan kendaraan: `t_sewa.tgl_mulai`. - Transaksi selesai dan denda: `t_kembali.tgl_wkt_blk`. - Pembayaran: `t_bayar.tgl_wkt_byr`. 
 
Pengolahan menggunakan JOIN, prepared statement, dan fungsi agregasi dengan memperhatikan 
kemungkinan penggandaan hasil akibat relasi antartabel. 
 
### B.3. Kebutuhan Laporan 
 
Laporan menyajikan informasi transaksi, penyewa, kendaraan, status transaksi, pembayaran, dan denda 
sesuai ketersediaan data. 
 
Penyaringan dilakukan berdasarkan periode yang dipilih. Hasil rincian dan rekapitulasi harus 
konsisten dengan data sumber. 
 
### B.4. Pembagian Tanggung Jawab MVC 
 - **Model:** mengambil dan mengolah data dasbor serta laporan. - **Controller:** mengendalikan akses, memvalidasi parameter, dan menyiapkan data untuk View. - **View:** menyajikan indikator, grafik donat, filter periode, dan laporan transaksi. 
 
### B.5. Catatan Analisis 
 - Temuan atau keputusan khusus: Tidak ada. - Hal yang perlu diperhatikan saat implementasi: Tidak ada. 
 
**Status Analisis:** Selesai 

## C. Implementasi Model Dasbor Analitik dan Laporan Transaksi 
 
### C.1. Implementasi Model Dasbor 
 
Model Dasbor diimplementasikan pada `application/models/Dasbor_model.php` menggunakan PHP dan MySQLi 
prepared statement. 
 
Model ini menyediakan method untuk: 
 - `getRingkasan()` mengambil enam indikator dasbor berdasarkan periode dan kriteria pada kueri. - `getTransaksiPerStatus()` menghitung transaksi berdasarkan status penyewaan. - `getTransaksiPerPeriode()` mengelompokkan transaksi berdasarkan bulan tanggal mulai sewa. - `getPembayaranPerPeriode()` mengelompokkan pembayaran valid berdasarkan bulan waktu pembayaran. - `getLaporanTransaksi()` mengambil laporan transaksi beserta jumlah kendaraan, total pembayaran 
valid, dan total denda. 
 
Method `ambilSatuBaris()` dan `ambilSemuaBaris()` digunakan untuk menjalankan prepared statement dan 
mengembalikan hasil kueri dalam bentuk array. 
Pengolahan data menggunakan subquery dan fungsi agregasi. Pada laporan transaksi, agregasi 
kendaraan, pembayaran, dan denda dilakukan secara terpisah agar relasi one-to-many tidak 
menggandakan nilai agregat per transaksi. 
 
Periode transaksi, kendaraan, transaksi selesai, dan denda mengikuti `t_sewa.tgl_mulai`. Periode 
pembayaran mengikuti `t_bayar.tgl_wkt_byr` dengan status pembayaran `valid`. 

### D.1. Pengembangan Controller Admin 
 
Controller Dasbor dikembangkan pada `application/controllers/Admin.php` dengan mengintegrasikan 
`Dasbor_model.php`. 
 
Pengembangan meliputi: 
 - Penerapan autentikasi admin melalui `require_admin_login()`. - Penentuan periode bawaan dari awal bulan sampai tanggal hari ini. - Pengambilan parameter `tanggal_mulai` dan `tanggal_selesai`. - Validasi format dan validitas tanggal serta urutan periode. - Pemanggilan method Model untuk mengambil ringkasan indikator, transaksi berdasarkan status dan 
periode, serta pembayaran berdasarkan periode. - Pengiriman data dan pesan kesalahan ke View `admin/index`. - Pembatasan metode permintaan menggunakan method `wajibMetode()`. 
 
Validasi tanggal dilakukan melalui method `validasiTanggal()` dengan format `YYYY-MM-DD` dan zona 
waktu `Asia/Jakarta`. 

### D.2. Implementasi Controller Laporan Transaksi 
 
Controller Laporan dibuat pada `application/controllers/Laporan_controller.php` untuk menangani 
halaman laporan transaksi. 
 
Implementasi meliputi: 
 - Integrasi dengan `Dasbor_model.php`. - Penerapan autentikasi admin melalui `require_admin_login()`. - Pembatasan permintaan menggunakan metode HTTP `GET`. - Penentuan periode bawaan dari awal bulan sampai tanggal hari ini. - Pengambilan dan validasi parameter `tanggal_mulai` dan `tanggal_selesai`. - Pemanggilan method `getLaporanTransaksi()` untuk mengambil data laporan. - Penghitungan rekapitulasi pembayaran dan denda dari baris laporan yang sama. - Pengiriman data laporan, filter, rekapitulasi, dan pesan kesalahan ke View `admin/laporan_sewa`. - Penanganan kesalahan pengambilan data dari Model. 
 
Validasi periode memastikan tanggal menggunakan format `YYYY-MM-DD`, merupakan tanggal kalender yang 
valid, dan tanggal mulai tidak melebihi tanggal selesai. 

### E.1. Penambahan Route Laporan Transaksi 
 
Route laporan transaksi ditambahkan pada `application/config/routes.php` dengan pemetaan: 
 - URL: `admin/laporan/sewa` - Controller: `Laporan_controller` - Method: `sewa()` 
 
Route tersebut digunakan untuk mengakses halaman laporan transaksi melalui Controller Laporan. Route 
yang telah tersedia dari P1–P13 tetap dipertahankan. 

### E.2. Penambahan Menu Laporan Transaksi 
 
Navigasi admin dikembangkan pada `application/views/templates/sidebar.php`. 
 
Perubahan meliputi: 
 - Mengubah label Dashboard menjadi Dasbor Analitik. - Menambahkan menu Laporan dengan submenu Laporan Sewa. - Menghubungkan submenu dengan route `admin/laporan/sewa`. - Menampilkan penanda aktif pada menu sesuai route yang sedang dibuka. - Mempertahankan menu administrasi yang telah tersedia pada P1–P13. 
 
Navigasi menggunakan struktur menu AdminLTE 2.4.18 dan URL yang dibentuk melalui `site_url()`. 

### E.3. Pemeriksaan Route dan Navigasi 
 
Pemeriksaan dilakukan untuk memastikan route laporan telah diarahkan ke Controller yang sesuai dan 
navigasi P14 telah terintegrasi dengan struktur menu aplikasi. 
 
Aspek pemeriksaan meliputi: 
 
1. Route `admin/laporan/sewa` diarahkan ke `Laporan_controller/sewa`. 
2. Pemanggilan URL laporan mencapai proses pada method `sewa()`. 
3. Menu Laporan memiliki tautan menuju route `admin/laporan/sewa`. 
4. Menu Dasbor Analitik memiliki tautan menuju route dashboard. 
5. Route dan menu administrasi P1–P13 tetap dipertahankan. 

### E.3. Pemeriksaan Route dan Navigasi

Pemeriksaan dilakukan untuk memastikan route laporan telah diarahkan ke Controller yang sesuai dan navigasi P14 telah terintegrasi dengan struktur menu aplikasi.

| No. | Aspek Pemeriksaan | Hasil Aktual | Status |
| --- | --- | --- | --- |
| 1 | Pemetaan route laporan | Route `admin/laporan/sewa` berhasil ditambahkan pada `application/config/routes.php` dan terpetakan ke `Laporan_controller/sewa`. | Sesuai |
| 2 | Pemanggilan method `sewa()` | Akses ke URL `http://localhost/dpwl-nim/admin/laporan/sewa` berhasil diarahkan dan mencapai eksekusi method `sewa()` pada `Laporan_controller` (ditandai dengan munculnya pesan View `admin/laporan_sewa` belum ditemukan karena baru akan dibuat pada tahap F). | Sesuai |
| 3 | Tautan menu Laporan | Menu **Laporan** dengan submenu **Laporan Sewa** pada `application/views/templates/sidebar.php` mengarah ke `site_url('admin/laporan/sewa')` dan menampilkan penanda aktif saat dibuka. | Sesuai |
| 4 | Tautan menu Dasbor Analitik | Label menu berhasil diubah menjadi **Dasbor Analitik**, mengarah ke `site_url('admin')`, serta memperoleh penanda `active` saat berada di halaman dasbor. | Sesuai |
| 5 | Keberlanjutan route dan menu P1–P13 | Seluruh route serta menu administrasi sebelumnya (Manajemen Admin, Manajemen Kendaraan, Verifikasi Pembayaran, Serah Terima, Pelunasan Transaksi, Pengembalian Kendaraan, Denda Keterlambatan, dan Logout) tetap tersedia dan berfungsi normal. | Sesuai |
| 6 | Pengendalian akses admin | Method `sewa()` pada `Laporan_controller` memanggil `require_admin_login()` sehingga akses halaman laporan tetap dilindungi oleh mekanisme autentikasi admin. | Sesuai |

**Catatan temuan dan perbaikan:**
- Muncul pesan View `admin/laporan_sewa` tidak ditemukan saat mengakses `admin/laporan/sewa`. Hal ini sesuai dengan ketentuan tahap E.3 karena menunjukkan Controller sudah berhasil mencapai proses pemanggilan View, dan pembuatan file View akan dilanjutkan pada tahap F. Tidak ditemukan kendala lain.

**Status Pemeriksaan E.3:** Sesuai

### F.1. Pengembangan View Dasbor Admin 
 
View dasbor admin dikembangkan pada `application/views/admin/index.php`. 
 
Hasil implementasi meliputi: 
 
1. Enam indikator utama dasbor. 
2. Filter periode berdasarkan tanggal mulai dan tanggal selesai. 
3. Informasi periode yang dipilih. 
4. Satu grafik Doughnut berdasarkan status transaksi. 
5. Keterangan status dan jumlah transaksi. 
6. Integrasi Chart.js menggunakan aset lokal AdminLTE 2.4.18. 
7. Penanganan kondisi data kosong. 
 
**Catatan temuan dan perbaikan:** 
 - Tidak ada perbaikan 
 **Status Implementasi:** 
 - Selesai 

 ### F.2. Pengembangan View Laporan Transaksi 
View laporan transaksi dibuat pada `application/views/admin/laporan_sewa.php`. 
Hasil implementasi meliputi: 
1. Filter laporan berdasarkan tanggal mulai dan tanggal selesai. 
2. Informasi periode laporan. 
3. Rekapitulasi total pembayaran valid dan total denda. 
4. Tabel rincian transaksi dan identitas penyewa. 
5. Informasi periode sewa, kendaraan, dan status transaksi. 
6. Total pembayaran valid dan total denda per transaksi. 
7. Penanganan kondisi laporan tanpa data. 
**Catatan temuan dan perbaikan:** - Tidak ada perbaikan
**Status Implementasi:** - Selesai

### F.3. Pengujian View Dasbor dan Laporan Sewa

| No. | Skenario                                        | Hasil Aktual                                                                                                                              | Status   |
| --- | ----------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- | -------- |
| 1   | Menampilkan dasbor analitik                     | Dasbor analitik berhasil ditampilkan dengan enam indikator utama (KPI) sesuai data pada basis data.                                       | Berhasil |
| 2   | Filter periode dasbor                           | Filter tanggal mulai dan selesai berfungsi; indikator dan grafik berubah sesuai periode, serta bernilai nol jika tidak ada transaksi.     | Berhasil |
| 3   | Menampilkan grafik transaksi berdasarkan status | Grafik Doughnut dan keterangan jumlah setiap status transaksi berhasil ditampilkan menggunakan aset lokal Chart.js AdminLTE 2.4.18.       | Berhasil |
| 4   | Menampilkan halaman Laporan Sewa                | Halaman Laporan Sewa berhasil diakses melalui menu Laporan > Laporan Sewa tanpa kendala.                                                  | Berhasil |
| 5   | Filter periode laporan                          | Filter periode laporan berfungsi dengan baik; menampilkan pesan informasi bahwa transaksi tidak ditemukan jika periode kosong.            | Berhasil |
| 6   | Menampilkan ringkasan pembayaran dan denda      | Rekapitulasi total pembayaran sewa berstatus valid dan total denda tampil akurat sesuai baris transaksi pada periode yang dipilih.        | Berhasil |
| 7   | Menampilkan tabel laporan transaksi             | Tabel rincian berhasil menampilkan kolom kode sewa, penyewa, periode sewa, waktu ambil, jumlah kendaraan, status, pembayaran, dan denda.  | Berhasil |
| 8   | Pengujian regresi menu dan fitur P1–P13         | Seluruh menu navigasi dan fitur administrasi dari pertemuan sebelumnya (P1–P13) tetap dapat diakses dan berfungsi dengan baik.            | Berhasil |

Catatan pengujian:
- Tanggal pengujian: 17 Desember 2026
- Data uji: Periode 26 November 2026 – 10 Desember 2026 (5 transaksi sewa pada database db_dpwl_wulan: 4 selesai, 1 ditolak).
- Temuan: Tidak ada.
- Perbaikan: Tidak ada.