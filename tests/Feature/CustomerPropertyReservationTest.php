<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\PropertyTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerPropertyReservationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_request_property_without_assigned_agent(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $property = Property::create([
            'name' => 'Unassigned Residence',
            'description' => 'Private residence',
            'type' => 'condo',
            'status' => 'available',
            'price' => 3000000,
            'thumbnail' => 'properties/thumbnails/sample.jpg',
        ]);

        $response = $this->actingAs($customer)
            ->post(route('customer.properties.reserve', $property), [
                'message' => 'I would like to inquire.',
            ]);

        $response
            ->assertRedirect(route('customer.dashboard'))
            ->assertSessionHas('error', 'No assigned agent yet. This property cannot be reserved until an admin assigns an agent.');

        $this->assertDatabaseMissing('property_transactions', [
            'property_id' => $property->id,
            'customer_id' => $customer->id,
        ]);
    }

    public function test_customer_can_request_same_property_after_cancelled_transaction(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $agent = User::factory()->create(['role' => 'agent']);

        $property = Property::create([
            'name' => 'Molina Residence',
            'description' => 'Private residence',
            'type' => 'house',
            'status' => 'available',
            'price' => 5000000,
            'thumbnail' => 'properties/thumbnails/sample.jpg',
            'agent_id' => $agent->id,
        ]);

        PropertyTransaction::create([
            'property_id' => $property->id,
            'customer_id' => $customer->id,
            'agent_id' => $agent->id,
            'status' => 'cancelled',
            'last_message_at' => now()->subDay(),
        ]);

        $response = $this->actingAs($customer)
            ->post(route('customer.properties.reserve', $property), [
                'message' => 'I would like to inquire again.',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('customer.dashboard') . '#reservations')
            ->assertSessionHas('success');

        $this->assertSame(
            2,
            PropertyTransaction::where('property_id', $property->id)
                ->where('customer_id', $customer->id)
                ->count()
        );

        $this->assertDatabaseHas('property_transactions', [
            'property_id' => $property->id,
            'customer_id' => $customer->id,
            'agent_id' => $agent->id,
            'status' => PropertyTransaction::REQUEST_PENDING,
        ]);
    }

    public function test_customer_can_reschedule_pending_reservation_request(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $agent = User::factory()->create(['role' => 'agent']);

        $property = Property::create([
            'name' => 'Scheduled Residence',
            'description' => 'Private residence',
            'type' => 'house',
            'status' => 'available',
            'price' => 5000000,
            'thumbnail' => 'properties/thumbnails/sample.jpg',
            'agent_id' => $agent->id,
        ]);

        $transaction = PropertyTransaction::create([
            'property_id' => $property->id,
            'customer_id' => $customer->id,
            'agent_id' => $agent->id,
            'status' => PropertyTransaction::REQUEST_PENDING,
        ]);

        $response = $this->actingAs($customer)
            ->patch(route('customer.reservations.schedule', $transaction), [
                'private_viewing_date' => '2026-05-20',
            ]);

        $response
            ->assertRedirect(route('customer.dashboard') . '#reservations')
            ->assertSessionHas('success', 'Reservation schedule updated.');

        $this->assertSame('2026-05-20', $transaction->fresh()->viewing_at->format('Y-m-d'));
    }

    public function test_customer_can_cancel_pending_reservation_and_agent_dashboard_shows_it(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $agent = User::factory()->create(['role' => 'agent']);

        $property = Property::create([
            'name' => 'Cancelled Request Residence',
            'description' => 'Private residence',
            'type' => 'condo',
            'status' => 'available',
            'price' => 4000000,
            'thumbnail' => 'properties/thumbnails/sample.jpg',
            'agent_id' => $agent->id,
        ]);

        $transaction = PropertyTransaction::create([
            'property_id' => $property->id,
            'customer_id' => $customer->id,
            'agent_id' => $agent->id,
            'status' => PropertyTransaction::REQUEST_PENDING,
        ]);

        $this->actingAs($customer)
            ->patch(route('customer.reservations.cancel', $transaction))
            ->assertRedirect(route('customer.dashboard') . '#reservations')
            ->assertSessionHas('success', 'Reservation request cancelled. The agent dashboard has been updated.');

        $this->assertDatabaseHas('property_transactions', [
            'id' => $transaction->id,
            'status' => PropertyTransaction::REQUEST_CANCELLED,
        ]);

        $this->actingAs($agent)
            ->get(route('agent.dashboard'))
            ->assertOk()
            ->assertSee('Cancelled Request Residence')
            ->assertSee('Cancelled by Customer');
    }

    public function test_client_can_cancel_unassigned_property_submission(): void
    {
        $client = User::factory()->create(['role' => 'client']);

        $property = Property::create([
            'name' => 'Unassigned Client Listing',
            'description' => 'Private residence',
            'type' => 'house',
            'status' => 'available',
            'price' => 4500000,
            'thumbnail' => 'properties/thumbnails/sample.jpg',
            'customer_id' => $client->id,
        ]);

        $this->actingAs($client)
            ->delete(route('client.properties.destroy', $property))
            ->assertRedirect(route('client.dashboard'))
            ->assertSessionHas('success', 'Property submission cancelled.');

        $this->assertDatabaseMissing('properties', [
            'id' => $property->id,
        ]);
    }

    public function test_client_cannot_cancel_assigned_property_submission(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $agent = User::factory()->create(['role' => 'agent']);

        $property = Property::create([
            'name' => 'Assigned Client Listing',
            'description' => 'Private residence',
            'type' => 'house',
            'status' => 'available',
            'price' => 4500000,
            'thumbnail' => 'properties/thumbnails/sample.jpg',
            'customer_id' => $client->id,
            'agent_id' => $agent->id,
        ]);

        $this->actingAs($client)
            ->delete(route('client.properties.destroy', $property))
            ->assertRedirect(route('client.dashboard'))
            ->assertSessionHas('error', 'Assigned properties cannot be cancelled from the client portal.');

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
        ]);
    }
}
