<?php
require __DIR__ . '/includes/init.php';
crud([
    'table' => 'siswa', 'title' => 'Data Siswa',
    'fields' => [
        'nis' => ['label' => 'NIS', 'required' => true],
        'nama' => ['label' => 'Nama Siswa', 'required' => true],
        'kelas_id' => ['label' => 'Kelas', 'type' => 'select', 'required' => true, 'options_sql' => 'SELECT id, nama FROM kelas ORDER BY nama'],
        'telepon_ortu' => ['label' => 'Telepon Orang Tua'],
        'status' => ['label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['Aktif' => 'Aktif', 'Lulus' => 'Lulus', 'Pindah' => 'Pindah']],
    ],
    'list' => ['nis', 'nama', 'kelas_id', 'telepon_ortu', 'status'], 'search' => ['nis', 'nama'], 'order' => 'nama ASC',
]);
