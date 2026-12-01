<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CompletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_transaction_history_filters_and_exports_only_owned_data(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $food = $user->categories()->create(['name' => 'Alimentación']);
        $salary = $user->categories()->create(['name' => 'Salario']);
        $private = $other->categories()->create(['name' => 'Privada']);

        $user->transactions()->create(['category_id' => $food->id, 'type' => 'expense', 'amount_cents' => 8000000, 'date' => '2026-11-10', 'description' => 'Mercado semanal']);
        $user->transactions()->create(['category_id' => $salary->id, 'type' => 'income', 'amount_cents' => 120000000, 'date' => '2026-11-01', 'description' => 'Salario']);
        $other->transactions()->create(['category_id' => $private->id, 'type' => 'expense', 'amount_cents' => 99900, 'date' => '2026-11-02', 'description' => 'Dato reservado']);

        $this->actingAs($user)
            ->get('/movimientos?type=expense&q=Mercado&date_from=2026-11-01&date_to=2026-11-30')
            ->assertOk()
            ->assertSee('Mercado semanal')
            ->assertDontSee('Dato reservado')
            ->assertViewHas('expense', 8000000);

        $export = $this->get('/movimientos/exportar?type=expense');
        $export->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Mercado semanal', $export->streamedContent());
        $this->assertStringNotContainsString('Dato reservado', $export->streamedContent());
    }

    public function test_goals_reminders_and_categories_can_be_updated_safely(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->create(['name' => 'Casa']);
        $emptyCategory = $user->categories()->create(['name' => 'Temporal']);
        $goal = $user->goals()->create(['name' => 'Viaje', 'target_cents' => 100000000, 'saved_cents' => 10000000]);
        $reminder = $user->reminders()->create(['category_id' => $category->id, 'title' => 'Arriendo', 'type' => 'expense', 'amount_cents' => 90000000, 'due_date' => '2026-12-01', 'frequency' => 'monthly']);

        $this->actingAs($user)->patch('/metas/'.$goal->id, [
            'name' => 'Viaje familiar',
            'target_amount' => '1500000',
            'target_date' => '2027-06-01',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('goals', ['id' => $goal->id, 'name' => 'Viaje familiar', 'target_cents' => 150000000]);

        $this->patch('/recordatorios/'.$reminder->id, [
            'title' => 'Pagar arriendo',
            'type' => 'expense',
            'category_id' => $category->id,
            'amount' => '950000',
            'due_date' => '2026-12-02',
            'frequency' => 'monthly',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('reminders', ['id' => $reminder->id, 'title' => 'Pagar arriendo', 'amount_cents' => 95000000]);

        $this->patch('/categorias/'.$emptyCategory->id, ['name' => 'Educación'])->assertSessionHasNoErrors();
        $this->delete('/categorias/'.$emptyCategory->id)->assertSessionHasNoErrors();
        $this->delete('/categorias/'.$category->id)->assertSessionHasErrors('category');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_profile_can_be_updated_and_password_requires_the_current_password(): void
    {
        $user = User::factory()->create(['password' => 'Password123!']);
        $this->actingAs($user)->patch('/perfil', [
            'name' => 'Mayer Gómez',
            'email' => 'mayer@lukia.test',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'email' => 'mayer@lukia.test']);

        $this->patch('/perfil/contrasena', [
            'current_password' => 'incorrecta',
            'password' => 'NuevaPassword123!',
            'password_confirmation' => 'NuevaPassword123!',
        ])->assertSessionHasErrors('current_password');

        $this->patch('/perfil/contrasena', [
            'current_password' => 'Password123!',
            'password' => 'NuevaPassword123!',
            'password_confirmation' => 'NuevaPassword123!',
        ])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('NuevaPassword123!', $user->fresh()->password));
    }

    public function test_annual_report_uses_only_the_authenticated_users_data(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $category = $user->categories()->create(['name' => 'Trabajo']);
        $otherCategory = $other->categories()->create(['name' => 'Privada']);
        $user->transactions()->create(['category_id' => $category->id, 'type' => 'income', 'amount_cents' => 50000000, 'date' => '2026-03-01', 'description' => 'Proyecto']);
        $other->transactions()->create(['category_id' => $otherCategory->id, 'type' => 'expense', 'amount_cents' => 77700, 'date' => '2026-03-01', 'description' => 'Dato reservado']);

        $this->actingAs($user)->get('/reportes?year=2026')
            ->assertOk()
            ->assertSee('500.000,00')
            ->assertDontSee('Dato reservado')
            ->assertViewHas('income', 50000000);
    }

    public function test_assistant_is_safe_without_a_key_and_works_when_configured(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        config(['services.openai.key' => null]);
        $this->get('/asistente')->assertOk()->assertSee('Pendiente de conexión');
        $this->post('/asistente', ['message' => 'Resume mi mes'])->assertSessionHasErrors('assistant');

        config([
            'services.openai.key' => 'test-key',
            'services.openai.model' => 'gpt-6-luna',
            'services.openai.base_url' => 'https://api.openai.com/v1',
        ]);
        Http::fake([
            'api.openai.com/*' => Http::response([
                'output' => [[
                    'content' => [[
                        'type' => 'output_text',
                        'text' => "Tu **balance mensual** está en cero.\n\n- Sin gastos registrados\n\n<script>alert('no')</script>",
                    ]],
                ]],
            ]),
        ]);

        $this->post('/asistente', ['message' => 'Resume mi mes'])
            ->assertRedirect('/asistente')
            ->assertSessionHasNoErrors();
        $this->get('/asistente')
            ->assertSee('<strong>balance mensual</strong>', false)
            ->assertSee('<li>Sin gastos registrados</li>', false)
            ->assertDontSee('<script>', false);
        Http::assertSentCount(1);
    }
}
