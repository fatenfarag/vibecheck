<?php

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\Api\OrderController
 */
final class OrderControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_behaves_as_expected(): void
    {
        $orders = Order::factory()->count(3)->create();

        $response = $this->get(route('orders.index'));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\Api\OrderController::class,
            'store',
            \App\Http\Requests\Api\OrderStoreRequest::class
        );
    }

    #[Test]
    public function store_saves(): void
    {
        $attendee_user = User::factory()->create();
        $order_number = fake()->word();
        $status = fake()->randomElement(/** enum_attributes **/);
        $total_amount = fake()->randomFloat(/** decimal_attributes **/);

        $response = $this->post(route('orders.store'), [
            'attendee_user_id' => $attendee_user->id,
            'order_number' => $order_number,
            'status' => $status,
            'total_amount' => $total_amount,
        ]);

        $orders = Order::query()
            ->where('attendee_user_id', $attendee_user->id)
            ->where('order_number', $order_number)
            ->where('status', $status)
            ->where('total_amount', $total_amount)
            ->get();
        $this->assertCount(1, $orders);
        $order = $orders->first();

        $response->assertCreated();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function show_behaves_as_expected(): void
    {
        $order = Order::factory()->create();

        $response = $this->get(route('orders.show', $order));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\Api\OrderController::class,
            'update',
            \App\Http\Requests\Api\OrderUpdateRequest::class
        );
    }

    #[Test]
    public function update_behaves_as_expected(): void
    {
        $order = Order::factory()->create();
        $attendee_user = User::factory()->create();
        $order_number = fake()->word();
        $status = fake()->randomElement(/** enum_attributes **/);
        $total_amount = fake()->randomFloat(/** decimal_attributes **/);

        $response = $this->put(route('orders.update', $order), [
            'attendee_user_id' => $attendee_user->id,
            'order_number' => $order_number,
            'status' => $status,
            'total_amount' => $total_amount,
        ]);

        $order->refresh();

        $response->assertOk();
        $response->assertJsonStructure([]);

        $this->assertEquals($attendee_user->id, $order->attendee_user_id);
        $this->assertEquals($order_number, $order->order_number);
        $this->assertEquals($status, $order->status);
        $this->assertEquals($total_amount, $order->total_amount);
    }


    #[Test]
    public function destroy_deletes_and_responds_with(): void
    {
        $order = Order::factory()->create();

        $response = $this->delete(route('orders.destroy', $order));

        $response->assertNoContent();

        $this->assertModelMissing($order);
    }
}
