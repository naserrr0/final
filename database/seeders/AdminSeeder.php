<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // إنشاء مستخدم إداري
        User::create([
            'name' => 'المدير العام',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
            'phone' => '+966501234567',
            'address' => 'الرياض، المملكة العربية السعودية',
        ]);

        // إنشاء عملاء تجريبيين
        User::create([
            'name' => 'أحمد محمد',
            'email' => 'ahmed@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'is_active' => true,
            'phone' => '+966501234568',
            'address' => 'جدة، المملكة العربية السعودية',
        ]);

        User::create([
            'name' => 'فاطمة علي',
            'email' => 'fatima@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'is_active' => true,
            'phone' => '+966501234569',
            'address' => 'الدمام، المملكة العربية السعودية',
        ]);
    }
}