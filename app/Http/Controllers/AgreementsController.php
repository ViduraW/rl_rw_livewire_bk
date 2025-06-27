<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\User as Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AgreementsController extends Controller
{
    // public function search_vehicle(Request $request)
    // {
    //     Log::info('Search available vehicles request received', ['search_vehicle' => $request->search]);

    //     $vehicles = Vehicle::where(function ($query) use ($request) {
    //         $query->whereDoesntHave('vehicle_assignments')
    //             ->orWhereHas('vehicle_assignments', function ($q) {
    //                 $q->where('id', function ($subquery) {
    //                     $subquery->select('id')
    //                         ->from('vehicle_assignments as va')
    //                         ->whereColumn('va.vehicle_id', 'vehicle_assignments.vehicle_id')
    //                         ->latest('assignment_datetime')
    //                         ->limit(1);
    //                 })
    //                     ->where('status', 'in');
    //             });
    //     })
    //         ->where(function ($query) use ($request) {
    //             $query->where('reg_number', 'like', '%' . $request->search . '%')
    //                 ->orWhere('brand', 'like', '%' . $request->search . '%')
    //                 ->orWhere('model', 'like', '%' . $request->search . '%');
    //         })
    //         ->get()
    //         ->map(function ($vehicle) {
    //             return [
    //                 'id' => $vehicle->id,
    //                 'reg_brand' => $vehicle->brand . ' ' . $vehicle->model . ' - ' . $vehicle->reg_number,
    //             ];
    //         });

    //     return response()->json($vehicles);
    // }

    // public function search_driver(Request $request)
    // {
    //     Log::info('Search available drivers request received', ['search_driver' => $request->search]);

    //     $drivers = Driver::with('meta')
    //         ->where(function ($query) use ($request) {
    //             $query->whereDoesntHave('vehicle_assignments')
    //                 ->orWhereHas('vehicle_assignments', function ($q) {
    //                     $q->where('id', function ($subquery) {
    //                         $subquery->select('id')
    //                             ->from('vehicle_assignments as da')
    //                             ->whereColumn('da.driver_id', 'vehicle_assignments.driver_id')
    //                             ->latest('assignment_datetime')
    //                             ->limit(1);
    //                     })
    //                         ->where('status', 'in');
    //                 });
    //         })
    //         ->where(function ($query) use ($request) {
    //             $query->where('name', 'like', '%' . $request->search . '%')
    //                 ->orWhere('last_name', 'like', '%' . $request->search . '%')
    //                 ->orWhereHas('meta', function ($q) use ($request) {
    //                     $q->where('license_number', 'like', '%' . $request->search . '%');
    //                 });
    //         })
    //         ->get()
    //         ->map(function ($driver) {
    //             return [
    //                 'id' => $driver->id,
    //                 'name_with_license' => $driver->name . ' ' . $driver->last_name . ' ' . ($driver->meta->license_number ? ' - ' .  optional($driver->meta)->license_number : ''),
    //             ];
    //         });

    //     return response()->json($drivers);
    // }

    public function search_vehicle(Request $request)
    {
        $search = $request->input('search', '');

        $vehicles = Vehicle::whereDoesntHave('agreements', function ($query) {
            $query->where('cancelled', 0);
        })
            ->where(function ($query) use ($search) {
                $query->where('reg_number', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%");
            })
            ->get()
            ->map(function ($vehicle) {
                return [
                    'id' => $vehicle->id,
                    'reg_brand' => $vehicle->brand . ' ' . $vehicle->model . ' - ' . $vehicle->reg_number,
                ];
            });

        return response()->json($vehicles);
    }

    public function search_driver(Request $request)
    {
        $search = $request->input('search', '');

        $drivers = Driver::where('role', 'driver')
            ->whereDoesntHave('agreements', function ($query) {
                $query->where('cancelled', 0);
            })
            ->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhereHas('meta', function ($q) use ($search) {
                        $q->where('license_number', 'like', "%{$search}%");
                    });
            })
            ->get()
            ->map(function ($driver) {
                return [
                    'id' => $driver->id,
                    'name_with_license' => $driver->name . ' ' . $driver->last_name . ' ' . ($driver->meta->license_number ? ' - ' .  optional($driver->meta)->license_number : ''),
                ];
            });

        return response()->json($drivers);
    }
}
