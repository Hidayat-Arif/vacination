<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\societies;
use App\Models\consultation;
use App\Models\medical;

class ConsultationController extends Controller
{
    public function requestConsultation(Request $request)
    {
        $token = $request->query('token');

        if (!$token) {
            return response()->json(['message' => 'Unauthorized user'], 401);
        }

        $society = societies::where('login_tokens', $token)->first();

        if (!$society) {
            return response()->json(['message' => 'Unauthorized user'], 401);
        }

        $request->validate([
            'disease_history' => 'nullable|string',
            'current_symptoms' => 'nullable|string',
        ]);

        // Check if society already has a consultation
        $existingConsultation = consultation::where('society_id', $society->id)->first();
        if ($existingConsultation) {
            return response()->json(['message' => 'Consultation already exists'], 400);
        }

        consultation::create([
            'society_id' => $society->id,
            'status' => 'pending',
            'disease_history' => $request->disease_history,
            'current_symptoms' => $request->current_symptoms,
        ]);

        return response()->json(['message' => 'Request consultation sent successful'], 200);
    }

    public function getConsultation(Request $request)
    {
        $token = $request->query('token');

        if (!$token) {
            return response()->json(['message' => 'Unauthorized user'], 401);
        }

        $society = societies::where('login_tokens', $token)->first();

        if (!$society) {
            return response()->json(['message' => 'Unauthorized user'], 401);
        }

        $consultation = consultation::where('society_id', $society->id)->first();

        if (!$consultation) {
            return response()->json(['consultation' => null], 200);
        }

        $doctor = null;
        if ($consultation->doctor_id) {
            $doctor = medical::find($consultation->doctor_id);
        }

        return response()->json([
            'consultation' => [
                'id' => $consultation->id,
                'status' => $consultation->status,
                'disease_history' => $consultation->disease_history,
                'current_symptoms' => $consultation->current_symptoms,
                'doctor_notes' => $consultation->doctor_notes,
                'doctor' => $doctor ? [
                    'id' => $doctor->id,
                    'name' => $doctor->name,
                    'role' => $doctor->role,
                ] : null,
            ],
        ], 200);
    }
}
