<?php
require __DIR__ . '/includes/init.php';
$qs = trim($_GET['q'] ?? '');
$p = [];
$where = '';
if ($qs !== '') { $where = ' WHERE s.nama LIKE ? OR s.nis LIKE ? OR p.no_kwitansi LIKE ?'; $p = ['%' . $qs . '%', '%' . $qs . '%', '%' . $qs . '%']; }
$data = rows("SELECT p.no_kwitansi, p.tgl_bayar, p.metode, s.nama, s.nis, COUNT(*) n, SUM(p.nominal) total FROM pembayaran p JOIN siswa s ON s.id=p.siswa_id$where GROUP BY p.no_kwitansi, p.tgl_bayar, p.metode, s.nama, s.nis ORDER BY MAX(p.id) DESC LIMIT 300", $p);
page_header('Riwayat Pembayaran');
?>
<div class="toolbar"><form method="get"><input class="in" name="q" placeholder="Cari nama / NIS / kwitansi" value="<?= e($qs) ?>" style="width:250px"><button class="btn ghost">Cari</button></form><a class="btn" href="bayar.php">+ Pembayaran</a></div>
<div class="tblwrap"><table class="tbl"><thead><tr><th>Kwitansi</th><th>Tanggal</th><th>NIS</th><th>Siswa</th><th class="r">Bulan</th><th>Metode</th><th class="r">Total</th></tr></thead><tbody>
<?php foreach ($data as $r): ?><tr><td><a href="kwitansi.php?no=<?= urlencode($r['no_kwitansi']) ?>"><?= e($r['no_kwitansi']) ?></a></td><td><?= tgl($r['tgl_bayar']) ?></td><td><?= e($r['nis']) ?></td><td><?= e($r['nama']) ?></td><td class="r"><?= (int)$r['n'] ?></td><td><?= e($r['metode']) ?></td><td class="r"><?= rupiah($r['total']) ?></td></tr><?php endforeach; ?>
<?php if (!$data): ?><tr><td colspan="7">Belum ada pembayaran.</td></tr><?php endif; ?>
</tbody></table></div>
<?php page_footer();
