<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PlanningTest extends TestCase
{
    use RefreshDatabase;

    private function category(User $user): int
    {
        return DB::table('categories')->insertGetId([
            'user_id' => $user->id,
            'name' => 'Alimentación',
        ]);
    }

    public function test_budget_is_created_updated_and_calculates_spending(): void
    {
        $user = User::factory()->create();
        $category = $this->category($user);
        $this->actingAs($user);

        $this->post('/presupuestos', [
            'month' => '2026-11',
            'category_id' => $category,
            'amount' => '300000',
        ])->assertRedirect();

        $this->post('/movimientos', [
            'category_id' => $category,
            'type' => 'expense',
            'amount' => '50000',
            'date' => '2026-11-10',
            'description' => 'Mercado',
        ]);

        $this->get('/presupuestos?month=2026-11')
            ->assertOk()
            ->assertSee('Alimentación')
            ->assertSee('50.000,00')
            ->assertSee('250.000,00');

        $this->post('/presupuestos', [
            'month' => '2026-11',
            'category_id' => $category,
            'amount' => '350000',
        ])->assertRedirect('/presupuestos?month=2026-11')
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('budgets', 1);
        $this->assertDatabaseHas('budgets', ['amount_cents' => 35000000]);
    }

    public function test_budget_is_private_and_validates_category_owner(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $category = $this->category($owner);

        $this->actingAs($owner)->post('/presupuestos', [
            'month' => '2026-11',
            'category_id' => $category,
            'amount' => '100000',
        ]);
        $budget = DB::table('budgets')->value('id');

        $this->actingAs($other)
            ->post('/presupuestos', ['month' => '2026-11', 'category_id' => $category, 'amount' => '100'])
            ->assertSessionHasErrors('category_id');
        $this->delete('/presupuestos/'.$budget)->assertNotFound();
    }

    public function test_goal_accepts_contributions_and_is_private(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($owner)->post('/metas', [
            'name' => 'Computador',
            'target_amount' => '2000000',
            'initial_amount' => '500000',
            'target_date' => '2027-06-30',
        ])->assertRedirect('/metas');

        $goal = DB::table('goals')->value('id');
        $this->patch('/metas/'.$goal.'/aportes', ['contribution' => '250000'])
            ->assertRedirect();
        $this->assertDatabaseHas('goals', [
            'id' => $goal,
            'target_cents' => 200000000,
            'saved_cents' => 75000000,
        ]);
        $this->get('/metas')->assertOk()->assertSee('Computador')->assertSee('750.000,00');

        $this->actingAs($other)->patch('/metas/'.$goal.'/aportes', ['contribution' => '1'])
            ->assertNotFound();
        $this->delete('/metas/'.$goal)->assertNotFound();
    }

    public function test_guest_cannot_manage_planning_tools(): void
    {
        $this->get('/presupuestos')->assertRedirect('/login');
        $this->post('/presupuestos', [])->assertRedirect('/login');
        $this->get('/metas')->assertRedirect('/login');
        $this->post('/metas', [])->assertRedirect('/login');
    }
}
