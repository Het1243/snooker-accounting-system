<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FrameLog;
use App\Models\Payment; // <--- Yeh line model ko connect karegi

class FrameController extends Controller
{
    public function store(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required|integer',
                'table_name' => 'required|string',
                'frames_count' => 'required|integer|min:1',
                'amount' => 'required|numeric',
                'amount_paid' => 'nullable|numeric',
                'payment_mode' => 'nullable|string'
            ]);

            // 1. Frame Log save karo database mein
            FrameLog::create([
                'user_id' => $request->user_id,
                'table_name' => $request->table_name,
                'frames_count' => $request->frames_count,
                'amount' => $request->amount
            ]);

            // 2. Agar player ne mauke par cash ya online paise diye hain, toh ledger entries save karo
            if ($request->amount_paid && $request->amount_paid > 0) {
                Payment::create([
                    'user_id' => $request->user_id,
                    'amount_paid' => $request->amount_paid,
                    'payment_mode' => $request->payment_mode ?? 'Cash'
                ]);
            }

            return response()->json(['success' => true, 'message' => 'Frame logged and accounts synced!'], 201);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}