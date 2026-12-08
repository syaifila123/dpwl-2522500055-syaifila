<?php

class Pengembalian_model
{
    private mysqli $db;

    public function __construct()
    {
        global $db;
        if (!$db instanceof mysqli) {
            throw new RuntimeException(
                'Koneksi basis data tidak tersedia.'
            );
        }
        $this->db =$db;
    }

    /**
     * Mengambil transaksi lunas yang memiliki pembayaran DP dan pelunasan berstatus valid
     * serta belum tercatat pengembaliannya.
     */
    public function getDaftarPengembalian(): array
    {
        $sql = "SELECT
                    s.kode_sewa,
                    s.tgl_mulai,
                    s.tgl_selesai,
                    s.wkt_ambil,
                    s.status_sewa,
                    p.user_plg,
                    p.nm_lngkp,
                    p.no_hp,
                    b.kode_bayar,
                    b.tgl_wkt_byr,
                    b.nominal AS nominal_pelunasan,
                    (
                        SELECT COUNT(*)
                        FROM t_pilih tp
                        WHERE tp.kode_sewa = s.kode_sewa
                    ) AS jumlah_kendaraan
                FROM t_sewa s
                INNER JOIN t_penyewa p
                    ON p.user_plg = s.user_plg
                INNER JOIN t_bayar b
                    ON b.kode_sewa = s.kode_sewa
                    AND b.jns_byr = 'pelunasan'
                    AND b.sttus_byr = 'valid'
                WHERE s.status_sewa = 'lunas'
                    AND EXISTS (
                        SELECT 1
                        FROM t_bayar dp
                        WHERE dp.kode_sewa = s.kode_sewa
                            AND dp.jns_byr = 'dp'
                            AND dp.sttus_byr = 'valid'
                    )
                    AND NOT EXISTS (
                        SELECT 1
                        FROM t_kembali k
                        WHERE k.kode_bayar = b.kode_bayar
                    )
                ORDER BY s.tgl_selesai ASC, s.kode_sewa ASC";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException(
                'Query daftar pengembalian gagal disiapkan.'
            );
        }
        if (!$stmt->execute()) {$stmt->close();
            throw new RuntimeException(
                'Daftar pengembalian gagal diambil.'
            );
        }

        $daftar = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);$stmt->close();
        return $daftar;
    }

    /**
     * Mengambil detail transaksi, penyewa, pembayaran pelunasan, dan kendaraan.
     */
    public function getDetailPengembalian(string $kodeSewa): ?array
    {
        $kodeSewa = trim($kodeSewa);
        if ($kodeSewa === '') {
            throw new InvalidArgumentException(
                'Kode transaksi sewa wajib diisi.'
            );
        }

        $sql = "SELECT
                    s.kode_sewa,
                    s.tgl_mulai,
                    s.tgl_selesai,
                    s.wkt_ambil,
                    s.status_sewa,
                    p.user_plg,
                    p.nm_lngkp,
                    p.nik,
                    p.no_hp,
                    p.almt_lngkp,
                    b.kode_bayar,
                    b.tgl_wkt_byr,
                    b.nominal AS nominal_pelunasan,
                    b.mtode_byr,
                    b.sttus_byr
                FROM t_sewa s
                INNER JOIN t_penyewa p
                    ON p.user_plg = s.user_plg
                INNER JOIN t_bayar b
                    ON b.kode_sewa = s.kode_sewa
                    AND b.jns_byr = 'pelunasan'
                    AND b.sttus_byr = 'valid'
                WHERE s.kode_sewa = ?
                    AND s.status_sewa = 'lunas'
                    AND EXISTS (
                        SELECT 1
                        FROM t_bayar dp
                        WHERE dp.kode_sewa = s.kode_sewa
                            AND dp.jns_byr = 'dp'
                            AND dp.sttus_byr = 'valid'
                    )
                    AND NOT EXISTS (
                        SELECT 1
                        FROM t_kembali k
                        WHERE k.kode_bayar = b.kode_bayar
                    )
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException(
                'Query detail pengembalian gagal disiapkan.'
            );
        }

        $stmt->bind_param('s',$kodeSewa);
        if (!$stmt->execute()) {$stmt->close();
            throw new RuntimeException(
                'Detail pengembalian gagal diambil.'
            );
        }

        $detail = $stmt->get_result()->fetch_assoc();$stmt->close();

        if (!$detail) {
            return null;
        }

        $detail['daftar_kendaraan'] = $this->getDaftarKendaraan($kodeSewa);
        return $detail;
    }

    /**
     * Mengambil seluruh kendaraan dalam transaksi.
     */
    private function getDaftarKendaraan(string $kodeSewa): array
    {
        $sql = "SELECT
                    m.no_plat,
                    m.nm_mobil,
                    m.status_unit,
                    p.hrg_sewa,
                    p.n_hari
                FROM t_pilih p
                INNER JOIN t_mobil m
                    ON m.no_plat = p.no_plat
                WHERE p.kode_sewa = ?
                ORDER BY m.nm_mobil ASC, m.no_plat ASC";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException(
                'Query kendaraan pengembalian gagal disiapkan.'
            );
        }

        $stmt->bind_param('s',$kodeSewa);
        if (!$stmt->execute()) {$stmt->close();
            throw new RuntimeException(
                'Daftar kendaraan pengembalian gagal diambil.'
            );
        }

        $daftar = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);$stmt->close();
        return $daftar;
    }

    /**
     * Membuat kode pengembalian RET/YYYYMMDD/NN.
     * Pemanggil harus memegang named lock pengembalian harian.
     */
    private function buatKodePengembalian(string $tanggalKode): string
    {
        $pola = 'RET/' .$tanggalKode . '/%';
        $stmt =$this->db->prepare(
            "SELECT kode_kembali
             FROM t_kembali
             WHERE kode_kembali LIKE ?
             ORDER BY kode_kembali DESC
             LIMIT 1"
        );
        if (!$stmt) {
            throw new RuntimeException(
                'Pembuatan kode pengembalian gagal disiapkan.'
            );
        }

        $stmt->bind_param('s',$pola);
        if (!$stmt->execute()) {$stmt->close();
            throw new RuntimeException(
                'Pembuatan kode pengembalian gagal dijalankan.'
            );
        }

        $terakhir = $stmt->get_result()->fetch_assoc();$stmt->close();

        $nomorBerikutnya = 1;
        if ($terakhir !== null) {
            $bagianKode = explode('/', (string)$terakhir['kode_kembali']);
            $nomorBerikutnya = ((int) end($bagianKode)) + 1;
            if ($nomorBerikutnya > 99) {
                throw new RuntimeException(
                    'Nomor pengembalian harian telah mencapai batas 99.'
                );
            }
        }

        return sprintf(
            'RET/%s/%02d',
            $tanggalKode,$nomorBerikutnya
        );
    }

    /**
     * Mencatat pengembalian kendaraan.
     * Semua perubahan dilakukan dalam satu transaksi database.
     * Status kendaraan diperbarui berdasarkan kondisi pengembalian.
     */
    public function prosesPengembalian(
        string $kodeSewa,
        string $kodeBayar,
        string $statusKembali,
        string $keterangan
    ): string {
        $kodeSewa = trim($kodeSewa);
        $kodeBayar = trim($kodeBayar);
        $keterangan = trim($keterangan);

        if ($kodeSewa === '' \vert{}\vert{}$kodeBayar === '') {
            throw new InvalidArgumentException(
                'Kode transaksi dan kode pembayaran wajib diisi.'
            );
        }

        if (!in_array(
            $statusKembali,
            ['normal', 'terlambat', 'rusak'],
            true
        )) {
            throw new InvalidArgumentException(
                'Status kondisi pengembalian tidak valid.'
            );
        }

        if ($keterangan === '') {
            throw new InvalidArgumentException(
                'Keterangan kondisi pengembalian wajib diisi.'
            );
        }

        $jumlahKarakter = preg_match_all('/./us',$keterangan);
        if ($jumlahKarakter === false \vert{}\vert{}$jumlahKarakter > 255) {
            throw new InvalidArgumentException(
                'Keterangan pengembalian maksimal 255 karakter.'
            );
        }

        /*
         * Named lock digunakan untuk mencegah dua proses
         * menghasilkan nomor pengembalian harian yang sama.
         */
        $namaKunci = 'dpwl_return_code_sequence';$kunciDiperoleh = false;
        $transaksiDimulai = false;

        try {
            $stmt =$this->db->prepare(
                'SELECT GET_LOCK(?, 10) AS lock_status'
            );
            if (!$stmt) {
                throw new RuntimeException(
                    'Penguncian kode pengembalian gagal disiapkan.'
                );
            }
            $stmt->bind_param('s',$namaKunci);
            if (!$stmt->execute()) {$stmt->close();
                throw new RuntimeException(
                    'Penguncian kode pengembalian gagal dijalankan.'
                );
            }
            $hasilLock = $stmt->get_result()->fetch_assoc();$stmt->close();

            if ((int) ($hasilLock['lock_status'] ?? 0) !== 1) { throw new RuntimeException( 'Sistem gagal memperoleh penguncian kode pengembalian.' ); }$kunciDiperoleh = true;

            $this->db->begin_transaction();$transaksiDimulai = true;

            /*
             * 1. Kunci transaksi sewa.
             */
            $stmt =$this->db->prepare(
                "SELECT kode_sewa, status_sewa
                 FROM t_sewa
                 WHERE kode_sewa = ?
                 FOR UPDATE"
            );
            if (!$stmt) {
                throw new RuntimeException(
                    'Pemeriksaan transaksi gagal disiapkan.'
                );
            }
            $stmt->bind_param('s',$kodeSewa);
            if (!$stmt->execute()) {$stmt->close();
                throw new RuntimeException(
                    'Pemeriksaan transaksi gagal dijalankan.'
                );
            }
            $transaksi = $stmt->get_result()->fetch_assoc();$stmt->close();

            if (!$transaksi) {
                throw new DomainException(
                    'Transaksi sewa tidak ditemukan.'
                );
            }
            if ($transaksi['status_sewa'] !== 'lunas') {
                throw new DomainException(
                    'Transaksi tidak berstatus lunas atau telah dikembalikan.'
                );
            }

            /*
             * 2. Kunci dan validasi pembayaran pelunasan.
             */
            $stmt =$this->db->prepare(
                "SELECT
                    kode_bayar,
                    kode_sewa,
                    jns_byr,
                    sttus_byr
                 FROM t_bayar
                 WHERE kode_bayar = ?
                    AND kode_sewa = ?
                 FOR UPDATE"
            );
            if (!$stmt) { throw new RuntimeException( 'Pemeriksaan pembayaran pelunasan gagal disiapkan.' ); }$stmt->bind_param('ss', $kodeBayar,$kodeSewa);
            if (!$stmt->execute()) {$stmt->close();
                throw new RuntimeException(
                    'Pemeriksaan pembayaran pelunasan gagal dijalankan.'
                );
            }
            $pembayaran = $stmt->get_result()->fetch_assoc();$stmt->close();

            if (
                !$pembayaran ||
                $pembayaran['jns_byr'] !== 'pelunasan' \vert{}\vert{}$pembayaran['sttus_byr'] !== 'valid'
            ) {
                throw new DomainException(
                    'Pembayaran pelunasan tidak ditemukan atau belum valid.'
                );
            }

            /*
             * 3. Kunci dan validasi pembayaran DP.
             */
            $stmt =$this->db->prepare(
                "SELECT kode_bayar
                 FROM t_bayar
                 WHERE kode_sewa = ?
                    AND jns_byr = 'dp'
                    AND sttus_byr = 'valid'
                 LIMIT 1
                 FOR UPDATE"
            );
            if (!$stmt) {
                throw new RuntimeException(
                    'Pemeriksaan pembayaran DP gagal disiapkan.'
                );
            }
            $stmt->bind_param('s',$kodeSewa);
            if (!$stmt->execute()) {$stmt->close();
                throw new RuntimeException(
                    'Pemeriksaan pembayaran DP gagal dijalankan.'
                );
            }
            $pembayaranDp = $stmt->get_result()->fetch_assoc();$stmt->close();

            if (!$pembayaranDp) {
                throw new DomainException(
                    'Pembayaran DP belum valid. Pengembalian tidak dapat diproses.'
                );
            }

            /*
             * 4. Pastikan pembayaran pelunasan belum pernah
             * digunakan untuk mencatat pengembalian.
             */
            $stmt =$this->db->prepare(