<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\societies;
use App\Models\regional;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'id_card_number' => 'required|string',
            'password' => 'required|string',
        ]);

        $society = societies::where('id_card_number', $request->id_card_number)->first();

        if (!$society || $society->password !== $request->password) {
            return response()->json(['message' => 'ID Card Number or Password incorrect'], 401);
        }

        $token = md5($society->id_card_number);
        $society->login_tokens = $token;
        $society->save();

        $regional = regional::find($society->regional_id);

        return response()->json([
            'name' => $society->name,
            'born_date' => $society->born_date,
            'gender' => $society->gender,
            'address' => $society->address,
            'token' => $token,
            'regional' => [
                'id' => $regional->id,
                'province' => $regional->province,
                'district' => $regional->district,
            ],
        ], 200);
    }

    public function logout(Request $request)
    {
        $token = $request->query('token');

        if (!$token) {
            return response()->json(['message' => 'Invalid token'], 401);
        }

        $society = societies::where('login_tokens', $token)->first();

        if (!$society) {
            return response()->json(['message' => 'Invalid token'], 401);
        }

        $society->login_tokens = null;
        $society->save();

        return response()->json(['message' => 'Logout success'], 200);
    }
}
