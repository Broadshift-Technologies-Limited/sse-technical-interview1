<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PasswordController extends Controller
{
    public function changePassword(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer',
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:6',
        ]);

        // For now, just return success (no DB logic)
        return response()->json([
            'message' => 'Password change accepted',
            'user_id' => $request->user_id
        ]);
    }
}