<?php

declare(strict_types=1);

$safeTitle = htmlspecialchars((string) ($title ?? 'MVC OOP Pertemuan 12'), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $safeTitle ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1040px; margin: 28px auto; padding: 0 16px; color: #1f2937; }
        nav { display: flex; gap: 12px; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid #d1d5db; flex-wrap: wrap; }
        nav a { text-decoration: none; padding: 6px 12px; border-radius: 4px; background: #f3f4f6; color: #111827; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #d1d5db; padding: 8px 10px; text-align: left; font-size: 14px; }
        th { background: #f9fafb; }
        .flash { background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        .error { background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        .form-group { margin-bottom: 12px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input[type="text"], input[type="number"] { width: 100%; max-width: 460px; padding: 8px; border: 1px solid #9ca3af; border-radius: 4px; box-sizing: border-box; }
        button, .btn { display: inline-block; padding: 6px 12px; border-radius: 4px; border: 1px solid #374151; background: #111827; color: #ffffff; cursor: pointer; text-decoration: none; font-size: 13px; }
        .btn-light { background: #ffffff; color: #111827; }
        .btn-danger { background: #991b1b; border-color: #991b1b; }
        .actions { display: flex; gap: 6px; align-items: center; }
    </style>
</head>
<body>
    <nav>
        <a href="index.php?route=/">Daftar Laptop</a>
        <a href="index.php?route=/laptops/create">+ Tambah Laptop</a>
        <a href="index.php?route=/about">Info Mahasiswa</a>
        <form method="POST" action="index.php?route=/laptops/reset" style="display:inline; margin-left:auto;">
            <button type="submit" class="btn btn-light">Reset 10 Data</button>
        </form>
    </nav>

    <?php if (!empty($flash)): ?>
        <div class="flash"><?= htmlspecialchars((string) $flash, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php require $viewFile; ?>
</body>
</html>
