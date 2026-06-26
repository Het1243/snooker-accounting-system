<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PlayerController extends Controller
{
    // 1. Naya Player Register Karne Ka Automatic System
public function registerPlayer(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|digits:10',
        ]);

        // 🎯 EXACT SYNC: Username mein naam aur mobile number dono jod do!
        // Jaise: Het Yadav + 7878634834 -> hetyadav7878634834@club.com
        $cleanName = strtolower(str_replace(' ', '', $request->name));
        $generatedEmail = $cleanName . $request->mobile . '@club.com';

        $player = User::create([
            'name' => $request->name,
            'email' => $generatedEmail,
            'password' => Hash::make($request->mobile), // Password bhi mobile number hai
            'role' => 'player'
        ]);

        return response()->json([
            'success' => true,
            'login_id' => $generatedEmail,
            'message' => 'Player registered successfully!'
        ], 201);
    }
    // 2. Dropdown Ke Liye Saare Players Load Karna
    public function getAllPlayers()
    {
        // Saare players ko uthao
        $players = User::where('role', 'player')->get(['id', 'name', 'email']);
        
        $ledgerBoard = [];
        $grandTotalOutstanding = 0;

        foreach ($players as $player) {
            // Har player ka total bill math calculate karo
            $totalBill = \Illuminate\Support\Facades\DB::table('frames_log')
                ->where('user_id', $player->id)
                ->sum('amount');

            // Har player ka total paid amount math calculate karo
            $totalPaid = \Illuminate\Support\Facades\DB::table('payments_ledger')
                ->where('user_id', $player->id)
                ->sum('amount_paid');

            $currentDue = $totalBill - $totalPaid;
            $grandTotalOutstanding += $currentDue;

            // Username/Email se automatic mobile number parse loop extraction
            $phone = '';
            $phoneMatch = [];
            if (preg_match('/\d+/', $player->email, $phoneMatch)) {
                $phone = $phoneMatch[0];
            }

            $ledgerBoard[] = [
                'id' => $player->id,
                'name' => $player->name,
                'email' => $player->email,
                'phone' => $phone,
                'outstanding_due' => (float)$currentDue
            ];
        }

        return response()->json([
            'players' => $ledgerBoard,
            'grand_total_outstanding' => $grandTotalOutstanding
        ]);
    }
    // 3. Player Dashboard Data Sync Query (Summing up exact frame counts)
    public function getDashboardData($email)
    {
        $player = User::where('email', $email)->where('role', 'player')->first();

        if (!$player) {
            return response()->json(['message' => 'Player not found'], 404);
        }

        // RAW MATHEMATICAL MATH SYNC FOR TOTAL FRAMES PLAYED COUNT 🎯
        $totalFramesPlayed = (int) DB::table('frames_log')
            ->where('user_id', $player->id)
            ->sum('frames_count'); // <--- Ab entries nahi, seedhe frames count ka total hoga!

        $totalBill = DB::table('frames_log')->where('user_id', $player->id)->sum('amount');
        $totalPaid = DB::table('payments_ledger')->where('user_id', $player->id)->sum('amount_paid');
        $outstandingDue = $totalBill - $totalPaid;

        // Fetch logs with table names properly mapped
        $framesLog = DB::table('frames_log')
            ->where('user_id', $player->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $paymentsLog = DB::table('payments_ledger')
            ->where('user_id', $player->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'player_name' => $player->name,
            'total_frames' => $totalFramesPlayed,
            'outstanding_due' => $outstandingDue,
            'frames_log' => $framesLog,
            'payments_log' => $paymentsLog
        ]);
    }
}