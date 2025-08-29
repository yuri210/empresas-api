<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Empresa;

class EmpresaApiTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_can_create_empresa()
    {
        $empresaData = [
            'nit' => '123456789',
            'nombre' => 'Empresa Test',
            'direccion' => 'Calle 123 #45-67',
            'telefono' => '3001234567'
        ];

        $response = $this->postJson('/api/empresas', $empresaData);

        $response->assertStatus(201)
                ->assertJson([
                    'success' => true,
                    'message' => 'Empresa creada exitosamente'
                ]);

        $this->assertDatabaseHas('empresas', [
            'nit' => '123456789',
            'estado' => 'Activo'
        ]);
    }

    public function test_nit_must_be_unique()
    {
        Empresa::factory()->create(['nit' => '123456789']);

        $empresaData = [
            'nit' => '123456789',
            'nombre' => 'Otra Empresa',
            'direccion' => 'Otra Dirección',
            'telefono' => '3009876543'
        ];

        $response = $this->postJson('/api/empresas', $empresaData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['nit']);
    }

    public function test_can_get_all_empresas()
    {
        Empresa::factory()->count(3)->create();

        $response = $this->getJson('/api/empresas');

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Empresas obtenidas exitosamente'
                ])
                ->assertJsonCount(3, 'data');
    }

    public function test_can_get_empresa_by_nit()
    {
        $empresa = Empresa::factory()->create(['nit' => '987654321']);

        $response = $this->getJson('/api/empresas/987654321');

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'nit' => '987654321'
                    ]
                ]);
    }

    public function test_empresa_not_found()
    {
        $response = $this->getJson('/api/empresas/999999999');

        $response->assertStatus(404)
                ->assertJson([
                    'success' => false,
                    'message' => 'Empresa no encontrada con el NIT proporcionado'
                ]);
    }

    public function test_can_update_empresa()
    {
        $empresa = Empresa::factory()->create(['nit' => '555666777']);

        $updateData = [
            'nombre' => 'Nombre Actualizado',
            'direccion' => 'Nueva Dirección',
            'telefono' => '3109999999',
            'estado' => 'Inactivo'
        ];

        $response = $this->putJson('/api/empresas/555666777', $updateData);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Empresa actualizada exitosamente'
                ]);

        $this->assertDatabaseHas('empresas', [
            'nit' => '555666777',
            'nombre' => 'Nombre Actualizado',
            'estado' => 'Inactivo'
        ]);
    }

    public function test_can_delete_inactive_empresas()
    {
        Empresa::factory()->create(['estado' => 'Activo']);
        Empresa::factory()->count(2)->create(['estado' => 'Inactivo']);

        $response = $this->deleteJson('/api/empresas/inactive');

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'deleted_count' => 2
                ]);

        $this->assertEquals(1, Empresa::count());
        $this->assertEquals(0, Empresa::where('estado', 'Inactivo')->count());
    }

    public function test_validation_required_fields()
    {
        $response = $this->postJson('/api/empresas', []);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['nit', 'nombre', 'direccion', 'telefono']);
    }
}
