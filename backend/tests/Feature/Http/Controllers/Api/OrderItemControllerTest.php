<?php

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\TicketType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\Api\OrderItemController
 */
final class OrderItemControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_behaves_as_expected(): void
    {
        $orderItems = OrderItem::factory()->count(3)->create();

        $response = $this->get(route('order-items.index'));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\Api\OrderItemController::class,
            'store',
            \App\Http\Requests\Api\OrderItemStoreRequest::class
        );
    }

    #[Test]
    public function store_saves(): void
    {
        $order = Order::factory()->create();
        $ticket_type = TicketType::factory()->create();
        $quantity = fake()->randomNumber();
        $unit_price = fake()->randomFloat(/** decimal_attributes **/);
        $line_total = fake()->randomFloat(/** decimal_attributes **/);

        $response = $this->post(route('order-items.store'), [
            'order_id' => $order->id,
            'ticket_type_id' => $ticket_type->id,
            'quantity' => $quantity,
            'unit_price' => $unit_price,
            'line_total' => $line_total,
        ]);

        $orderItems = OrderItem::query()
            ->where('order_id', $order->id)
            ->where('ticket_type_id', $ticket_type->id)
            ->where('quantity', $quantity)
            ->where('unit_price', $unit_price)
            ->where('line_total', $line_total)
            ->get();
        $this->assertCount(1, $orderItems);
        $orderItem = $orderItems->first();

        $response->assertCreated();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function show_behaves_as_expected(): void
    {
        $orderItem = OrderItem::factory()->create();

        $response = $this->get(route('order-items.show', $orderItem));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\Api\OrderItemController::class,
            'update',
            \App\Http\Requests\Api\OrderItemUpdateRequest::class
        );
    }

    #[Test]
    public function update_behaves_as_expected(): void
    {
        $orderItem = OrderItem::factory()->create();
        $order = Order::factory()->create();
        $ticket_type = TicketType::factory()->create();
        $quantity = fake()->randomNumber();
        $unit_price = fake()->randomFloat(/** decimal_attributes **/);
        $line_total = fake()->randomFloat(/** decimal_attributes **/);

        $response = $this->put(route('order-items.update', $orderItem), [
            'order_id' => $order->id,
            'ticket_type_id' => $ticket_type->id,
            'quantity' => $quantity,
            'unit_price' => $unit_price,
            'line_total' => $line_total,
        ]);

        $orderItem->refresh();

        $response->assertOk();
        $response->assertJsonStructure([]);

        $this->assertEquals($order->id, $orderItem->order_id);
        $this->assertEquals($ticket_type->id, $orderItem->ticket_type_id);
        $this->assertEquals($quantity, $orderItem->quantity);
        $this->assertEquals($unit_price, $orderItem->unit_price);
        $this->assertEquals($line_total, $orderItem->line_total);
    }


    #[Test]
    public function destroy_deletes_and_responds_with(): void
    {
        $orderItem = OrderItem::factory()->create();

        $response = $this->delete(route('order-items.destroy', $orderItem));

        $response->assertNoContent();

        $this->assertModelMissing($orderItem);
    }
}
