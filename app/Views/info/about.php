<?php

declare(strict_types=1);

/** @var array<string, string> $mahasiswa */
?>
<h1>Informasi Mahasiswa &amp; Struktur MVC</h1>
<p><strong>Nama:</strong> <?= htmlspecialchars($mahasiswa['nama'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>NIM:</strong> <?= htmlspecialchars($mahasiswa['nim'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Program Studi:</strong> <?= htmlspecialchars($mahasiswa['prodi'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Fakultas:</strong> <?= htmlspecialchars($mahasiswa['fakultas'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Universitas:</strong> <?= htmlspecialchars($mahasiswa['universitas'], ENT_QUOTES, 'UTF-8') ?></p>
