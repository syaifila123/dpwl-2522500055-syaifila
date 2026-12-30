<?php
require APPPATH . '/views/templates/header.php';
require APPPATH . '/views/templates/sidebar.php';
$filter = $filter ?? ['tanggal_mulai' => '', 'tanggal_selesai' => ''];
$errors = $errors ?? [];
$laporan = $laporan ?? [];
$totalPembayaranSewa = (float) ($total_pembayaran_sewa ?? 0);
$totalDenda = (float) ($total_denda ?? 0);
$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$urlKembali = site_url('admin/laporan/sewa') . '?' . http_build_query([
  'tanggal_mulai' => $filter['tanggal_mulai'],
  'tanggal_selesai' => $filter['tanggal_selesai']
]);
$tglMulaiFmt = $filter['tanggal_mulai'] ? date('d-m-Y', strtotime($filter['tanggal_mulai'])) : '-';
$tglSelesaiFmt = $filter['tanggal_selesai'] ? date('d-m-Y', strtotime($filter['tanggal_selesai'])) : '-';
?>
<style>
  .cetak-area {
    background: #fff;
    padding: 24px;
    color: #222;
  }
  .cetak-header {
    text-align: center;
    margin-bottom: 18px;
    border-bottom: 2px solid #222;
    padding-bottom: 10px;
  }
  .cetak-header h2 {
    margin: 0 0 4px 0;
    font-size: 20px;
    font-weight: 700;
  }
  .cetak-header p {
    margin: 0;
    color: #555;
    font-size: 12px;
  }
  .cetak-periode {
    font-size: 12px;
    margin-bottom: 14px;
  }
  .cetak-summary {
    display: flex;
    gap: 12px;
    margin-bottom: 16px;
  }
  .cetak-summary-box {
    flex: 1;
    border: 1px solid #999;
    padding: 10px 12px;
  }
  .cetak-summary-box .label-box {
    font-size: 11px;
    color: #555;
    margin-bottom: 4px;
  }
  .cetak-summary-box .nilai-box {
    font-size: 15px;
    font-weight: 700;
  }
  @media print {
    .main-header,
    .main-sidebar,
    .main-footer,
    .content-header,
    .no-print {
      display: none !important;
    }
    .content-wrapper,
    .content {
      margin: 0 !important;
      padding: 0 !important;
      background: #fff !important;
    }
    .cetak-area {
      padding: 0 !important;
    }
    table {
      font-size: 11px;
    }
  }
</style>

<div class="content-wrapper">
  <section class="content">
    <div class="box box-default cetak-area">
      <?php if ($errors): ?>
        <div class="alert alert-danger no-print">
          <strong>Laporan belum dapat dicetak.</strong>
          <ul><?php foreach ($errors as $pesan): ?><li><?= $e($pesan) ?></li><?php endforeach; ?></ul>
        </div>
      <?php endif; ?>

      <div class="cetak-header">
        <h2>LAPORAN SEWA KENDARAAN</h2>
        <p>Rekapitulasi transaksi penyewaan kendaraan</p>
      </div>

      <div class="cetak-periode">
        <strong>Periode:</strong> <?= $e($tglMulaiFmt) ?> s.d. <?= $e($tglSelesaiFmt) ?>
      </div>

      <div class="cetak-summary">
        <div class="cetak-summary-box">
          <div class="label-box">Total Pembayaran Sewa (Valid)</div>
          <div class="nilai-box">Rp <?= number_format($totalPembayaranSewa, 0, ',', '.') ?></div>
        </div>
        <div class="cetak-summary-box">
          <div class="label-box">Total Denda</div>
          <div class="nilai-box">Rp <?= number_format($totalDenda, 0, ',', '.') ?></div>
        </div>
        <div class="cetak-summary-box">
          <div class="label-box">Jumlah Transaksi</div>
          <div class="nilai-box"><?= number_format(count($laporan), 0, ',', '.') ?> transaksi</div>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th class="text-center">No.</th>
              <th>Kode Sewa</th>
              <th>Penyewa</th>
              <th>Tanggal Mulai</th>
              <th>Tanggal Selesai</th>
              <th>Waktu Ambil</th>
              <th class="text-center">Jumlah Kendaraan</th>
              <th>Status</th>
              <th class="text-right">Pembayaran Valid</th>
              <th class="text-right">Total Denda</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!$laporan): ?>
              <tr>
                <td colspan="10" class="text-center">Tidak terdapat transaksi sewa pada periode yang dipilih.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($laporan as $i => $baris): ?>
                <tr>
                  <td class="text-center"><?= $i + 1 ?></td>
                  <td><?= $e($baris['kode_sewa'] ?? '') ?></td>
                  <td><?= $e($baris['nm_lngkp'] ?? '') ?><br><small><?= $e($baris['user_plg'] ?? '') ?></small></td>
                  <td><?= $e($baris['tgl_mulai'] ?? '') ?></td>
                  <td><?= $e($baris['tgl_selesai'] ?? '') ?></td>
                  <td><?= $e($baris['wkt_ambil'] ?? '') ?></td>
                  <td class="text-center"><?= number_format((int) ($baris['jumlah_kendaraan'] ?? 0), 0, ',', '.') ?></td>
                  <td><?= $e($baris['status_sewa'] ?? '') ?></td>
                  <td class="text-right">Rp <?= number_format((float) ($baris['total_pembayaran_valid'] ?? 0), 0, ',', '.') ?></td>
                  <td class="text-right">Rp <?= number_format((float) ($baris['total_denda'] ?? 0), 0, ',', '.') ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="text-center no-print" style="margin-top:16px;">
        <button type="button" onclick="window.print()" class="btn btn-primary">
          <i class="fa fa-print"></i> Cetak / Simpan sbg PDF
        </button>
        <a href="<?= $e($urlKembali) ?>" class="btn btn-default">
          <i class="fa fa-arrow-left"></i> Kembali ke Laporan
        </a>
      </div>
    </div>
  </section>
</div>
<?php require APPPATH . '/views/templates/footer.php'; ?>
