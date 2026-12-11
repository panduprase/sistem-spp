<?php
require __DIR__ . '/includes/init.php';
crud([
    'table' => 'kelas', 'title' => 'Kelas & Tarif SPP',
    'fields' => ['nama' => ['label' => 'Nama Kelas', 'required' => true], 'spp' => ['label' => 'SPP per Bulan (Rp)', 'type' => 'number', 'required' => true, 'min' => 0, 'fmt' => 'rupiah']],
    'search' => ['nama'], 'order' => 'nama ASC',
]);
