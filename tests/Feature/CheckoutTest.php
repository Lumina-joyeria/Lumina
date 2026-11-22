<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Usuario;
use App\Services\Checkout;
use Illuminate\Support\Facades\Auth;
use Tests\LuminaPedidosTestCase;

class CheckoutTest extends LuminaPedidosTestCase
{
    private Usuario $comprador;

    protected function setUp(): void
    {
        parent::setUp();

        $migracion = require database_path('migrations/2026_11_18_000001_create_checkout_intentos_table.php');
        $migracion->up();

        $this->comprador = $this->crearUsuario();
        $this->actingAs($this->comprador);
    }

    public function test_registra_pedido_pendiente_con_cuenta_y_evitar_doble_envio(): void
    {
        $producto = $this->crearProducto('Anillo', 5, '12.25');
        $token = $this->abrirCheckout($producto->id, 2);

        $this->post(route('checkout.store'), [
            'token' => $token,
            'nombre' => 'Identidad falsa',
            'correo' => 'otro@example.com',
            'precio' => '0.01',
        ])->assertRedirect(route('checkout.confirmacion'))
            ->assertSessionMissing('carrito');

        $pedido = Pedido::firstOrFail();
        $this->assertSame('Pendiente', $pedido->estado);
        $this->assertDatabaseHas('detalle_pedidos', [
            'id_pedido' => $pedido->id,
            'id_producto' => $producto->id,
            'cantidad' => 2,
            'precio_unitario' => '12.25',
        ]);
        $this->assertDatabaseHas('clientes', [
            'id' => $pedido->id_cliente,
            'id_usuario' => $this->comprador->id,
            'correo' => $this->comprador->correo,
        ]);
        $this->assertDatabaseMissing('clientes', ['correo' => 'otro@example.com']);
        $this->assertSame(5, (int) $producto->fresh()->stock);
        $this->assertDatabaseCount('movimientos_financieros', 0);

        $this->post(route('checkout.store'), ['token' => $token])
            ->assertRedirect(route('checkout.confirmacion'));
        $this->get(route('checkout.confirmacion'))->assertOk()
            ->assertSeeText("Pedido #{$pedido->id} registrado");

        $this->assertDatabaseCount('pedidos', 1);
        $this->assertDatabaseCount('detalle_pedidos', 1);
        $this->assertDatabaseCount('checkout_intentos', 1);
    }

    public function test_registro_idempotente_con_servicio(): void
    {
        $producto = $this->crearProducto('Collar', 3, '20.50');
        $token = $this->abrirCheckout($producto->id, 1);
        $pedidoId = app(Checkout::class)->registrar(
            $token,
            [$producto->id => 1],
            [$producto->id => (string) $producto->fresh()->precio],
            $this->comprador
        );
        $producto->update(['stock' => 0]);

        $this->post(route('checkout.store'), ['token' => $token])
            ->assertRedirect(route('checkout.confirmacion'))
            ->assertSessionHas('checkout.confirmado.id', $pedidoId);

        $this->assertDatabaseCount('pedidos', 1);
    }

    public function test_stock_insuficiente_conserva_carrito(): void
    {
        $producto = $this->crearProducto('Collar', 3, '20.50');
        $token = $this->abrirCheckout($producto->id, 2);
        $producto->update(['stock' => 1]);

        $this->post(route('checkout.store'), ['token' => $token])
            ->assertRedirect(route('carrito.index'))
            ->assertSessionHasErrors('carrito')
            ->assertSessionHas('carrito.'.$producto->id, 2);

        $this->assertDatabaseCount('pedidos', 0);
        $this->assertDatabaseCount('checkout_intentos', 0);
        $this->assertDatabaseCount('clientes', 0);
    }

    public function test_precio_actualizado_se_revalida(): void
    {
        $producto = $this->crearProducto('Collar', 3, '20.50');
        $token = $this->abrirCheckout($producto->id, 2);
        $producto->update(['precio' => '22.75']);

        $this->followingRedirects()
            ->post(route('checkout.store'), ['token' => $token])
            ->assertOk()
            ->assertSeeText('Los precios cambiaron.')
            ->assertSeeText('$45.50');

        $this->assertDatabaseCount('pedidos', 0);
        $tokenNuevo = session('checkout.token');
        $this->assertNotSame($token, $tokenNuevo);
        $this->post(route('checkout.store'), ['token' => $tokenNuevo])
            ->assertRedirect(route('checkout.confirmacion'));
        $this->assertDatabaseHas('detalle_pedidos', ['precio_unitario' => '22.75']);
    }

    public function test_no_reclama_pedidos_anteriores_por_coincidir_correo(): void
    {
        $antiguo = Cliente::create([
            'nombre' => 'Titular de pedido antiguo',
            'correo' => $this->comprador->correo,
            'telefono' => '0991111111',
        ]);
        $producto = $this->crearProducto('Collar', 3, '20.50');
        $token = $this->abrirCheckout($producto->id, 1);

        $this->post(route('checkout.store'), [
            'token' => $token,
            'telefono' => '0992222222',
        ])->assertRedirect(route('checkout.confirmacion'));

        $pedido = Pedido::firstOrFail();
        $this->assertNotEquals($antiguo->id, $pedido->id_cliente);
        $this->assertDatabaseHas('clientes', [
            'id' => $pedido->id_cliente,
            'id_usuario' => $this->comprador->id,
            'telefono' => '0992222222',
        ]);
        $this->assertDatabaseHas('clientes', ['id' => $antiguo->id, 'id_usuario' => null]);
    }

    public function test_visitante_no_puede_acceder_ni_enviar_checkout(): void
    {
        Auth::logout();
        $this->get(route('checkout.index'))->assertRedirect(route('login'));
        $this->post(route('checkout.store'), ['token' => 'falso'])
            ->assertRedirect(route('login'));
        $this->assertDatabaseCount('pedidos', 0);
    }

    public function test_checkout_vacio_y_token_invalido(): void
    {
        $this->get(route('checkout.index'))->assertRedirect(route('carrito.index'));
        $this->get(route('checkout.confirmacion'))->assertRedirect(route('carrito.index'));
        $this->post(route('checkout.store'), ['token' => 'invalido'])
            ->assertRedirect(route('carrito.index'));
        $this->assertDatabaseCount('pedidos', 0);
    }

    private function abrirCheckout(int $producto, int $cantidad): string
    {
        $this->post(route('carrito.store'), [
            'id_producto' => $producto,
            'cantidad' => $cantidad,
        ])->assertRedirect(route('carrito.index'));

        $this->get(route('checkout.index'))->assertOk()
            ->assertSeeText('Resumen del pedido');

        return session('checkout.token');
    }
}
