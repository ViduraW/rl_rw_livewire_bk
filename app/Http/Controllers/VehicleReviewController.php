<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleReviewController extends Controller
{
    public function search_review_vehicle(Request $request)
    {
        $search = $request->input('search', '');

        $vehicles = Vehicle::where('reg_number', 'like', '%' . $search . '%')
            ->get()
            ->map(function ($vehicle) {
                return [
                    'id' => $vehicle->id,
                    'reg_brand' => $vehicle->brand . ' ' . $vehicle->model . ' ' . $vehicle->reg_number,
                ];
            });

        return response()->json($vehicles);
    }
}
