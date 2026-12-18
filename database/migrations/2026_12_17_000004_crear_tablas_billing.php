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
        DB::statement('DROP TABLE IF EXISTS billing.planes CASCADE');
        Schema::create('billing.planes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->text('codigo')->unique();
            $table->text('nombre');
            $table->bigInteger('precio_centavos')->default(0);
            $table->char('moneda', 3)->default('NIO');
            $table->text('intervalo')->default('monthly');
            $table->boolean('activo')->default(true);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE billing.planes ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE TRIGGER trg_planes_updated_at BEFORE UPDATE ON billing.planes FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS billing.caracteristicas_plan CASCADE');
        Schema::create('billing.caracteristicas_plan', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->bigInteger('plan_id');
            $table->text('caracteristica');
            $table->bigInteger('valor_limite')->nullable();
            $table->boolean('habilitado')->default(true);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE billing.caracteristicas_plan ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE TRIGGER trg_caracteristicas_plan_updated_at BEFORE UPDATE ON billing.caracteristicas_plan FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS billing.tasas_cambio CASCADE');
        Schema::create('billing.tasas_cambio', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->decimal('valor', 12, 4);
            $table->text('fuente')->default('dinamico');
            $table->text('modo')->default('dinamico');
            $table->timestampTz('vigente_desde_at')->useCurrent();
            $table->bigInteger('fijado_por_id')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE billing.tasas_cambio ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_tasas_cambio_tenant_id ON billing.tasas_cambio (tenant_id)');
        DB::statement('CREATE TRIGGER trg_tasas_cambio_updated_at BEFORE UPDATE ON billing.tasas_cambio FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS billing.tasas_impuesto CASCADE');
        Schema::create('billing.tasas_impuesto', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('codigo');
            $table->decimal('tasa', 5, 2);
            $table->text('jurisdiccion')->default('NI');
            $table->date('vigente_desde');
            $table->date('vigente_hasta')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE billing.tasas_impuesto ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_tasas_impuesto_tenant_id ON billing.tasas_impuesto (tenant_id)');
        DB::statement('CREATE TRIGGER trg_tasas_impuesto_updated_at BEFORE UPDATE ON billing.tasas_impuesto FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS billing.facturas CASCADE');
        Schema::create('billing.facturas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('negocio_id');
            $table->text('serie');
            $table->text('numero');
            $table->string('estado')->default('borrador');
            $table->bigInteger('subtotal_centavos');
            $table->bigInteger('impuesto_centavos');
            $table->bigInteger('total_centavos');
            $table->timestampTz('emitido_at')->nullable();
            $table->timestampTz('vence_at')->nullable();
            $table->timestampTz('pagado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
            $table->timestampTz('deleted_at')->nullable();
        });
        DB::statement('ALTER TABLE billing.facturas ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE billing.facturas ALTER COLUMN estado TYPE estado_factura USING estado::estado_factura');
        DB::statement("ALTER TABLE billing.facturas ALTER COLUMN estado SET DEFAULT 'borrador'::estado_factura");
        DB::statement('ALTER TABLE billing.facturas ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE billing.facturas ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_facturas_tenant_id ON billing.facturas (tenant_id)');
        DB::statement('CREATE TRIGGER trg_facturas_updated_at BEFORE UPDATE ON billing.facturas FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS billing.lineas_factura CASCADE');
        Schema::create('billing.lineas_factura', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('factura_id');
            $table->text('descripcion');
            $table->integer('cantidad')->default(1);
            $table->bigInteger('precio_unitario_centavos');
            $table->bigInteger('impuesto_centavos')->default(0);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE billing.lineas_factura ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_lineas_factura_tenant_id ON billing.lineas_factura (tenant_id)');
        DB::statement('CREATE TRIGGER trg_lineas_factura_updated_at BEFORE UPDATE ON billing.lineas_factura FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS billing.liquidaciones_negocio CASCADE');
        Schema::create('billing.liquidaciones_negocio', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('negocio_id');
            $table->timestampTz('periodo_inicio_at');
            $table->timestampTz('periodo_fin_at');
            $table->bigInteger('monto_esperado_centavos');
            $table->bigInteger('monto_entregado_centavos')->default(0);
            $table->bigInteger('diferencia_centavos')->default(0);
            $table->char('moneda', 3)->default('NIO');
            $table->decimal('tasa_cambio_usd_nio', 12, 4)->nullable();
            $table->string('estado')->default('pendiente');
            $table->timestampTz('reportado_at')->nullable();
            $table->bigInteger('verificado_por_id')->nullable();
            $table->timestampTz('liquidado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE billing.liquidaciones_negocio ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE billing.liquidaciones_negocio ALTER COLUMN estado TYPE estado_liquidacion_caja USING estado::estado_liquidacion_caja');
        DB::statement("ALTER TABLE billing.liquidaciones_negocio ALTER COLUMN estado SET DEFAULT 'pendiente'::estado_liquidacion_caja");
        DB::statement('ALTER TABLE billing.liquidaciones_negocio ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE billing.liquidaciones_negocio ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_liquidaciones_negocio_tenant_id ON billing.liquidaciones_negocio (tenant_id)');
        DB::statement('CREATE TRIGGER trg_liquidaciones_negocio_updated_at BEFORE UPDATE ON billing.liquidaciones_negocio FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS billing.metodos_pago CASCADE');
        Schema::create('billing.metodos_pago', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('negocio_id');
            $table->text('proveedor');
            $table->text('token_proveedor');
            $table->text('marca')->nullable();
            $table->char('ultimos4', 4)->nullable();
            $table->date('expira_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE billing.metodos_pago ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_metodos_pago_tenant_id ON billing.metodos_pago (tenant_id)');
        DB::statement('CREATE TRIGGER trg_metodos_pago_updated_at BEFORE UPDATE ON billing.metodos_pago FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS billing.pagos CASCADE');
        Schema::create('billing.pagos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('factura_id')->nullable();
            $table->text('proveedor');
            $table->text('referencia_externa')->unique();
            $table->string('estado')->default('pendiente');
            $table->bigInteger('monto_centavos');
            $table->timestampTz('capturado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE billing.pagos ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE billing.pagos ALTER COLUMN estado TYPE estado_pago USING estado::estado_pago');
        DB::statement("ALTER TABLE billing.pagos ALTER COLUMN estado SET DEFAULT 'pendiente'::estado_pago");
        DB::statement('ALTER TABLE billing.pagos ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE billing.pagos ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_pagos_tenant_id ON billing.pagos (tenant_id)');
        DB::statement('CREATE TRIGGER trg_pagos_updated_at BEFORE UPDATE ON billing.pagos FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS billing.suscripciones CASCADE');
        Schema::create('billing.suscripciones', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('negocio_id');
            $table->bigInteger('plan_id');
            $table->string('estado')->default('en_prueba');
            $table->timestampTz('inicio_periodo_actual');
            $table->timestampTz('fin_periodo_actual');
            $table->timestampTz('cancelado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE billing.suscripciones ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE billing.suscripciones ALTER COLUMN estado TYPE estado_suscripcion USING estado::estado_suscripcion');
        DB::statement("ALTER TABLE billing.suscripciones ALTER COLUMN estado SET DEFAULT 'en_prueba'::estado_suscripcion");
        DB::statement('ALTER TABLE billing.suscripciones ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE billing.suscripciones ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_suscripciones_tenant_id ON billing.suscripciones (tenant_id)');
        DB::statement('CREATE TRIGGER trg_suscripciones_updated_at BEFORE UPDATE ON billing.suscripciones FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS billing.comisiones CASCADE');
        Schema::create('billing.comisiones', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('pedido_id');
            $table->bigInteger('negocio_id')->nullable();
            $table->decimal('porcentaje', 5, 2);
            $table->bigInteger('monto_centavos');
            $table->timestampTz('liquidado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE billing.comisiones ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_comisiones_tenant_id ON billing.comisiones (tenant_id)');
        DB::statement('CREATE TRIGGER trg_comisiones_updated_at BEFORE UPDATE ON billing.comisiones FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS billing.comisiones CASCADE');
        DB::statement('DROP TABLE IF EXISTS billing.suscripciones CASCADE');
        DB::statement('DROP TABLE IF EXISTS billing.pagos CASCADE');
        DB::statement('DROP TABLE IF EXISTS billing.metodos_pago CASCADE');
        DB::statement('DROP TABLE IF EXISTS billing.liquidaciones_negocio CASCADE');
        DB::statement('DROP TABLE IF EXISTS billing.lineas_factura CASCADE');
        DB::statement('DROP TABLE IF EXISTS billing.facturas CASCADE');
        DB::statement('DROP TABLE IF EXISTS billing.tasas_impuesto CASCADE');
        DB::statement('DROP TABLE IF EXISTS billing.tasas_cambio CASCADE');
        DB::statement('DROP TABLE IF EXISTS billing.caracteristicas_plan CASCADE');
        DB::statement('DROP TABLE IF EXISTS billing.planes CASCADE');
    }
};
