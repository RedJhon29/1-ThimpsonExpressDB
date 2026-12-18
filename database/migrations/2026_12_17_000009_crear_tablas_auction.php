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
        DB::statement('DROP TABLE IF EXISTS auction.lotes_subasta CASCADE');
        Schema::create('auction.lotes_subasta', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('vendedor_id');
            $table->text('titulo');
            $table->text('descripcion');
            $table->text('categoria')->nullable();
            $table->text('condicion')->nullable();
            $table->jsonb('fotos')->default('[]');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE auction.lotes_subasta ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_lotes_subasta_tenant_id ON auction.lotes_subasta (tenant_id)');
        DB::statement('CREATE TRIGGER trg_lotes_subasta_updated_at BEFORE UPDATE ON auction.lotes_subasta FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS auction.subastas CASCADE');
        Schema::create('auction.subastas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('lote_id');
            $table->string('estado')->default('borrador');
            $table->bigInteger('base_centavos');
            $table->bigInteger('incremento_minimo_centavos')->default(1000);
            $table->timestampTz('inicia_at');
            $table->timestampTz('termina_at')->index();
            $table->char('moneda', 3)->default('NIO');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE auction.subastas ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE auction.subastas ALTER COLUMN estado TYPE estado_subasta USING estado::estado_subasta');
        DB::statement("ALTER TABLE auction.subastas ALTER COLUMN estado SET DEFAULT 'borrador'::estado_subasta");
        DB::statement('ALTER TABLE auction.subastas ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE auction.subastas ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_subastas_tenant_id ON auction.subastas (tenant_id)');
        DB::statement('CREATE TRIGGER trg_subastas_updated_at BEFORE UPDATE ON auction.subastas FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS auction.acciones_moderacion CASCADE');
        Schema::create('auction.acciones_moderacion', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('subasta_id');
            $table->bigInteger('moderador_id');
            $table->text('accion');
            $table->text('motivo');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE auction.acciones_moderacion ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_acciones_moderacion_tenant_id ON auction.acciones_moderacion (tenant_id)');
        DB::statement('CREATE TRIGGER trg_acciones_moderacion_updated_at BEFORE UPDATE ON auction.acciones_moderacion FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS auction.pujas_subasta CASCADE');
        Schema::create('auction.pujas_subasta', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('subasta_id');
            $table->bigInteger('postor_id');
            $table->bigInteger('monto_centavos');
            $table->char('moneda', 3)->default('NIO');
            $table->string('estado')->default('activo');
            $table->timestampTz('realizado_at')->useCurrent();
            $table->timestampTz('retirado_at')->nullable();
            $table->text('motivo_retiro')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE auction.pujas_subasta ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE auction.pujas_subasta ALTER COLUMN estado TYPE estado_puja USING estado::estado_puja');
        DB::statement("ALTER TABLE auction.pujas_subasta ALTER COLUMN estado SET DEFAULT 'activo'::estado_puja");
        DB::statement('ALTER TABLE auction.pujas_subasta ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE auction.pujas_subasta ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_pujas_subasta_tenant_id ON auction.pujas_subasta (tenant_id)');
        DB::statement('CREATE TRIGGER trg_pujas_subasta_updated_at BEFORE UPDATE ON auction.pujas_subasta FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS auction.cierres_subasta CASCADE');
        Schema::create('auction.cierres_subasta', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('subasta_id')->unique();
            $table->bigInteger('ganador_id')->nullable();
            $table->bigInteger('puja_ganadora_id')->nullable();
            $table->timestampTz('cerrado_at');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE auction.cierres_subasta ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_cierres_subasta_tenant_id ON auction.cierres_subasta (tenant_id)');
        DB::statement('CREATE TRIGGER trg_cierres_subasta_updated_at BEFORE UPDATE ON auction.cierres_subasta FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS auction.republicaciones_subasta CASCADE');
        Schema::create('auction.republicaciones_subasta', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('subasta_id');
            $table->bigInteger('base_original_centavos');
            $table->bigInteger('nueva_base_centavos');
            $table->smallInteger('intento')->default(1);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE auction.republicaciones_subasta ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_republicaciones_subasta_tenant_id ON auction.republicaciones_subasta (tenant_id)');
        DB::statement('CREATE TRIGGER trg_republicaciones_subasta_updated_at BEFORE UPDATE ON auction.republicaciones_subasta FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS auction.republicaciones_subasta CASCADE');
        DB::statement('DROP TABLE IF EXISTS auction.cierres_subasta CASCADE');
        DB::statement('DROP TABLE IF EXISTS auction.pujas_subasta CASCADE');
        DB::statement('DROP TABLE IF EXISTS auction.acciones_moderacion CASCADE');
        DB::statement('DROP TABLE IF EXISTS auction.subastas CASCADE');
        DB::statement('DROP TABLE IF EXISTS auction.lotes_subasta CASCADE');
    }
};
