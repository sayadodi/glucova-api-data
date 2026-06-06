<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HealthPrediction extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terkait dengan model.
     *
     * @var string
     */
    protected $table = 'health_predictions';

    /**
     * Properti yang dapat diisi secara massal (Mass Assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'bmi',
        'high_bp',
        'high_chol',
        'chol_check',
        'smoker',
        'stroke',
        'heart_disease',
        'phys_activity',
        'fruits',
        'veggies',
        'hvy_alcohol',
        'any_healthcare',
        'no_doc_cost',
        'gen_hlth',
        'ment_hlth',
        'phys_hlth',
        'diff_walk',
        'sex',
        'age',
        'education',
        'income',
        'probability_percent',
        'prediction_label',
        'risk_level',
        'recommendations',
    ];

    /**
     * Cast tipe data kolom database secara otomatis ke tipe data PHP.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'bmi' => 'float',
        'high_bp' => 'boolean',
        'high_chol' => 'boolean',
        'chol_check' => 'boolean',
        'smoker' => 'boolean',
        'stroke' => 'boolean',
        'heart_disease' => 'boolean',
        'phys_activity' => 'boolean',
        'fruits' => 'boolean',
        'veggies' => 'boolean',
        'hvy_alcohol' => 'boolean',
        'any_healthcare' => 'boolean',
        'no_doc_cost' => 'boolean',
        'gen_hlth' => 'integer',
        'ment_hlth' => 'integer',
        'phys_hlth' => 'integer',
        'diff_walk' => 'boolean',
        'age' => 'integer',
        'education' => 'integer',
        'income' => 'integer',
        'probability_percent' => 'float',
        'recommendations' => 'array',
    ];

    /**
     * Relasi balik ke model User (Setiap prediksi kesehatan dimiliki oleh satu user)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
