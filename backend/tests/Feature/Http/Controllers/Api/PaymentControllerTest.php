<?php

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\Api\PaymentController
 */
final class PaymentControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_behaves_as_expected(): void
    {
        $payments = Payment::factory()->count(3)->create();

        $response = $this->get(route('payments.index'));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\Api\PaymentController::class,
            'store',
            \App\Http\Requests\Api\PaymentStoreRequest::class
        );
    }

    #[Test]
    public function store_saves(): void
    {
        $order = Order::factory()->create();
        $gateway = fake()->word();
        $environment = fake()->randomElement(/** enum_attributes **/);
        $status = fake()->randomElement(/** enum_attributes **/);
        $amount = fake()->randomFloat(/** decimal_attributes **/);
        $currency = fake()->randomLetter();

        $response = $this->post(route('payments.store'), [
            'order_id' => $order->id,
            'gateway' => $gateway,
            'environment' => $environment,
            'status' => $status,
            'amount' => $amount,
            'currency' => $currency,
        ]);

        $payments = Payment::query()
            ->where('order_id', $order->id)
            ->where('gateway', $gateway)
            ->where('environment', $environment)
            ->where('status', $status)
            ->where('amount', $amount)
            ->where('currency', $currency)
            ->get();
        $this->assertCount(1, $payments);
        $payment = $payments->first();

        $response->assertCreated();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function show_behaves_as_expected(): void
    {
        $payment = Payment::factory()->create();

        $response = $this->get(route('payments.show', $payment));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\Api\PaymentController::class,
            'update',
            \App\Http\Requests\Api\PaymentUpdateRequest::class
        );
    }

    #[Test]
    public function update_behaves_as_expected(): void
    {
        $payment = Payment::factory()->create();
        $order = Order::factory()->create();
        $gateway = fake()->word();
        $environment = fake()->randomElement(/** enum_attributes **/);
        $status = fake()->randomElement(/** enum_attributes **/);
        $amount = fake()->randomFloat(/** decimal_attributes **/);
        $currency = fake()->randomLetter();

        $response = $this->put(route('payments.update', $payment), [
            'order_id' => $order->id,
            'gateway' => $gateway,
            'environment' => $environment,
            'status' => $status,
            'amount' => $amount,
            'currency' => $currency,
        ]);

        $payment->refresh();

        $response->assertOk();
        $response->assertJsonStructure([]);

        $this->assertEquals($order->id, $payment->order_id);
        $this->assertEquals($gateway, $payment->gateway);
        $this->assertEquals($environment, $payment->environment);
        $this->assertEquals($status, $payment->status);
        $this->assertEquals($amount, $payment->amount);
        $this->assertEquals($currency, $payment->currency);
    }


    #[Test]
    public function destroy_deletes_and_responds_with(): void
    {
        $payment = Payment::factory()->create();

        $response = $this->delete(route('payments.destroy', $payment));

        $response->assertNoContent();

        $this->assertModelMissing($payment);
    }
}
