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
        DB::statement('DROP TABLE IF EXISTS fleet.ganancias_conductor CASCADE');
        Schema::create('fleet.ganancias_conductor', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('conductor_id');
            $table->bigInteger('pedido_id');
            $table->bigInteger('monto_centavos');
            $table->bigInteger('propina_centavos')->default(0);
            $table->bigInteger('depreciacion_centavos')->default(0);
            $table->text('estado_liquidacion')->default('pendiente');
            $table->timestampTz('liquidado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE fleet.ganancias_conductor ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_ganancias_conductor_tenant_id ON fleet.ganancias_conductor (tenant_id)');
        DB::statement('CREATE TRIGGER trg_ganancias_conductor_updated_at BEFORE UPDATE ON fleet.ganancias_conductor FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS fleet.liquidaciones_conductor CASCADE');
        Schema::create('fleet.liquidaciones_conductor', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('conductor_id');
            $table->bigInteger('monto_esperado_centavos');
            $table->bigInteger('monto_entregado_centavos')->default(0);
            $table->bigInteger('diferencia_centavos')->default(0);
            $table->char('moneda', 3)->default('NIO');
            $table->decimal('tasa_cambio_usd_nio', 12, 4)->nullable();
            $table->string('estado')->default('pendiente');
            $table->timestampTz('reportado_at')->nullable();
            $table->bigInteger('verificado_por_id')->nullable();
            $table->text('evidencia_ruta')->nullable();
            $table->timestampTz('liquidado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE fleet.liquidaciones_conductor ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE fleet.liquidaciones_conductor ALTER COLUMN estado TYPE estado_liquidacion_caja USING estado::estado_liquidacion_caja');
        DB::statement("ALTER TABLE fleet.liquidaciones_conductor ALTER COLUMN estado SET DEFAULT 'pendiente'::estado_liquidacion_caja");
        DB::statement('ALTER TABLE fleet.liquidaciones_conductor ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE fleet.liquidaciones_conductor ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_liquidaciones_conductor_tenant_id ON fleet.liquidaciones_conductor (tenant_id)');
        DB::statement('CREATE TRIGGER trg_liquidaciones_conductor_updated_at BEFORE UPDATE ON fleet.liquidaciones_conductor FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS fleet.penalizaciones_conductor CASCADE');
        Schema::create('fleet.penalizaciones_conductor', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('conductor_id');
            $table->bigInteger('pedido_id')->nullable();
            $table->text('motivo');
            $table->bigInteger('monto_centavos')->default(0);
            $table->timestampTz('apelado_at')->nullable();
            $table->text('resolucion')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE fleet.penalizaciones_conductor ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_penalizaciones_conductor_tenant_id ON fleet.penalizaciones_conductor (tenant_id)');
        DB::statement('CREATE TRIGGER trg_penalizaciones_conductor_updated_at BEFORE UPDATE ON fleet.penalizaciones_conductor FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS fleet.tasas_depreciacion_medio CASCADE');
        Schema::create('fleet.tasas_depreciacion_medio', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('tipo_medio');
            $table->bigInteger('tasa_por_km_centavos')->default(0);
            $table->bigInteger('tasa_por_turno_centavos')->default(0);
            $table->timestampTz('vigente_desde_at')->useCurrent();
            $table->timestampTz('vigente_hasta_at')->nullable();
            $table->bigInteger('aprobado_por_id')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE fleet.tasas_depreciacion_medio ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_tasas_depreciacion_medio_tenant_id ON fleet.tasas_depreciacion_medio (tenant_id)');
        DB::statement('CREATE TRIGGER trg_tasas_depreciacion_medio_updated_at BEFORE UPDATE ON fleet.tasas_depreciacion_medio FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS fleet.turnos_conductor CASCADE');
        Schema::create('fleet.turnos_conductor', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('conductor_id');
            $table->string('estado')->default('abierto');
            $table->timestampTz('iniciado_at')->useCurrent();
            $table->timestampTz('terminado_at')->nullable();
            // geography column geom_origen added via raw SQL below
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        try {
            DB::statement('ALTER TABLE fleet.turnos_conductor ADD COLUMN geom_origen geography(Point,4326) NULL');
            DB::statement('CREATE INDEX IF NOT EXISTS idx_turnos_conductor_geom_origen ON fleet.turnos_conductor USING GIST (geom_origen)');
        } catch (Throwable $e) { /* PostGIS no disponible */
        }
        DB::statement('ALTER TABLE fleet.turnos_conductor ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE fleet.turnos_conductor ALTER COLUMN estado TYPE estado_turno USING estado::estado_turno');
        DB::statement("ALTER TABLE fleet.turnos_conductor ALTER COLUMN estado SET DEFAULT 'abierto'::estado_turno");
        DB::statement('ALTER TABLE fleet.turnos_conductor ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE fleet.turnos_conductor ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_turnos_conductor_tenant_id ON fleet.turnos_conductor (tenant_id)');
        DB::statement('CREATE TRIGGER trg_turnos_conductor_updated_at BEFORE UPDATE ON fleet.turnos_conductor FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS fleet.ubicaciones_conductor CASCADE');
        Schema::create('fleet.ubicaciones_conductor', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('conductor_id');
            $table->bigInteger('pedido_id')->nullable();
            $table->decimal('latitud', 9, 6);
            $table->decimal('longitud', 9, 6);
            // geography column geom added via raw SQL below
            $table->decimal('precision_m', 6, 2)->nullable();
            $table->decimal('velocidad_mps', 6, 2)->nullable();
            $table->smallInteger('rumbo_deg')->nullable();
            $table->smallInteger('bateria_pct')->nullable();
            $table->timestampTz('registrado_at')->useCurrent();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        try {
            DB::statement('ALTER TABLE fleet.ubicaciones_conductor ADD COLUMN geom geography(Point,4326) NOT NULL');
            DB::statement('CREATE INDEX IF NOT EXISTS idx_ubicaciones_conductor_geom ON fleet.ubicaciones_conductor USING GIST (geom)');
        } catch (Throwable $e) { /* PostGIS no disponible */
        }
        DB::statement('ALTER TABLE fleet.ubicaciones_conductor ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_ubicaciones_conductor_tenant_id ON fleet.ubicaciones_conductor (tenant_id)');
        DB::statement('CREATE TRIGGER trg_ubicaciones_conductor_updated_at BEFORE UPDATE ON fleet.ubicaciones_conductor FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS fleet.ubicaciones_conductor CASCADE');
        DB::statement('DROP TABLE IF EXISTS fleet.turnos_conductor CASCADE');
        DB::statement('DROP TABLE IF EXISTS fleet.tasas_depreciacion_medio CASCADE');
        DB::statement('DROP TABLE IF EXISTS fleet.penalizaciones_conductor CASCADE');
        DB::statement('DROP TABLE IF EXISTS fleet.liquidaciones_conductor CASCADE');
        DB::statement('DROP TABLE IF EXISTS fleet.ganancias_conductor CASCADE');
    }
};
