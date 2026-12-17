<?php

namespace Database\Seeders;

use App\Models\Psychologist;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Klinik Cipasung',
            'email'    => 'admin@konseling.test',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'phone'    => '081234567890',
        ]);

        User::create([
            'name'       => 'Rina Gunarni',
            'email'      => 'rina@konseling.test',
            'password'   => Hash::make('password'),
            'role'       => 'pasien',
            'birth_date' => '1988-05-14',
            'phone'      => '085211223344',
        ]);

        $psyUser1 = User::create([
            'name'     => 'Dr. Nabila Putri',
            'email'    => 'nabila@konseling.test',
            'password' => Hash::make('password'),
            'role'     => 'psikolog',
            'phone'    => '081399887766',
        ]);

        $psyUser2 = User::create([
            'name'     => 'Fajar Ramadhan',
            'email'    => 'fajar@konseling.test',
            'password' => Hash::make('password'),
            'role'     => 'psikolog',
            'phone'    => '081355443322',
        ]);

        $psy1 = Psychologist::create([
            'user_id'        => $psyUser1->id,
            'title_degree'   => 'M.Psi., Psikolog',
            'specialization' => 'Psikolog Anak & Remaja',
            'bio'            => 'Pendampingan tumbuh kembang anak dan kesehatan mental remaja.',
            'fee'            => 150000,
        ]);

        $psy2 = Psychologist::create([
            'user_id'        => $psyUser2->id,
            'title_degree'   => 'M.Psi., Psikolog',
            'specialization' => 'Psikolog Klinis Dewasa & Keluarga',
            'bio'            => 'Manajemen stres, kecemasan, dan konseling keluarga.',
            'fee'            => 175000,
        ]);

        Room::insert([
            ['room_code' => 'R-ANAK-01', 'name' => 'Ruang Bermain Anak 1', 'age_category' => 'anak', 'status' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['room_code' => 'R-RMJ-01',  'name' => 'Ruang Konseling Remaja 1', 'age_category' => 'remaja', 'status' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['room_code' => 'R-DWS-01',  'name' => 'Ruang Privat Dewasa 1', 'age_category' => 'dewasa', 'status' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Service::insert([
            ['name' => 'Konseling Psikologi Individu', 'description' => 'Sesi konseling tatap muka langsung sesuai kategori usia.', 'duration_minutes' => 60, 'price' => 150000, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Konseling Tumbuh Kembang & Emosi', 'description' => 'Pendampingan khusus perkembangan emosional.', 'duration_minutes' => 90, 'price' => 200000, 'created_at' => now(), 'updated_at' => now()],
        ]);

        Schedule::insert([
            ['psychologist_id' => $psy1->id, 'date' => now()->addDays(2)->toDateString(), 'start_time' => '09:00:00', 'end_time' => '10:00:00', 'is_published' => true, 'created_at' => now(), 'updated_at' => now()],
            ['psychologist_id' => $psy1->id, 'date' => now()->addDays(3)->toDateString(), 'start_time' => '13:00:00', 'end_time' => '14:00:00', 'is_published' => true, 'created_at' => now(), 'updated_at' => now()],
            ['psychologist_id' => $psy2->id, 'date' => now()->addDays(2)->toDateString(), 'start_time' => '10:30:00', 'end_time' => '11:30:00', 'is_published' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}