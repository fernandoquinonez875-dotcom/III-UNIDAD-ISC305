<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Producto;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class VentaTest extends TestCase
{
    use RefreshDatabase;

    private User $usuario;

    protected function setUp(): void
    {
        parent::setUp();
        $this->usuario = User::factory()->create();
        $this->actingAs($this->usuario);
        Sanctum::actingAs($this->usuario);
    }

    public function test_venta_calcula_totales_descuenta_stock_y_audita(): void
    {
        $agua = Producto::factory()->create(['precio' => 20, 'stock' => 10]);
        $pan = Producto::factory()->create(['precio' => 5.5, 'stock' => 3]);
        $cliente = Cliente::factory()->create();

        $respuesta = $this->postJson('/api/ventas', [
            'cliente_id' => $cliente->id,
            'items' => [
                ['producto_id' => $agua->id, 'cantidad' => 2],
                ['producto_id' => $pan->id, 'cantidad' => 3],
            ],
        ])->assertCreated()
            ->assertJsonPath('data.subtotal', '56.50')
            ->assertJsonPath('data.impuesto', '8.48')
            ->assertJsonPath('data.total', '64.98')
            ->assertJsonCount(2, 'data.detalles');

        $this->assertSame(8, $agua->fresh()->stock);
        $this->assertSame(0, $pan->fresh()->stock);
        $id = $respuesta->json('data.id');
        $this->assertDatabaseHas('ventas', ['id' => $id, 'created_by' => $this->usuario->id]);
        $this->assertDatabaseHas('detalle_ventas', ['venta_id' => $id, 'created_by' => $this->usuario->id]);
        $this->assertSame(2, Venta::find($id)->productos()->count());
    }

    public function test_stock_insuficiente_no_registra_nada(): void
    {
        $p = Producto::factory()->create(['stock' => 1]);
        $this->postJson('/api/ventas', ['items' => [['producto_id' => $p->id, 'cantidad' => 5]]])
            ->assertUnprocessable()->assertJsonValidationErrors('items');
        $this->assertDatabaseCount('ventas', 0);
        $this->assertSame(1, $p->fresh()->stock);
    }

    public function test_validaciones_de_venta(): void
    {
        $p = Producto::factory()->create();
        $this->postJson('/api/ventas', ['items' => []])->assertJsonValidationErrors('items');
        $this->postJson('/api/ventas', ['items' => [['producto_id' => $p->id, 'cantidad' => 0]]])->assertJsonValidationErrors('items.0.cantidad');
        $this->postJson('/api/ventas', ['items' => [['producto_id' => $p->id, 'cantidad' => 1], ['producto_id' => $p->id, 'cantidad' => 1]]])
            ->assertJsonValidationErrors('items.0.producto_id');
    }

    public function test_editar_venta_reajusta_stock(): void
    {
        $a = Producto::factory()->create(['stock' => 10, 'precio' => 10]);
        $b = Producto::factory()->create(['stock' => 10, 'precio' => 10]);
        $id = $this->postJson('/api/ventas', ['items' => [['producto_id' => $a->id, 'cantidad' => 4]]])->json('data.id');

        $this->putJson("/api/ventas/$id", ['items' => [['producto_id' => $a->id, 'cantidad' => 1], ['producto_id' => $b->id, 'cantidad' => 2]]])
            ->assertOk()->assertJsonPath('data.subtotal', '30.00');

        $this->assertSame(9, $a->fresh()->stock);
        $this->assertSame(8, $b->fresh()->stock);
        $this->assertDatabaseHas('ventas', ['id' => $id, 'updated_by' => $this->usuario->id]);
    }

    public function test_anular_devuelve_stock_y_restaurar_lo_descuenta(): void
    {
        $p = Producto::factory()->create(['stock' => 5]);
        $id = $this->postJson('/api/ventas', ['items' => [['producto_id' => $p->id, 'cantidad' => 5]]])->json('data.id');
        $this->assertSame(0, $p->fresh()->stock);

        $this->deleteJson("/api/ventas/$id")->assertNoContent();
        $this->assertSoftDeleted('ventas', ['id' => $id, 'deleted_by' => $this->usuario->id]);
        $this->assertSoftDeleted('detalle_ventas', ['venta_id' => $id]);
        $this->assertSame(5, $p->fresh()->stock);

        $this->postJson("/api/ventas/$id/restaurar")->assertOk();
        $this->assertNotSoftDeleted('ventas', ['id' => $id]);
        $this->assertSame(0, $p->fresh()->stock);
    }

    public function test_filtros_de_venta(): void
    {
        $p = Producto::factory()->create(['stock' => 50]);
        $cliente = Cliente::factory()->create(['nombre' => 'Mario Díaz']);
        $this->postJson('/api/ventas', ['cliente_id' => $cliente->id, 'items' => [['producto_id' => $p->id, 'cantidad' => 1]]]);
        $this->postJson('/api/ventas', ['items' => [['producto_id' => $p->id, 'cantidad' => 1]]]);

        $this->getJson("/api/ventas?cliente_id={$cliente->id}")->assertJsonCount(1, 'data');
        $this->getJson('/api/ventas?q=Mario')->assertJsonCount(1, 'data');
        $this->getJson('/api/ventas?fecha_desde='.today()->toDateString())->assertJsonCount(2, 'data');
    }

    public function test_seeder_crea_datos_auditados(): void
    {
        config(['app.env' => 'local']);
        putenv('SEED_USER_EMAIL='.$this->usuario->email);
        $_ENV['SEED_USER_EMAIL'] = $_SERVER['SEED_USER_EMAIL'] = $this->usuario->email;
        auth()->forgetGuards();

        $this->seed();

        $this->assertDatabaseCount('categorias', 5);
        $this->assertDatabaseCount('productos', 30);
        $this->assertDatabaseCount('clientes', 15);
        $this->assertDatabaseMissing('productos', ['created_by' => null]);
        $this->assertNull(auth()->user());
    }
}
