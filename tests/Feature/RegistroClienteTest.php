<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\LuminaFeatureTestCase;

class RegistroClienteTest extends LuminaFeatureTestCase
{
    private function formulario(array $cambios = []): array
    {
        return array_merge([
            'nombre' => 'Cliente nuevo',
            'correo' => 'nuevo@example.com',
            'telefono' => '0999999999',
            'contrasena' => 'ClaveSegura2026!',
            'contrasena_confirmation' => 'ClaveSegura2026!',
        ], $cambios);
    }

    public function test_registro_publico_crea_unicamente_cliente_y_autentica(): void
    {
        $this->get(route('registro.create'))->assertOk()->assertSeeText('Crea tu cuenta');

        $this->post(route('registro.store'), $this->formulario(['id_rol' => 1]))
            ->assertRedirect(route('cuenta.index'));

        $usuario = Usuario::where('correo', 'nuevo@example.com')->firstOrFail();
        $this->assertSame(3, (int) $usuario->id_rol);
        $this->assertTrue(Hash::check('ClaveSegura2026!', $usuario->contrasena));
        $this->assertAuthenticatedAs($usuario);
        $this->assertDatabaseHas('clientes', [
            'id_usuario' => $usuario->id,
            'nombre' => 'Cliente nuevo',
        ]);
        $this->get(route('cuenta.index'))->assertOk()->assertSeeText('Cliente nuevo');
        $this->get(route('panel.index'))->assertForbidden();
        $this->get(route('productos.index'))->assertForbidden();
    }

    public function test_cuenta_duplicada_y_claves_debiles_rechazadas(): void
    {
        $this->post(route('registro.store'), $this->formulario())->assertRedirect(route('cuenta.index'));
        Auth::logout();
        $this->from(route('registro.create'))->post(route('registro.store'), $this->formulario())
            ->assertRedirect(route('registro.create'))->assertSessionHasErrors('correo');

        $this->from(route('registro.create'))->post(route('registro.store'), $this->formulario([
            'correo' => 'otro@example.com',
            'contrasena' => 'abc',
            'contrasena_confirmation' => 'abc',
        ]))->assertRedirect(route('registro.create'))->assertSessionHasErrors('contrasena');
        $this->assertDatabaseCount('usuarios', 1);
    }

    public function test_cliente_ve_solo_sus_pedidos_y_no_reclama_un_pedido_antiguo(): void
    {
        $this->post(route('registro.store'), $this->formulario())->assertRedirect(route('cuenta.index'));
        $usuario = Usuario::where('correo', 'nuevo@example.com')->firstOrFail();
        $clientePropio = Cliente::where('id_usuario', $usuario->id)->firstOrFail();
        $otroCliente = Cliente::create([
            'nombre' => 'Antiguo cliente',
            'correo' => 'nuevo@example.com',
        ]);
        Pedido::create(['id_cliente' => $clientePropio->id, 'estado' => 'Pendiente']);
        Pedido::create(['id_cliente' => $otroCliente->id, 'estado' => 'Pendiente']);

        $this->get(route('cuenta.index'))->assertOk()
            ->assertSeeText('Pedido #1')
            ->assertDontSeeText('Pedido #2');
    }

    public function test_cliente_puede_cerrar_sesion_e_iniciarla_de_nuevo(): void
    {
        $this->post(route('registro.store'), $this->formulario())->assertRedirect(route('cuenta.index'));
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post(route('login.submit'), [
            'correo' => 'nuevo@example.com',
            'contrasena' => 'ClaveSegura2026!',
        ])->assertRedirect(route('cuenta.index'));
        $this->assertAuthenticated();
    }
}
