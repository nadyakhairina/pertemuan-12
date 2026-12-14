<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Laptop;

class LaptopController
{
    public function index(): void
    {
        $laptops = Laptop::all();
        $flash = $this->consumeFlash();

        $this->render('laptops/index', [
            'title' => 'Daftar 10 Laptop - MVC OOP',
            'laptops' => $laptops,
            'flash' => $flash,
        ]);
    }

    public function createForm(): void
    {
        $this->render('laptops/create', [
            'title' => 'Tambah Data Laptop',
            'error' => null,
            'old' => [],
        ]);
    }

    public function store(): void
    {
        $merk = trim((string) ($_POST['merk'] ?? ''));
        $model = trim((string) ($_POST['model'] ?? ''));
        $prosesor = trim((string) ($_POST['prosesor'] ?? ''));
        $ramGb = (int) ($_POST['ram_gb'] ?? 0);
        $penyimpananGb = (int) ($_POST['penyimpanan_gb'] ?? 0);
        $harga = (int) ($_POST['harga'] ?? 0);
        $stok = (int) ($_POST['stok'] ?? 0);

        if ($merk === '' || $model === '' || $prosesor === '' || $ramGb <= 0 || $penyimpananGb <= 0 || $harga <= 0) {
            $this->render('laptops/create', [
                'title' => 'Tambah Data Laptop',
                'error' => 'Semua field utama wajib diisi dengan nilai yang valid.',
                'old' => $_POST,
            ]);
            return;
        }

        $created = Laptop::create([
            'merk' => $merk,
            'model' => $model,
            'prosesor' => $prosesor,
            'ram_gb' => $ramGb,
            'penyimpanan_gb' => $penyimpananGb,
            'harga' => $harga,
            'stok' => $stok,
        ]);

        $this->setFlash("Data laptop \"{$created['merk']} {$created['model']}\" berhasil ditambahkan.");
        $this->redirect('/');
    }

    public function editForm(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $laptop = Laptop::find($id);

        if ($laptop === null) {
            $this->setFlash("Data laptop dengan ID #{$id} tidak ditemukan.");
            $this->redirect('/');
        }

        $this->render('laptops/edit', [
            'title' => 'Ubah Data Laptop #' . $id,
            'laptop' => $laptop,
            'error' => null,
        ]);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $merk = trim((string) ($_POST['merk'] ?? ''));
        $model = trim((string) ($_POST['model'] ?? ''));
        $prosesor = trim((string) ($_POST['prosesor'] ?? ''));
        $ramGb = (int) ($_POST['ram_gb'] ?? 0);
        $penyimpananGb = (int) ($_POST['penyimpanan_gb'] ?? 0);
        $harga = (int) ($_POST['harga'] ?? 0);
        $stok = (int) ($_POST['stok'] ?? 0);

        if ($id <= 0 || $merk === '' || $model === '' || $prosesor === '') {
            $existing = Laptop::find($id) ?? ['id' => $id];
            $this->render('laptops/edit', [
                'title' => 'Ubah Data Laptop #' . $id,
                'laptop' => array_merge($existing, $_POST),
                'error' => 'ID, Merk, Model, dan Prosesor wajib diisi.',
            ]);
            return;
        }

        Laptop::update($id, [
            'merk' => $merk,
            'model' => $model,
            'prosesor' => $prosesor,
            'ram_gb' => $ramGb,
            'penyimpanan_gb' => $penyimpananGb,
            'harga' => $harga,
            'stok' => $stok,
        ]);

        $this->setFlash("Data laptop ID #{$id} berhasil diperbarui.");
        $this->redirect('/');
    }

    public function destroy(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0 && Laptop::delete($id)) {
            $this->setFlash("Data laptop ID #{$id} berhasil dihapus.");
        } else {
            $this->setFlash("Gagal menghapus data laptop ID #{$id}.");
        }

        $this->redirect('/');
    }

    public function resetData(): void
    {
        Laptop::reset();
        $this->setFlash('Data berhasil direset ke 10 data awal laptop.');
        $this->redirect('/');
    }

    /** @param array<string, mixed> $data */
    private function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = __DIR__ . '/../Views/' . $view . '.php';
        require __DIR__ . '/../Views/layout.php';
    }

    private function redirect(string $path): never
    {
        header('Location: index.php?route=' . urlencode($path));
        exit;
    }

    private function setFlash(string $message): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $_SESSION['flash_message'] = $message;
    }

    private function consumeFlash(): ?string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $msg = $_SESSION['flash_message'] ?? null;
        unset($_SESSION['flash_message']);

        return is_string($msg) ? $msg : null;
    }
}
