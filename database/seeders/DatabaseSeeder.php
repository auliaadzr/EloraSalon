<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@elorasalon.test'],
            [
                'name' => 'Admin EloraSalon',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // Data Cabang
        $pusat = Branch::updateOrCreate(
            ['name' => 'EloraSalon Pusat'],
            [
                'address' => 'Jl. Melati No. 12',
                'open_time' => '09:00',
                'close_time' => '20:00',
            ]
        );

        $selatan = Branch::updateOrCreate(
            ['name' => 'EloraSalon Selatan'],
            [
                'address' => 'Jl. Kenanga No. 5',
                'open_time' => '10:00',
                'close_time' => '21:00',
            ]
        );

        // Data Layanan
        $services = [
            ['Potong Rambut', 'Potong dan styling rambut sesuai bentuk wajah.', 75000, 60],
            ['Creambath', 'Perawatan rambut dengan pijat kepala yang menenangkan.', 120000, 90],
            ['Facial', 'Perawatan wajah untuk membersihkan dan menyegarkan kulit.', 150000, 75],
            ['Manicure', 'Perawatan kuku tangan dan pemberian cat kuku.', 80000, 45],
            ['Hair Coloring', 'Pewarnaan rambut dengan produk berkualitas.', 350000, 150],
        ];

        foreach ([$pusat, $selatan] as $branch) {
            foreach ($services as [$name, $description, $price, $duration]) {
                Service::updateOrCreate(
                    [
                        'branch_id' => $branch->id_branches,
                        'name' => $name,
                    ],
                    [
                        'description' => $description,
                        'price' => $price,
                        'duration' => $duration,
                        'status' => 'available',
                    ]
                );
            }
        }

        // Data Pegawai
        $employees = [
            ['Sari Wulandari', 'sari@elorasalon.test', '081200000001', $pusat, '09:00', '17:00'],
            ['Dewi Anggraini', 'dewi@elorasalon.test', '081200000002', $pusat, '11:00', '19:00'],
            ['Rina Pratiwi', 'rina@elorasalon.test', '081200000003', $selatan, '10:00', '18:00'],
        ];

        foreach ($employees as [$name, $email, $phone, $branch, $start, $end]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make('password123'),
                    'role' => 'employee',
                ]
            );

            $employee = Employee::updateOrCreate(
                ['user_id' => $user->id_users],
                [
                    'branch_id' => $branch->id_branches,
                    'name' => $name,
                    'phone' => $phone,
                    'request_fee' => 0,
                ]
            );

            // Jadwal kerja Senin sampai Sabtu
            for ($day = 1; $day <= 6; $day++) {
                EmployeeSchedule::updateOrCreate(
                    [
                        'employee_id' => $employee->id_employees,
                        'day_of_week' => $day,
                    ],
                    [
                        'start_time' => $start,
                        'end_time' => $end,
                    ]
                );
            }
        }
    }
}
