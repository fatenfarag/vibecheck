<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PaymentStoreRequest;
use App\Http\Requests\Api\PaymentUpdateRequest;
use App\Http\Resources\Api\PaymentCollection;
use App\Http\Resources\Api\PaymentResource;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PaymentController extends Controller
{
    public function index(Request $request): Response
    {
        $payments = Payment::all();

        return new PaymentCollection($payments);
    }

    public function store(PaymentStoreRequest $request): Response
    {
        $payment = Payment::create($request->validated());

        return new PaymentResource($payment);
    }

    public function show(Request $request, Payment $payment): Response
    {
        return new PaymentResource($payment);
    }

    public function update(PaymentUpdateRequest $request, Payment $payment): Response
    {
        $payment->update($request->validated());

        return new PaymentResource($payment);
    }

    public function destroy(Request $request, Payment $payment): Response
    {
        $payment->delete();

        return response()->noContent();
    }
}
