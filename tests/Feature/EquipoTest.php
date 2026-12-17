<?php

namespace Tests\Feature;

use App\Models\Equipo;
use App\Models\Partido;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipoTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_manage_equipos(): void
    {
        $this->get('/equipos')->assertRedirect('/login');
    }

    public function test_user_can_create_an_equipo(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/equipos', [
                'nombre' => 'Halcones Dorados',
                'ciudad' => 'Ciudad Central',
                'entrenador' => 'Carlos Martínez',
            ])
            ->assertRedirect(route('equipos.index'));

        $this->assertDatabaseHas('equipos', [
            'nombre' => 'Halcones Dorados',
            'ciudad' => 'Ciudad Central',
        ]);
    }

    public function test_equipo_name_must_be_unique(): void
    {
        Equipo::create([
            'nombre' => 'Halcones Dorados',
            'ciudad' => 'Ciudad Central',
        ]);

        $this->actingAs(User::factory()->create())
            ->post('/equipos', [
                'nombre' => 'Halcones Dorados',
                'ciudad' => 'Otra Ciudad',
            ])
            ->assertSessionHasErrors('nombre');
    }

    public function test_user_can_update_an_equipo(): void
    {
        $equipo = Equipo::create([
            'nombre' => 'Halcones Dorados',
            'ciudad' => 'Ciudad Central',
        ]);

        $this->actingAs(User::factory()->create())
            ->put(route('equipos.update', $equipo), [
                'nombre' => 'Halcones Dorados',
                'ciudad' => 'Ciudad Nueva',
                'entrenador' => 'Nuevo Coach',
            ])
            ->assertRedirect(route('equipos.index'));

        $this->assertDatabaseHas('equipos', [
            'id' => $equipo->id,
            'ciudad' => 'Ciudad Nueva',
            'entrenador' => 'Nuevo Coach',
        ]);
    }

    public function test_user_can_delete_an_equipo(): void
    {
        $equipo = Equipo::create([
            'nombre' => 'Halcones Dorados',
            'ciudad' => 'Ciudad Central',
        ]);

        $this->actingAs(User::factory()->create())
            ->delete(route('equipos.destroy', $equipo))
            ->assertRedirect(route('equipos.index'));

        $this->assertDatabaseMissing('equipos', ['id' => $equipo->id]);
    }

    public function test_admin_can_view_team_profile_with_stats(): void
    {
        $admin = User::factory()->create(['rol' => 'admin']);
        $local = Equipo::create(['nombre' => 'Halcones Dorados', 'ciudad' => 'Cusco', 'entrenador' => 'Coach A']);
        $visitante = Equipo::create(['nombre' => 'Toros Salvajes', 'ciudad' => 'Lima', 'entrenador' => 'Coach B']);

        Partido::create([
            'equipo_local_id' => $local->id,
            'equipo_visitante_id' => $visitante->id,
            'fecha' => '2026-11-05',
            'hora' => '18:00',
            'lugar' => 'Coliseo',
            'puntos_local' => 80,
            'puntos_visitante' => 70,
            'estado' => 'finalizado',
        ]);
        Partido::create([
            'equipo_local_id' => $visitante->id,
            'equipo_visitante_id' => $local->id,
            'fecha' => '2026-11-06',
            'hora' => '18:00',
            'lugar' => 'Coliseo',
            'puntos_local' => 60,
            'puntos_visitante' => 55,
            'estado' => 'finalizado',
        ]);
        Partido::create([
            'equipo_local_id' => $local->id,
            'equipo_visitante_id' => $visitante->id,
            'fecha' => '2026-12-01',
            'hora' => '18:00',
            'lugar' => 'Coliseo',
            'estado' => 'programado',
        ]);

        $response = $this->actingAs($admin)->get(route('equipos.show', $local));

        $response->assertOk();
        $response->assertSee('Halcones Dorados');
        $response->assertSee('Cusco');
        $response->assertSee('PJ');
        $response->assertSee('PG');
        $response->assertSee('PP');
        $response->assertSee('PF');
        $response->assertSee('PC');
        $response->assertSee('DIF');
        $response->assertSee('Historial de partidos');
    }
}
