<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TicketScanLogStoreRequest;
use App\Http\Requests\Api\TicketScanLogUpdateRequest;
use App\Http\Resources\Api\TicketScanLogCollection;
use App\Http\Resources\Api\TicketScanLogResource;
use App\Models\TicketScanLog;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TicketScanLogController extends Controller
{
    public function index(Request $request): Response
    {
        $ticketScanLogs = TicketScanLog::all();

        return new TicketScanLogCollection($ticketScanLogs);
    }

    public function store(TicketScanLogStoreRequest $request): Response
    {
        $ticketScanLog = TicketScanLog::create($request->validated());

        return new TicketScanLogResource($ticketScanLog);
    }

    public function show(Request $request, TicketScanLog $ticketScanLog): Response
    {
        return new TicketScanLogResource($ticketScanLog);
    }

    public function update(TicketScanLogUpdateRequest $request, TicketScanLog $ticketScanLog): Response
    {
        $ticketScanLog->update($request->validated());

        return new TicketScanLogResource($ticketScanLog);
    }

    public function destroy(Request $request, TicketScanLog $ticketScanLog): Response
    {
        $ticketScanLog->delete();

        return response()->noContent();
    }
}
