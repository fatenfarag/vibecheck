<?php

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\Event;
use App\Models\EventGateStaff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\Api\EventGateStaffController
 */
final class EventGateStaffControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_behaves_as_expected(): void
    {
        $eventGateStaffs = EventGateStaff::factory()->count(3)->create();

        $response = $this->get(route('event-gate-staffs.index'));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\Api\EventGateStaffController::class,
            'store',
            \App\Http\Requests\Api\EventGateStaffStoreRequest::class
        );
    }

    #[Test]
    public function store_saves(): void
    {
        $event = Event::factory()->create();
        $user = User::factory()->create();
        $created_at = Carbon::parse(fake()->dateTime());

        $response = $this->post(route('event-gate-staffs.store'), [
            'event_id' => $event->id,
            'user_id' => $user->id,
            'created_at' => $created_at->toDateTimeString(),
        ]);

        $eventGateStaffs = EventGateStaff::query()
            ->where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->where('created_at', $created_at)
            ->get();
        $this->assertCount(1, $eventGateStaffs);
        $eventGateStaff = $eventGateStaffs->first();

        $response->assertCreated();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function show_behaves_as_expected(): void
    {
        $eventGateStaff = EventGateStaff::factory()->create();

        $response = $this->get(route('event-gate-staffs.show', $eventGateStaff));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\Api\EventGateStaffController::class,
            'update',
            \App\Http\Requests\Api\EventGateStaffUpdateRequest::class
        );
    }

    #[Test]
    public function update_behaves_as_expected(): void
    {
        $eventGateStaff = EventGateStaff::factory()->create();
        $event = Event::factory()->create();
        $user = User::factory()->create();
        $created_at = Carbon::parse(fake()->dateTime());

        $response = $this->put(route('event-gate-staffs.update', $eventGateStaff), [
            'event_id' => $event->id,
            'user_id' => $user->id,
            'created_at' => $created_at->toDateTimeString(),
        ]);

        $eventGateStaff->refresh();

        $response->assertOk();
        $response->assertJsonStructure([]);

        $this->assertEquals($event->id, $eventGateStaff->event_id);
        $this->assertEquals($user->id, $eventGateStaff->user_id);
        $this->assertEquals($created_at, $eventGateStaff->created_at);
    }


    #[Test]
    public function destroy_deletes_and_responds_with(): void
    {
        $eventGateStaff = EventGateStaff::factory()->create();

        $response = $this->delete(route('event-gate-staffs.destroy', $eventGateStaff));

        $response->assertNoContent();

        $this->assertModelMissing($eventGateStaff);
    }
}
