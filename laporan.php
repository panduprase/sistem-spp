<?php
require __DIR__ . '/includes/init.php';
$dari = $_GET['dari'] ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');
$kelasId = (int)($_GET['kelas_id'] ?? 0);
$kelas = rows("SELECT id, nama FROM kelas ORDER BY nama");
$p = [$dari, $sampai];
$sql = "SELECT p.no_kwitansi, p.tgl_bayar, p.metode, s.nis, s.nama, k.nama kelas, COUNT(*) n, SUM(p.nominal) total FROM pembayaran p JOIN siswa s ON s.id=p.siswa_id JOIN kelas k ON k.id=s.kelas_id WHERE p.tgl_bayar BETWEEN ? AND ?";
if ($kelasId) { $sql .= " AND s.kelas_id=?"; $p[] = $kelasId; }
$sql .= " GROUP BY p.no_kwitansi, p.tgl_bayar, p.metode, s.nis, s.nama, k.nama ORDER BY p.tgl_bayar, p.no_kwitansi";
$data = rows($sql, $p);
$sum = 0;
foreach ($data as $r) { $sum += $r['total']; }
page_header('Laporan Penerimaan SPP');
?>
<div class="toolbar"><form method="get">Dari <input class="in" type="date" name="dari" value="<?= e($dari) ?>"> sampai <input class="in" type="date" name="sampai" value="<?= e($sampai) ?>"> Kelas <select class="in" name="kelas_id"><option value="0">Semua</option><?= opt_list($kelas, $kelasId) ?></select><button class="btn">Tampilkan</button></form><button class="btn ghost" onclick="window.print()">Cetak</button></div>
<div class="stats"><?php stat_box('Jumlah kwitansi', count($data)); stat_box('Total penerimaan', rupiah($sum)); ?></div>
<div class="tblwrap"><table class="tbl"><thead><tr><th>Tanggal</th><th>Kwitansi</th><th>NIS</th><th>Siswa</th><th>Kelas</th><th class="r">Bulan</th><th>Metode</th><th class="r">Jumlah</th></tr></thead><tbody>
<?php foreach ($data as $r): ?><tr><td><?= tgl($r['tgl_bayar']) ?></td><td><?= e($r['no_kwitansi']) ?></td><td><?= e($r['nis']) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['kelas']) ?></td><td class="r"><?= (int)$r['n'] ?></td><td><?= e($r['metode']) ?></td><td class="r"><?= rupiah($r['total']) ?></td></tr><?php endforeach; ?>
<?php if (!$data): ?><tr><td colspan="8">Tidak ada pembayaran pada periode ini.</td></tr><?php endif; ?>
</tbody><tfoot><tr><td colspan="7" class="r">Total</td><td class="r"><?= rupiah($sum) ?></td></tr></tfoot></table></div>
<?php page_footer();
