<?php

namespace Tests\Feature;

use App\Models\Acabado;
use App\Models\CategoriaMueble;
use App\Models\Cliente;
use App\Models\Diseno;
use App\Models\EstadoPedido;
use App\Models\Madera;
use App\Models\Mueble;
use App\Models\Pedido;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class CarpinteriaApiTest extends TestCase
{
    // IMPORTANTE: DatabaseTransactions envuelve cada prueba en una transacción con rollback;
    // nunca elimina ni reconstruye las 20 tablas existentes de CARPINTERIA.
    use DatabaseTransactions;

    public function test_catalogo_publico_y_estimacion_de_las_8_personalizaciones(): void
    {
        $this->getJson('/api/categorias')->assertOk()->assertJsonCount(8, 'data');
        $this->getJson('/api/maderas')->assertOk()->assertJsonCount(4, 'data');
        $this->getJson('/api/acabados')->assertOk()->assertJsonCount(4, 'data');
        $this->getJson('/api/muebles')->assertOk();

        $madera = Madera::where('activo', true)->firstOrFail();
        $acabado = Acabado::where('activo', true)->firstOrFail();

        $casos = [
            'mesa' => ['largo' => 200, 'ancho' => 100, 'alto' => 75, 'forma_cubierta' => 'Rectangular', 'tipo_patas' => 'Rectas', 'num_personas' => 6],
            'silla' => ['alto_asiento' => 45, 'ancho' => 50, 'profundidad' => 50, 'tipo_respaldo' => 'Curvo', 'asiento_acojinado' => true],
            'ropero' => ['alto' => 200, 'ancho' => 120, 'profundidad' => 60, 'num_puertas' => 2, 'num_cajones' => 3, 'num_repisas' => 4, 'espacio_colgar' => true],
            'escritorio' => ['largo' => 140, 'ancho' => 70, 'alto' => 75, 'num_cajones' => 2, 'pasacables' => true, 'portateclado_extraible' => false],
            'librero' => ['alto' => 180, 'ancho' => 90, 'profundidad' => 35, 'num_estantes' => 5, 'fondo_cerrado' => true, 'soporte_peso_kg' => 100],
            'closet' => ['alto' => 220, 'ancho' => 180, 'profundidad' => 60, 'num_secciones' => 3, 'num_maleteros' => 2, 'puertas_corredizas' => true],
            'comedor' => ['largo_mesa' => 180, 'ancho_mesa' => 100, 'num_sillas_incluidas' => 6, 'tipo_cabecera' => 'Sillón'],
            'mueble_tv' => ['ancho' => 160, 'alto' => 55, 'profundidad' => 40, 'pulgadas_pantalla' => 55, 'num_compartimentos' => 3, 'num_cajones' => 2],
        ];

        foreach ($casos as $tipo => $pers) {
            $res = $this->postJson('/api/cotizaciones/estimar', [
                'tipo' => $tipo,
                'madera_id' => $madera->id_madera,
                'acabado_id' => $acabado->id_acabado,
                'personalizacion' => $pers,
            ]);
            $res->assertOk()->assertJsonPath('data.es_estimada', true);
        }

        // Validar rechazo de dimensiones fuera de [10, 400] y contador > 20
        $this->postJson('/api/cotizaciones/estimar', [
            'tipo' => 'mesa',
            'madera_id' => $madera->id_madera,
            'acabado_id' => $acabado->id_acabado,
            'personalizacion' => ['largo' => 5, 'ancho' => 500, 'alto' => 75, 'forma_cubierta' => 'Rectangular', 'tipo_patas' => 'Rectas', 'num_personas' => 25],
        ])->assertStatus(422);
    }

    public function test_registro_login_bloqueo_5_intentos_y_roles(): void
    {
        $correo = 'test_nuevo_'.uniqid().'@carpinteria.test';

        // Nombre con números o símbolos rechazado
        $this->postJson('/api/usuarios/registrar', [
            'nombre' => '34567890',
            'apellidos' => 'Torres Hernández',
            'correo' => $correo,
            'contrasena' => 'Seguro123',
            'contrasena_confirmation' => 'Seguro123',
            'telefono' => '5511223344',
        ])->assertStatus(422)->assertJsonValidationErrors(['nombre']);

        $this->postJson('/api/usuarios/registrar', [
            'nombre' => 'Juan@!',
            'apellidos' => 'Torres Hernández',
            'correo' => $correo,
            'contrasena' => 'Seguro123',
            'contrasena_confirmation' => 'Seguro123',
            'telefono' => '5511223344',
        ])->assertStatus(422)->assertJsonValidationErrors(['nombre']);

        // Contraseña débil rechazada
        $this->postJson('/api/usuarios/registrar', [
            'nombre' => 'Ana',
            'apellidos' => 'Pérez',
            'correo' => $correo,
            'contrasena' => 'abc123',
            'contrasena_confirmation' => 'abc123',
            'telefono' => '5511223344',
        ])->assertStatus(422);

        // Registro válido
        $reg = $this->postJson('/api/usuarios/registrar', [
            'nombre' => 'Ana',
            'apellidos' => 'Pérez',
            'correo' => $correo,
            'contrasena' => 'Seguro123',
            'contrasena_confirmation' => 'Seguro123',
            'telefono' => '5511223344',
            'direccion' => 'Calle Pino 123',
            'ciudad' => 'Puebla',
        ]);
        $reg->assertCreated()
            ->assertJsonMissingPath('usuario.contrasena')
            ->assertJsonPath('usuario.rol', 'cliente');

        // Cliente no puede entrar a rutas admin
        $this->getJson('/api/admin/dashboard')->assertStatus(403);

        // Logout
        $this->postJson('/api/auth/logout')->assertOk();

        // Bloqueo tras 5 intentos fallidos
        $key = 'login:'.mb_strtolower($correo).'|127.0.0.1';
        RateLimiter::clear($key);

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/auth/login', [
                'correo' => $correo,
                'contrasena' => 'Incorrecta9',
            ])->assertStatus(401);
        }

        $this->postJson('/api/auth/login', [
            'correo' => $correo,
            'contrasena' => 'Seguro123',
        ])->assertStatus(429);

        RateLimiter::clear($key);
    }

    public function test_flujo_completo_diseno_pedido_cotizacion_estados_pagos_y_reportes(): void
    {
        $admin = Usuario::where('rol', 'admin')->firstOrFail();
        $clienteUser = Usuario::where('rol', 'cliente')->with('cliente')->firstOrFail();
        $madera = Madera::where('activo', true)->firstOrFail();
        $acabado = Acabado::where('activo', true)->firstOrFail();
        $muebleMesa = Mueble::whereHas('categoria', fn ($q) => $q->where('nombre', 'Mesas'))->firstOrFail();

        // 1. Cliente crea diseño de mesa
        $createDiseno = $this->actingAs($clienteUser)->postJson('/api/disenos', [
            'tipo' => 'mesa',
            'mueble_id' => $muebleMesa->id_mueble,
            'madera_id' => $madera->id_madera,
            'acabado_id' => $acabado->id_acabado,
            'personalizacion' => [
                'largo' => 200,
                'ancho' => 100,
                'alto' => 75,
                'forma_cubierta' => 'Rectangular',
                'tipo_patas' => 'Torneadas',
                'num_personas' => 8,
            ],
        ]);
        $createDiseno->assertCreated();
        $disenoId = $createDiseno->json('data.id_diseno');

        // 2. Otro cliente NO puede ver ni borrar ese diseño
        $otroUser = Usuario::create([
            'nombre' => 'Otro',
            'apellidos' => 'Cliente',
            'correo' => 'otro_'.uniqid().'@test.com',
            'contrasena' => 'Clave1234',
            'rol' => 'cliente',
        ]);
        Cliente::create(['usuario_id' => $otroUser->id_usuario, 'telefono' => '5599887766']);
        $this->actingAs($otroUser)->getJson("/api/disenos/{$disenoId}")->assertStatus(403);

        // 3. Cliente dueño edita diseño (aún sin pedido)
        $this->actingAs($clienteUser)->putJson("/api/disenos/{$disenoId}", [
            'tipo' => 'mesa',
            'mueble_id' => $muebleMesa->id_mueble,
            'madera_id' => $madera->id_madera,
            'acabado_id' => $acabado->id_acabado,
            'personalizacion' => [
                'largo' => 220,
                'ancho' => 100,
                'alto' => 75,
                'forma_cubierta' => 'Ovalada',
                'tipo_patas' => 'Torneadas',
                'num_personas' => 8,
            ],
        ])->assertOk();

        // 4. Cliente crea pedido sobre el diseño
        $createPedido = $this->actingAs($clienteUser)->postJson('/api/pedidos', [
            'diseno_id' => $disenoId,
        ]);
        $createPedido->assertCreated();
        $pedidoId = $createPedido->json('data.id_pedido');
        $cotizacionId = $createPedido->json('data.cotizacion_id');

        // 5. Regla: diseño con pedido NO se puede modificar ni eliminar
        $this->actingAs($clienteUser)->deleteJson("/api/disenos/{$disenoId}")->assertStatus(422);

        // 6. Regla: eliminar mueble con diseños relacionados lo DESACTIVA en lugar de borrarlo
        $delMueble = $this->actingAs($admin)->deleteJson("/api/admin/muebles/{$muebleMesa->id_mueble}");
        $delMueble->assertOk()->assertJsonPath('desactivado', true);
        $this->assertDatabaseHas('mueble', ['id_mueble' => $muebleMesa->id_mueble, 'activo' => 0]);

        // 7. Regla de secuencia estricta de estados (1->2->3->4->5->6)
        $estados = EstadoPedido::orderBy('id_estado_pedido')->pluck('id_estado_pedido')->all();

        // Saltar de 1 a 3 debe fallar
        $this->actingAs($admin)->putJson("/api/admin/pedidos/{$pedidoId}/estado", [
            'estado_pedido_id' => $estados[2],
            'comentario' => 'Salto prohibido',
        ])->assertStatus(422);

        // 1 -> 2 (En revisión) OK
        $this->actingAs($admin)->putJson("/api/admin/pedidos/{$pedidoId}/estado", [
            'estado_pedido_id' => $estados[1],
            'comentario' => 'En revisión técnica',
        ])->assertOk();

        // Retroceder 2 -> 1 debe fallar
        $this->actingAs($admin)->putJson("/api/admin/pedidos/{$pedidoId}/estado", [
            'estado_pedido_id' => $estados[0],
            'comentario' => 'Retroceso prohibido',
        ])->assertStatus(422);

        // 2 -> 3 (Aceptado) OK
        $this->actingAs($admin)->putJson("/api/admin/pedidos/{$pedidoId}/estado", [
            'estado_pedido_id' => $estados[2],
            'comentario' => 'Pedido aceptado',
        ])->assertOk();

        // 3 -> 4 (En fabricación) SIN cotización confirmada DEBE FALLAR
        $this->actingAs($admin)->putJson("/api/admin/pedidos/{$pedidoId}/estado", [
            'estado_pedido_id' => $estados[3],
            'comentario' => 'Intento sin confirmar cotización',
        ])->assertStatus(422);

        // Admin confirma cotización con precio final = 15000.00
        $this->actingAs($admin)->putJson("/api/admin/cotizaciones/{$cotizacionId}/confirmar", [
            'precio_final' => 15000.00,
            'estado_cotizacion' => 'confirmada',
            'observaciones_admin' => 'Precio confirmado con madera de primera.',
        ])->assertOk();

        // Ahora 3 -> 4 (En fabricación) OK
        $this->actingAs($admin)->putJson("/api/admin/pedidos/{$pedidoId}/estado", [
            'estado_pedido_id' => $estados[3],
            'comentario' => 'Inicia fabricación en taller',
        ])->assertOk();

        // 8. Reglas de pagos: monto <= 0 falla, exceso > 15000 falla, abono válido OK
        $this->actingAs($admin)->postJson("/api/admin/pedidos/{$pedidoId}/pagos", [
            'monto' => 0,
            'metodo_pago' => 'efectivo',
        ])->assertStatus(422);

        $this->actingAs($admin)->postJson("/api/admin/pedidos/{$pedidoId}/pagos", [
            'monto' => 16000,
            'metodo_pago' => 'transferencia',
        ])->assertStatus(422);

        $this->actingAs($admin)->postJson("/api/admin/pedidos/{$pedidoId}/pagos", [
            'monto' => 7500,
            'metodo_pago' => 'transferencia',
        ])->assertCreated()->assertJsonPath('resumen.saldo_pendiente', '7500.00');

        // Cliente también puede registrar un abono seleccionando depósito (se almacena como transferencia en ENUM)
        $this->actingAs($clienteUser)->postJson("/api/pedidos/{$pedidoId}/pagos", [
            'monto' => 2500,
            'metodo_pago' => 'deposito',
        ])->assertCreated()->assertJsonPath('resumen.saldo_pendiente', '5000.00');

        // 9. Seguimiento cliente y Dashboard admin + Reportes PDF y Excel
        $this->actingAs($clienteUser)->getJson("/api/pedidos/{$pedidoId}/seguimiento")
            ->assertOk()
            ->assertJsonPath('data.total_pagado', '10000.00');

        $this->actingAs($admin)->getJson('/api/admin/dashboard')
            ->assertOk()
            ->assertJsonStructure(['data' => ['resumen', 'graficas']]);

        $this->actingAs($admin)->getJson('/api/admin/reportes/pedidos')->assertOk();

        $pdfRes = $this->actingAs($admin)->get('/api/admin/reportes/pedidos/pdf');
        $pdfRes->assertOk();
        $this->assertStringStartsWith('%PDF-', $pdfRes->getContent());

        $xlsxRes = $this->actingAs($admin)->get('/api/admin/reportes/pedidos/excel');
        $xlsxRes->assertOk();
        $this->assertStringStartsWith('PK', $xlsxRes->streamedContent());
    }

    public function test_reglas_formula_exacta_inactividad_30min_y_proteccion_precios_confirmados(): void
    {
        $admin = Usuario::where('rol', 'admin')->firstOrFail();
        $clienteUser = Usuario::where('rol', 'cliente')->with('cliente')->firstOrFail();
        $madera = Madera::where('tipo_madera', 'Pino')->firstOrFail(); // 8500 / m3
        $acabado = Acabado::where('tipo_acabado', 'Barniz')->firstOrFail(); // 350

        // Fórmula exacta: 200 × 100 × 50 cm = 1,000,000 cm³ = 1.0 m³
        // Precio esperado sin mueble base = 0 + (1.0 × 8500) + 350 = 8850.00
        $res = $this->postJson('/api/cotizaciones/estimar', [
            'tipo' => 'mesa',
            'madera_id' => $madera->id_madera,
            'acabado_id' => $acabado->id_acabado,
            'personalizacion' => [
                'largo' => 200,
                'ancho' => 100,
                'alto' => 50,
                'forma_cubierta' => 'Rectangular',
                'tipo_patas' => 'Rectas',
                'num_personas' => 6,
            ],
        ]);
        $res->assertOk()
            ->assertJsonPath('data.volumen_m3', 1)
            ->assertJsonPath('data.costo_madera', 8500)
            ->assertJsonPath('data.costo_acabado', 350)
            ->assertJsonPath('data.precio_estimado', 8850);

        // Sesión expirada tras > 30 minutos de inactividad (1801 segundos)
        $this->actingAs($clienteUser)
            ->withSession(['last_activity_at' => now()->subSeconds(1805)->timestamp])
            ->getJson('/api/auth/usuario')
            ->assertStatus(401)
            ->assertJsonPath('session_expired', true);

        // Cambios de precio de madera por admin NO alteran cotizaciones confirmadas
        $diseno = $this->actingAs($clienteUser)->postJson('/api/disenos', [
            'tipo' => 'silla',
            'madera_id' => $madera->id_madera,
            'acabado_id' => $acabado->id_acabado,
            'personalizacion' => [
                'alto_asiento' => 45,
                'ancho' => 50,
                'profundidad' => 50,
                'tipo_respaldo' => 'Curvo',
                'asiento_acojinado' => false,
            ],
        ])->assertCreated();

        $pedido = $this->actingAs($clienteUser)->postJson('/api/pedidos', [
            'diseno_id' => $diseno->json('data.id_diseno'),
        ])->assertCreated();

        $cotId = $pedido->json('data.cotizacion_id');
        $this->actingAs($admin)->putJson("/api/admin/cotizaciones/{$cotId}/confirmar", [
            'precio_final' => 3200.00,
            'estado_cotizacion' => 'confirmada',
            'observaciones_admin' => 'Precio confirmado para silla de pino.',
        ])->assertOk();

        // Admin sube costo_m3 de la madera
        $this->actingAs($admin)->putJson("/api/admin/maderas/{$madera->id_madera}", [
            'tipo_madera' => $madera->tipo_madera,
            'descripcion' => $madera->descripcion,
            'costo_m3' => 15000.00,
            'activo' => true,
        ])->assertOk();

        // La cotización confirmada mantiene intacto su precio_final = 3200.00
        $this->assertDatabaseHas('cotizacion', [
            'id_cotizacion' => $cotId,
            'precio_final' => '3200.00',
        ]);
    }
}
