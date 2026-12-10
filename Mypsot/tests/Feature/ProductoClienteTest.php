<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductoClienteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $usuario = User::factory()->create();
        $this->actingAs($usuario);
        Sanctum::actingAs($usuario);
    }

    public function test_crud_producto_api_y_relacion_con_categoria(): void
    {
        $categoria = Categoria::factory()->create();
        $datos = ['codigo' => 'A-1', 'nombre' => 'Agua 1L', 'precio' => 18.5, 'stock' => 10, 'categoria_id' => $categoria->id];

        $id = $this->postJson('/api/productos', $datos)->assertCreated()
            ->assertJsonPath('data.categoria.nombre', $categoria->nombre)->json('data.id');
        $this->postJson('/api/productos', $datos)->assertJsonValidationErrors('codigo');
        $this->putJson("/api/productos/$id", ['precio' => 20, 'stock' => 5] + $datos)->assertOk()->assertJsonPath('data.precio', '20.00');
        $this->assertSame(1, $categoria->productos()->count());
        $this->deleteJson("/api/productos/$id")->assertNoContent();
        $this->postJson("/api/productos/$id/restaurar")->assertOk();
    }

    public function test_producto_rechaza_categoria_en_papelera_y_filtra_por_categoria(): void
    {
        [$activa, $borrada] = Categoria::factory()->count(2)->create();
        $borrada->delete();

        $this->postJson('/api/productos', ['codigo' => 'B', 'nombre' => 'X', 'precio' => 1, 'stock' => 1, 'categoria_id' => $borrada->id])
            ->assertJsonValidationErrors('categoria_id');

        Producto::factory()->count(3)->create(['categoria_id' => $activa->id]);
        Producto::factory()->count(2)->create();
        $this->getJson("/api/productos?categoria_id={$activa->id}")->assertJsonCount(3, 'data');
    }

    public function test_no_restaura_producto_si_su_categoria_esta_en_papelera(): void
    {
        $producto = Producto::factory()->create();
        $producto->delete();
        $producto->categoria->delete();

        $this->postJson("/api/productos/{$producto->id}/restaurar")->assertUnprocessable();
    }

    public function test_crud_cliente_api_y_busqueda(): void
    {
        $id = $this->postJson('/api/clientes', ['dni' => '0801199912345', 'nombre' => 'Ana López'])->assertCreated()->json('data.id');
        $this->postJson('/api/clientes', ['dni' => '0801199912345', 'nombre' => 'Otra'])->assertJsonValidationErrors('dni');
        $this->postJson('/api/clientes', ['nombre' => 'Sin DNI'])->assertCreated();
        $this->getJson('/api/clientes?q=0801199912345')->assertJsonCount(1, 'data');
        $this->putJson("/api/clientes/$id", ['nombre' => 'Ana María López', 'dni' => '0801199912345'])->assertOk();
        $this->deleteJson("/api/clientes/$id")->assertNoContent();
        $this->getJson('/api/clientes?papelera=1')->assertJsonCount(1, 'data');
    }
}
