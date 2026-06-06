# 📑 Panduan Upgrade Server Pusat Glucova (API-Data)

Panduan ini berisi langkah-demi-langkah teknis terlengkap untuk memodifikasi **Server API Pusat (Backend)** Anda agar mendukung penyimpanan data **Rekomendasi Kesehatan AI** secara permanen di database pusat.

Dengan panduan ini, data rekomendasi AI (Nutrisi, Olahraga, Medis, Gaya Hidup) yang dikirim dari Frontend akan tersimpan aman di database dan tidak perlu memanggil ulang API OpenRouter setiap kali pengguna membuka riwayat lama.

---

## 🛠️ Langkah 1: Buat dan Jalankan Database Migration

Anda perlu menambahkan kolom baru bernama `recommendations` ke dalam tabel database yang menyimpan riwayat prediksi (biasanya bernama `health_predictions`).

1. Masuk ke terminal proyek **Server Pusat (API-Data)** Anda.
2. Jalankan perintah Artisan berikut untuk membuat berkas migrasi baru:
   ```bash
   php artisan make:migration add_recommendations_to_health_predictions_table --table=health_predictions
   ```
3. Buka berkas migrasi baru tersebut yang berada di direktori `database/migrations/` dan ubah metodenya menjadi seperti berikut:

```php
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
        Schema::table('health_predictions', function (Blueprint $table) {
            // Kolom recommendations tipe JSON untuk menyimpan array rekomendasi terstruktur
            $table->json('recommendations')->nullable()->after('risk_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('health_predictions', function (Blueprint $table) {
            $table->dropColumn('recommendations');
        });
    }
};
```

4. Jalankan perintah migrasi untuk memperbarui database:
   ```bash
   php artisan migrate
   ```

---

## 📦 Langkah 2: Perbarui Model Eloquent (`HealthPrediction.php`)

Agar Laravel mengizinkan pengisian data massal (*mass assignment*) ke kolom baru tersebut dan otomatis mengubah format JSON dari database menjadi array PHP saat dipanggil.

1. Buka berkas model Anda (biasanya bernama `app/Models/HealthPrediction.php` atau `app/Models/DiabetesPrediction.php` di sisi server pusat).
2. Tambahkan `recommendations` ke dalam array `$fillable` dan daftarkan dalam properti `$casts`:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HealthPrediction extends Model
{
    use HasFactory;

    /**
     * Properti fillable agar kolom baru dapat diisi massal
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
        'recommendations', // <-- Tambahkan ini
    ];

    /**
     * Daftarkan casts agar JSON otomatis dikonversi menjadi array PHP secara instan
     */
    protected $casts = [
        'recommendations' => 'array', // <-- Tambahkan ini
    ];
}
```

---

## 🚦 Langkah 3: Perbarui Controller Validasi (`PredictionController.php`)

Anda harus memperbarui aturan validasi pada API Server Pusat agar tidak menolak data parameter `recommendations` yang dikirim dari Frontend.

1. Buka Controller penyimpanan data prediksi di Server Pusat Anda (misal `app/Http/Controllers/Api/HealthPredictionController.php` atau berkas Controller sejenis).
2. Temukan method `store()` atau Validator Request yang terkait, lalu perbarui aturannya:

```php
public function store(Request $request)
{
    // Tambahkan validasi untuk parameter recommendations
    $validator = Validator::make($request->all(), [
        'bmi' => 'required|numeric|min:10|max:100',
        'high_bp' => 'required|integer|in:0,1',
        'high_chol' => 'required|integer|in:0,1',
        'chol_check' => 'required|integer|in:0,1',
        'smoker' => 'required|integer|in:0,1',
        'stroke' => 'required|integer|in:0,1',
        'heart_disease' => 'required|integer|in:0,1',
        'phys_activity' => 'required|integer|in:0,1',
        'fruits' => 'required|integer|in:0,1',
        'veggies' => 'required|integer|in:0,1',
        'hvy_alcohol' => 'required|integer|in:0,1',
        'any_healthcare' => 'required|integer|in:0,1',
        'no_doc_cost' => 'required|integer|in:0,1',
        'gen_hlth' => 'required|integer|between:1,5',
        'ment_hlth' => 'required|numeric|between:0,30',
        'phys_hlth' => 'required|numeric|between:0,30',
        'diff_walk' => 'required|integer|in:0,1',
        'sex' => 'required|integer|in:0,1',
        'age' => 'required|integer|between:1,13',
        'education' => 'required|integer|between:1,6',
        'income' => 'required|integer|between:1,8',
        'probability_percent' => 'required|numeric|between:0,100',
        'prediction_label' => 'required|string',
        'risk_level' => 'required|string',
        
        // Aturan validasi baru (boleh kosong, tetapi jika diisi harus berformat array/json)
        'recommendations' => 'nullable|array', 
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal!',
            'errors' => $validator->errors()
        ], 400);
    }

    // Buat data ke database (Mass Assignment otomatis menyertakan recommendations)
    $prediction = HealthPrediction::create($request->all());

    return response()->json([
        'success' => true,
        'message' => 'Data berhasil disimpan!',
        'data' => $prediction
    ], 201);
}
```

---

## 📡 Langkah 4: Perbarui API Resource / Response

Jika Server API Pusat Anda menggunakan **Eloquent Resource** untuk merapikan format respons JSON-nya, pastikan data kolom `recommendations` ikut ditambahkan ke dalam output JSON.

Buka API Resource Anda (misal `app/Http/Resources/HealthPredictionResource.php`), lalu tambahkan kolom baru tersebut:

```php
public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'bmi' => (float) $this->bmi,
        // ... kolom-kolom lainnya ...
        'prediction_label' => $this->prediction_label,
        'risk_level' => $this->risk_level,
        
        // Kembalikan data rekomendasi ke frontend
        'recommendations' => $this->recommendations, 
        'created_at' => $this->created_at,
    ];
}
```

---

### 🎉 Hasil Akhir Upgrade

Setelah empat langkah sederhana di atas selesai diterapkan di server pusat Anda:
1.  **Frontend Glucova** akan mendeteksi secara otomatis jika database pusat telah siap menyimpan data rekomendasi.
2.  Data rekomendasi terstruktur AI berupa format JSON yang cantik akan tersimpan selamanya bersama data pemeriksaan biometrik masing-masing pengguna.
