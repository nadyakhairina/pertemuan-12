<?php

declare(strict_types=1);

namespace App\Models;

class Laptop
{
    public function __construct(
        public int $id,
        public string $merk,
        public string $model,
        public string $prosesor,
        public int $ramGb,
        public int $penyimpananGb,
        public int $harga,
        public int $stok
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'merk' => $this->merk,
            'model' => $this->model,
            'prosesor' => $this->prosesor,
            'ram_gb' => $this->ramGb,
            'penyimpanan_gb' => $this->penyimpananGb,
            'harga' => $this->harga,
            'stok' => $this->stok,
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private static function seedData(): array
    {
        return [
            ['id' => 1, 'merk' => 'ASUS', 'model' => 'Vivobook 14 A1404ZA', 'prosesor' => 'Intel Core i5-1235U', 'ram_gb' => 8, 'penyimpanan_gb' => 512, 'harga' => 7850000, 'stok' => 12],
            ['id' => 2, 'merk' => 'Lenovo', 'model' => 'IdeaPad Slim 3 14IAN8', 'prosesor' => 'Intel Core i3-N305', 'ram_gb' => 8, 'penyimpanan_gb' => 512, 'harga' => 6150000, 'stok' => 15],
            ['id' => 3, 'merk' => 'Acer', 'model' => 'Aspire 5 Slim A514-56M', 'prosesor' => 'Intel Core i5-1335U', 'ram_gb' => 16, 'penyimpanan_gb' => 512, 'harga' => 8900000, 'stok' => 9],
            ['id' => 4, 'merk' => 'HP', 'model' => 'Pavilion Aero 13-be2000AU', 'prosesor' => 'AMD Ryzen 5 7535U', 'ram_gb' => 16, 'penyimpanan_gb' => 512, 'harga' => 10450000, 'stok' => 7],
            ['id' => 5, 'merk' => 'MSI', 'model' => 'Modern 14 C12MO', 'prosesor' => 'Intel Core i7-1255U', 'ram_gb' => 16, 'penyimpanan_gb' => 512, 'harga' => 9750000, 'stok' => 6],
            ['id' => 6, 'merk' => 'Apple', 'model' => 'MacBook Air M2 13"', 'prosesor' => 'Apple M2 8-Core CPU', 'ram_gb' => 8, 'penyimpanan_gb' => 256, 'harga' => 14900000, 'stok' => 5],
            ['id' => 7, 'merk' => 'ASUS', 'model' => 'TUF Gaming A15 FA506NF', 'prosesor' => 'AMD Ryzen 5 7535HS', 'ram_gb' => 8, 'penyimpanan_gb' => 512, 'harga' => 11200000, 'stok' => 8],
            ['id' => 8, 'merk' => 'Lenovo', 'model' => 'LOQ 15IRX9', 'prosesor' => 'Intel Core i5-13450HX', 'ram_gb' => 12, 'penyimpanan_gb' => 512, 'harga' => 12600000, 'stok' => 10],
            ['id' => 9, 'merk' => 'Dell', 'model' => 'Inspiron 14 5430', 'prosesor' => 'Intel Core i5-1340P', 'ram_gb' => 16, 'penyimpanan_gb' => 512, 'harga' => 11850000, 'stok' => 4],
            ['id' => 10, 'merk' => 'Axioo', 'model' => 'Hype 5 AMD X5-2', 'prosesor' => 'AMD Ryzen 5 5500U', 'ram_gb' => 16, 'penyimpanan_gb' => 512, 'harga' => 5699000, 'stok' => 20],
        ];
    }

    private static function ensureSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['laptops']) || !is_array($_SESSION['laptops'])) {
            $_SESSION['laptops'] = self::seedData();
        }
    }

    /** @return array<int, array<string, mixed>> */
    public static function all(): array
    {
        self::ensureSession();

        return array_values($_SESSION['laptops']);
    }

    /** @return array<string, mixed>|null */
    public static function find(int $id): ?array
    {
        self::ensureSession();

        foreach ($_SESSION['laptops'] as $item) {
            if ((int) $item['id'] === $id) {
                return $item;
            }
        }

        return null;
    }

    /** @param array<string, mixed> $input */
    public static function create(array $input): array
    {
        self::ensureSession();

        $maxId = 0;
        foreach ($_SESSION['laptops'] as $item) {
            $maxId = max($maxId, (int) $item['id']);
        }

        $record = [
            'id' => $maxId + 1,
            'merk' => trim((string) ($input['merk'] ?? '')),
            'model' => trim((string) ($input['model'] ?? '')),
            'prosesor' => trim((string) ($input['prosesor'] ?? '')),
            'ram_gb' => max(1, (int) ($input['ram_gb'] ?? 8)),
            'penyimpanan_gb' => max(64, (int) ($input['penyimpanan_gb'] ?? 256)),
            'harga' => max(0, (int) ($input['harga'] ?? 0)),
            'stok' => max(0, (int) ($input['stok'] ?? 0)),
        ];

        $_SESSION['laptops'][] = $record;

        return $record;
    }

    /** @param array<string, mixed> $input */
    public static function update(int $id, array $input): bool
    {
        self::ensureSession();

        foreach ($_SESSION['laptops'] as $index => $item) {
            if ((int) $item['id'] === $id) {
                $_SESSION['laptops'][$index] = [
                    'id' => $id,
                    'merk' => trim((string) ($input['merk'] ?? $item['merk'])),
                    'model' => trim((string) ($input['model'] ?? $item['model'])),
                    'prosesor' => trim((string) ($input['prosesor'] ?? $item['prosesor'])),
                    'ram_gb' => max(1, (int) ($input['ram_gb'] ?? $item['ram_gb'])),
                    'penyimpanan_gb' => max(64, (int) ($input['penyimpanan_gb'] ?? $item['penyimpanan_gb'])),
                    'harga' => max(0, (int) ($input['harga'] ?? $item['harga'])),
                    'stok' => max(0, (int) ($input['stok'] ?? $item['stok'])),
                ];

                return true;
            }
        }

        return false;
    }

    public static function delete(int $id): bool
    {
        self::ensureSession();

        foreach ($_SESSION['laptops'] as $index => $item) {
            if ((int) $item['id'] === $id) {
                array_splice($_SESSION['laptops'], $index, 1);
                return true;
            }
        }

        return false;
    }

    public static function reset(): void
    {
        self::ensureSession();
        $_SESSION['laptops'] = self::seedData();
    }
}
