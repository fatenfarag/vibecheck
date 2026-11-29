<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\EventGateStaffStoreRequest;
use App\Http\Requests\Api\EventGateStaffUpdateRequest;
use App\Http\Resources\Api\EventGateStaffCollection;
use App\Http\Resources\Api\EventGateStaffResource;
use App\Models\EventGateStaff;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EventGateStaffController extends Controller
{
    public function index(Request $request): Response
    {
        $eventGateStaffs = EventGateStaff::all();

        return new EventGateStaffCollection($eventGateStaffs);
    }

    public function store(EventGateStaffStoreRequest $request): Response
    {
        $eventGateStaff = EventGateStaff::create($request->validated());

        return new EventGateStaffResource($eventGateStaff);
    }

    public function show(Request $request, EventGateStaff $eventGateStaff): Response
    {
        return new EventGateStaffResource($eventGateStaff);
    }

    public function update(EventGateStaffUpdateRequest $request, EventGateStaff $eventGateStaff): Response
    {
        $eventGateStaff->update($request->validated());

        return new EventGateStaffResource($eventGateStaff);
    }

    public function destroy(Request $request, EventGateStaff $eventGateStaff): Response
    {
        $eventGateStaff->delete();

        return response()->noContent();
    }
}
