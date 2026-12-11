<?php
require __DIR__ . '/includes/init.php';
$aktif = (int)val("SELECT COUNT(*) FROM siswa WHERE status='Aktif'");
$hari = val("SELECT COALESCE(SUM(nominal),0) FROM pembayaran WHERE tgl_bayar=CURDATE()");
$bulan = val("SELECT COALESCE(SUM(nominal),0) FROM pembayaran WHERE YEAR(tgl_bayar)=YEAR(CURDATE()) AND MONTH(tgl_bayar)=MONTH(CURDATE())");
$ta = tahun_ajaran_sekarang();
$last = rows("SELECT p.no_kwitansi, p.tgl_bayar, s.nama, COUNT(*) n, SUM(p.nominal) total FROM pembayaran p JOIN siswa s ON s.id=p.siswa_id GROUP BY p.no_kwitansi, p.tgl_bayar, s.nama ORDER BY MAX(p.id) DESC LIMIT 6");
page_header('Dashboard');
echo '<div class="stats">';
stat_box('Siswa aktif', $aktif);
stat_box('Tahun ajaran', $ta);
stat_box('Penerimaan hari ini', rupiah($hari));
stat_box('Penerimaan bulan ini', rupiah($bulan));
echo '</div><h3>Pembayaran Terakhir</h3><div class="tblwrap"><table class="tbl"><thead><tr><th>Kwitansi</th><th>Tanggal</th><th>Siswa</th><th class="r">Bulan</th><th class="r">Total</th></tr></thead><tbody>';
foreach ($last as $r) { echo '<tr><td><a href="kwitansi.php?no=' . urlencode($r['no_kwitansi']) . '">' . e($r['no_kwitansi']) . '</a></td><td>' . tgl($r['tgl_bayar']) . '</td><td>' . e($r['nama']) . '</td><td class="r">' . (int)$r['n'] . '</td><td class="r">' . rupiah($r['total']) . '</td></tr>'; }
if (!$last) { echo '<tr><td colspan="5">Belum ada pembayaran.</td></tr>'; }
echo '</tbody></table></div>';
page_footer();
