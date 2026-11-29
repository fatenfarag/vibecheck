<?php

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\AuditLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\Api\AuditLogController
 */
final class AuditLogControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_behaves_as_expected(): void
    {
        $auditLogs = AuditLog::factory()->count(3)->create();

        $response = $this->get(route('audit-logs.index'));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\Api\AuditLogController::class,
            'store',
            \App\Http\Requests\Api\AuditLogStoreRequest::class
        );
    }

    #[Test]
    public function store_saves(): void
    {
        $action = fake()->word();
        $created_at = Carbon::parse(fake()->dateTime());

        $response = $this->post(route('audit-logs.store'), [
            'action' => $action,
            'created_at' => $created_at->toDateTimeString(),
        ]);

        $auditLogs = AuditLog::query()
            ->where('action', $action)
            ->where('created_at', $created_at)
            ->get();
        $this->assertCount(1, $auditLogs);
        $auditLog = $auditLogs->first();

        $response->assertCreated();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function show_behaves_as_expected(): void
    {
        $auditLog = AuditLog::factory()->create();

        $response = $this->get(route('audit-logs.show', $auditLog));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\Api\AuditLogController::class,
            'update',
            \App\Http\Requests\Api\AuditLogUpdateRequest::class
        );
    }

    #[Test]
    public function update_behaves_as_expected(): void
    {
        $auditLog = AuditLog::factory()->create();
        $action = fake()->word();
        $created_at = Carbon::parse(fake()->dateTime());

        $response = $this->put(route('audit-logs.update', $auditLog), [
            'action' => $action,
            'created_at' => $created_at->toDateTimeString(),
        ]);

        $auditLog->refresh();

        $response->assertOk();
        $response->assertJsonStructure([]);

        $this->assertEquals($action, $auditLog->action);
        $this->assertEquals($created_at, $auditLog->created_at);
    }


    #[Test]
    public function destroy_deletes_and_responds_with(): void
    {
        $auditLog = AuditLog::factory()->create();

        $response = $this->delete(route('audit-logs.destroy', $auditLog));

        $response->assertNoContent();

        $this->assertModelMissing($auditLog);
    }
}
