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
        DB::statement('DROP TABLE IF EXISTS dispatch.candidatos_despacho CASCADE');
        Schema::create('dispatch.candidatos_despacho', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('pedido_id');
            $table->bigInteger('conductor_id');
            $table->integer('distancia_m');
            $table->smallInteger('pedidos_activos');
            $table->decimal('puntaje', 8, 4);
            $table->jsonb('caracteristicas')->default('{}');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE dispatch.candidatos_despacho ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_candidatos_despacho_tenant_id ON dispatch.candidatos_despacho (tenant_id)');
        DB::statement('CREATE TRIGGER trg_candidatos_despacho_updated_at BEFORE UPDATE ON dispatch.candidatos_despacho FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS dispatch.eventos_despacho CASCADE');
        Schema::create('dispatch.eventos_despacho', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('pedido_id');
            $table->text('actor_tipo');
            $table->bigInteger('actor_id')->nullable();
            $table->text('evento');
            $table->text('motivo')->nullable();
            $table->jsonb('carga_util')->default('{}');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE dispatch.eventos_despacho ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_eventos_despacho_tenant_id ON dispatch.eventos_despacho (tenant_id)');
        DB::statement('CREATE TRIGGER trg_eventos_despacho_updated_at BEFORE UPDATE ON dispatch.eventos_despacho FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS dispatch.ofertas_despacho CASCADE');
        Schema::create('dispatch.ofertas_despacho', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('pedido_id');
            $table->bigInteger('conductor_id');
            $table->string('estado')->default('ofrecida');
            $table->decimal('puntaje', 8, 4)->nullable();
            $table->timestampTz('ofrecido_at')->useCurrent();
            $table->timestampTz('expira_at');
            $table->timestampTz('respondido_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE dispatch.ofertas_despacho ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE dispatch.ofertas_despacho ALTER COLUMN estado TYPE estado_oferta_despacho USING estado::estado_oferta_despacho');
        DB::statement("ALTER TABLE dispatch.ofertas_despacho ALTER COLUMN estado SET DEFAULT 'ofrecida'::estado_oferta_despacho");
        DB::statement('ALTER TABLE dispatch.ofertas_despacho ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE dispatch.ofertas_despacho ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_ofertas_despacho_tenant_id ON dispatch.ofertas_despacho (tenant_id)');
        DB::statement('CREATE TRIGGER trg_ofertas_despacho_updated_at BEFORE UPDATE ON dispatch.ofertas_despacho FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS dispatch.reglas_despacho CASCADE');
        Schema::create('dispatch.reglas_despacho', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->integer('version');
            $table->jsonb('pesos');
            $table->integer('distancia_max_m')->default(3500);
            $table->smallInteger('max_pedidos_activos')->default(3);
            $table->boolean('activo')->default(true);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE dispatch.reglas_despacho ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_reglas_despacho_tenant_id ON dispatch.reglas_despacho (tenant_id)');
        DB::statement('CREATE TRIGGER trg_reglas_despacho_updated_at BEFORE UPDATE ON dispatch.reglas_despacho FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS dispatch.reglas_despacho CASCADE');
        DB::statement('DROP TABLE IF EXISTS dispatch.ofertas_despacho CASCADE');
        DB::statement('DROP TABLE IF EXISTS dispatch.eventos_despacho CASCADE');
        DB::statement('DROP TABLE IF EXISTS dispatch.candidatos_despacho CASCADE');
    }
};
