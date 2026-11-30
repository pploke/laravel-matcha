<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /** Akun yang sudah dipakai README lama; dipertahankan agar demo tidak berubah. */
    private const LEGACY_CUSTOMERS = [
        ['Achmad Fauzan', 'fauzan@gmail.com'],
        ['Vanka Rahma', 'vanka@gmail.com'],
        ['Muhammad Arfian', 'arfian@gmail.com'],
        ['Siti Aminah', 'siti@gmail.com'],
    ];

    private const FIRST_NAMES = [
        'Adi', 'Budi', 'Citra', 'Dewi', 'Eko', 'Fajar', 'Gita', 'Hadi', 'Indah', 'Joko',
        'Lina', 'Mahendra', 'Nadia', 'Oki', 'Putri', 'Rizky', 'Salsa', 'Tono', 'Wulan', 'Yusuf',
    ];

    private const LAST_NAMES = [
        'Pratama', 'Saputra', 'Lestari', 'Nugroho', 'Handayani', 'Setiawan',
    ];

    /** 1 admin + 4 akun lama + 55 konsumen tambahan = 60 user. */
    public function run(): void
    {
        $adminHash = Hash::make('admin123');
        $customerHash = Hash::make('password123');
        $now = now();

        $rows = [[
            'name' => 'Admin Matcha',
            'email' => 'admin@matcha.com',
            'password' => $adminHash,
            'role' => 'ADMIN',
            'email_verified_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]];

        foreach (self::LEGACY_CUSTOMERS as [$name, $email]) {
            $rows[] = [
                'name' => $name,
                'email' => $email,
                'password' => $customerHash,
                'role' => 'CUSTOMER',
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        $firstCount = count(self::FIRST_NAMES);
        $lastCount = count(self::LAST_NAMES);

        for ($i = 1; $i <= 55; $i++) {
            $name = self::FIRST_NAMES[($i - 1) % $firstCount]
                .' '.self::LAST_NAMES[intdiv($i - 1, $firstCount) % $lastCount];

            $rows[] = [
                'name' => $name,
                'email' => sprintf('pelanggan%02d@matcha.test', $i),
                'password' => $customerHash,
                'role' => 'CUSTOMER',
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 25) as $chunk) {
            User::query()->insert($chunk);
        }
    }
}
