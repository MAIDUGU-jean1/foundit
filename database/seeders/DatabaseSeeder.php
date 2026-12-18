<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
        ]);

        $sampleUsers = [
            [
                'name' => 'Samuel Adeyemi',
                'email' => 's.adeyemi@university.edu',
                'phone' => '+234 803 412 8890',
                'department' => 'Computer Science',
                'student_id' => 'CSC/2023/0418',
                'is_active' => true,
            ],
            [
                'name' => 'Grace Okafor',
                'email' => 'g.okafor@university.edu',
                'phone' => '+234 809 341 5520',
                'department' => 'Library & Information Science',
                'student_id' => 'LIS/2022/0194',
                'is_active' => true,
            ],
            [
                'name' => 'David Mensah',
                'email' => 'd.mensah@university.edu',
                'phone' => '+234 802 558 1190',
                'department' => 'Mechanical Engineering',
                'student_id' => 'MEE/2023/0812',
                'is_active' => true,
            ],
            [
                'name' => 'Chinedu Eze',
                'email' => 'c.eze@university.edu',
                'phone' => '+234 807 190 4431',
                'department' => 'Electrical Engineering',
                'student_id' => 'EEE/2024/0309',
                'is_active' => true,
            ],
            [
                'name' => 'Fatima Yusuf',
                'email' => 'f.yusuf@university.edu',
                'phone' => '+234 803 662 9812',
                'department' => 'Biochemistry',
                'student_id' => 'BCH/2023/0611',
                'is_active' => true,
            ],
            [
                'name' => 'Ibrahim Musa',
                'email' => 'i.musa@university.edu',
                'phone' => '+234 806 211 9482',
                'department' => 'Software Engineering',
                'student_id' => 'SEN/2024/0275',
                'is_active' => true,
            ],
            [
                'name' => 'Tunde Bakare',
                'email' => 't.bakare@university.edu',
                'phone' => '+234 805 771 3019',
                'department' => 'Economics',
                'student_id' => 'ECO/2022/0904',
                'is_active' => false,
            ],
        ];

        foreach ($sampleUsers as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'role' => UserRole::USER,
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                ])
            );
        }
    }
}
