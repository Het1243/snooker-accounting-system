<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Frontend se aane wale data ko validate karo
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        // 2. User ko database mein dhoodho
        $user = User::where('email', $request->email)->first();

        // 3. Agar user nahi mila ya password galat hai to 401 error dedo
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Username or Password!'
            ], 401);
        }

        // 4. Agar sab sahi hai to role aur email frontend ko bhej do
        return response()->json([
            'success' => true,
            'role' => $user->role,
            'email' => $user->email,
            'message' => 'Login successful!'
        ]);
    }

    // 🎯 ADMIN EMAIL AUR PASSWORD EDIT ENGINE
   public function updateAdminProfile(Request $request)
    {
        $request->validate([
            'new_email' => 'required|email',
            'new_password' => 'nullable|string|min:6',
        ]);

        // Direct database se admin role wale main account ko uthao
        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            return response()->json(['success' => false, 'message' => 'Admin profile not found.'], 404);
        }

        // Simple explicit data binding update
        $admin->email = $request->new_email;

        if ($request->new_password) {
            $admin->password = Hash::make($request->new_password);
        }

        $admin->save();

        return response()->json([
            'success' => true,
            'message' => 'Admin profile updated successfully!'
        ]);
    }
}