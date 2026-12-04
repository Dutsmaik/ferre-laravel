<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Rol;
use App\Models\User;
use App\Services\IAService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FerrePinturasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed basic roles
        Rol::create(['id_rol' => 1, 'nombre_rol' => 'Administrador', 'descripcion' => 'Admin full']);
        Rol::create(['id_rol' => 2, 'nombre_rol' => 'Trabajador', 'descripcion' => 'Mostrador POS']);
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::create([
            'id_rol' => 1,
            'nombre_completo' => 'Admin Test',
            'correo' => 'admintest@ferrepinturas.com',
            'email' => 'admintest@ferrepinturas.com',
            'password' => Hash::make('password'),
            'estado' => true,
        ]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Panel de Control Administrativo');
    }

    public function test_worker_can_access_trabajador_dashboard(): void
    {
        $worker = User::create([
            'id_rol' => 2,
            'nombre_completo' => 'Trabajador Test',
            'correo' => 'workertest@ferrepinturas.com',
            'email' => 'workertest@ferrepinturas.com',
            'password' => Hash::make('password'),
            'estado' => true,
        ]);

        $response = $this->actingAs($worker)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Terminal de Atención en Mostrador');
    }

    public function test_worker_cannot_access_admin_reports(): void
    {
        $worker = User::create([
            'id_rol' => 2,
            'nombre_completo' => 'Trabajador Test',
            'correo' => 'workertest2@ferrepinturas.com',
            'email' => 'workertest2@ferrepinturas.com',
            'password' => Hash::make('password'),
            'estado' => true,
        ]);

        $response = $this->actingAs($worker)->get('/reportes');

        $response->assertStatus(403);
    }

    public function test_pos_sale_creation_and_inventory_deduction(): void
    {
        $worker = User::create([
            'id_rol' => 2,
            'nombre_completo' => 'Vendedor Test',
            'correo' => 'seller@ferrepinturas.com',
            'email' => 'seller@ferrepinturas.com',
            'password' => Hash::make('password'),
            'estado' => true,
        ]);

        $cat = Categoria::create(['nombre_categoria' => 'Pinturas Test', 'estado' => true]);

        $prod = Producto::create([
            'id_categoria' => $cat->id_categoria,
            'codigo_producto' => 'TEST-001',
            'nombre_producto' => 'Vinilo Blanco Galón Test',
            'precio_compra' => 30000,
            'precio_venta' => 45000,
            'stock_actual' => 10,
            'stock_minimo' => 2,
            'unidad_medida' => 'galón',
            'estado' => true,
        ]);

        $saleData = [
            'observaciones' => 'Cliente Mostrador Prueba',
            'productos' => [
                [
                    'id_producto' => $prod->id_producto,
                    'cantidad' => 2,
                    'precio' => 45000,
                ],
            ],
        ];

        $response = $this->actingAs($worker)->post('/ventas', $saleData);

        $response->assertRedirect();

        // Verify stock deduction
        $prod->refresh();
        $this->assertEquals(8, $prod->stock_actual);

        // Verify sale record created
        $this->assertDatabaseHas('ventas', [
            'id_usuario' => $worker->id_usuario,
            'total' => 90000,
            'estado' => 'completada',
        ]);
    }

    public function test_ia_service_returns_structured_recommendation(): void
    {
        $cat = Categoria::create(['nombre_categoria' => 'Pinturas', 'estado' => true]);

        Producto::create([
            'id_categoria' => $cat->id_categoria,
            'codigo_producto' => 'PIN-TEST-IA',
            'nombre_producto' => 'Pintura Vinilo Tipo 1 Blanco',
            'precio_compra' => 40000,
            'precio_venta' => 55000,
            'stock_actual' => 5,
            'stock_minimo' => 1,
            'unidad_medida' => 'galón',
            'estado' => true,
        ]);

        $iaService = new IAService;
        $result = $iaService->getRecommendation([
            'ambiente' => 'Sala de Estar',
            'tipo_superficie' => 'Muro Interior de Yeso / Drywall',
            'descripcion_necesidad' => 'Pintar sala 20m2',
        ]);

        $this->assertTrue($result['disponible']);
        $this->assertNotEmpty($result['codigo_color']);
        $this->assertNotEmpty($result['justificacion']);
    }

    public function test_admin_accesses_unified_admin_modules(): void
    {
        $admin = User::create([
            'id_rol' => 1,
            'nombre_completo' => 'Admin Role Test',
            'correo' => 'adminrole@ferrepinturas.com',
            'email' => 'adminrole@ferrepinturas.com',
            'password' => Hash::make('password'),
            'estado' => true,
        ]);

        $this->actingAs($admin)->get('/productos')->assertOk()->assertSee('Catálogo de Productos');
        $this->actingAs($admin)->get('/categorias')->assertOk()->assertSee('Categorías de Productos');
        $this->actingAs($admin)->get('/ventas')->assertOk()->assertSee('Punto de Venta');
        $this->actingAs($admin)->get('/movimientos')->assertOk()->assertSee('Movimientos de Inventario');
        $this->actingAs($admin)->get('/mezclas')->assertOk()->assertSee('Fórmulas de Mezclas');
        $this->actingAs($admin)->get('/ia')->assertOk()->assertSee('Asistente IA');
        $this->actingAs($admin)->get('/reportes')->assertOk()->assertSee('Centro de Reportes Gerenciales');
        $this->actingAs($admin)->get('/usuarios')->assertOk()->assertSee('Usuarios del Sistema');
    }

    public function test_trabajador_accesses_unified_trabajador_modules(): void
    {
        $worker = User::create([
            'id_rol' => 2,
            'nombre_completo' => 'Worker Role Test',
            'correo' => 'workerrole@ferrepinturas.com',
            'email' => 'workerrole@ferrepinturas.com',
            'password' => Hash::make('password'),
            'estado' => true,
        ]);

        $this->actingAs($worker)->get('/productos')->assertOk()->assertSee('Catálogo de Existencias');
        $this->actingAs($worker)->get('/ventas')->assertOk()->assertSee('Punto de Venta (POS)');
        $this->actingAs($worker)->get('/movimientos')->assertOk()->assertSee('Movimientos de Stock');
        $this->actingAs($worker)->get('/mezclas')->assertOk()->assertSee('Catálogo de Mezclas');
        $this->actingAs($worker)->get('/ia')->assertOk()->assertSee('Asistente IA para Clientes');
    }
}
