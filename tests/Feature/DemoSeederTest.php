<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_creates_a_complete_account_and_can_run_twice(): void
    {
        $this->seed(DemoSeeder::class);
        $this->seed(DemoSeeder::class);
        $this->assertSame(1, User::where('email', DemoSeeder::EMAIL)->count());
        $user = User::where('email', DemoSeeder::EMAIL)->firstOrFail();
        $this->assertGreaterThan(30, $user->transactions()->count());
        $this->assertTrue($user->transactions()->where('date', '>=', now()->startOfMonth())->exists());
        $this->assertSame(4, $user->budgets()->count());
        $this->assertSame(2, $user->goals()->count());
        $this->assertSame(3, $user->reminders()->count());
        $this->post('/login', ['email' => DemoSeeder::EMAIL, 'password' => DemoSeeder::PASSWORD])->assertRedirect('/panel');
        foreach (['/panel', '/movimientos', '/presupuestos', '/metas', '/recordatorios', '/reportes'] as $page) $this->get($page)->assertOk();
    }
}
