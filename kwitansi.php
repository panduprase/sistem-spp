<?php
require __DIR__ . '/includes/init.php';
$no = $_GET['no'] ?? '';
$r = rows("SELECT p.*, s.nama, s.nis, k.nama kelas FROM pembayaran p JOIN siswa s ON s.id=p.siswa_id JOIN kelas k ON k.id=s.kelas_id WHERE p.no_kwitansi=? ORDER BY p.tahun_ajaran, FIELD(p.bulan,7,8,9,10,11,12,1,2,3,4,5,6)", [$no]);
if (!$r) { http_response_code(404); die('Kwitansi tidak ditemukan.'); }
$h = $r[0];
$total = 0;
foreach ($r as $x) { $total += $x['nominal']; }
function terbilang($n) {
    $s = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];
    $n = (int)$n;
    if ($n < 12) { return $s[$n]; }
    if ($n < 20) { return terbilang($n - 10) . ' belas'; }
    if ($n < 100) { return terbilang(intdiv($n, 10)) . ' puluh' . ($n % 10 ? ' ' . terbilang($n % 10) : ''); }
    if ($n < 200) { return 'seratus' . ($n - 100 ? ' ' . terbilang($n - 100) : ''); }
    if ($n < 1000) { return terbilang(intdiv($n, 100)) . ' ratus' . ($n % 100 ? ' ' . terbilang($n % 100) : ''); }
    if ($n < 2000) { return 'seribu' . ($n - 1000 ? ' ' . terbilang($n - 1000) : ''); }
    if ($n < 1000000) { return terbilang(intdiv($n, 1000)) . ' ribu' . ($n % 1000 ? ' ' . terbilang($n % 1000) : ''); }
    if ($n < 1000000000) { return terbilang(intdiv($n, 1000000)) . ' juta' . ($n % 1000000 ? ' ' . terbilang($n % 1000000) : ''); }
    return terbilang(intdiv($n, 1000000000)) . ' miliar' . ($n % 1000000000 ? ' ' . terbilang($n % 1000000000) : '');
}
page_header('Kwitansi ' . $no);
?>
<div class="nota">
  <div class="head"><h2>KWITANSI PEMBAYARAN SPP</h2><div class="muted"><?= e(NAMA_SEKOLAH) ?></div></div>
  <div class="meta"><div>No. Kwitansi: <b><?= e($no) ?></b></div><div>Tanggal: <?= tgl($h['tgl_bayar']) ?></div><div>Telah terima dari: <b><?= e($h['nama']) ?></b></div><div>NIS / Kelas: <?= e($h['nis']) ?> / <?= e($h['kelas']) ?></div></div>
  <table class="tbl"><thead><tr><th>Pembayaran</th><th>Tahun Ajaran</th><th class="r">Jumlah</th></tr></thead><tbody>
  <?php foreach ($r as $x): ?><tr><td>SPP <?= e(NAMA_BULAN[(int)$x['bulan']]) ?></td><td><?= e($x['tahun_ajaran']) ?></td><td class="r"><?= rupiah($x['nominal']) ?></td></tr><?php endforeach; ?>
  </tbody><tfoot><tr><td colspan="2" class="r">Total (<?= e($h['metode']) ?>)</td><td class="r"><?= rupiah($total) ?></td></tr></tfoot></table>
  <p><i>Terbilang: <?= e(ucfirst(trim(terbilang($total)))) ?> rupiah</i></p>
  <div class="meta" style="margin-top:26px;text-align:center"><div></div><div>Petugas<br><br><br>( <?= e($_SESSION['user']['nama']) ?> )</div></div>
</div>
<div class="actions noprint" style="justify-content:center"><button class="btn" onclick="window.print()">Cetak</button><a class="btn ghost" href="bayar.php">Pembayaran Baru</a></div>
<?php page_footer();
