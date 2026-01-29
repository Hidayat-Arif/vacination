<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\societies;
use App\Models\consultation;
use App\Models\vaccination;
use App\Models\spot;
use App\Models\vaccine;
use App\Models\medical;
use App\Models\regional;
use Carbon\Carbon;

class VaccinationController extends Controller
{
    public function registerVaccination(Request $request)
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
            'spot_id' => 'required|integer',
            'date' => 'required|date_format:Y-m-d',
        ]);

        $consultation = consultation::where('society_id', $society->id)->first();

        if (!$consultation || $consultation->status !== 'accepted') {
            return response()->json(['message' => 'Your consultation must be accepted by doctor before'], 401);
        }

        $existingVaccinations = vaccination::where('society_id', $society->id)->get();

        if ($existingVaccinations->count() >= 2) {
            return response()->json(['message' => 'Society has been 2x vaccinated'], 401);
        }

        $dose = $existingVaccinations->count() + 1;

        if ($dose == 2) {
            $firstVaccination = $existingVaccinations->first();
            $firstDate = Carbon::parse($firstVaccination->date);
            $secondDate = Carbon::parse($request->date);

            if ($secondDate->diffInDays($firstDate) < 30) {
                return response()->json(['message' => 'Wait at least +30 days from 1st Vaccination'], 401);
            }
        }

        vaccination::create([
            'dose' => $dose,
            'date' => $request->date,
            'society_id' => $society->id,
            'spot_id' => $request->spot_id,
            'vaccine_id' => 1, // Assuming default vaccine, need to adjust based on spot
            'doctor_id' => 1, // Assuming default doctor
            'officer_id' => 1, // Assuming default officer
        ]);

        return response()->json(['message' => ($dose == 1 ? 'First' : 'Second') . ' vaccination registered successful'], 200);
    }

    public function getVaccinations(Request $request)
    {
        $token = $request->query('token');

        if (!$token) {
            return response()->json(['message' => 'Unauthorized user'], 401);
        }

        $society = societies::where('login_tokens', $token)->first();

        if (!$society) {
            return response()->json(['message' => 'Unauthorized user'], 401);
        }

        $vaccinations = vaccination::where('society_id', $society->id)->get();

        $first = null;
        $second = null;

        foreach ($vaccinations as $vacc) {
            $spot = spot::find($vacc->spot_id);
            $vaccine = vaccine::find($vacc->vaccine_id);
            $vaccinator = medical::find($vacc->doctor_id); // Assuming doctor is vaccinator
            $regional = regional::find($spot->regional_id);

            $data = [
                'queue' => $vacc->id, // Assuming queue is id
                'dose' => $vacc->dose,
                'vaccination_date' => $vacc->date,
                'spot' => [
                    'id' => $spot->id,
                    'name' => $spot->name,
                    'address' => $spot->address,
                    'serve' => $spot->serve,
                    'capacity' => $spot->capacity,
                    'regional' => [
                        'id' => $regional->id,
                        'province' => $regional->province,
                        'district' => $regional->district,
                    ],
                ],
                'status' => 'done', // Assuming all are done
                'vaccine' => [
                    'id' => $vaccine->id,
                    'name' => $vaccine->name,
                ],
                'vaccinator' => [
                    'id' => $vaccinator->id,
                    'role' => $vaccinator->role,
                    'name' => $vaccinator->name,
                ],
            ];

            if ($vacc->dose == 1) {
                $first = $data;
            } elseif ($vacc->dose == 2) {
                $second = $data;
            }
        }

        return response()->json([
            'vaccinations' => [
                'first' => $first,
                'second' => $second,
            ],
        ], 200);
    }
}
