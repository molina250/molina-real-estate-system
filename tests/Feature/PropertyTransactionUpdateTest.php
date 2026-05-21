<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\PropertyTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyTransactionUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_history_shows_closed_and_cancelled_transactions(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $customer = User::factory()->create(['role' => 'customer']);

        $closedProperty = Property::create([
            'name' => 'Closed Residence',
            'description' => 'Private residence',
            'type' => 'house',
            'status' => 'sold',
            'price' => 50000,
            'thumbnail' => 'properties/thumbnails/sample.jpg',
            'agent_id' => $agent->id,
            'customer_id' => $customer->id,
        ]);

        $cancelledProperty = Property::create([
            'name' => 'Cancelled Residence',
            'description' => 'Private residence',
            'type' => 'condo',
            'status' => 'available',
            'price' => 30000,
            'thumbnail' => 'properties/thumbnails/sample.jpg',
            'agent_id' => $agent->id,
        ]);

        PropertyTransaction::create([
            'property_id' => $closedProperty->id,
            'customer_id' => $customer->id,
            'agent_id' => $agent->id,
            'status' => 'closed',
        ]);

        PropertyTransaction::create([
            'property_id' => $cancelledProperty->id,
            'customer_id' => $customer->id,
            'agent_id' => $agent->id,
            'status' => 'cancelled',
        ]);

        $this->actingAs($agent)
            ->get(route('agent.transactions.history'))
            ->assertOk()
            ->assertSee('Closed Residence')
            ->assertSee('Cancelled Residence')
            ->assertSee('Transaction History');
    }

    public function test_agent_transaction_update_flashes_details_from_controls(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $customer = User::factory()->create(['role' => 'customer']);

        $property = Property::create([
            'name' => 'Molina Residence',
            'description' => 'Private residence',
            'type' => 'house',
            'status' => 'reserved',
            'price' => 25000,
            'thumbnail' => 'properties/thumbnails/sample.jpg',
            'agent_id' => $agent->id,
            'customer_id' => $customer->id,
        ]);

        $transaction = PropertyTransaction::create([
            'property_id' => $property->id,
            'customer_id' => $customer->id,
            'agent_id' => $agent->id,
            'status' => 'reserved',
        ]);

        $response = $this->actingAs($agent)
            ->patch(route('transactions.update', $transaction), [
                'status' => 'offer_negotiation',
                'viewing_at' => '2026-05-06 00:00',
                'offer_amount' => 25000,
                'payment_months' => 30,
            ]);

        $response
            ->assertRedirect(route('transactions.show', $transaction))
            ->assertSessionHas('success', 'Transaction updated: Stage: Offer Negotiation | Viewing Date: May 06, 2026 12:00 AM | Payment Terms: 30 Months (2.5 Years) | Monthly Payment: $833.33')
            ->assertSessionHas('transaction_update', [
                'Stage: Offer Negotiation',
                'Viewing Date: May 06, 2026 12:00 AM',
                'Payment Terms: 30 Months (2.5 Years)',
                'Monthly Payment: $833.33',
            ]);

        $this->assertDatabaseHas('transaction_messages', [
            'property_transaction_id' => $transaction->id,
            'sender_id' => $agent->id,
            'body' => "[AUTOMATED] Transaction updated from 'Request Accepted' to 'Offer Negotiation'.\nStage: Offer Negotiation\nViewing Date: May 06, 2026 12:00 AM\nPayment Terms: 30 Months (2.5 Years)\nMonthly Payment: $833.33",
        ]);
    }

    public function test_agent_closing_transaction_redirects_to_history_with_completion_summary(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $customer = User::factory()->create(['role' => 'customer']);

        $property = Property::create([
            'name' => 'Closing Residence',
            'description' => 'Private residence',
            'type' => 'house',
            'status' => 'reserved',
            'price' => 25000,
            'thumbnail' => 'properties/thumbnails/sample.jpg',
            'agent_id' => $agent->id,
            'customer_id' => $customer->id,
        ]);

        $transaction = PropertyTransaction::create([
            'property_id' => $property->id,
            'customer_id' => $customer->id,
            'agent_id' => $agent->id,
            'status' => 'offer_negotiation',
        ]);

        $response = $this->actingAs($agent)
            ->patch(route('transactions.update', $transaction), [
                'status' => 'closed',
                'viewing_at' => '2026-05-06 00:00',
                'offer_amount' => 25000,
                'payment_months' => 30,
            ]);

        $response
            ->assertRedirect(route('agent.transactions.history'))
            ->assertSessionHas('success', 'Transaction complete. The record was moved to history.')
            ->assertSessionHas('transaction_complete', [
                'Stage: Closed',
                'Viewing Date: May 06, 2026 12:00 AM',
                'Payment Terms: 30 Months (2.5 Years)',
                'Monthly Payment: $833.33',
            ]);

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'status' => 'sold',
        ]);
    }

    public function test_completed_transaction_controls_are_locked(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $customer = User::factory()->create(['role' => 'customer']);

        $property = Property::create([
            'name' => 'Locked Residence',
            'description' => 'Private residence',
            'type' => 'house',
            'status' => 'sold',
            'price' => 25000,
            'thumbnail' => 'properties/thumbnails/sample.jpg',
            'agent_id' => $agent->id,
            'customer_id' => $customer->id,
        ]);

        $transaction = PropertyTransaction::create([
            'property_id' => $property->id,
            'customer_id' => $customer->id,
            'agent_id' => $agent->id,
            'status' => 'closed',
        ]);

        $this->actingAs($agent)
            ->get(route('transactions.show', $transaction))
            ->assertOk()
            ->assertSee('This transaction is complete and the agent controls are locked.')
            ->assertDontSee('Update Transaction');
    }

    public function test_agent_mark_as_sold_closes_active_transaction_and_redirects_to_history(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $customer = User::factory()->create(['role' => 'customer']);

        $property = Property::create([
            'name' => 'Dashboard Sold Residence',
            'description' => 'Private residence',
            'type' => 'house',
            'status' => 'reserved',
            'price' => 25000,
            'thumbnail' => 'properties/thumbnails/sample.jpg',
            'agent_id' => $agent->id,
            'customer_id' => $customer->id,
        ]);

        $transaction = PropertyTransaction::create([
            'property_id' => $property->id,
            'customer_id' => $customer->id,
            'agent_id' => $agent->id,
            'status' => 'reserved',
            'payment_months' => 30,
        ]);

        $response = $this->actingAs($agent)
            ->put(route('agent.properties.update', $property), [
                'status' => 'sold',
            ]);

        $response
            ->assertRedirect(route('agent.transactions.history'))
            ->assertSessionHas('success', 'Transaction complete. The record was moved to history.');

        $this->assertDatabaseHas('property_transactions', [
            'id' => $transaction->id,
            'status' => 'closed',
            'offer_amount' => 25000,
        ]);
    }
}
