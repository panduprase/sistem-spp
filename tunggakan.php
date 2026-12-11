<?php
require __DIR__ . '/includes/init.php';
$taNow = tahun_ajaran_sekarang();
$ta = $_GET['ta'] ?? $taNow;
if (!preg_match('/^\d{4}\/\d{4}$/', $ta)) { $ta = $taNow; }
$kelasId = (int)($_GET['kelas_id'] ?? 0);
$kelas = rows("SELECT id, nama FROM kelas ORDER BY nama");
// bulan yang sudah jatuh tempo pada tahun ajaran terpilih
$jt = [];
if ($ta === $taNow) {
    foreach (BULAN_AJARAN as $b) { $jt[] = $b; if ($b === (int)date('n')) { break; } }
} elseif ((int)substr($ta, 0, 4) < (int)substr($taNow, 0, 4)) {
    $jt = BULAN_AJARAN;
}
$sql = "SELECT s.id, s.nis, s.nama, k.nama kelas, k.spp FROM siswa s JOIN kelas k ON k.id=s.kelas_id WHERE s.status='Aktif'" . ($kelasId ? " AND s.kelas_id=" . $kelasId : '') . " ORDER BY k.nama, s.nama";
$siswa = rows($sql);
$paid = [];
foreach (rows("SELECT siswa_id, bulan FROM pembayaran WHERE tahun_ajaran=?", [$ta]) as $r) { $paid[$r['siswa_id']][(int)$r['bulan']] = true; }
page_header('Tunggakan SPP');
?>
<div class="toolbar"><form method="get">Tahun ajaran <select class="in" name="ta"><?php foreach (array_unique([$taNow, ((int)substr($taNow, 0, 4) - 1) . '/' . substr($taNow, 0, 4)]) as $o): ?><option<?= $o === $ta ? ' selected' : '' ?>><?= e($o) ?></option><?php endforeach; ?></select>
Kelas <select class="in" name="kelas_id"><option value="0">Semua</option><?= opt_list($kelas, $kelasId) ?></select><button class="btn">Tampilkan</button></form><button class="btn ghost" onclick="window.print()">Cetak</button></div>
<div class="tblwrap"><table class="tbl"><thead><tr><th>NIS</th><th>Siswa</th><th>Kelas</th><th>Bulan Belum Dibayar</th><th class="r">Jumlah</th><th class="r">Tunggakan</th></tr></thead><tbody>
<?php $tot = 0; $adaTunggakan = false;
foreach ($siswa as $s):
    $belum = [];
    foreach ($jt as $b) { if (empty($paid[$s['id']][$b])) { $belum[] = NAMA_BULAN[$b]; } }
    if (!$belum) { continue; }
    $adaTunggakan = true; $nom = count($belum) * $s['spp']; $tot += $nom; ?>
<tr><td><?= e($s['nis']) ?></td><td><?= e($s['nama']) ?></td><td><?= e($s['kelas']) ?></td><td><?= e(implode(', ', $belum)) ?></td><td class="r"><?= count($belum) ?> bln</td><td class="r"><?= rupiah($nom) ?></td></tr>
<?php endforeach; ?>
<?php if (!$adaTunggakan): ?><tr><td colspan="6">Tidak ada tunggakan pada filter ini.</td></tr><?php endif; ?>
</tbody><tfoot><tr><td colspan="5" class="r">Total tunggakan</td><td class="r"><?= rupiah($tot) ?></td></tr></tfoot></table></div>
<?php page_footer();
