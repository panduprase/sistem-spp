<?php
require __DIR__ . '/includes/init.php';
$siswaList = rows("SELECT s.id, s.nis, s.nama, k.nama kelas FROM siswa s JOIN kelas k ON k.id=s.kelas_id WHERE s.status='Aktif' ORDER BY s.nama");
$y = (int)date('Y');
$taOpsi = [($y - 1) . '/' . $y, $y . '/' . ($y + 1), ($y + 1) . '/' . ($y + 2), ($y - 2) . '/' . ($y - 1)];
$taNow = tahun_ajaran_sekarang();
$sid = (int)($_GET['siswa_id'] ?? $_POST['siswa_id'] ?? 0);
$ta = $_GET['ta'] ?? $_POST['ta'] ?? $taNow;
if (!preg_match('/^\d{4}\/\d{4}$/', $ta)) { $ta = $taNow; }
$err = [];
$s = $sid ? row("SELECT s.*, k.nama kelas, k.spp FROM siswa s JOIN kelas k ON k.id=s.kelas_id WHERE s.id=? AND s.status='Aktif'", [$sid]) : null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $s) {
    $pilih = array_map('intval', $_POST['bulan'] ?? []);
    $pilih = array_values(array_unique(array_filter($pilih, function ($b) { return in_array($b, BULAN_AJARAN, true); })));
    $tglBayar = post('tgl_bayar', date('Y-m-d'));
    $metode = post('metode', 'Tunai');
    if (!$pilih) { $err[] = 'Pilih minimal satu bulan yang akan dibayar.'; }
    if (!strtotime($tglBayar)) { $err[] = 'Tanggal bayar tidak valid.'; }
    if (!in_array($metode, ['Tunai', 'Transfer'], true)) { $err[] = 'Metode pembayaran tidak valid.'; }
    if (!$err) {
        try {
            $pdo->beginTransaction();
            $pref = 'KW-' . date('Ym') . '-';
            $n = (int)val("SELECT COUNT(DISTINCT no_kwitansi) FROM pembayaran WHERE no_kwitansi LIKE ?", [$pref . '%']);
            $no = $pref . str_pad($n + 1, 4, '0', STR_PAD_LEFT);
            foreach ($pilih as $b) {
                q("INSERT INTO pembayaran (no_kwitansi, siswa_id, tahun_ajaran, bulan, nominal, tgl_bayar, metode, user_id) VALUES (?,?,?,?,?,?,?,?)",
                  [$no, $sid, $ta, $b, $s['spp'], $tglBayar, $metode, $_SESSION['user']['id']]);
            }
            $pdo->commit();
            flash('Pembayaran berhasil dicatat (' . $no . ').');
            redirect('kwitansi.php?no=' . urlencode($no));
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            $err[] = ((string)$ex->getCode() === '23000') ? 'Salah satu bulan sudah lunas. Muat ulang halaman.' : 'Pembayaran gagal disimpan.';
        }
    }
}
page_header('Pembayaran SPP');
if ($err) { echo '<div class="alert err">' . implode('<br>', array_map('e', $err)) . '</div>'; }
?>
<form method="get" class="card form"><div class="grid2">
  <div><label>Siswa</label><select name="siswa_id" onchange="this.form.submit()"><option value="">- pilih siswa -</option>
    <?php foreach ($siswaList as $x): ?><option value="<?= (int)$x['id'] ?>"<?= $sid === (int)$x['id'] ? ' selected' : '' ?>><?= e($x['nis'] . ' - ' . $x['nama'] . ' (' . $x['kelas'] . ')') ?></option><?php endforeach; ?></select></div>
  <div><label>Tahun Ajaran</label><select name="ta" onchange="this.form.submit()"><?php foreach (array_unique(array_merge([$taNow], $taOpsi)) as $o): ?><option<?= $o === $ta ? ' selected' : '' ?>><?= e($o) ?></option><?php endforeach; ?></select></div>
</div></form>
<?php if ($s):
    $paid = [];
    foreach (rows("SELECT bulan, tgl_bayar, no_kwitansi FROM pembayaran WHERE siswa_id=? AND tahun_ajaran=?", [$sid, $ta]) as $r) { $paid[(int)$r['bulan']] = $r; }
?>
<form method="post" class="card form"><?= csrf_field() ?><input type="hidden" name="siswa_id" value="<?= $sid ?>"><input type="hidden" name="ta" value="<?= e($ta) ?>">
  <p><b><?= e($s['nama']) ?></b> &middot; <?= e($s['kelas']) ?> &middot; SPP <b><?= rupiah($s['spp']) ?></b> / bulan</p>
  <div class="tblwrap"><table class="tbl"><thead><tr><th style="width:50px">Bayar</th><th>Bulan</th><th>Status</th></tr></thead><tbody>
  <?php foreach (BULAN_AJARAN as $b): $p = $paid[$b] ?? null; ?>
    <tr><td><?php if (!$p): ?><input type="checkbox" name="bulan[]" value="<?= $b ?>" class="cb" onchange="hit()"><?php endif; ?></td><td><?= e(NAMA_BULAN[$b]) ?></td>
    <td><?= $p ? badge('Lunas ' . tgl($p['tgl_bayar']), 'ok') . ' <a href="kwitansi.php?no=' . urlencode($p['no_kwitansi']) . '">' . e($p['no_kwitansi']) . '</a>' : badge('Belum dibayar', 'warn') ?></td></tr>
  <?php endforeach; ?></tbody></table></div>
  <div class="grid2"><div><label>Tanggal Bayar</label><input type="date" name="tgl_bayar" value="<?= date('Y-m-d') ?>"></div>
  <div><label>Metode</label><select name="metode"><option>Tunai</option><option>Transfer</option></select></div></div>
  <div class="sum"><div>Bulan dipilih<b id="jml">0</b></div><div>Total bayar<b id="tot">Rp 0</b></div></div>
  <div class="actions"><button class="btn">Bayar &amp; Cetak Kwitansi</button></div>
</form>
<script>var SPP = <?= (float)$s['spp'] ?>;function hit(){var n=document.querySelectorAll('.cb:checked').length;document.getElementById('jml').textContent=n;document.getElementById('tot').textContent=rp(n*SPP);}</script>
<?php endif; ?>
<?php page_footer();
