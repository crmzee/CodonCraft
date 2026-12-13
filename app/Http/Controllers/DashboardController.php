<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Stage;
use App\Models\StageTelemetry;

class DashboardController extends Controller
{
    public function index()
    {
        $stages = Stage::orderBy('stage_number')->get();
        $players = Player::with(['telemetries.stage'])->latest()->get();

        $leaderboard = $players
            ->filter(function ($player) {
                return $player->telemetries->contains(function ($t) {
                    return $t->is_completed && $t->stage && $t->stage->stage_number === 5;
                });
            })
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
                    'avg_accuracy' => round($player->telemetries->avg('accuracy_percentage') ?? 0, 1),
                ];
            })
            ->sort(function ($a, $b) {
                if ($a['remaining_health'] === $b['remaining_health']) {
                    return $a['total_duration'] <=> $b['total_duration'];
                }
                return $b['remaining_health'] <=> $a['remaining_health'];
            })
            ->values()
            ->take(20);

        $playerActivities = $players->map(function ($player) {
            $sortedTelemetries = $player->telemetries->sortBy(function ($t) {
                return $t->stage ? $t->stage->stage_number : 0;
            });

            $latestTelemetry = $sortedTelemetries->last();
            $highestStage = ($latestTelemetry && $latestTelemetry->stage)
                ? $latestTelemetry->stage->stage_number
                : 0;

            return [
                'username' => $player->username,
                'highest_stage' => $highestStage,
                'latest_stage_name' => ($latestTelemetry && $latestTelemetry->stage)
                    ? $latestTelemetry->stage->stage_name
                    : 'Belum Mulai Stage',
                'current_health' => $latestTelemetry ? $latestTelemetry->remaining_health : 5,
                'total_duration' => $player->telemetries->sum('duration_seconds'),
                'avg_accuracy' => round($player->telemetries->avg('accuracy_percentage') ?? 0, 1),
                'last_active' => $latestTelemetry ? $latestTelemetry->updated_at : $player->created_at,
            ];
        });

        $stats = [
            'total_players' => $players->count(),
            'total_finishers' => $leaderboard->count(),
            'avg_accuracy' => round(StageTelemetry::avg('accuracy_percentage') ?? 0, 1),
            'avg_health' => $leaderboard->count() > 0
                ? round($leaderboard->avg('remaining_health'), 1)
                : 0,
        ];

        return view('dashboard', compact('stages', 'leaderboard', 'playerActivities', 'stats'));
    }
}