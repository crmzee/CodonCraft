<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Player;
use App\Models\StageTelemetry;
use Illuminate\Http\Request;

class WebController extends Controller
{
    private function getLeaderboardData()
    {
        $players = Player::all();

        $ranked = $players->map(function ($player) {
            $telemetries = StageTelemetry::where('player_id',$player->id)->get();
            $completedStages =$telemetries->pluck('stage_id')->unique()->count();
            $lastRecord =$telemetries->sortByDesc('stage_id')->first();

            $health = $lastRecord ? (int) $lastRecord->remaining_health : 5;

            if ($completedStages < 5 || $health <= 0) {
                return null;
            }

            $totalDuration = (int)$telemetries->sum('duration_seconds');
            $avgAccuracy = (float)$telemetries->avg('accuracy_percentage');

            $score = max(0, (int) round(
                ($completedStages * 2000) + ($health * 500) + ($avgAccuracy * 20) - ($totalDuration * 2)
            ));

            $minutes = intdiv($totalDuration, 60);
            $seconds =$totalDuration % 60;

            return [
                'id' => $player->id,
                'username' => $player->username,
                'health' => $health,
                'score' => $score,
                'total_duration' => $totalDuration,
                'formatted_time' => "{$minutes}m {$seconds}d",
            ];
        })
        ->filter()
        ->sort(function ($a,$b) {
            if ($a['health'] !==$b['health']) {
                return $b['health'] <=>$a['health'];
            }
            if ($a['score'] !==$b['score']) {
                return $b['score'] <=>$a['score'];
            }
            return $a['total_duration'] <=>$b['total_duration'];
        })
        ->values()
        ->map(function ($item,$index) {
            $item['rank'] =$index + 1;
            return $item;
        });

        return $ranked;
    }

    public function home()
    {
        return view('home');
    }

    public function leaderboard(Request $request)
    {
        $allRanks =$this->getLeaderboardData();
        $searchUser = strtolower(trim((string)$request->query('username', '')));
        $highlightedPlayer =$searchUser !== ''
            ? $allRanks->firstWhere('username',$searchUser)
            : $allRanks->last();

        return view('leaderboard', compact('allRanks', 'highlightedPlayer'));
    }

    public function feedbackForm()
    {
        $feedbacks = Feedback::latest()->get();

        return view('pesankesan', compact('feedbacks'));
    }

    public function thankYou(Feedback $feedback)
    {
        return view('terimakasih', compact('feedback'));
    }

    // ADMIN AUTH
    public function showAdminLogin()
    {
        if (session('is_admin')) {
            return redirect()->route('dashboard');
        }

        return view('admin');
    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $adminPassword = env('ADMIN_PASSWORD');

        if (!empty($adminPassword) && hash_equals((string) $adminPassword, (string) $request->input('password'))) {
            session(['is_admin' => true]);
            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Password admin salah!');
    }

    public function adminLogout()
    {
        session()->forget('is_admin');
        return redirect()->route('home');
    }

    public function dashboard()
    {
        if (!session('is_admin')) {
            return redirect()->route('admin.login')->with('error', 'Silakan login admin terlebih dahulu.');
        }

        return app()->call([app(DashboardController::class), 'index']);
    }

    public function storeFeedback(Request $request)
    {
        $validated =$request->validate([
            'name' => 'required|string|max:50',
            'rating' => 'required|in:Kurang,Biasa,Seru!',
            'liked_tags' => 'nullable|string',
            'message' => 'required|string|max:300',
        ]);

        $tags = array_values(array_filter(
            array_map('trim', explode(',', (string) ($validated['liked_tags'] ?? '')))
        ));

        $feedback = Feedback::create([
            'name' => $validated['name'],
            'rating' => $validated['rating'],
            'liked_tags' => $tags,
            'message' => $validated['message'],
        ]);

        if ($request->input('redirect_to') === 'thankyou') {
            return redirect()->route('feedback.thankyou', $feedback->id);
        }

        return redirect()->route('feedback.form')->with('success', 'Pesan & kesanmu berhasil dikirim!');
    }

    public function updateFeedback(Request $request, Feedback$feedback)
    {
        if (!session('is_admin')) {
            abort(403, 'Akses ditolak. Khusus admin.');
        }

        $validated =$request->validate([
            'name' => 'required|string|max:50',
            'rating' => 'required|in:Kurang,Biasa,Seru!',
            'liked_tags' => 'nullable|string',
            'message' => 'required|string|max:300',
        ]);

        $tags = array_values(array_filter(
            array_map('trim', explode(',', (string) ($validated['liked_tags'] ?? '')))
        ));

        $feedback->update([
            'name' => $validated['name'],
            'rating' => $validated['rating'],
            'liked_tags' => $tags,
            'message' => $validated['message'],
        ]);

        return redirect()->route('dashboard')->with('success', 'Pesan berhasil diperbarui!');
    }

    public function destroyFeedback(Feedback $feedback)
    {
        if (!session('is_admin')) {
            abort(403, 'Akses ditolak. Khusus admin.');
        }

        $feedback->delete();

        return redirect()->route('dashboard')->with('success', 'Pesan berhasil dihapus.');
    }
}