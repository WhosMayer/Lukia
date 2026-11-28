<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReminderTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_and_prepare_a_reminder(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->create(['name' => 'Vivienda']);

        $this->actingAs($user)->post('/recordatorios', [
            'title' => 'Pagar arriendo',
            'type' => 'expense',
            'category_id' => $category->id,
            'amount' => '850000',
            'due_date' => '2027-01-05',
            'frequency' => 'monthly',
        ])->assertRedirect('/recordatorios');

        $reminder = $user->reminders()->firstOrFail();
        $this->assertSame(85000000, $reminder->amount_cents);

        $this->get('/recordatorios')
            ->assertOk()
            ->assertSee('Pagar arriendo')
            ->assertSee('850.000,00');

        $this->get('/movimientos/nuevo?reminder='.$reminder->id)
            ->assertOk()
            ->assertSee('Movimiento preparado')
            ->assertSee('Pagar arriendo');
    }

    public function test_registering_a_monthly_reminder_completes_it_and_creates_the_next_one(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->create(['name' => 'Servicios']);
        $reminder = $user->reminders()->create([
            'title' => 'Pagar internet',
            'type' => 'expense',
            'category_id' => $category->id,
            'amount_cents' => 9000000,
            'due_date' => '2027-01-31',
            'frequency' => 'monthly',
        ]);

        $this->actingAs($user)->post('/movimientos', [
            'type' => 'expense',
            'category_id' => $category->id,
            'amount' => '90000',
            'date' => '2027-01-31',
            'description' => 'Pagar internet',
            'reminder_id' => $reminder->id,
        ])->assertRedirect('/panel?month=2027-01');

        $this->assertNotNull($reminder->fresh()->completed_at);
        $this->assertDatabaseHas('reminders', [
            'user_id' => $user->id,
            'title' => 'Pagar internet',
            'due_date' => '2027-02-28 00:00:00',
            'completed_at' => null,
        ]);
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'amount_cents' => 9000000,
        ]);
    }

    public function test_reminders_are_private(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $ownerCategory = $owner->categories()->create(['name' => 'Privada']);
        $otherCategory = $other->categories()->create(['name' => 'Otra']);
        $reminder = $owner->reminders()->create([
            'title' => 'Dato reservado',
            'type' => 'income',
            'category_id' => $ownerCategory->id,
            'amount_cents' => 10000,
            'due_date' => '2027-02-01',
            'frequency' => 'once',
        ]);

        $this->actingAs($other)->get('/recordatorios')
            ->assertOk()
            ->assertDontSee('Dato reservado');
        $this->get('/movimientos/nuevo?reminder='.$reminder->id)->assertNotFound();
        $this->delete('/recordatorios/'.$reminder->id)->assertNotFound();
        $this->post('/movimientos', [
            'type' => 'expense',
            'category_id' => $otherCategory->id,
            'amount' => '100',
            'date' => '2027-02-01',
            'reminder_id' => $reminder->id,
        ])->assertSessionHasErrors('reminder_id');
    }

    public function test_guest_cannot_manage_reminders(): void
    {
        $this->get('/recordatorios')->assertRedirect('/login');
        $this->post('/recordatorios', [])->assertRedirect('/login');
        $this->get('/movimientos/nuevo')->assertRedirect('/login');
    }
}
