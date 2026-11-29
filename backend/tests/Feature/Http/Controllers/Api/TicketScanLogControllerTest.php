<?php

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\Event;
use App\Models\TicketScanLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\Api\TicketScanLogController
 */
final class TicketScanLogControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_behaves_as_expected(): void
    {
        $ticketScanLogs = TicketScanLog::factory()->count(3)->create();

        $response = $this->get(route('ticket-scan-logs.index'));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\Api\TicketScanLogController::class,
            'store',
            \App\Http\Requests\Api\TicketScanLogStoreRequest::class
        );
    }

    #[Test]
    public function store_saves(): void
    {
        $event = Event::factory()->create();
        $gate_staff_user = User::factory()->create();
        $outcome = fake()->randomElement(/** enum_attributes **/);
        $scanned_at = Carbon::parse(fake()->dateTime());

        $response = $this->post(route('ticket-scan-logs.store'), [
            'event_id' => $event->id,
            'gate_staff_user_id' => $gate_staff_user->id,
            'outcome' => $outcome,
            'scanned_at' => $scanned_at->toDateTimeString(),
        ]);

        $ticketScanLogs = TicketScanLog::query()
            ->where('event_id', $event->id)
            ->where('gate_staff_user_id', $gate_staff_user->id)
            ->where('outcome', $outcome)
            ->where('scanned_at', $scanned_at)
            ->get();
        $this->assertCount(1, $ticketScanLogs);
        $ticketScanLog = $ticketScanLogs->first();

        $response->assertCreated();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function show_behaves_as_expected(): void
    {
        $ticketScanLog = TicketScanLog::factory()->create();

        $response = $this->get(route('ticket-scan-logs.show', $ticketScanLog));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\Api\TicketScanLogController::class,
            'update',
            \App\Http\Requests\Api\TicketScanLogUpdateRequest::class
        );
    }

    #[Test]
    public function update_behaves_as_expected(): void
    {
        $ticketScanLog = TicketScanLog::factory()->create();
        $event = Event::factory()->create();
        $gate_staff_user = User::factory()->create();
        $outcome = fake()->randomElement(/** enum_attributes **/);
        $scanned_at = Carbon::parse(fake()->dateTime());

        $response = $this->put(route('ticket-scan-logs.update', $ticketScanLog), [
            'event_id' => $event->id,
            'gate_staff_user_id' => $gate_staff_user->id,
            'outcome' => $outcome,
            'scanned_at' => $scanned_at->toDateTimeString(),
        ]);

        $ticketScanLog->refresh();

        $response->assertOk();
        $response->assertJsonStructure([]);

        $this->assertEquals($event->id, $ticketScanLog->event_id);
        $this->assertEquals($gate_staff_user->id, $ticketScanLog->gate_staff_user_id);
        $this->assertEquals($outcome, $ticketScanLog->outcome);
        $this->assertEquals($scanned_at, $ticketScanLog->scanned_at);
    }


    #[Test]
    public function destroy_deletes_and_responds_with(): void
    {
        $ticketScanLog = TicketScanLog::factory()->create();

        $response = $this->delete(route('ticket-scan-logs.destroy', $ticketScanLog));

        $response->assertNoContent();

        $this->assertModelMissing($ticketScanLog);
    }
}
