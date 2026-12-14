<?php

declare(strict_types=1);

/** @var string|null $error */
/** @var array<string, mixed> $old */
?>
<h1>Tambah Data Laptop</h1>

<?php if (!empty($error)): ?>
    <div class="error"><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<form method="POST" action="index.php?route=/laptops/store">
    <div class="form-group">
        <label for="merk">Merk</label>
        <input type="text" id="merk" name="merk" value="<?= htmlspecialchars((string) ($old['merk'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="model">Model</label>
        <input type="text" id="model" name="model" value="<?= htmlspecialchars((string) ($old['model'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="prosesor">Prosesor</label>
        <input type="text" id="prosesor" name="prosesor" value="<?= htmlspecialchars((string) ($old['prosesor'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="ram_gb">RAM (GB)</label>
        <input type="number" id="ram_gb" name="ram_gb" min="1" value="<?= htmlspecialchars((string) ($old['ram_gb'] ?? '8'), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="penyimpanan_gb">Penyimpanan SSD (GB)</label>
        <input type="number" id="penyimpanan_gb" name="penyimpanan_gb" min="64" value="<?= htmlspecialchars((string) ($old['penyimpanan_gb'] ?? '512'), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="harga">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" min="1" value="<?= htmlspecialchars((string) ($old['harga'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" min="0" value="<?= htmlspecialchars((string) ($old['stok'] ?? '1'), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <button type="submit">Simpan Laptop</button>
    <a class="btn btn-light" href="index.php?route=/">Batal</a>
</form>
