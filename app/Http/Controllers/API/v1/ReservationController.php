<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use strawberrydev\Siftify\Siftify;
use function Clue\StreamFilter\append;

class ReservationController extends BaseController
{
    public function destroy(int $id)
    {
        $this->verifyPolicies(Reservation::class, 'delete');

        DB::beginTransaction();
        try {
            $reservation = Reservation::find($id);
            $reservation->update(['deleted_at' => now()]);
            DB::commit();
            return $this->sendResponse(null, 'Reservation deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError('An error occurred while deleting the reservation.', $e->getMessage(), 500);
        }
    }
    public function store(Request $request,int $id)
    {
        $this->verifyPolicies(Reservation::class, 'create');

        DB::beginTransaction();
        try {
            $data = [
                'user_id' => \Auth::user()->id,
                'vinyl_id' => $id,
                'reservation_date' => Carbon::now()->format('Y-m-d H:i:s'),
                'expiration_date' => Carbon::now()->addDays(7)->format('Y-m-d H:i:s'),
                'priority' => '2',
                'status' => 'pending',
                'notes' => $request->get('notes'),
            ];


            $reservationId = Reservation::create($data)->id;

            DB::commit();

            $data = Siftify::for($request)
                ->filterOnModel(new Reservation())
                ->allowedFilters()
                ->relationships('user', 'vinyl','vinyl.artists')
                ->withWhereConditions(
                    ['id', $reservationId],
                )
                ->paginate()
                ->get()->toArray();

            return $this->sendSiftifyData($data);
        }catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError('An error occurred while creating the reservation.', $e->getMessage(), 500);
        }
    }
    public function update(Request $request,int $id)
    {
        $this->verifyPolicies(Reservation::class, 'update');
//        return $this->sendResponse(['notes' => $request->get('notes')]);
//        return $this->sendResponse(dd($request));

        DB::beginTransaction();
        try {


            $reservation = Reservation::find($id);

            $reservation->update(['notes' => $request->get('notes')]);

            DB::commit();

            $data = Siftify::for($request)
                ->filterOnModel(new Reservation())
                ->allowedFilters()
                ->relationships('user', 'vinyl','vinyl.artists')
                ->withWhereConditions(
                    ['id', $id],
                )
                ->paginate()
                ->get()->toArray();

            return $this->sendSiftifyData($data);
        }catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError('An error occurred while update the reservation.', $e->getMessage(), 500);
        }
    }
}
