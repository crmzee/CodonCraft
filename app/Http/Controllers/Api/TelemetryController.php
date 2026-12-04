<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Stage;
use App\Models\StageTelemetry;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TelemetryController extends Controller
{
    // GET /api/stages -> Ambil master 5 stage
    public function indexStages()
    {
        return response()->json([
            'status' => 'success',
            'data' => Stage::orderBy('stage_number')->get(),
        ], 200, [], JSON_PRETTY_PRINT);
    }

    // POST /api/telemetry -> Simpan progres stage & generate kode pembuka stage selanjutnya
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|string|max:36',
            'stage_number' => 'required|integer|min:1|max:5',
            'duration_seconds' => 'required|integer|min:0',
            'accuracy_percentage' => 'required|numeric|min:0|max:100',
            'hints_used' => 'nullable|integer|min:0',
        ]);

        // Otomatis bikin record player jika UUID baru pertama kali main
        $student = Student::firstOrCreate(
            ['id' => $request->student_id],
            ['anonymous_name' => 'Player_' . strtoupper(substr($request->student_id, 0, 5))]
        );

        $stage = Stage::where('stage_number', $request->stage_number)->firstOrFail();

        // Generate password dinamis 6 karakter untuk stage berikutnya (kecuali stage 5 tamat)
        $generatedCode = $request->stage_number < 5 ? strtoupper(Str::random(6)) : null;

        $telemetry = StageTelemetry::create([
            'student_id' => $student->id,
            'stage_id' => $stage->id,
            'duration_seconds' => $request->duration_seconds,
            'accuracy_percentage' => $request->accuracy_percentage,
            'hints_used' => $request->hints_used ?? 0,
            'is_completed' => true,
            'next_stage_code' => $generatedCode,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Data Stage ' . $request->stage_number . ' berhasil disimpan!',
            'unlock_code' => $generatedCode,
            'data' => $telemetry,
        ], 201, [], JSON_PRETTY_PRINT);
    }

    // POST /api/verify-stage-code -> Validasi kode sebelum masuk stage 2-5
    // public function verifyCode(Request $request)
    // {
    //     $request->validate([
    //         'student_id' => 'required|string|max:36',
    //         'target_stage_number' => 'required|integer|min:2|max:5',
    //         'input_code' => 'required|string',
    //     ]);

    //     $previousStage = Stage::where('stage_number', $request->target_stage_number - 1)->first();

    //     $telemetry = StageTelemetry::where('student_id', $request->student_id)
    //         ->where('stage_id', $previousStage?->id)
    //         ->where('is_completed', true)
    //         ->latest()
    //         ->first();

    //     if ($telemetry && $telemetry->next_stage_code === strtoupper(trim($request->input_code))) {
    //         return response()->json([
    //             'status' => 'success',
    //             'message' => 'Akses diterima! Membuka Stage ' . $request->target_stage_number,
    //         ], 200, [], JSON_PRETTY_PRINT);
    //     }

    //     return response()->json([
    //         'status' => 'error',
    //         'message' => 'Kode salah atau Anda belum menyelesaikan Stage ' . ($request->target_stage_number - 1),
    //     ], 403, [], JSON_PRETTY_PRINT);
    // }

    // GET /api/students/{student_id}/progress -> Cek riwayat progres player
    public function getProgress(string $studentId)
    {
        $student = Student::with(['telemetries.stage'])->find($studentId);

        if (!$student) {
            return response()->json([
                'status' => 'not_found',
                'message' => 'Data pemain belum ditemukan.',
                'data' => [],
            ], 404, [], JSON_PRETTY_PRINT);
        }

        return response()->json([
            'status' => 'success',
            'data' => $student,
        ], 200, [], JSON_PRETTY_PRINT);
    }
}