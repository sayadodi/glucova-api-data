<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HealthPrediction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HealthPredictionApiController extends Controller
{
    /**
     * Menyimpan data hasil prediksi kesehatan baru.
     * Diproteksi oleh middleware auth:sanctum.
     */
    public function store(Request $request)
    {
        // Validasi input data prediksi
        $validator = Validator::make($request->all(), [
            'bmi' => 'required|numeric|min:0',
            'high_bp' => 'required|boolean',
            'high_chol' => 'required|boolean',
            'chol_check' => 'required|boolean',
            'smoker' => 'required|boolean',
            'stroke' => 'required|boolean',
            'heart_disease' => 'required|boolean',
            'phys_activity' => 'required|boolean',
            'fruits' => 'required|boolean',
            'veggies' => 'required|boolean',
            'hvy_alcohol' => 'required|boolean',
            'any_healthcare' => 'required|boolean',
            'no_doc_cost' => 'required|boolean',
            'gen_hlth' => 'required|integer|between:1,5',
            'ment_hlth' => 'required|integer|between:0,30',
            'phys_hlth' => 'required|integer|between:0,30',
            'diff_walk' => 'required|boolean',
            'sex' => 'required|string',
            'age' => 'required|integer|min:0',
            'education' => 'required|integer',
            'income' => 'required|integer',
            'probability_percent' => 'required|numeric|between:0,100',
            'prediction_label' => 'required|string|max:255',
            'risk_level' => 'required|string|max:255',
            'recommendations' => 'nullable|array',
        ]);

        // Jika validasi gagal, kembalikan respon error 422
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi data prediksi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Simpan data ke database
        // user_id diambil dari user yang saat ini sedang login melalui Sanctum
        $prediction = HealthPrediction::create(array_merge(
            $validator->validated(),
            ['user_id' => $request->user()->id]
        ));

        return response()->json([
            'success' => true,
            'message' => 'Data prediksi kesehatan berhasil disimpan!',
            'data' => $prediction
        ], 201); // 201 Created
    }

    /**
     * Mendapatkan daftar riwayat prediksi kesehatan milik user yang sedang aktif.
     */
    public function index(Request $request)
    {
        $predictions = $request->user()->healthPredictions()->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil riwayat prediksi',
            'data' => $predictions
        ], 200);
    }
}
