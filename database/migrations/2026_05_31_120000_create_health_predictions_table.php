<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('health_predictions', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel users
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            
            // Indikator Medis & Fisik
            $table->decimal('bmi', 8, 2);
            $table->boolean('high_bp');
            $table->boolean('high_chol');
            $table->boolean('chol_check');
            $table->boolean('smoker');
            $table->boolean('stroke');
            $table->boolean('heart_disease');
            $table->boolean('phys_activity');
            $table->boolean('fruits');
            $table->boolean('veggies');
            $table->boolean('hvy_alcohol');
            $table->boolean('any_healthcare');
            $table->boolean('no_doc_cost');
            
            // Skor Kesehatan & Demografi
            $table->integer('gen_hlth');
            $table->integer('ment_hlth');
            $table->integer('phys_hlth');
            $table->boolean('diff_walk');
            $table->string('sex'); // Bisa diisi 'male'/'female' atau string angka '1'/'0'
            $table->integer('age');
            $table->integer('education');
            $table->integer('income');
            
            // Hasil Prediksi dari Model Machine Learning
            $table->decimal('probability_percent', 5, 2);
            $table->string('prediction_label'); // Misalnya: 'Diabetes' atau 'No Diabetes'
            $table->string('risk_level'); // Misalnya: 'Low', 'Medium', 'High'
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('health_predictions');
    }
};
