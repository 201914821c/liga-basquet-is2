<?php

namespace Tests\Feature;

use App\Models\Equipo;
use App\Models\Partido;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_upcoming_scheduled_matches_in_ascending_order(): void
    {
        $user = User::factory()->create();
        $local = Equipo::create(['nombre' => 'Halcones', 'ciudad' => 'Cusco']);
        $visitante = Equipo::create(['nombre' => 'Toros', 'ciudad' => 'Lima']);
        $tercero = Equipo::create(['nombre' => 'Celtas', 'ciudad' => 'Arequipa']);

        Partido::create([
            'equipo_local_id' => $local->id,
            'equipo_visitante_id' => $visitante->id,
            'fecha' => '2026-12-20',
            'hora' => '18:00',
            'lugar' => 'Coliseo Central',
            'estado' => 'programado',
        ]);

        Partido::create([
            'equipo_local_id' => $tercero->id,
            'equipo_visitante_id' => $local->id,
            'fecha' => '2026-12-18',
            'hora' => '16:00',
            'lugar' => 'Polideportivo Norte',
            'estado' => 'programado',
        ]);

        Partido::create([
            'equipo_local_id' => $visitante->id,
            'equipo_visitante_id' => $tercero->id,
            'fecha' => '2026-12-10',
            'hora' => '10:00',
            'lugar' => 'Gimnasio Viejo',
            'puntos_local' => 80,
            'puntos_visitante' => 70,
            'estado' => 'finalizado',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Próximos partidos');
        $response->assertSeeInOrder(['Celtas', 'Halcones', 'Toros']);
        $response->assertSee('Polideportivo Norte');
        $response->assertSee('Coliseo Central');
    }

    public function test_dashboard_shows_empty_message_when_no_upcoming_matches(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('No hay próximos partidos programados');
    }
}
