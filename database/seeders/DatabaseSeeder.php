<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\HealthPrediction;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat User Administrator
        $admin = User::create([
            'name' => 'Administrator Utama',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Buat User Biasa (User API)
        $user1 = User::create([
            'name' => 'Budi Utomo',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $user2 = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $user3 = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // 3. Buat Data Prediksi Kesehatan Dummy Medis untuk User 1 (Budi)
        HealthPrediction::create([
            'user_id' => $user1->id,
            'bmi' => 28.40,
            'high_bp' => true,
            'high_chol' => false,
            'chol_check' => true,
            'smoker' => true,
            'stroke' => false,
            'heart_disease' => false,
            'phys_activity' => true,
            'fruits' => true,
            'veggies' => true,
            'hvy_alcohol' => false,
            'any_healthcare' => true,
            'no_doc_cost' => false,
            'gen_hlth' => 3,
            'ment_hlth' => 4,
            'phys_hlth' => 2,
            'diff_walk' => false,
            'sex' => 'male',
            'age' => 45,
            'education' => 4,
            'income' => 5,
            'probability_percent' => 64.50,
            'prediction_label' => 'Diabetes',
            'risk_level' => 'High',
        ]);

        HealthPrediction::create([
            'user_id' => $user1->id,
            'bmi' => 26.10,
            'high_bp' => false,
            'high_chol' => false,
            'chol_check' => true,
            'smoker' => false,
            'stroke' => false,
            'heart_disease' => false,
            'phys_activity' => true,
            'fruits' => true,
            'veggies' => true,
            'hvy_alcohol' => false,
            'any_healthcare' => true,
            'no_doc_cost' => false,
            'gen_hlth' => 2,
            'ment_hlth' => 2,
            'phys_hlth' => 1,
            'diff_walk' => false,
            'sex' => 'male',
            'age' => 46,
            'education' => 4,
            'income' => 6,
            'probability_percent' => 34.20,
            'prediction_label' => 'No Diabetes',
            'risk_level' => 'Medium',
        ]);

        // 4. Buat Data Prediksi Kesehatan Dummy Medis untuk User 2 (Dewi)
        HealthPrediction::create([
            'user_id' => $user2->id,
            'bmi' => 21.50,
            'high_bp' => false,
            'high_chol' => false,
            'chol_check' => true,
            'smoker' => false,
            'stroke' => false,
            'heart_disease' => false,
            'phys_activity' => true,
            'fruits' => true,
            'veggies' => true,
            'hvy_alcohol' => false,
            'any_healthcare' => true,
            'no_doc_cost' => false,
            'gen_hlth' => 1,
            'ment_hlth' => 0,
            'phys_hlth' => 0,
            'diff_walk' => false,
            'sex' => 'female',
            'age' => 28,
            'education' => 5,
            'income' => 7,
            'probability_percent' => 8.10,
            'prediction_label' => 'No Diabetes',
            'risk_level' => 'Low',
        ]);

        HealthPrediction::create([
            'user_id' => $user2->id,
            'bmi' => 32.80,
            'high_bp' => true,
            'high_chol' => true,
            'chol_check' => true,
            'smoker' => false,
            'stroke' => false,
            'heart_disease' => true,
            'phys_activity' => false,
            'fruits' => false,
            'veggies' => true,
            'hvy_alcohol' => false,
            'any_healthcare' => true,
            'no_doc_cost' => true,
            'gen_hlth' => 4,
            'ment_hlth' => 10,
            'phys_hlth' => 15,
            'diff_walk' => true,
            'sex' => 'female',
            'age' => 58,
            'education' => 3,
            'income' => 4,
            'probability_percent' => 89.40,
            'prediction_label' => 'Diabetes',
            'risk_level' => 'High',
        ]);
    }
}
