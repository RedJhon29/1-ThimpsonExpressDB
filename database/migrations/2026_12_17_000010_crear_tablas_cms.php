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
        DB::statement('DROP TABLE IF EXISTS cms.paginas_cms CASCADE');
        Schema::create('cms.paginas_cms', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('slug')->unique();
            $table->text('titulo');
            $table->text('meta_descripcion')->nullable();
            $table->string('estado')->default('borrador');
            $table->timestampTz('publicado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE cms.paginas_cms ALTER COLUMN slug TYPE citext');
        DB::statement('ALTER TABLE cms.paginas_cms ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE cms.paginas_cms ALTER COLUMN estado TYPE estado_contenido USING estado::estado_contenido');
        DB::statement("ALTER TABLE cms.paginas_cms ALTER COLUMN estado SET DEFAULT 'borrador'::estado_contenido");
        DB::statement('ALTER TABLE cms.paginas_cms ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE cms.paginas_cms ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_paginas_cms_tenant_id ON cms.paginas_cms (tenant_id)');
        DB::statement('CREATE TRIGGER trg_paginas_cms_updated_at BEFORE UPDATE ON cms.paginas_cms FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS cms.bloques_cms CASCADE');
        Schema::create('cms.bloques_cms', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('pagina_id')->nullable();
            $table->text('slug');
            $table->text('tipo');
            $table->jsonb('carga_util');
            $table->string('estado')->default('borrador');
            $table->integer('version')->default(1);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE cms.bloques_cms ALTER COLUMN slug TYPE citext');
        DB::statement('ALTER TABLE cms.bloques_cms ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE cms.bloques_cms ALTER COLUMN estado TYPE estado_contenido USING estado::estado_contenido');
        DB::statement("ALTER TABLE cms.bloques_cms ALTER COLUMN estado SET DEFAULT 'borrador'::estado_contenido");
        DB::statement('ALTER TABLE cms.bloques_cms ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE cms.bloques_cms ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_bloques_cms_tenant_id ON cms.bloques_cms (tenant_id)');
        DB::statement('CREATE TRIGGER trg_bloques_cms_updated_at BEFORE UPDATE ON cms.bloques_cms FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS cms.plantillas_formulario CASCADE');
        Schema::create('cms.plantillas_formulario', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('slug')->unique();
            $table->text('nombre');
            $table->integer('version')->default(1);
            $table->string('estado')->default('borrador');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE cms.plantillas_formulario ALTER COLUMN slug TYPE citext');
        DB::statement('ALTER TABLE cms.plantillas_formulario ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE cms.plantillas_formulario ALTER COLUMN estado TYPE estado_contenido USING estado::estado_contenido');
        DB::statement("ALTER TABLE cms.plantillas_formulario ALTER COLUMN estado SET DEFAULT 'borrador'::estado_contenido");
        DB::statement('ALTER TABLE cms.plantillas_formulario ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE cms.plantillas_formulario ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_plantillas_formulario_tenant_id ON cms.plantillas_formulario (tenant_id)');
        DB::statement('CREATE TRIGGER trg_plantillas_formulario_updated_at BEFORE UPDATE ON cms.plantillas_formulario FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS cms.campos_formulario CASCADE');
        Schema::create('cms.campos_formulario', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('plantilla_id');
            $table->text('clave');
            $table->text('tipo');
            $table->text('etiqueta');
            $table->boolean('obligatorio')->default(false);
            $table->smallInteger('posicion')->default(0);
            $table->jsonb('reglas')->default('{}');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE cms.campos_formulario ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_campos_formulario_tenant_id ON cms.campos_formulario (tenant_id)');
        DB::statement('CREATE TRIGGER trg_campos_formulario_updated_at BEFORE UPDATE ON cms.campos_formulario FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS cms.envios_formulario CASCADE');
        Schema::create('cms.envios_formulario', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('plantilla_id');
            $table->text('estado')->default('recibida');
            $table->text('origen')->nullable();
            $table->text('hash_ip')->nullable();
            $table->bigInteger('asignado_a')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE cms.envios_formulario ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_envios_formulario_tenant_id ON cms.envios_formulario (tenant_id)');
        DB::statement('CREATE TRIGGER trg_envios_formulario_updated_at BEFORE UPDATE ON cms.envios_formulario FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS cms.programaciones_cms CASCADE');
        Schema::create('cms.programaciones_cms', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('bloque_id');
            $table->timestampTz('inicia_at');
            $table->timestampTz('termina_at')->nullable();
            $table->text('audiencia')->default('publico');
            $table->string('estado')->default('programada');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE cms.programaciones_cms ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE cms.programaciones_cms ALTER COLUMN estado TYPE estado_contenido USING estado::estado_contenido');
        DB::statement("ALTER TABLE cms.programaciones_cms ALTER COLUMN estado SET DEFAULT 'programada'::estado_contenido");
        DB::statement('ALTER TABLE cms.programaciones_cms ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE cms.programaciones_cms ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_programaciones_cms_tenant_id ON cms.programaciones_cms (tenant_id)');
        DB::statement('CREATE TRIGGER trg_programaciones_cms_updated_at BEFORE UPDATE ON cms.programaciones_cms FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS cms.valores_envio_formulario CASCADE');
        Schema::create('cms.valores_envio_formulario', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('envio_id');
            $table->bigInteger('campo_id');
            $table->text('valor')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE cms.valores_envio_formulario ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_valores_envio_formulario_tenant_id ON cms.valores_envio_formulario (tenant_id)');
        DB::statement('CREATE TRIGGER trg_valores_envio_formulario_updated_at BEFORE UPDATE ON cms.valores_envio_formulario FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS cms.versiones_bloque_cms CASCADE');
        Schema::create('cms.versiones_bloque_cms', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('bloque_id');
            $table->integer('version');
            $table->jsonb('carga_util');
            $table->bigInteger('creado_por')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE cms.versiones_bloque_cms ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_versiones_bloque_cms_tenant_id ON cms.versiones_bloque_cms (tenant_id)');
        DB::statement('CREATE TRIGGER trg_versiones_bloque_cms_updated_at BEFORE UPDATE ON cms.versiones_bloque_cms FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS cms.versiones_bloque_cms CASCADE');
        DB::statement('DROP TABLE IF EXISTS cms.valores_envio_formulario CASCADE');
        DB::statement('DROP TABLE IF EXISTS cms.programaciones_cms CASCADE');
        DB::statement('DROP TABLE IF EXISTS cms.envios_formulario CASCADE');
        DB::statement('DROP TABLE IF EXISTS cms.campos_formulario CASCADE');
        DB::statement('DROP TABLE IF EXISTS cms.plantillas_formulario CASCADE');
        DB::statement('DROP TABLE IF EXISTS cms.bloques_cms CASCADE');
        DB::statement('DROP TABLE IF EXISTS cms.paginas_cms CASCADE');
    }
};
