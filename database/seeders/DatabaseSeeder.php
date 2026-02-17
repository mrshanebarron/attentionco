<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'thandi@attentionco.za'],
            ['name' => 'Thandi Molefe', 'password' => Hash::make('demo1234')]
        );

        $this->call(AttentionCoSeeder::class);
    }
}
