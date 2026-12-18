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
        DB::statement('DROP TABLE IF EXISTS analytics.instantaneas_kpi CASCADE');
        Schema::create('analytics.instantaneas_kpi', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->date('dia')->index();
            $table->text('metrica');
            $table->decimal('valor', 18, 4);
            $table->jsonb('dimensiones')->default('{}');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE analytics.instantaneas_kpi ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_instantaneas_kpi_tenant_id ON analytics.instantaneas_kpi (tenant_id)');
        DB::statement('CREATE TRIGGER trg_instantaneas_kpi_updated_at BEFORE UPDATE ON analytics.instantaneas_kpi FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS analytics.ventas_diarias CASCADE');
        Schema::create('analytics.ventas_diarias', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->date('dia')->index();
            $table->bigInteger('negocio_id');
            $table->integer('conteo_pedidos')->default(0);
            $table->bigInteger('bruto_centavos')->default(0);
            $table->bigInteger('comision_centavos')->default(0);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE analytics.ventas_diarias ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_ventas_diarias_tenant_id ON analytics.ventas_diarias (tenant_id)');
        DB::statement('CREATE TRIGGER trg_ventas_diarias_updated_at BEFORE UPDATE ON analytics.ventas_diarias FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS analytics.ventas_diarias CASCADE');
        DB::statement('DROP TABLE IF EXISTS analytics.instantaneas_kpi CASCADE');
    }
};
