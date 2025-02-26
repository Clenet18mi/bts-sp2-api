<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Booking;
use App\Models\BookingStatus;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

class BookingController extends BaseController
{
    public function index(Request $request)
    {
        if (Auth::user()->can('bookings-view-any')) {
            $agencyId = $this->getAgencyId();
            if ($agencyId) {
                // Add agency filter
                $request->merge(['agency_id' => $agencyId]);

                return $this->filter(
                    $request,
                    new Booking(),
                    ['agency_id'],
                    ['agency', 'vehicle', 'vehicle.vehicleStatus', 'vehicle.vehicleModel',
                        'vehicle.vehicleModel.Brand', 'driver', 'driver.company', 'client', 'client.company',
                        'bookingStatus', 'client.user', 'vehicle.vehicleModel.vehicleCategory']
                );
            } else {
                $companyId = $this->getCompanyId();

                $booking = Booking::with(['bookingStatus', 'client', 'client.company', 'driver', 'agency'])
                    ->whereHas('client.company', function($query) use ($companyId) {
                        $query->where('id', '=', $companyId);
                    })
                    ->whereNull('bookings.deleted_at') // Ensure the booking isn't soft-deleted
                    ->get();

                if ($booking->isEmpty()) {
                    return $this->sendError('Booking not found', null, 404);
                }

                return $this->sendResponse($booking);
            }
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    public function show($id)
    {
        if (Auth::user()->can('bookings-read')) {
            try {
                $agencyId = $this->getAgencyId();
                $companyId = $this->getCompanyId();

                // Try to find the booking by agency ID
                $booking = Booking::with([
                    'bookingStatus', 'client', 'client.company', 'driver', 'agency', 'vehicle',
                    'vehicle.vehicleStatus',
                    'vehicle.vehicleModel.vehicleCategory',
                    'vehicle.vehicleModel.brand'
                ])
                    ->where('agency_id', '=', $agencyId)
                    ->find($id);

                // If no booking is found for the agency, try to find it by company ID (client.company.id)
                if (!$booking) {
                    $booking = Booking::with([
                        'bookingStatus', 'client', 'client.company', 'driver', 'agency', 'vehicle',
                        'vehicle.vehicleStatus',
                        'vehicle.vehicleModel.vehicleCategory',
                        'vehicle.vehicleModel.brand'
                    ])
                        ->whereHas('client.company', function ($query) use ($companyId) {
                            $query->where('id', '=', $companyId);  // Match client.company.id with companyId
                        })
                    ->find($id);
                }

                // If no booking is found after both attempts
                if (!$booking) {
                    return $this->sendError('Booking not found', null, 404);
                }

                return $this->sendResponse($booking);
            } catch (\Exception $e) {
                return $this->sendError('Booking not found', null, 404);
            }
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    public function vehicles(Request $request)
    {
        if (Auth::user()->can('bookings-view-any')) {
            $agencyId = $this->getAgencyId();

            // Add agency filter
            $request->merge(['agency_id' => $agencyId]);

            return $this->filter(
                $request,
                new Booking(),
                // Allowed filter
                ['bookingStatus*label', 'agency_id', 'vehicle_id', 'start_date', 'return_date'],
                // Relationship
                ['agency', 'vehicle', 'vehicle.vehicleStatus', 'bookingStatus', 'client', 'driver', 'client.company',
                    'driver.company', 'vehicle.vehicleModel', 'vehicle.vehicleModel.brand',
                    'vehicle.vehicleModel.vehicleCategory', 'client.user']
            );
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    public function cancel(Request $request)
    {
        if (!Auth::user()->can('bookings-update')) {
            return $this->sendError('Not allowed to do this action', null, 405);
        }

        $bookingId = $request->input('booking_id');
        $comment = $request->input('comment');

        $booking = Booking::find($bookingId);

        if (!$booking) {
            return $this->sendError('Booking not found', null, 404);
        }

        // Check if the start_date is in the past
        if (\Carbon\Carbon::parse($booking->start_date)->isPast()) {
            return $this->sendError('Cannot cancel a booking with a past start date', null, 403);
        }

        if ($booking->booking_status_id == BookingStatus::where('label', '=', 'Trajet annulé')->first()->id) {
            return $this->sendError('Already canceled', null, 403);
        }

        if ($booking->booking_status_id == BookingStatus::where('label', '=', 'Trajet à venir')->first()->id) {
            $booking->comment = $comment;
            $booking->booking_status_id = BookingStatus::where('label', '=', 'Trajet annulé')->first()->id;
            $booking->save();

            return $this->sendResponse($booking, 'Booking canceled successfully');
        } else {
            return $this->sendError('Impossible to cancel', null, 403);
        }
    }

    public function validate(Request $request)
    {
        if (!Auth::user()->can('bookings-update')) {
            return $this->sendError('Not allowed to do this action', null, 405);
        }

        $bookingId = $request->input('booking_id');
        $comment = $request->input('comment');

        $booking = Booking::find($bookingId);

        if (!$booking) {
            return $this->sendError('Booking not found', null, 404);
        }

        // Check if the start_date is in the past
        if (\Carbon\Carbon::parse($booking->start_date)->isPast()) {
            return $this->sendError('Cannot validate a booking with a past start date', null, 403);
        }

        if ($booking->booking_status_id == BookingStatus::where('label', '=', 'Trajet à venir')->first()->id) {
            return $this->sendError('Already coming', null, 403);
        }

        $booking->comment = $comment;
        $booking->booking_status_id = BookingStatus::where('label', '=', 'Trajet à venir')->first()->id;
        $booking->save();

        return $this->sendResponse($booking, 'Booking status changed successfully');
    }

    public function store(Request $request)
    {
        // Check if the user has permission to create bookings
        if (!Auth::user()->can('bookings-create')) {
            return $this->sendError('Not allowed to perform this action', null, 405);
        }

        // Validate the request data
        $validator = Validator::make($request->all(), [
            'type_of_travel' => 'required|in:Aller simple,Aller retour',
            'type_of_journey' => 'required|in:Matin,Après-midi',
            'type_of_journey_return' => 'nullable|in:Matin,Après-midi',
            'start_date' => 'required|date',
            'return_date' => 'nullable|date|after_or_equal:start_date',
            'driver_id' => 'required|exists:drivers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'agency_id' => 'required|exists:agencies,id',
            'return_agency_id' => 'nullable|exists:agencies,id',
            'comment' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        try {
            do {
                $bookingNumber = 'BOOK-' . strtoupper(Str::random(12));
            } while (Booking::where('booking_number', $bookingNumber)->exists());

            $bookingStatus = BookingStatus::where('label', '=', 'Trajet en mode brouillon')->first()->id;
            $clientId = Client::where('user_id', '=', Auth::id())->first()->id;

            // Create the booking
            $booking = Booking::create([
                'booking_number' => $bookingNumber,
                'type_of_travel' => $request->input('type_of_travel'),
                'type_of_journey' => $request->input('type_of_journey'),
                'type_of_journey_return' => $request->input('type_of_journey_return'),
                'start_date' => $request->input('start_date'),
                'return_date' => $request->input('return_date'),
                'booking_status_id' => $bookingStatus,
                'client_id' =>$clientId,
                'driver_id' => $request->input('driver_id'),
                'vehicle_id' => $request->input('vehicle_id'),
                'agency_id' => $request->input('agency_id'),
                'return_agency_id' => $request->input('return_agency_id'),
                'comment' => $request->input('comment'),
            ]);

            return $this->sendResponse($booking, 'Booking created successfully');
        } catch (\Exception $e) {
            return $this->sendError('Failed to create booking', ['error' => $e->getMessage()], 500);
        }
    }
}
