<?php

declare(strict_types=1);

/** @var array<string, mixed> $laptop */
/** @var string|null $error */
$idVal = htmlspecialchars((string) ($laptop['id'] ?? ''), ENT_QUOTES, 'UTF-8');
?>
<h1>Ubah Data Laptop #<?= $idVal ?></h1>

<?php if (!empty($error)): ?>
    <div class="error"><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<form method="POST" action="index.php?route=/laptops/update">
    <input type="hidden" name="id" value="<?= $idVal ?>">
    <div class="form-group">
        <label for="merk">Merk</label>
        <input type="text" id="merk" name="merk" value="<?= htmlspecialchars((string) ($laptop['merk'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="model">Model</label>
        <input type="text" id="model" name="model" value="<?= htmlspecialchars((string) ($laptop['model'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="prosesor">Prosesor</label>
        <input type="text" id="prosesor" name="prosesor" value="<?= htmlspecialchars((string) ($laptop['prosesor'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="ram_gb">RAM (GB)</label>
        <input type="number" id="ram_gb" name="ram_gb" min="1" value="<?= htmlspecialchars((string) ($laptop['ram_gb'] ?? '8'), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="penyimpanan_gb">Penyimpanan SSD (GB)</label>
        <input type="number" id="penyimpanan_gb" name="penyimpanan_gb" min="64" value="<?= htmlspecialchars((string) ($laptop['penyimpanan_gb'] ?? '512'), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="harga">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" min="1" value="<?= htmlspecialchars((string) ($laptop['harga'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" min="0" value="<?= htmlspecialchars((string) ($laptop['stok'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <button type="submit">Perbarui Laptop</button>
    <a class="btn btn-light" href="index.php?route=/">Batal</a>
</form>
