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
        DB::statement('DROP TABLE IF EXISTS ops.despliegues CASCADE');
        Schema::create('ops.despliegues', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->text('commit_sha');
            $table->text('entorno');
            $table->text('resultado');
            $table->integer('duracion_s')->nullable();
            $table->timestampTz('desplegado_at')->useCurrent();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE ops.despliegues ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE TRIGGER trg_despliegues_updated_at BEFORE UPDATE ON ops.despliegues FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS ops.lista_verificacion_lanzamiento CASCADE');
        Schema::create('ops.lista_verificacion_lanzamiento', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('elemento');
            $table->text('propietario');
            $table->text('estado')->default('pendiente');
            $table->timestampTz('completado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE ops.lista_verificacion_lanzamiento ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_lista_verificacion_lanzamiento_tenant_id ON ops.lista_verificacion_lanzamiento (tenant_id)');
        DB::statement('CREATE TRIGGER trg_lista_verificacion_lanzamiento_updated_at BEFORE UPDATE ON ops.lista_verificacion_lanzamiento FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS ops.metricas_piloto CASCADE');
        Schema::create('ops.metricas_piloto', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->date('dia')->index();
            $table->text('zona');
            $table->integer('conteo_pedidos')->default(0);
            $table->smallInteger('conductores_activos')->default(0);
            $table->decimal('promedio_entrega_min', 6, 2)->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE ops.metricas_piloto ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_metricas_piloto_tenant_id ON ops.metricas_piloto (tenant_id)');
        DB::statement('CREATE TRIGGER trg_metricas_piloto_updated_at BEFORE UPDATE ON ops.metricas_piloto FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS ops.respaldos CASCADE');
        Schema::create('ops.respaldos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->text('clase');
            $table->bigInteger('tamano_bytes')->nullable();
            $table->timestampTz('verificado_at')->nullable();
            $table->text('ubicacion');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE ops.respaldos ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE TRIGGER trg_respaldos_updated_at BEFORE UPDATE ON ops.respaldos FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS ops.runbooks CASCADE');
        Schema::create('ops.runbooks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->text('codigo')->unique();
            $table->text('titulo');
            $table->timestampTz('probado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE ops.runbooks ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE TRIGGER trg_runbooks_updated_at BEFORE UPDATE ON ops.runbooks FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS ops.incidentes CASCADE');
        Schema::create('ops.incidentes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->string('severidad');
            $table->text('titulo');
            $table->timestampTz('detectado_at');
            $table->timestampTz('resuelto_at')->nullable();
            $table->text('causa_raiz')->nullable();
            $table->bigInteger('runbook_id')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE ops.incidentes ALTER COLUMN severidad TYPE severidad_incidente USING severidad::severidad_incidente');
        DB::statement('ALTER TABLE ops.incidentes ALTER COLUMN severidad SET NOT NULL');
        DB::statement('ALTER TABLE ops.incidentes ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE TRIGGER trg_incidentes_updated_at BEFORE UPDATE ON ops.incidentes FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS ops.sesiones_capacitacion CASCADE');
        Schema::create('ops.sesiones_capacitacion', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('tema');
            $table->timestampTz('retenido_at');
            $table->integer('asistentes')->default(0);
            $table->text('ruta_material')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE ops.sesiones_capacitacion ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_sesiones_capacitacion_tenant_id ON ops.sesiones_capacitacion (tenant_id)');
        DB::statement('CREATE TRIGGER trg_sesiones_capacitacion_updated_at BEFORE UPDATE ON ops.sesiones_capacitacion FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS ops.sesiones_capacitacion CASCADE');
        DB::statement('DROP TABLE IF EXISTS ops.incidentes CASCADE');
        DB::statement('DROP TABLE IF EXISTS ops.runbooks CASCADE');
        DB::statement('DROP TABLE IF EXISTS ops.respaldos CASCADE');
        DB::statement('DROP TABLE IF EXISTS ops.metricas_piloto CASCADE');
        DB::statement('DROP TABLE IF EXISTS ops.lista_verificacion_lanzamiento CASCADE');
        DB::statement('DROP TABLE IF EXISTS ops.despliegues CASCADE');
    }
};
