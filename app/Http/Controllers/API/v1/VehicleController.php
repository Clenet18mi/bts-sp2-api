<?php

namespace App\Http\Controllers\API\v1;

use App\Models\CarPart;
use App\Models\Vehicle;
use App\Models\VehicleStatus;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Laravel\Sanctum\PersonalAccessToken;

class VehicleController extends BaseController
{
    public function store(Request $request)
    {
        if (Auth::user()->can('vehicles-create')) {
            $validatedData = $request->validate([
                'licence_plate' => 'required|string|max:255',
                'kilometer' => 'required|integer',
                'service_date' => 'required|date',
                'vehicle_status_id' => 'required|exists:vehicle_status,id',
                'vehicle_model_id' => 'required|exists:vehicle_models,id',
            ]);

            $vehicle = Vehicle::create($validatedData);

            return $this->sendResponse($vehicle, '201');
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    public function show($id)
    {
        if (Auth::user()->can('vehicles-read')) {
            try {
                $vehicle = Vehicle::with([
                    'vehicleStatus',
                    'vehicleModel.vehicleCategory',
                    'vehicleModel.brand'
                ])->findOrFail($id);

                if (!$vehicle) {
                    return response()->json(['message' => 'Vehicle not found'], 404);
                }

                return $this->sendResponse($vehicle);
            } catch (\Exception $e){
                return response()->json(['message' => 'Vehicle not found'], 404);
            }
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->can('vehicles-update')) {
            $vehicle = Vehicle::find($id);
            if (!$vehicle) {
                return response()->json(['message' => 'Vehicle not found'], 404);
            }

            $validatedData = $request->validate([
                'licence_plate' => 'sometimes|required|string|max:255',
                'kilometer' => 'sometimes|required|integer',
                'service_date' => 'sometimes|required|date',
                'vehicle_status_id' => 'sometimes|required|exists:vehicle_status,id',
                'vehicle_model_id' => 'sometimes|required|exists:vehicle_models,id',
            ]);

            $vehicle->update($validatedData);

            return $this->sendResponse($vehicle);
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    public function sell(Request $request)
    {
        if (Auth::user()->can('vehicles-update')) {
            $vehicleId = $request->input('id');
            $statusName = 'Véhicule vendu';
            $vehicle = Vehicle::find($vehicleId);

            if (!$vehicle) {
                return $this->sendError(404, ['message' => 'Vehicle not found']);
            }

            $vehicleStatus = VehicleStatus::where('name', $statusName)->first();

            if (!$vehicleStatus) {
                return $this->sendError(404, ['message' => 'Status not found']);
            }

            $vehicle->vehicle_status_id = $vehicleStatus->id;
            $vehicle->save();

            return $this->sendResponse($vehicle);
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    public function available(Request $request)
    {
        if (Auth::user()->can('vehicles-view-any')) {
            $startDate = Carbon::parse($request['startDate']);
            $endDate = Carbon::parse($request['endDate']);

            if(!$startDate || !$endDate){
                return $this->sendError('Start date and end date are required', null, 400);
            }

            $availableVehicles = Vehicle::whereDoesntHave('bookings', function($query) use ($startDate, $endDate) {
                $query->where(function($query) use ($startDate, $endDate) {
                    $query->where('start_date', '<', $endDate)
                    ->where('return_date', '>', $startDate);
                });
            })
                ->where('vehicle_status_id', '!=', 5)
                ->with([
                'vehicleStatus',
                'vehicleModel.vehicleCategory',
                'vehicleModel.brand'
            ])->get();



            return $availableVehicles;
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    public function parts()
    {
        if (Auth::user()->can('carPart-view-any')) {
            $carPart = CarPart::get();

            if (!$carPart) {
                return response()->json(['message' => 'Part not found'], 404);
            }

            return $this->sendResponse($carPart);
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }
}
