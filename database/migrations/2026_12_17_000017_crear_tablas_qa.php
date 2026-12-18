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
        DB::statement('DROP TABLE IF EXISTS qa.ejecuciones_prueba CASCADE');
        Schema::create('qa.ejecuciones_prueba', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->text('commit_sha');
            $table->text('suite');
            $table->text('resultado');
            $table->integer('duracion_ms')->nullable();
            $table->timestampTz('iniciado_at');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE qa.ejecuciones_prueba ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE TRIGGER trg_ejecuciones_prueba_updated_at BEFORE UPDATE ON qa.ejecuciones_prueba FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS qa.instantaneas_cobertura CASCADE');
        Schema::create('qa.instantaneas_cobertura', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->text('liberacion');
            $table->text('modulo');
            $table->decimal('porcentaje', 5, 2);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE qa.instantaneas_cobertura ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE TRIGGER trg_instantaneas_cobertura_updated_at BEFORE UPDATE ON qa.instantaneas_cobertura FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS qa.registro_defectos CASCADE');
        Schema::create('qa.registro_defectos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->text('codigo')->unique();
            $table->string('severidad');
            $table->text('estado')->default('abierto');
            $table->text('prueba_regresion')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE qa.registro_defectos ALTER COLUMN severidad TYPE severidad_incidente USING severidad::severidad_incidente');
        DB::statement('ALTER TABLE qa.registro_defectos ALTER COLUMN severidad SET NOT NULL');
        DB::statement('ALTER TABLE qa.registro_defectos ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE TRIGGER trg_registro_defectos_updated_at BEFORE UPDATE ON qa.registro_defectos FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS qa.reportes_estres CASCADE');
        Schema::create('qa.reportes_estres', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->text('escenario');
            $table->integer('usuarios_concurrentes');
            $table->integer('duracion_s');
            $table->integer('p95_ms')->nullable();
            $table->decimal('tasa_error', 5, 2)->nullable();
            $table->boolean('umbral_alcanzado');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE qa.reportes_estres ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE TRIGGER trg_reportes_estres_updated_at BEFORE UPDATE ON qa.reportes_estres FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS qa.reportes_estres CASCADE');
        DB::statement('DROP TABLE IF EXISTS qa.registro_defectos CASCADE');
        DB::statement('DROP TABLE IF EXISTS qa.instantaneas_cobertura CASCADE');
        DB::statement('DROP TABLE IF EXISTS qa.ejecuciones_prueba CASCADE');
    }
};
