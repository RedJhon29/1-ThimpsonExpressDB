<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        DB::statement('DROP TABLE IF EXISTS orders.carritos CASCADE');
        Schema::create('orders.carritos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('usuario_id')->nullable();
            $table->text('token_sesion')->nullable()->unique();
            $table->bigInteger('negocio_id');
            $table->timestampTz('expira_at');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE orders.carritos ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_carritos_tenant_id ON orders.carritos (tenant_id)');
        DB::statement('CREATE TRIGGER trg_carritos_updated_at BEFORE UPDATE ON orders.carritos FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS orders.direcciones CASCADE');
        Schema::create('orders.direcciones', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('usuario_id');
            $table->text('etiqueta')->nullable();
            $table->text('linea1');
            $table->text('referencia')->nullable();
            $table->bigInteger('municipio_id')->nullable();
            $table->decimal('latitud', 9, 6)->nullable();
            $table->decimal('longitud', 9, 6)->nullable();
            // geography column geom added via raw SQL below
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        try {
            DB::statement('ALTER TABLE orders.direcciones ADD COLUMN geom geography(Point,4326) NULL');
            DB::statement('CREATE INDEX IF NOT EXISTS idx_direcciones_geom ON orders.direcciones USING GIST (geom)');
        } catch (Throwable $e) { /* PostGIS no disponible */
        }
        DB::statement('ALTER TABLE orders.direcciones ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_direcciones_tenant_id ON orders.direcciones (tenant_id)');
        DB::statement('CREATE TRIGGER trg_direcciones_updated_at BEFORE UPDATE ON orders.direcciones FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS orders.items_carrito CASCADE');
        Schema::create('orders.items_carrito', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('carrito_id');
            $table->bigInteger('variante_id');
            $table->integer('cantidad')->default(1);
            $table->bigInteger('precio_unitario_centavos');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE orders.items_carrito ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_items_carrito_tenant_id ON orders.items_carrito (tenant_id)');
        DB::statement('CREATE TRIGGER trg_items_carrito_updated_at BEFORE UPDATE ON orders.items_carrito FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS orders.pedidos CASCADE');
        Schema::create('orders.pedidos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('cliente_id');
            $table->bigInteger('negocio_id')->nullable();
            $table->string('tipo_servicio');
            $table->bigInteger('servicio_id')->nullable();
            $table->string('estado')->default('pendiente');
            $table->bigInteger('direccion_origen_id')->nullable();
            $table->bigInteger('direccion_destino_id')->nullable();
            $table->string('tipo_vehiculo')->nullable();
            $table->smallInteger('pasajeros')->nullable();
            $table->text('notas')->nullable();
            $table->bigInteger('precio_centavos')->default(0);
            $table->bigInteger('propina_centavos')->default(0);
            $table->char('moneda', 3)->default('NIO');
            $table->timestampTz('programado_at')->nullable();
            $table->timestampTz('aceptado_at')->nullable();
            $table->timestampTz('recogido_at')->nullable();
            $table->timestampTz('entregado_at')->nullable();
            $table->timestampTz('cancelado_at')->nullable();
            $table->text('motivo_cancelacion')->nullable();
            $table->smallInteger('calificacion')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE orders.pedidos ALTER COLUMN tipo_servicio TYPE tipo_servicio USING tipo_servicio::tipo_servicio');
        DB::statement('ALTER TABLE orders.pedidos ALTER COLUMN tipo_servicio SET NOT NULL');
        DB::statement('ALTER TABLE orders.pedidos ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE orders.pedidos ALTER COLUMN estado TYPE estado_pedido USING estado::estado_pedido');
        DB::statement("ALTER TABLE orders.pedidos ALTER COLUMN estado SET DEFAULT 'pendiente'::estado_pedido");
        DB::statement('ALTER TABLE orders.pedidos ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE orders.pedidos ALTER COLUMN tipo_vehiculo TYPE tipo_vehiculo USING tipo_vehiculo::tipo_vehiculo');
        DB::statement('ALTER TABLE orders.pedidos ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_pedidos_tenant_id ON orders.pedidos (tenant_id)');
        DB::statement('CREATE TRIGGER trg_pedidos_updated_at BEFORE UPDATE ON orders.pedidos FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS orders.asignaciones_pedido CASCADE');
        Schema::create('orders.asignaciones_pedido', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('pedido_id');
            $table->bigInteger('conductor_id');
            $table->string('estado')->default('ofrecida');
            $table->timestampTz('ofrecido_at')->useCurrent();
            $table->timestampTz('respondido_at')->nullable();
            $table->text('motivo_rechazo')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE orders.asignaciones_pedido ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE orders.asignaciones_pedido ALTER COLUMN estado TYPE estado_oferta_despacho USING estado::estado_oferta_despacho');
        DB::statement("ALTER TABLE orders.asignaciones_pedido ALTER COLUMN estado SET DEFAULT 'ofrecida'::estado_oferta_despacho");
        DB::statement('ALTER TABLE orders.asignaciones_pedido ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE orders.asignaciones_pedido ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_asignaciones_pedido_tenant_id ON orders.asignaciones_pedido (tenant_id)');
        DB::statement('CREATE TRIGGER trg_asignaciones_pedido_updated_at BEFORE UPDATE ON orders.asignaciones_pedido FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS orders.historial_estado_pedido CASCADE');
        Schema::create('orders.historial_estado_pedido', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('pedido_id');
            $table->text('estado_anterior')->nullable();
            $table->text('estado_nuevo');
            $table->bigInteger('actor_id')->nullable();
            $table->text('motivo')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE orders.historial_estado_pedido ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_historial_estado_pedido_tenant_id ON orders.historial_estado_pedido (tenant_id)');
        DB::statement('CREATE TRIGGER trg_historial_estado_pedido_updated_at BEFORE UPDATE ON orders.historial_estado_pedido FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS orders.items_pedido CASCADE');
        Schema::create('orders.items_pedido', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('pedido_id');
            $table->bigInteger('variante_id')->nullable();
            $table->text('nombre');
            $table->integer('cantidad');
            $table->bigInteger('precio_unitario_centavos');
            $table->bigInteger('total_centavos');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE orders.items_pedido ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_items_pedido_tenant_id ON orders.items_pedido (tenant_id)');
        DB::statement('CREATE TRIGGER trg_items_pedido_updated_at BEFORE UPDATE ON orders.items_pedido FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS orders.pagos CASCADE');
        Schema::create('orders.pagos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('pedido_id');
            $table->text('proveedor');
            $table->text('referencia_externa')->unique();
            $table->string('estado')->default('pendiente');
            $table->bigInteger('monto_centavos');
            $table->char('moneda', 3)->default('NIO');
            $table->timestampTz('capturado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE orders.pagos ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE orders.pagos ALTER COLUMN estado TYPE estado_pago USING estado::estado_pago');
        DB::statement("ALTER TABLE orders.pagos ALTER COLUMN estado SET DEFAULT 'pendiente'::estado_pago");
        DB::statement('ALTER TABLE orders.pagos ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE orders.pagos ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_pagos_tenant_id ON orders.pagos (tenant_id)');
        DB::statement('CREATE TRIGGER trg_pagos_updated_at BEFORE UPDATE ON orders.pagos FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS orders.paradas_pedido CASCADE');
        Schema::create('orders.paradas_pedido', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('pedido_id');
            $table->smallInteger('secuencia');
            $table->text('clase');
            $table->bigInteger('direccion_id')->nullable();
            // geography column geom added via raw SQL below
            $table->text('notas')->nullable();
            $table->timestampTz('completado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        try {
            DB::statement('ALTER TABLE orders.paradas_pedido ADD COLUMN geom geography(Point,4326) NULL');
            DB::statement('CREATE INDEX IF NOT EXISTS idx_paradas_pedido_geom ON orders.paradas_pedido USING GIST (geom)');
        } catch (Throwable $e) { /* PostGIS no disponible */
        }
        DB::statement('ALTER TABLE orders.paradas_pedido ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_paradas_pedido_tenant_id ON orders.paradas_pedido (tenant_id)');
        DB::statement('CREATE TRIGGER trg_paradas_pedido_updated_at BEFORE UPDATE ON orders.paradas_pedido FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS orders.pedidos_entrega CASCADE');
        Schema::create('orders.pedidos_entrega', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('pedido_id');
            $table->bigInteger('pedido_logistico_id');
            $table->integer('distancia_m')->nullable();
            $table->bigInteger('tarifa_centavos')->default(0);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE orders.pedidos_entrega ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_pedidos_entrega_tenant_id ON orders.pedidos_entrega (tenant_id)');
        DB::statement('CREATE TRIGGER trg_pedidos_entrega_updated_at BEFORE UPDATE ON orders.pedidos_entrega FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS orders.pruebas_pedido CASCADE');
        Schema::create('orders.pruebas_pedido', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('pedido_id');
            $table->text('clase');
            $table->text('ruta_archivo');
            $table->text('hash_archivo');
            $table->timestampTz('capturado_at')->useCurrent();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE orders.pruebas_pedido ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_pruebas_pedido_tenant_id ON orders.pruebas_pedido (tenant_id)');
        DB::statement('CREATE TRIGGER trg_pruebas_pedido_updated_at BEFORE UPDATE ON orders.pruebas_pedido FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS orders.resenas CASCADE');
        Schema::create('orders.resenas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('pedido_id');
            $table->bigInteger('autor_id');
            $table->bigInteger('sujeto_id')->nullable();
            $table->smallInteger('calificacion');
            $table->text('comentario')->nullable();
            $table->text('estado')->default('publicado');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE orders.resenas ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_resenas_tenant_id ON orders.resenas (tenant_id)');
        DB::statement('CREATE TRIGGER trg_resenas_updated_at BEFORE UPDATE ON orders.resenas FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS orders.resenas CASCADE');
        DB::statement('DROP TABLE IF EXISTS orders.pruebas_pedido CASCADE');
        DB::statement('DROP TABLE IF EXISTS orders.pedidos_entrega CASCADE');
        DB::statement('DROP TABLE IF EXISTS orders.paradas_pedido CASCADE');
        DB::statement('DROP TABLE IF EXISTS orders.pagos CASCADE');
        DB::statement('DROP TABLE IF EXISTS orders.items_pedido CASCADE');
        DB::statement('DROP TABLE IF EXISTS orders.historial_estado_pedido CASCADE');
        DB::statement('DROP TABLE IF EXISTS orders.asignaciones_pedido CASCADE');
        DB::statement('DROP TABLE IF EXISTS orders.pedidos CASCADE');
        DB::statement('DROP TABLE IF EXISTS orders.items_carrito CASCADE');
        DB::statement('DROP TABLE IF EXISTS orders.direcciones CASCADE');
        DB::statement('DROP TABLE IF EXISTS orders.carritos CASCADE');
    }
};
