<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardChartTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_builds_monthly_chart_and_recent_activity(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->create(['name' => 'Transporte']);

        $user->transactions()->create([
            'category_id' => $category->id,
            'type' => 'income',
            'amount_cents' => 20000000,
            'date' => '2026-10-05',
            'description' => 'Pago anterior',
        ]);
        $user->transactions()->create([
            'category_id' => $category->id,
            'type' => 'expense',
            'amount_cents' => 5000000,
            'date' => '2026-11-12',
            'description' => 'Transporte del mes',
        ]);

        $this->actingAs($user)
            ->get('/panel?month=2026-11')
            ->assertOk()
            ->assertSee('Ingresos y gastos')
            ->assertSee('Últimos movimientos')
            ->assertSee('Transporte')
            ->assertSee('50.000,00')
            ->assertSee('Oct. · Ingresos: $ 200.000,00', false)
            ->assertViewHas('monthlySeries', fn ($series) =>
                $series->contains(fn ($item) => $item['key'] === '2026-10' && $item['income'] === 20000000)
            );
    }

    public function test_dashboard_charts_do_not_show_another_users_data(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $privateCategory = $owner->categories()->create(['name' => 'Gasto privado']);

        $owner->transactions()->create([
            'category_id' => $privateCategory->id,
            'type' => 'expense',
            'amount_cents' => 999900,
            'date' => '2026-11-10',
            'description' => 'Solo del propietario',
        ]);

        $this->actingAs($other)
            ->get('/panel?month=2026-11')
            ->assertOk()
            ->assertDontSee('Gasto privado')
            ->assertDontSee('Solo del propietario');
    }

    public function test_empty_dashboard_shows_chart_empty_state_without_bars(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/panel?month=2026-11')
            ->assertOk()
            ->assertSee('Sin datos para mostrar')
            ->assertDontSee('data-chart-bar', false);
    }
}
