<?php

namespace Tests\Feature;

use App\Models\Equipo;
use App\Models\Partido;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProximosPartidosTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_muestra_mensaje_vacio_cuando_no_hay_proximos_partidos(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Próximos Partidos')
            ->assertSee('No hay próximos partidos programados.');
    }

    public function test_dashboard_muestra_partidos_programados_ordenados_con_detalles(): void
    {
        $user = User::factory()->create();
        $local = Equipo::create(['nombre' => 'Halcones Dorados', 'ciudad' => 'Cusco']);
        $visitante = Equipo::create(['nombre' => 'Toros Salvajes', 'ciudad' => 'Arequipa']);
        $tercero = Equipo::create(['nombre' => 'Celtas del Sur', 'ciudad' => 'Lima']);

        $programadoTarde = Partido::create([
            'equipo_local_id' => $local->id,
            'equipo_visitante_id' => $visitante->id,
            'fecha' => '2026-12-22',
            'hora' => '19:30',
            'lugar' => 'Coliseo Cerrado',
            'estado' => 'programado',
        ]);

        $programadoTemprano = Partido::create([
            'equipo_local_id' => $visitante->id,
            'equipo_visitante_id' => $tercero->id,
            'fecha' => '2026-12-20',
            'hora' => '17:00',
            'lugar' => 'Polideportivo Municipal',
            'estado' => 'programado',
        ]);

        Partido::create([
            'equipo_local_id' => $local->id,
            'equipo_visitante_id' => $tercero->id,
            'fecha' => '2026-12-18',
            'hora' => '18:00',
            'lugar' => 'Coliseo Cerrado',
            'puntos_local' => 77,
            'puntos_visitante' => 65,
            'estado' => 'finalizado',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Halcones Dorados')
            ->assertSee('Toros Salvajes')
            ->assertSee('Celtas del Sur')
            ->assertSee('20/12/2026')
            ->assertSee('17:00')
            ->assertSee('Polideportivo Municipal')
            ->assertSee('22/12/2026')
            ->assertSee('19:30')
            ->assertSee('Coliseo Cerrado')
            ->assertSeeInOrder([
                $programadoTemprano->equipoLocal->nombre,
                $programadoTemprano->equipoVisitante->nombre,
                $programadoTarde->equipoLocal->nombre,
                $programadoTarde->equipoVisitante->nombre,
            ]);
    }
}
