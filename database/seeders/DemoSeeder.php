<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    public const EMAIL = 'demo@lukia.test';
    public const PASSWORD = 'LukiaDemo2026';

    public function run(): void
    {
        DB::transaction(function (): void {
            $this->deleteExistingDemoUser();
            $user = User::create(['name' => 'Cuenta Demo', 'email' => self::EMAIL, 'password' => self::PASSWORD]);
            $categories = collect([
                'Salario', 'Trabajos extra', 'Vivienda', 'Alimentación', 'Transporte',
                'Servicios', 'Entretenimiento', 'Salud', 'Otros',
            ])->mapWithKeys(fn (string $name) => [$name => $user->categories()->create(['name' => $name])->id]);

            $this->seedTransactions($user, $categories->all());
            $this->seedBudgets($user, $categories->all());
            $this->seedGoals($user);
            $this->seedReminders($user, $categories->all());
        });

        $this->command?->info('Cuenta demo lista: '.self::EMAIL.' / '.self::PASSWORD);
    }

    private function deleteExistingDemoUser(): void
    {
        $existing = User::where('email', self::EMAIL)->first();
        if (! $existing) return;
        $existing->transactions()->delete();
        $existing->budgets()->delete();
        $existing->reminders()->delete();
        $existing->goals()->delete();
        $existing->categories()->delete();
        $existing->delete();
    }

    /** @param array<string, int> $categories */
    private function seedTransactions(User $user, array $categories): void
    {
        $today = Carbon::today();
        $monthly = [
            [1, 'income', 'Salario', 3200000, 'Pago de nómina'],
            [2, 'expense', 'Vivienda', 950000, 'Arriendo'],
            [4, 'expense', 'Servicios', 185000, 'Energía y agua'],
            [5, 'expense', 'Servicios', 90000, 'Internet hogar'],
            [6, 'expense', 'Alimentación', 280000, 'Mercado quincenal'],
            [8, 'expense', 'Transporte', 120000, 'Recarga transporte público'],
            [11, 'expense', 'Entretenimiento', 45000, 'Suscripción streaming'],
            [14, 'expense', 'Alimentación', 65000, 'Almuerzos de la semana'],
            [18, 'income', 'Trabajos extra', 450000, 'Diseño de logo freelance'],
            [20, 'expense', 'Alimentación', 310000, 'Mercado quincenal'],
            [23, 'expense', 'Salud', 70000, 'Medicamentos'],
            [26, 'expense', 'Entretenimiento', 95000, 'Cine y salida con amigos'],
            [28, 'expense', 'Otros', 60000, 'Regalo de cumpleaños'],
        ];

        for ($offset = 3; $offset >= 0; $offset--) {
            $month = $today->copy()->startOfMonth()->subMonthsNoOverflow($offset);
            $factor = [3 => 0.92, 2 => 1.08, 1 => 0.97, 0 => 1.0][$offset];
            foreach ($monthly as [$day, $type, $category, $amount, $description]) {
                $effectiveDay = $offset === 0 ? min($day, $today->day) : min($day, $month->daysInMonth);
                $date = $month->copy()->day($effectiveDay);
                if ($category === 'Trabajos extra' && $offset % 2 === 1) continue;
                $adjusted = $category === 'Salario' ? $amount : (int) round($amount * $factor / 1000) * 1000;
                $user->transactions()->create([
                    'category_id' => $categories[$category], 'type' => $type,
                    'amount_cents' => $adjusted * 100, 'date' => $date->toDateString(),
                    'description' => $description,
                ]);
            }
        }
    }

    /** @param array<string, int> $categories */
    private function seedBudgets(User $user, array $categories): void
    {
        $month = Carbon::today()->startOfMonth()->toDateString();
        foreach (['Alimentación' => 650000, 'Transporte' => 150000, 'Entretenimiento' => 120000, 'Servicios' => 300000] as $category => $amount) {
            $user->budgets()->create(['category_id' => $categories[$category], 'month' => $month, 'amount_cents' => $amount * 100]);
        }
    }

    private function seedGoals(User $user): void
    {
        $today = Carbon::today();
        $user->goals()->create(['name' => 'Fondo de emergencia', 'target_cents' => 6000000 * 100, 'saved_cents' => 2350000 * 100, 'target_date' => $today->copy()->addMonths(8)->endOfMonth()->toDateString()]);
        $user->goals()->create(['name' => 'Portátil nuevo', 'target_cents' => 3500000 * 100, 'saved_cents' => 2800000 * 100, 'target_date' => $today->copy()->addMonths(2)->endOfMonth()->toDateString()]);
    }

    /** @param array<string, int> $categories */
    private function seedReminders(User $user, array $categories): void
    {
        $today = Carbon::today();
        $nextMonth = $today->copy()->startOfMonth()->addMonthNoOverflow();
        $user->reminders()->create(['category_id' => $categories['Vivienda'], 'title' => 'Pagar arriendo', 'type' => 'expense', 'amount_cents' => 950000 * 100, 'due_date' => $nextMonth->copy()->day(2)->toDateString(), 'frequency' => 'monthly']);
        $user->reminders()->create(['category_id' => $categories['Servicios'], 'title' => 'Pagar internet', 'type' => 'expense', 'amount_cents' => 90000 * 100, 'due_date' => $today->copy()->addDays(3)->toDateString(), 'frequency' => 'monthly']);
        $user->reminders()->create(['category_id' => $categories['Trabajos extra'], 'title' => 'Cobrar proyecto freelance', 'type' => 'income', 'amount_cents' => 600000 * 100, 'due_date' => $today->copy()->addDays(10)->toDateString(), 'frequency' => 'once']);
    }
}
