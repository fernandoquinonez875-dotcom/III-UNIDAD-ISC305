<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CategoriaTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_sin_token_no_escribe(): void
    {
        $this->postJson('/api/categorias', ['nombre' => 'Bebidas'])->assertUnauthorized();
        $this->assertDatabaseCount('categorias', 0);
    }

    public function test_auditoria_crear_actualizar_eliminar_restaurar(): void
    {
        [$a, $b] = User::factory()->count(2)->create();

        Sanctum::actingAs($a);
        $id = $this->postJson('/api/categorias', ['nombre' => 'Bebidas', 'created_by' => $b->id])
            ->assertCreated()->json('data.id');
        $this->assertDatabaseHas('categorias', ['id' => $id, 'created_by' => $a->id, 'updated_by' => null]);

        Sanctum::actingAs($b);
        $this->putJson("/api/categorias/$id", ['nombre' => 'Bebidas frías', 'updated_by' => $a->id])
            ->assertOk()->assertJsonPath('data.nombre', 'Bebidas frías');
        $this->assertDatabaseHas('categorias', ['id' => $id, 'created_by' => $a->id, 'updated_by' => $b->id]);

        Sanctum::actingAs($a);
        $this->deleteJson("/api/categorias/$id")->assertNoContent();
        $this->assertSoftDeleted('categorias', ['id' => $id, 'deleted_by' => $a->id]);
        $this->getJson('/api/categorias')->assertJsonCount(0, 'data');
        $this->getJson('/api/categorias?papelera=1')->assertJsonCount(1, 'data');
        $this->getJson("/api/categorias/$id")->assertNotFound();

        Sanctum::actingAs($b);
        $this->postJson("/api/categorias/$id/restaurar")->assertOk();
        $this->assertDatabaseHas('categorias', ['id' => $id, 'deleted_by' => null, 'deleted_at' => null, 'updated_by' => $b->id]);
    }

    public function test_validaciones_y_unique_en_actualizacion(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $id = $this->postJson('/api/categorias', ['nombre' => 'Lácteos'])->json('data.id');
        $this->postJson('/api/categorias', ['nombre' => 'Lácteos'])->assertUnprocessable()->assertJsonValidationErrors('nombre');
        $this->postJson('/api/categorias', [])->assertUnprocessable();
        $this->putJson("/api/categorias/$id", ['nombre' => 'Lácteos'])->assertOk();
        $this->getJson('/api/categorias/999999')->assertNotFound();
    }

    public function test_no_elimina_categoria_con_productos_activos(): void
    {
        $this->actingAs(User::factory()->create());
        $producto = Producto::factory()->create();

        Sanctum::actingAs(auth()->user());
        $this->deleteJson("/api/categorias/{$producto->categoria_id}")->assertUnprocessable();
        $this->assertNotSoftDeleted('categorias', ['id' => $producto->categoria_id]);
    }

    public function test_listado_busca_filtra_y_pagina(): void
    {
        $this->actingAs(User::factory()->create());
        Categoria::factory()->count(20)->create();
        Categoria::factory()->create(['nombre' => 'Zapatos únicos']);

        $this->getJson('/api/categorias?per_page=10&page=2')
            ->assertOk()->assertJsonCount(10, 'data')->assertJsonPath('meta.total', 21);
        $this->getJson('/api/categorias?q=Zapatos')->assertJsonCount(1, 'data');
        $this->getJson('/api/categorias?fecha_desde=2000-01-01&fecha_hasta=2000-01-02')->assertJsonCount(0, 'data');
        $this->getJson('/api/categorias?per_page=7')->assertUnprocessable();
    }
}
