<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Report;
use App\Models\ReportDamage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends BaseController
{

    public function index(Request $request)
    {
        if (Auth::user()->can('reports-view-any')) {
            $agentId = $this->getAgentId();

            // force merge to only get the current agent.
            $request->merge(['report*agent_id' => $agentId]);

            return $this->filter(
                $request,
                new ReportDamage(),
                ['report*agent_id'],
                ['report', 'damage', 'damage.carPart', 'damage.gravity', 'report.agent', 'report.reportStatus', 'report.booking', 'report.booking.vehicle']
            );
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    public function vehicle($id)
    {
        if (Auth::user()->can('reports-view-any')) {

            $reportDamages = ReportDamage::whereHas('report.booking', function ($query) use ($id) {
                $query->where('vehicle_id', $id);
            })
                ->with([
                    'report',
                    'report.booking',
                    'report.booking.vehicle',
                    'damage',
                    'damage.carPart',
                    'damage.gravity',
                    'report.agent',
                    'report.reportStatus'
                ])
                ->get();

            return $this->sendResponse($reportDamages);

        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    public function store(Request $request)
    {
        if (Auth::user()->can('reports-create')) {
            $validatedData = $request->validate([
                'agent_id' => 'required|exists:agents,id',
                'report_status_id' => 'required|exists:report_statuses,id',
                'damage_id' => 'nullable|exists:damages,id',
                'booking_id' => 'nullable|exists:bookings,id',
            ]);

            $report = Report::create($validatedData);
            return $this->sendResponse($report, '201');
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    public function show($id)
    {
        if (Auth::user()->can('reports-read')) {
            try {
                $agentId = $this->getAgentId();

                $report = ReportDamage::with(
                    ['report', 'damage', 'damage.carPart', 'damage.gravity', 'report.agent', 'report.reportStatus',
                        'report.booking', 'report.booking.vehicle'])
                    ->whereHas('report.agent', function ($query) use ($agentId) {
                        $query->where('agent_id', '=', $agentId);
                    })
                    ->findOrFail($id);

                if (!$report) {
                    return $this->sendError(404, ['message' => 'Report not found']);
                }

                return $this->sendResponse($report);
            } catch (\Exception $e) {
                return $this->sendError(404, ['message' => 'Report not found']);
            }
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->can('reports-update')) {
            $report = Report::find($id);
            if (!$report) {
                return response()->json(['message' => 'Report not found'], 404);
            }

            $validatedData = $request->validate([
                'agent_id' => 'sometimes|required|exists:agents,id',
                'report_status_id' => 'sometimes|required|exists:report_statuses,id',
                'comment' => 'sometimes|required|string|max:1000',
                'damage_id' => 'nullable|exists:damages,id',
                'booking_id' => 'nullable|exists:bookings,id',
            ]);

            $report->update($validatedData);
            return $this->sendResponse($report);
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }
}
