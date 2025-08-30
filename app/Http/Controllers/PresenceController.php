<?php

namespace App\Http\Controllers;

use App\Models\UserStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresenceController extends Controller
{
    public function online()
    {
        $user = Auth::user();

        if ($user) {
            UserStatus::updateOrCreate(
                ['user_id' => $user->id],
                ['status' => 'online', 'last_seen' => now()]
            );

            return response()->json(['message' => 'User marked online']);
        }

        return response()->json(['error' => 'Unauthorized'], 401);
    }

    /**
     * Mark user as offline.
     */
    public function offline()
    {
        $user = Auth::user();

        if ($user) {
            UserStatus::updateOrCreate(
                ['user_id' => $user->id],
                ['status' => 'offline', 'last_seen' => now()]
            );

            return response()->json(['message' => 'User marked offline']);
        }

        return response()->json(['error' => 'Unauthorized'], 401);
    }

    /**
     * List all online customers (for admin dashboard).
     */
    public function onlineCustomers()
    {
        $customers = UserStatus::where('status', 'online')->with('user')->get();

        return response()->json($customers);
    }
}
