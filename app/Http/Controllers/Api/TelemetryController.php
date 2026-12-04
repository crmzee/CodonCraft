<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Models\Stage;
use App\Models\StageTelemetry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TelemetryController extends Controller
{
    // POST /api/register -> Daftarkan username unik (ala Instagram)
    public function register(Request $request)
    {
        $request->merge([
            'username' => strtolower(trim($request->input('username', ''))),
        ]);

        $validator = Validator::make($request->all(), [
            'username' => [
                'required',
                'string',
                'min:3',
                'max:20',
                'regex:/^[a-zA-Z0-9._]+$/',
                'unique:players,username',
            ],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 3 karakter.',
            'username.max' => 'Username maksimal 20 karakter.',
            'username.regex' => 'Username hanya boleh huruf, angka, titik (.), dan underscore (_).',
            'username.unique' => 'Username sudah dipakai pemain lain, coba nama lain!',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first('username'),
            ], 422, [], JSON_PRETTY_PRINT);
        }

        $player = Player::create([
            'username' => $request->username,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Username berhasil didaftarkan!',
            'username' => $player->username,
        ], 201, [], JSON_PRETTY_PRINT);
    }

    // GET /api/stages -> Ambil master 5 stage
    public function indexStages()
    {
        return response()->json([
            'status' => 'success',
            'data' => Stage::orderBy('stage_number')->get(),
        ], 200, [], JSON_PRETTY_PRINT);
    }

    // POST /api/telemetry -> Simpan progres stage & sisa health (1-5)
    public function store(Request $request)
    {
        $request->merge([
            'username' => strtolower(trim($request->input('username', ''))),
        ]);

        $request->validate([
            'username' => 'required|string|exists:players,username',
            'stage_number' => 'required|integer|min:1|max:5',
            'duration_seconds' => 'required|integer|min:0',
            'accuracy_percentage' => 'required|numeric|min:0|max:100',
            'hints_used' => 'nullable|integer|min:0',
            'remaining_health' => 'required|integer|min:1|max:5',
        ]);

        $player = Player::where('username', $request->username)->firstOrFail();
        $stage = Stage::where('stage_number', $request->stage_number)->firstOrFail();

        // Bersihkan riwayat lama jika pemain mulai ulang dari Stage 1
        if ($request->stage_number == 1) {
            StageTelemetry::where('player_id', $player->id)->delete();
        }

        $telemetry = StageTelemetry::updateOrCreate(
            [
                'player_id' => $player->id,
                'stage_id' => $stage->id,
            ],
            [
                'duration_seconds' => $request->duration_seconds,
                'accuracy_percentage' => $request->accuracy_percentage,
                'hints_used' => $request->hints_used ?? 0,
                'remaining_health' => $request->remaining_health,
                'is_completed' => true,
            ]
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Data Stage ' . $request->stage_number . ' berhasil disimpan!',
            'data' => $telemetry,
        ], 201, [], JSON_PRETTY_PRINT);
    }

    // POST /api/reset-progress -> Dipanggil Unity saat Health = 0 (Game Over)
    public function resetProgress(Request $request)
    {
        $request->merge([
            'username' => strtolower(trim($request->input('username', ''))),
        ]);

        $request->validate([
            'username' => 'required|string|exists:players,username',
        ]);

        $player = Player::where('username', $request->username)->firstOrFail();
        StageTelemetry::where('player_id', $player->id)->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Progres direset, silakan ulang dari Stage 1.',
        ], 200, [], JSON_PRETTY_PRINT);
    }

    // GET /api/players/{username}/progress -> Cek progres untuk tombol Continue
    public function getProgress(string $username)
    {
        $cleanUsername = strtolower(trim($username));
        $player = Player::with(['telemetries.stage'])
            ->where('username', $cleanUsername)
            ->first();

        if (!$player) {
            return response()->json([
                'status' => 'not_found',
                'message' => 'Username tidak ditemukan.',
                'data' => null,
            ], 404, [], JSON_PRETTY_PRINT);
        }

        return response()->json([
            'status' => 'success',
            'data' => $player,
        ], 200, [], JSON_PRETTY_PRINT);
    }

    // GET /api/leaderboard -> Peringkat pemain yang menamatkan Stage 5
    public function leaderboard()
    {
        $finishers = Player::with(['telemetries.stage'])
            ->whereHas('telemetries', function ($query) {
                $query->where('is_completed', true)
                    ->whereHas('stage', function ($stageQuery) {
                        $stageQuery->where('stage_number', 5);
                    });
            })
            ->get()
            ->map(function ($player) {
                $stage5 = $player->telemetries->first(function ($t) {
                    return $t->stage && $t->stage->stage_number === 5;
                });

                $remainingHealth = $stage5 ? $stage5->remaining_health : 0;

                return [
                    'username' => $player->username,
                    'remaining_health' => $remainingHealth,
                    'total_wrong' => 5 - $remainingHealth,
                    'total_duration' => $player->telemetries->sum('duration_seconds'),
                ];
            })
            ->sort(function ($a, $b) {
                if ($a['remaining_health'] === $b['remaining_health']) {
                    return $a['total_duration'] <=> $b['total_duration'];
                }
                return $b['remaining_health'] <=> $a['remaining_health'];
            })
            ->values()
            ->take(20)
            ->map(function ($item, $index) {
                return array_merge(['rank' => $index + 1], $item);
            });

        return response()->json([
            'status' => 'success',
            'data' => $finishers,
        ], 200, [], JSON_PRETTY_PRINT);
    }
}