<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Driver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class DriverController extends BaseController
{
    // Browse (Index)
    public function index()
    {
        if (Auth::user()->can('drivers-read')) {
            $companyId = $this->getCompanyId();
            if ($companyId) {
                $drivers = Driver::where('company_id', '=', $companyId)->get();

                if ($drivers->isEmpty()) {
                    return $this->sendError('No drivers found', null, 404);
                }

                return $this->sendResponse($drivers);
            } else {
                return $this->sendError('Company not found', null, 404);
            }
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    // Read (Show)
    public function show($id): JsonResponse
    {
        if (Auth::user()->can('drivers-read')) {
            $driver = Driver::find($id);

            if (!$driver) {
                return $this->sendError('Driver not found', null, 404);
            }

            return $this->sendResponse($driver);
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    // Edit (Update)
    public function update(Request $request, $id): JsonResponse
    {
        if (Auth::user()->can('drivers-update')) {
            $driver = Driver::find($id);

            if (!$driver) {
                return $this->sendError('Driver not found', null, 404);
            }

            // Check if the request data is an array
            $data = $request->all();
            if (!is_array($data)) {
                return $this->sendError('Invalid request data format. Expected an array.', null, 400);
            }

            $validator = Validator::make($data, [
                'first_name' => 'sometimes|string|max:255',
                'last_name' => 'sometimes|string|max:255',
                'role_in_organization' => 'sometimes|string|max:255',
                'business_email' => 'sometimes|email|max:255',
                'mobile_number' => 'sometimes|string|max:20',
                'license_number' => 'sometimes|string|max:255',
            ]);

            if ($validator->fails()) {
                return $this->sendError('Validation Error', $validator->errors(), 422);
            }

            $driver->update($data);

            return $this->sendResponse($driver, 'Driver updated successfully');
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    // Add (Store)
    public function store(Request $request): JsonResponse
    {
        if (Auth::user()->can('drivers-create')) {
            $validator = Validator::make($request->all(), [
                'first_name' => 'required|string',
                'last_name' => 'required|string',
                'business_email' => 'required|email',
                'mobile_number' => 'required|string',
                'license_number' => 'required|string',
                'role_in_organization' => 'required|string',
                'country' => 'required|string',
                'region' => 'required|string',
                'state' => 'required|string',
                'city' => 'required|string',
                'street' => 'required|string',
                'postal_code' => 'required|string',
                'number' => 'required|string',
                'longitude' => 'nullable|string',
                'latitude' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return $this->sendError('Validation Error', $validator->errors(), 422);
            }

            $driver = Driver::create($request->only([
                'first_name',
                'last_name',
                'role_in_organization',
                'business_email',
                'mobile_number',
                'license_number',
                'company_id',
                'country',
                'region',
                'state',
                'city',
                'postal_code'
            ]));

            return $this->sendResponse($driver);
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    // Delete (Destroy)
    public function destroy($id): JsonResponse
    {
        if (Auth::user()->can('drivers-delete')) {
            $driver = Driver::find($id);

            if (!$driver) {
                return $this->sendError('Driver not found', null, 404);
            }

            // Perform soft delete
            $driver->delete();

            return $this->sendResponse(null, 'Driver deleted successfully');
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }
}
