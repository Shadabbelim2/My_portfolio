<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use Illuminate\Database\Seeder;

class ContactMessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ContactMessage::create([
            'name' => 'Aman Verma',
            'email' => 'aman@example.com',
            'message' => 'Hi Shadab, I love your portfolio. Are you available for a short project next month?',
        ]);

        ContactMessage::create([
            'name' => 'Priya Sharma',
            'email' => 'priya@example.com',
            'message' => 'We would like to discuss a Laravel + React engagement. Please share your availability.',
        ]);
    }
}
