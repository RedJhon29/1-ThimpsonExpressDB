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
        DB::statement('DROP TABLE IF EXISTS business.negocios CASCADE');
        Schema::create('business.negocios', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('razon_social');
            $table->text('nombre_comercial');
            $table->text('ruc')->unique();
            $table->text('slug')->unique();
            $table->string('estado')->default('borrador');
            $table->bigInteger('plan_id')->nullable();
            $table->text('correo')->nullable();
            $table->text('telefono')->nullable();
            $table->text('ruta_logo')->nullable();
            $table->decimal('promedio_calificacion', 3, 2)->default(0);
            $table->timestampTz('aprobado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE business.negocios ALTER COLUMN slug TYPE citext');
        DB::statement('ALTER TABLE business.negocios ALTER COLUMN correo TYPE citext');
        DB::statement('ALTER TABLE business.negocios ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE business.negocios ALTER COLUMN estado TYPE estado_negocio USING estado::estado_negocio');
        DB::statement("ALTER TABLE business.negocios ALTER COLUMN estado SET DEFAULT 'borrador'::estado_negocio");
        DB::statement('ALTER TABLE business.negocios ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE business.negocios ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_negocios_tenant_id ON business.negocios (tenant_id)');
        DB::statement('CREATE TRIGGER trg_negocios_updated_at BEFORE UPDATE ON business.negocios FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS business.documentos_negocio CASCADE');
        Schema::create('business.documentos_negocio', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('negocio_id');
            $table->text('clase');
            $table->text('ruta_archivo');
            $table->string('estado')->default('pendiente');
            $table->bigInteger('revisado_por')->nullable();
            $table->timestampTz('expira_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE business.documentos_negocio ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE business.documentos_negocio ALTER COLUMN estado TYPE estado_documento USING estado::estado_documento');
        DB::statement("ALTER TABLE business.documentos_negocio ALTER COLUMN estado SET DEFAULT 'pendiente'::estado_documento");
        DB::statement('ALTER TABLE business.documentos_negocio ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE business.documentos_negocio ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_documentos_negocio_tenant_id ON business.documentos_negocio (tenant_id)');
        DB::statement('CREATE TRIGGER trg_documentos_negocio_updated_at BEFORE UPDATE ON business.documentos_negocio FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS business.horarios_negocio CASCADE');
        Schema::create('business.horarios_negocio', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('negocio_id');
            $table->smallInteger('dia_semana');
            $table->time('abre_at');
            $table->time('cierra_at');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE business.horarios_negocio ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_horarios_negocio_tenant_id ON business.horarios_negocio (tenant_id)');
        DB::statement('CREATE TRIGGER trg_horarios_negocio_updated_at BEFORE UPDATE ON business.horarios_negocio FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS business.miembros_negocio CASCADE');
        Schema::create('business.miembros_negocio', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('negocio_id');
            $table->bigInteger('usuario_id');
            $table->text('rol')->default('owner');
            $table->timestampTz('invitado_at')->nullable();
            $table->timestampTz('aceptado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE business.miembros_negocio ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_miembros_negocio_tenant_id ON business.miembros_negocio (tenant_id)');
        DB::statement('CREATE TRIGGER trg_miembros_negocio_updated_at BEFORE UPDATE ON business.miembros_negocio FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS business.sucursales CASCADE');
        Schema::create('business.sucursales', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('negocio_id');
            $table->text('nombre');
            $table->bigInteger('direccion_id')->nullable();
            $table->boolean('es_principal')->default(false);
            $table->string('estado')->default('aprobado');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE business.sucursales ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE business.sucursales ALTER COLUMN estado TYPE estado_negocio USING estado::estado_negocio');
        DB::statement("ALTER TABLE business.sucursales ALTER COLUMN estado SET DEFAULT 'aprobado'::estado_negocio");
        DB::statement('ALTER TABLE business.sucursales ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE business.sucursales ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_sucursales_tenant_id ON business.sucursales (tenant_id)');
        DB::statement('CREATE TRIGGER trg_sucursales_updated_at BEFORE UPDATE ON business.sucursales FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS business.sucursales CASCADE');
        DB::statement('DROP TABLE IF EXISTS business.miembros_negocio CASCADE');
        DB::statement('DROP TABLE IF EXISTS business.horarios_negocio CASCADE');
        DB::statement('DROP TABLE IF EXISTS business.documentos_negocio CASCADE');
        DB::statement('DROP TABLE IF EXISTS business.negocios CASCADE');
    }
};
