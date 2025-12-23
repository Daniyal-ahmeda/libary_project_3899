<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::firstOrCreate(
            ['email' => 'monther@gmali.com'],
            [
                'name' => 'Monther',
                'password' => Hash::make('12345678'),
            ]
        );
    }
}
