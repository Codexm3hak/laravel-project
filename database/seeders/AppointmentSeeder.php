<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Appointment;

class AppointmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create test appointments for user_id = 1
        
        // User 1 - Appointment 1
        Appointment::create([
            'user_id' => 1,
            'client_name' => 'Alice Johnson',
            'client_email' => 'alice@example.com',
            'appointment_date' => '2026-02-10',
            'appointment_time' => '10:00:00',
            'status' => 'confirmed'
        ]);

        // User 1 - Appointment 2
        Appointment::create([
            'user_id' => 1,
            'client_name' => 'Bob Smith',
            'client_email' => 'bob@example.com',
            'appointment_date' => '2026-02-12',
            'appointment_time' => '14:30:00',
            'status' => 'pending'
        ]);

        // User 1 - Appointment 3
        Appointment::create([
            'user_id' => 1,
            'client_name' => 'Charlie Brown',
            'client_email' => 'charlie@example.com',
            'appointment_date' => '2026-02-15',
            'appointment_time' => '11:00:00',
            'status' => 'approved'
        ]);

        // User 2 - Appointment 1
        Appointment::create([
            'user_id' => 2,
            'client_name' => 'Diana Prince',
            'client_email' => 'diana@example.com',
            'appointment_date' => '2026-02-11',
            'appointment_time' => '09:00:00',
            'status' => 'confirmed'
        ]);

        // User 2 - Appointment 2
        Appointment::create([
            'user_id' => 2,
            'client_name' => 'Edward Norton',
            'client_email' => 'edward@example.com',
            'appointment_date' => '2026-02-14',
            'appointment_time' => '16:00:00',
            'status' => 'pending'
        ]);

        // User 3 - Appointment 1
        Appointment::create([
            'user_id' => 3,
            'client_name' => 'Fiona Green',
            'client_email' => 'fiona@example.com',
            'appointment_date' => '2026-02-13',
            'appointment_time' => '13:00:00',
            'status' => 'approved'
        ]);

        // USER 14 - Appointment 1
        Appointment::create([
            'user_id' => 14,
            'client_name' => 'Michael Scott',
            'client_email' => 'michael@example.com',
            'appointment_date' => '2026-02-10',
            'appointment_time' => '10:30:00',
            'status' => 'confirmed'
        ]);

        // USER 14 - Appointment 2
        Appointment::create([
            'user_id' => 14,
            'client_name' => 'Sarah Johnson',
            'client_email' => 'sarah@example.com',
            'appointment_date' => '2026-02-12',
            'appointment_time' => '15:00:00',
            'status' => 'pending'
        ]);

        // USER 14 - Appointment 3
        Appointment::create([
            'user_id' => 14,
            'client_name' => 'James Wilson',
            'client_email' => 'james@example.com',
            'appointment_date' => '2026-02-16',
            'appointment_time' => '11:30:00',
            'status' => 'approved'
        ]);

        echo "✅ Created test appointments for user_id = 1, 2, 3, 14\n";
    }
}
