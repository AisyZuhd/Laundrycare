<?php

namespace Database\Seeders;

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
        // Akun admin (role tidak ada di $fillable, jadi diisi lewat forceFill)
        $admin = User::withTrashed()->firstOrNew(['email' => 'admin@laundrycare.test']);
        $admin->forceFill([
            'name' => 'Admin Laundrycare',
            'password' => Hash::make('admin12345'),
            'role' => 'admin',
            'email_verified_at' => now(),
            'deleted_at' => null,
        ])->save();

        // Akun pelanggan contoh
        $customer = User::withTrashed()->firstOrNew(['email' => 'pelanggan@laundrycare.test']);
        $customer->forceFill([
            'name' => 'Pelanggan Contoh',
            'password' => Hash::make('pelanggan12345'),
            'role' => 'customer',
            'email_verified_at' => now(),
            'deleted_at' => null,
        ])->save();
    }
}