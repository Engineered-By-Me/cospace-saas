<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. توليد 10 مستخدمين عملاء وهميين تلقائياً (بصلاحية customer الافتراضية)
        \App\Models\User::factory(10)->create();
    
        // 2. إنشاء مستخدم تجريبي ثابت بصلاحية عميل عادي (Customer)
        \App\Models\User::factory()->create([
            'name' => 'John Customer',
            'email' => 'customer@cospace.com',
            'role' => 'customer',
        ]);
    
        // 3. إنشاء حساب المدير الرئيسي للنظام (Admin) - مطلوب جداً ألمانياً!
        \App\Models\User::factory()->create([
            'name' => 'Ahmet Admin',
            'email' => 'admin@cospace.com',
            'role' => 'admin',
        ]);
    
        // 4. استدعاء ملف ضخ بيانات المكاتب والمساحات
        $this->call([
            SpaceSeeder::class,
        ]);
    }
    
    }
