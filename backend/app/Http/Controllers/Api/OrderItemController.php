<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\OrderItemStoreRequest;
use App\Http\Requests\Api\OrderItemUpdateRequest;
use App\Http\Resources\Api\OrderItemCollection;
use App\Http\Resources\Api\OrderItemResource;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class OrderItemController extends Controller
{
    public function index(Request $request): Response
    {
        $orderItems = OrderItem::all();

        return new OrderItemCollection($orderItems);
    }

    public function store(OrderItemStoreRequest $request): Response
    {
        $orderItem = OrderItem::create($request->validated());

        return new OrderItemResource($orderItem);
    }

    public function show(Request $request, OrderItem $orderItem): Response
    {
        return new OrderItemResource($orderItem);
    }

    public function update(OrderItemUpdateRequest $request, OrderItem $orderItem): Response
    {
        $orderItem->update($request->validated());

        return new OrderItemResource($orderItem);
    }

    public function destroy(Request $request, OrderItem $orderItem): Response
    {
        $orderItem->delete();

        return response()->noContent();
    }
}
