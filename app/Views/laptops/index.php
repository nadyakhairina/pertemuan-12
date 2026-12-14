<?php

declare(strict_types=1);

/** @var array<int, array<string, mixed>> $laptops */
?>
<h1>Daftar Katalog Laptop (<?= count($laptops) ?> Unit)</h1>
<p>Nadya Khairina (NIM: 24.24.032832) - Pendidikan Teknologi Informasi, UMP</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>ID</th>
            <th>Merk</th>
            <th>Model</th>
            <th>Prosesor</th>
            <th>RAM</th>
            <th>Storage</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($laptops) === 0): ?>
            <tr><td colspan="10">Belum ada data laptop.</td></tr>
        <?php else: ?>
            <?php foreach ($laptops as $index => $item): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars((string) $item['id'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $item['merk'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $item['model'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $item['prosesor'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $item['ram_gb'], ENT_QUOTES, 'UTF-8') ?> GB</td>
                    <td><?= htmlspecialchars((string) $item['penyimpanan_gb'], ENT_QUOTES, 'UTF-8') ?> GB</td>
                    <td>Rp<?= htmlspecialchars(number_format((int) $item['harga'], 0, ',', '.'), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $item['stok'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-light" href="index.php?route=/laptops/edit&amp;id=<?= urlencode((string) $item['id']) ?>">Ubah</a>
                            <form method="POST" action="index.php?route=/laptops/delete" onsubmit="return confirm('Hapus data laptop ini?');">
                                <input type="hidden" name="id" value="<?= htmlspecialchars((string) $item['id'], ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
